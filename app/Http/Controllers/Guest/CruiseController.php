<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Cruise;
use Inertia\Inertia;

class CruiseController extends Controller
{
    public function index()
    {
        $cruises = Cruise::with('cabins')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return Inertia::render('Cruises/Index', [
            'cruises' => $cruises,
        ]);
    }

    public function show(Cruise $cruise)
    {
        $cruise->load(['cabins' => fn($q) => $q->orderBy('sort_order'), 'itineraries' => fn($q) => $q->orderBy('day_number')]);

        return Inertia::render('Cruises/Show', [
            'cruise' => $cruise,
        ]);
    }
}
