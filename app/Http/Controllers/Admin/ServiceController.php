<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreServiceRequest;
use App\Http\Requests\Admin\UpdateServiceRequest;
use App\Models\TouristService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $services = TouristService::query()
            ->when($request->search, fn($q, $s) => $q->where('name->vi', 'like', "%{$s}%")->orWhere('name->en', 'like', "%{$s}%"))
            ->when($request->category, fn($q, $v) => $q->where('category', 'like', "%{$v}%"))
            ->when($request->status !== null && $request->status !== '', fn($q) => $q->where('is_active', $request->status))
            ->orderBy('sort_order')
            ->paginate(5)
            ->withQueryString();

        return Inertia::render('Admin/Services/Index', [
            'services' => $services,
            'filters' => $request->only(['search', 'category', 'status']),
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Services/Form', [
            'service' => null,
        ]);
    }

    public function store(StoreServiceRequest $request)
    {
        TouristService::create($request->validated());

        return redirect()->route('admin.services.index')->with('success', 'Tạo dịch vụ thành công!');
    }

    public function edit(TouristService $service)
    {
        return Inertia::render('Admin/Services/Form', [
            'service' => $service,
        ]);
    }

    public function update(UpdateServiceRequest $request, TouristService $service)
    {
        $service->update($request->validated());

        return redirect()->route('admin.services.edit', $service)->with('success', 'Cập nhật dịch vụ thành công!');
    }

    public function destroy(TouristService $service)
    {
        $service->delete();

        return redirect()->route('admin.services.index')->with('success', 'Đã xoá dịch vụ!');
    }
}
