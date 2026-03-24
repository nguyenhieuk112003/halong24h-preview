<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreRoomRequest;
use App\Http\Requests\Admin\UpdateRoomRequest;
use App\Models\Room;
use App\Models\PropertyType;
use App\Models\RoomType;
use App\Models\ViewType;
use App\Models\Building;
use App\Models\Facility;
use App\Models\Feature;
use App\Models\PaidService;
use App\Models\AmenityCategory;
use Illuminate\Http\Request;
use Inertia\Inertia;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $rooms = Room::with(['propertyType', 'building', 'images'])
            ->withCount('bookings')
            ->when($request->search, fn($q, $s) => $q->where('name->vi', 'like', "%{$s}%")->orWhere('name->en', 'like', "%{$s}%"))
            ->when($request->property_type, fn($q, $v) => $q->where('property_type_id', $v))
            ->when($request->status !== null && $request->status !== '', fn($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(5)
            ->withQueryString();

        return Inertia::render('Admin/Rooms/Index', [
            'rooms' => $rooms,
            'filters' => $request->only(['search', 'property_type', 'status']),
            'propertyTypes' => PropertyType::all(),
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Rooms/Form', [
            'room' => null,
            ...$this->lookupData(),
        ]);
    }

    public function store(StoreRoomRequest $request)
    {
        $data = $request->safe()->except(['facilities', 'features', 'paid_services']);
        $data = $this->fillPricingDefaults($data);

        $room = Room::create($data);

        $this->syncRelationships($room, $request);

        return redirect()->route('admin.rooms.edit', $room)->with('success', 'Tạo phòng thành công! Bạn có thể thêm hình ảnh.');
    }

    public function edit(Room $room)
    {
        $room->load(['images', 'facilities', 'features', 'paidServices', 'bedroomLayouts']);

        $roomData = $room->toArray();
        $roomData['images'] = $room->images->map(fn($img) => [
            'id' => $img->id,
            'image' => $img->image,
            'url' => str_starts_with($img->image, 'http') ? $img->image : asset('storage/' . $img->image),
            'is_thumb' => $img->is_thumb,
            'sort_order' => $img->sort_order,
            'caption' => $img->caption,
        ]);

        return Inertia::render('Admin/Rooms/Form', [
            'room' => $roomData,
            ...$this->lookupData(),
        ]);
    }

    public function update(UpdateRoomRequest $request, Room $room)
    {
        $data = $request->safe()->except(['facilities', 'features', 'paid_services']);
        $data = $this->fillPricingDefaults($data);

        $room->update($data);

        $this->syncRelationships($room, $request);

        return redirect()->route('admin.rooms.edit', $room)->with('success', 'Cập nhật thành công!');
    }

    public function destroy(Room $room)
    {
        $room->delete();

        return redirect()->route('admin.rooms.index')->with('success', 'Đã xoá phòng!');
    }

    public function toggleStatus(Room $room)
    {
        $room->update(['status' => !$room->status]);

        return back()->with('success', 'Đã cập nhật trạng thái!');
    }

    // ── Private Helpers ──

    private function lookupData(): array
    {
        return [
            'propertyTypes' => PropertyType::all(),
            'roomTypes' => RoomType::all(),
            'viewTypes' => ViewType::all(),
            'buildings' => Building::all(),
            'facilities' => Facility::with('category')->get(),
            'features' => Feature::all(),
            'paidServices' => PaidService::all(),
            'amenityCategories' => AmenityCategory::all(),
        ];
    }

    private function fillPricingDefaults(array $data): array
    {
        $data['surcharge_adult_price'] ??= 0;
        $data['surcharge_child_price'] ??= 0;
        $data['price_weekend'] ??= null;
        $data['price_holiday'] ??= null;

        return $data;
    }

    private function syncRelationships(Room $room, $request): void
    {
        if ($request->has('facilities')) {
            $room->facilities()->sync($request->facilities);
        }

        if ($request->has('features')) {
            $room->features()->sync($request->features);
        }

        if ($request->has('paid_services')) {
            $pivotData = collect($request->paid_services)
                ->mapWithKeys(fn($s) => [$s['id'] => ['price_override_min' => $s['price'] ?? 0]])
                ->toArray();
            $room->paidServices()->sync($pivotData);
        }
    }
}
