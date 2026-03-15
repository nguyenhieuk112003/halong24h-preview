<?php

namespace App\Http\Controllers\Guest;

use App\Events\BookingCreated;
use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\Booking;
use App\Models\BookingDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class BookingController extends Controller
{
    public function confirm(Room $room)
    {
        $room->load(['images', 'propertyType', 'roomType', 'building']);

        return Inertia::render('Booking/Confirm', [
            'room' => $room,
        ]);
    }

    public function checkAvailability(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
        ]);

        $room = Room::findOrFail($request->room_id);
        $checkIn = $request->check_in;
        $checkOut = $request->check_out;

        // Check booking conflicts
        $conflicts = Booking::where('room_id', $room->id)
            ->whereIn('booking_status', ['pending', 'confirmed'])
            ->where('check_out', '>', $checkIn)
            ->where('check_in', '<', $checkOut)
            ->count();

        if ($conflicts > 0) {
            return response()->json(['status' => 'unavailable']);
        }

        // Check calendar blocks
        $blocked = $room->calendars()
            ->where('date', '>=', $checkIn)
            ->where('date', '<', $checkOut)
            ->whereIn('status', ['booked', 'pending'])
            ->count();

        if ($blocked > 0) {
            return response()->json(['status' => 'unavailable']);
        }

        $checkInDate = new \DateTime($checkIn);
        $checkOutDate = new \DateTime($checkOut);
        $nights = $checkInDate->diff($checkOutDate)->days;
        $totalPay = $room->price * $nights;

        return response()->json([
            'status' => 'available',
            'nights' => $nights,
            'price_per_night' => $room->price,
            'total_pay' => $totalPay,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'guest_name' => 'required|string|max:100',
            'guest_phone' => 'required|string|max:20',
        ]);

        $room = Room::findOrFail($request->room_id);
        $checkIn = new \DateTime($request->check_in);
        $checkOut = new \DateTime($request->check_out);
        $nights = $checkIn->diff($checkOut)->days;
        $totalPay = $room->price * $nights;
        $bookingCode = strtoupper(Str::random(6));

        $booking = Booking::create([
            'booking_code' => $bookingCode,
            'user_id' => auth()->id(),
            'room_id' => $room->id,
            'check_in' => $request->check_in,
            'check_out' => $request->check_out,
            'guest_name' => $request->guest_name,
            'guest_phone' => $request->guest_phone,
            'guest_address' => $request->guest_address,
            'booking_status' => 'pending',
            'order_id' => 'HL' . time(),
        ]);

        BookingDetail::create([
            'booking_id' => $booking->id,
            'room_name' => $room->localized_name,
            'price_per_night' => $room->price,
            'nights' => $nights,
            'total_pay' => $totalPay,
        ]);

        BookingCreated::dispatch($booking);

        return redirect()->route('booking.success', ['code' => $bookingCode]);
    }

    public function success(Request $request)
    {
        $booking = Booking::with(['room.images', 'room.building', 'detail'])
            ->where('booking_code', $request->code)
            ->firstOrFail();

        return Inertia::render('Booking/Success', [
            'booking' => $booking,
        ]);
    }
}
