<?php

namespace App\Http\Controllers\Guest;

use App\Events\BookingCreated;
use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\Booking;
use App\Models\BookingDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
        ]);

        $room = Room::findOrFail($validated['room_id']);

        if ($this->hasConflicts($room->id, $validated['check_in'], $validated['check_out'])) {
            return response()->json(['status' => 'unavailable']);
        }

        $checkInDate = new \DateTime($validated['check_in']);
        $checkOutDate = new \DateTime($validated['check_out']);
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
        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'guest_name' => 'required|string|max:100',
            'guest_phone' => 'required|string|max:20',
            'guest_address' => 'nullable|string|max:500',
        ]);

        $booking = DB::transaction(function () use ($validated) {
            $room = Room::lockForUpdate()->findOrFail($validated['room_id']);

            // Re-check availability inside transaction with lock
            if ($this->hasConflicts($room->id, $validated['check_in'], $validated['check_out'])) {
                abort(409, 'Room is no longer available for these dates.');
            }

            $checkIn = new \DateTime($validated['check_in']);
            $checkOut = new \DateTime($validated['check_out']);
            $nights = $checkIn->diff($checkOut)->days;
            $totalPay = $room->price * $nights;

            $booking = Booking::create([
                'booking_code' => strtoupper(Str::random(12)),
                'user_id' => auth()->id(),
                'room_id' => $room->id,
                'check_in' => $validated['check_in'],
                'check_out' => $validated['check_out'],
                'guest_name' => $validated['guest_name'],
                'guest_phone' => $validated['guest_phone'],
                'guest_address' => $validated['guest_address'] ?? null,
                'booking_status' => 'pending',
                'order_id' => 'HL' . Str::upper(Str::random(8)),
            ]);

            BookingDetail::create([
                'booking_id' => $booking->id,
                'room_name' => $room->localized_name,
                'price_per_night' => $room->price,
                'nights' => $nights,
                'total_pay' => $totalPay,
            ]);

            return $booking;
        });

        BookingCreated::dispatch($booking);

        return redirect()->route('booking.success', ['code' => $booking->booking_code]);
    }

    public function success(Request $request)
    {
        $request->validate([
            'code' => 'required|string|size:12',
        ]);

        $booking = Booking::with(['room.images', 'room.building', 'detail'])
            ->where('booking_code', $request->code)
            ->firstOrFail();

        return Inertia::render('Booking/Success', [
            'booking' => $booking,
        ]);
    }

    // ── Private Helpers ──

    private function hasConflicts(int $roomId, string $checkIn, string $checkOut): bool
    {
        // Check booking conflicts
        $bookingConflicts = Booking::where('room_id', $roomId)
            ->whereIn('booking_status', ['pending', 'confirmed'])
            ->where('check_out', '>', $checkIn)
            ->where('check_in', '<', $checkOut)
            ->exists();

        if ($bookingConflicts) {
            return true;
        }

        // Check calendar blocks
        $calendarBlocks = Room::find($roomId)?->calendars()
            ->where('date', '>=', $checkIn)
            ->where('date', '<', $checkOut)
            ->whereIn('status', ['booked', 'pending'])
            ->exists();

        return (bool) $calendarBlocks;
    }
}
