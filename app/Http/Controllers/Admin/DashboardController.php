<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\Booking;
use App\Models\User;
use App\Models\Review;
use App\Models\BookingDetail;
use App\Models\ContactMessage;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_rooms' => Room::where('status', true)->count(),
            'total_bookings' => Booking::count(),
            'total_revenue' => BookingDetail::sum('total_pay'),
            'total_users' => User::where('is_admin', false)->count(),
            'new_bookings' => Booking::where('booking_status', 'pending')->count(),
            'pending_refunds' => Booking::where('refund', true)->where('booking_status', '!=', 'cancelled')->count(),
            'unread_messages' => ContactMessage::where('seen', false)->count(),
            'new_reviews' => Review::where('seen', false)->count(),
        ];

        $recentBookings = Booking::with(['room', 'detail', 'user'])
            ->latest()
            ->limit(10)
            ->get();

        return Inertia::render('Admin/Dashboard', [
            'stats' => $stats,
            'recentBookings' => $recentBookings,
        ]);
    }
}
