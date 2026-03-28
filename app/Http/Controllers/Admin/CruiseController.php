<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCruiseRequest;
use App\Http\Requests\Admin\UpdateCruiseRequest;
use App\Models\Cruise;
use App\Services\CloudinaryService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CruiseController extends Controller
{
    public function __construct(private CloudinaryService $cloudinary)
    {
    }

    public function index(Request $request)
    {
        $cruises = Cruise::withCount('cabins')
            ->when($request->search, fn($q, $s) => $q->where('name->vi', 'like', "%{$s}%")->orWhere('name->en', 'like', "%{$s}%"))
            ->when($request->status !== null && $request->status !== '', fn($q) => $q->where('is_active', $request->status))
            ->orderBy('sort_order')
            ->paginate(5)
            ->withQueryString();

        return Inertia::render('Admin/Cruises/Index', [
            'cruises' => $cruises,
            'filters' => $request->only(['search', 'status']),
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Cruises/Form', [
            'cruise' => null,
        ]);
    }

    public function store(StoreCruiseRequest $request)
    {
        $data = $request->validated();
        $data = $this->handleImageUpload($data, $request);

        $cruise = Cruise::create($data);

        $this->syncNestedRelationships($cruise, $data);

        return redirect()->route('admin.cruises.index')->with('success', 'Tạo du thuyền thành công!');
    }

    public function edit(Cruise $cruise)
    {
        $cruise->load(['cabins', 'itineraries']);

        return Inertia::render('Admin/Cruises/Form', [
            'cruise' => $cruise,
        ]);
    }

    public function update(UpdateCruiseRequest $request, Cruise $cruise)
    {
        $data = $request->validated();
        $data = $this->handleImageUpload($data, $request);

        $cruise->update($data);

        // Delete and recreate nested relationships
        if (isset($data['cabins'])) {
            $cruise->cabins()->delete();
        }
        if (isset($data['itineraries'])) {
            $cruise->itineraries()->delete();
        }

        $this->syncNestedRelationships($cruise, $data);

        return redirect()->route('admin.cruises.edit', $cruise)->with('success', 'Cập nhật du thuyền thành công!');
    }

    public function destroy(Cruise $cruise)
    {
        $cruise->delete();

        return redirect()->route('admin.cruises.index')->with('success', 'Đã xoá du thuyền!');
    }

    public function toggleStatus(Cruise $cruise)
    {
        $cruise->update(['is_active' => !$cruise->is_active]);

        return back()->with('success', 'Đã cập nhật trạng thái!');
    }

    // ── Private Helpers ──

    private function handleImageUpload(array $data, $request): array
    {
        if ($request->hasFile('image_file')) {
            $result = $this->cloudinary->upload($request->file('image_file'), 'cruises');
            $data['image'] = $result['url'];
        }
        unset($data['image_file']);

        return $data;
    }

    private function syncNestedRelationships(Cruise $cruise, array $data): void
    {
        if (!empty($data['cabins'])) {
            foreach ($data['cabins'] as $index => $cabinData) {
                $cruise->cabins()->create(array_merge($cabinData, ['sort_order' => $index]));
            }
        }

        if (!empty($data['itineraries'])) {
            foreach ($data['itineraries'] as $index => $itineraryData) {
                $cruise->itineraries()->create(array_merge($itineraryData, ['sort_order' => $index]));
            }
        }
    }
}
