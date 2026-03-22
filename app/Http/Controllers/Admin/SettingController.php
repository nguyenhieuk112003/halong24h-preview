<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSettingRequest;
use App\Models\Setting;
use Inertia\Inertia;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->pluck('value', 'key')->toArray();

        return Inertia::render('Admin/Settings', [
            'settings' => $settings,
        ]);
    }

    public function update(UpdateSettingRequest $request)
    {
        foreach ($request->validated()['settings'] as $key => $value) {
            Setting::setValue($key, $value);
        }

        return back()->with('success', 'Đã cập nhật cài đặt!');
    }
}
