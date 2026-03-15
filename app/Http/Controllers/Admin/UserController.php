<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::where('is_admin', false)
            ->when($request->search, function ($q, $s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%")
                  ->orWhere('phone', 'like', "%{$s}%");
            })
            ->when($request->status !== null && $request->status !== '', fn($q) => $q->where('status', $request->status))
            ->withCount('bookings')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Admin/Users', [
            'users' => $users,
            'filters' => $request->only(['search', 'status']),
        ]);
    }

    public function show(User $user)
    {
        $user->load(['bookings' => function ($q) {
            $q->with(['room', 'detail'])->latest()->limit(20);
        }]);
        $user->loadCount(['bookings', 'reviews']);

        return Inertia::render('Admin/Users', [
            'user' => $user,
        ]);
    }

    public function toggleStatus(User $user)
    {
        // Prevent toggling admin users or self
        if ($user->is_admin || $user->id === auth()->id()) {
            abort(403);
        }

        $user->update(['status' => !$user->status]);

        return back()->with('success', 'Đã cập nhật trạng thái người dùng!');
    }
}
