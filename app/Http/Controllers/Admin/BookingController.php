<?php

namespace App\Http\Controllers\Admin;

use App\Events\BookingCancelled;
use App\Events\BookingConfirmed;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Inertia\Inertia;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $bookings = Booking::with(['room', 'detail', 'user'])
            ->when($request->search, function ($q, $s) {
                $q->where('booking_code', 'like', "%{$s}%")
                  ->orWhere('guest_name', 'like', "%{$s}%");
            })
            ->when($request->status, fn($q, $v) => $q->where('booking_status', $v))
            ->when($request->date_from, fn($q, $v) => $q->where('check_in', '>=', $v))
            ->when($request->date_to, fn($q, $v) => $q->where('check_out', '<=', $v))
            ->latest()
            ->paginate(5)
            ->withQueryString();

        return Inertia::render('Admin/Bookings/Index', [
            'bookings' => $bookings,
            'filters' => $request->only(['search', 'status', 'date_from', 'date_to']),
        ]);
    }

    public function newBookings(Request $request)
    {
        $bookings = Booking::with(['room', 'detail', 'user'])
            ->where('booking_status', 'pending')
            ->latest()
            ->paginate(5)
            ->withQueryString();

        return Inertia::render('Admin/Bookings/New', [
            'bookings' => $bookings,
        ]);
    }

    public function show(Booking $booking)
    {
        $booking->load(['room', 'detail', 'user', 'review']);

        return Inertia::render('Admin/Bookings/Show', [
            'booking' => $booking,
        ]);
    }

    public function confirm(Booking $booking)
    {
        $booking->update(['booking_status' => 'confirmed']);

        BookingConfirmed::dispatch($booking);

        return back()->with('success', 'Đã xác nhận đặt phòng!');
    }

    public function cancel(Booking $booking)
    {
        $booking->update(['booking_status' => 'cancelled']);

        BookingCancelled::dispatch($booking);

        return back()->with('success', 'Đã huỷ đặt phòng!');
    }

    public function refunds(Request $request)
    {
        $bookings = Booking::with(['room', 'detail', 'user'])
            ->where('refund', true)
            ->when($request->search, function ($q, $s) {
                $q->where('booking_code', 'like', "%{$s}%")
                  ->orWhere('guest_name', 'like', "%{$s}%");
            })
            ->latest()
            ->paginate(5)
            ->withQueryString();

        return Inertia::render('Admin/Bookings/Refunds', [
            'bookings' => $bookings,
            'filters' => $request->only(['search']),
        ]);
    }
}
