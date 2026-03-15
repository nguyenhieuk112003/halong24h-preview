<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\Cruise;
use App\Models\TouristService;
use App\Models\Carousel;
use Inertia\Inertia;

class HomeController extends Controller
{
    public function index()
    {
        $featuredRooms = Room::with(['images', 'propertyType', 'building', 'viewType'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->where('status', true)
            ->latest()
            ->limit(6)
            ->get()
            ->map(function ($room) {
                $locale = app()->getLocale();
                return [
                    'id' => $room->id,
                    'name' => $room->{"name_{$locale}"} ?? $room->name_vi,
                    'slug' => $room->slug,
                    'building' => $room->building ? ($room->building->{"name_{$locale}"} ?? $room->building->name_vi) : '',
                    'property_type' => $room->propertyType ? ($room->propertyType->{"name_{$locale}"} ?? $room->propertyType->name_vi) : '',
                    'price' => $room->price,
                    'area' => $room->area,
                    'bedroom_count' => $room->bedroom_count,
                    'bathroom_count' => $room->bathroom_count,
                    'adult' => $room->adult,
                    'thumbnail' => $room->images->firstWhere('is_thumb', true)?->image
                        ?? $room->images->first()?->image,
                    'reviews_avg_rating' => $room->reviews_avg_rating,
                    'reviews_count' => $room->reviews_count,
                ];
            });

        $cruises = Cruise::where('is_active', true)
            ->orderBy('sort_order')
            ->limit(6)
            ->get();

        $services = TouristService::where('is_active', true)
            ->orderBy('sort_order')
            ->limit(6)
            ->get();

        $carousels = Carousel::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return Inertia::render('Home', [
            'featuredRooms' => $featuredRooms,
            'cruises' => $cruises,
            'services' => $services,
            'carousels' => $carousels,
        ]);
    }
}
