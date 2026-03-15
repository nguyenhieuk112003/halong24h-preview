<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Carousel;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CarouselController extends Controller
{
    public function index()
    {
        $carousels = Carousel::orderBy('sort_order')->get();

        return Inertia::render('Admin/Carousel', [
            'carousels' => $carousels,
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Carousel', [
            'carousel' => null,
            'maxSortOrder' => Carousel::max('sort_order') ?? 0,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'image' => 'required|string|max:300',
            'title_vi' => 'nullable|string|max:200',
            'title_en' => 'nullable|string|max:200',
            'subtitle_vi' => 'nullable|string|max:300',
            'subtitle_en' => 'nullable|string|max:300',
            'link' => 'nullable|string|max:300',
            'sort_order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);

        if (!isset($validated['sort_order'])) {
            $validated['sort_order'] = (Carousel::max('sort_order') ?? 0) + 1;
        }

        Carousel::create($validated);

        return redirect()->route('admin.carousels.index')->with('success', 'Tạo carousel thành công!');
    }

    public function edit(Carousel $carousel)
    {
        return Inertia::render('Admin/Carousel', [
            'carousel' => $carousel,
            'maxSortOrder' => Carousel::max('sort_order') ?? 0,
        ]);
    }

    public function update(Request $request, Carousel $carousel)
    {
        $validated = $request->validate([
            'image' => 'required|string|max:300',
            'title_vi' => 'nullable|string|max:200',
            'title_en' => 'nullable|string|max:200',
            'subtitle_vi' => 'nullable|string|max:300',
            'subtitle_en' => 'nullable|string|max:300',
            'link' => 'nullable|string|max:300',
            'sort_order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);

        $carousel->update($validated);

        return redirect()->route('admin.carousels.index')->with('success', 'Cập nhật carousel thành công!');
    }

    public function destroy(Carousel $carousel)
    {
        $carousel->delete();

        return redirect()->route('admin.carousels.index')->with('success', 'Đã xoá carousel!');
    }

    public function updateOrder(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|exists:carousels,id',
            'items.*.sort_order' => 'required|integer',
        ]);

        foreach ($request->items as $item) {
            Carousel::where('id', $item['id'])->update(['sort_order' => $item['sort_order']]);
        }

        return back()->with('success', 'Đã cập nhật thứ tự!');
    }
}
