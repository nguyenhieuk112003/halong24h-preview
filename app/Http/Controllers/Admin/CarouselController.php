<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCarouselRequest;
use App\Http\Requests\Admin\UpdateCarouselRequest;
use App\Http\Requests\Admin\UpdateCarouselOrderRequest;
use App\Models\Carousel;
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

    public function store(StoreCarouselRequest $request)
    {
        $validated = $request->validated();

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

    public function update(UpdateCarouselRequest $request, Carousel $carousel)
    {
        $carousel->update($request->validated());

        return redirect()->route('admin.carousels.index')->with('success', 'Cập nhật carousel thành công!');
    }

    public function destroy(Carousel $carousel)
    {
        $carousel->delete();

        return redirect()->route('admin.carousels.index')->with('success', 'Đã xoá carousel!');
    }

    public function updateOrder(UpdateCarouselOrderRequest $request)
    {
        foreach ($request->validated()['items'] as $item) {
            Carousel::where('id', $item['id'])->update(['sort_order' => $item['sort_order']]);
        }

        return back()->with('success', 'Đã cập nhật thứ tự!');
    }
}
