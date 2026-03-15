<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\PropertyType;
use App\Models\RoomType;
use App\Models\ViewType;
use App\Models\Facility;
use Illuminate\Http\Request;
use Inertia\Inertia;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $query = Room::with(['propertyType', 'roomType', 'building', 'viewType', 'images'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->where('status', true);

        // Filters
        if ($request->filled('property_type')) {
            $query->where('property_type_id', $request->property_type);
        }
        if ($request->filled('room_type')) {
            $query->where('room_type_id', $request->room_type);
        }
        if ($request->filled('view_type')) {
            $query->where('view_type_id', $request->view_type);
        }
        if ($request->filled('adults')) {
            $query->where('adult', '>=', $request->adults);
        }
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // Check availability
        if ($request->filled('check_in') && $request->filled('check_out')) {
            $checkIn = $request->check_in;
            $checkOut = $request->check_out;

            $query->whereDoesntHave('bookings', function ($q) use ($checkIn, $checkOut) {
                $q->whereIn('booking_status', ['pending', 'confirmed'])
                  ->where('check_out', '>', $checkIn)
                  ->where('check_in', '<', $checkOut);
            })->whereDoesntHave('calendars', function ($q) use ($checkIn, $checkOut) {
                $q->where('date', '>=', $checkIn)
                  ->where('date', '<', $checkOut)
                  ->whereIn('status', ['booked', 'pending']);
            });
        }

        $rooms = $query->orderBy('price', 'asc')->paginate(12)->withQueryString();

        return Inertia::render('Rooms/Index', [
            'rooms' => $rooms,
            'propertyTypes' => PropertyType::orderBy('sort_order')->get(),
            'roomTypes' => RoomType::orderBy('sort_order')->get(),
            'viewTypes' => ViewType::all(),
            'filters' => $request->only(['property_type', 'room_type', 'view_type', 'adults', 'children', 'check_in', 'check_out', 'min_price', 'max_price']),
        ]);
    }

    public function show(Room $room)
    {
        $room->load([
            'propertyType', 'roomType', 'building', 'viewType',
            'images' => fn($q) => $q->orderBy('sort_order'),
            'bedroomLayouts' => fn($q) => $q->orderBy('sort_order'),
            'facilities' => fn($q) => $q->with('category'),
            'features',
            'paidServices',
            'reviews' => fn($q) => $q->with('user')->latest()->limit(15),
        ]);

        $room->loadAvg('reviews', 'rating');
        $room->loadCount('reviews');

        // Related rooms
        $relatedRooms = Room::with(['images', 'propertyType'])
            ->withAvg('reviews', 'rating')
            ->where('id', '!=', $room->id)
            ->where('status', true)
            ->where(function ($q) use ($room) {
                $q->where('property_type_id', $room->property_type_id)
                  ->orWhere('building_id', $room->building_id);
            })
            ->limit(3)
            ->get();

        return Inertia::render('Rooms/Show', [
            'room' => $room,
            'relatedRooms' => $relatedRooms,
        ]);
    }
}
