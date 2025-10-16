<?php

namespace App\Http\Controllers;

use App\Models\Venue;
use App\Models\Ground;
use App\Models\Sport;
use Illuminate\Http\Request;

class VenueController extends Controller
{
    public function show(Venue $venue)
    {
        $venue->load(['activeGrounds']);
        $sports = Sport::where('is_active', true)->get();
        
        return view('venues.show', compact('venue', 'sports'));
    }

    public function search(Request $request)
    {
        $query = Venue::where('is_active', true)->with(['activeGrounds']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%");
            });
        }

        if ($request->filled('sport_id')) {
            $query->whereHas('activeGrounds', function($q) use ($request) {
                $q->whereJsonContains('available_sports', (int)$request->sport_id);
            });
        }

        if ($request->filled('city')) {
            $query->where('city', $request->city);
        }

        // Get venues and calculate distances if location is provided
        $venues = $query->get();
        $userLatitude = $request->get('latitude');
        $userLongitude = $request->get('longitude');

        if ($userLatitude && $userLongitude) {
            // Calculate distance for each venue and add it as an attribute
            $venues = $venues->map(function ($venue) use ($userLatitude, $userLongitude) {
                $distance = $venue->getDistanceFrom($userLatitude, $userLongitude);
                $venue->distance = $distance;
                return $venue;
            });

            // Sort by distance (closest first), then by name for venues without coordinates
            $venues = $venues->sort(function ($a, $b) {
                if ($a->distance === null && $b->distance === null) {
                    return strcmp($a->name, $b->name);
                }
                if ($a->distance === null) return 1;
                if ($b->distance === null) return -1;
                return $a->distance <=> $b->distance;
            });
        } else {
            // Default sorting by name if no location provided
            $venues = $venues->sortBy('name');
        }

        // Convert to paginated collection
        $perPage = 12;
        $currentPage = request()->get('page', 1);
        $venues = new \Illuminate\Pagination\LengthAwarePaginator(
            $venues->forPage($currentPage, $perPage),
            $venues->count(),
            $perPage,
            $currentPage,
            ['path' => request()->url(), 'pageName' => 'page']
        );

        $sports = Sport::where('is_active', true)->get();
        $cities = Venue::where('is_active', true)->distinct()->pluck('city');

        return view('venues.search', compact('venues', 'sports', 'cities'));
    }

    public function getGrounds(Request $request, Venue $venue)
    {
        $grounds = $venue->activeGrounds();

        if ($request->filled('sport_id')) {
            $grounds = $grounds->whereJsonContains('available_sports', (int)$request->sport_id);
        }

        $grounds = $grounds->get();

        return response()->json($grounds);
    }

    public function checkAvailability(Request $request, Ground $ground)
    {
        $request->validate([
            'date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time'
        ]);

        $isAvailable = $ground->isAvailable(
            $request->date,
            $request->start_time,
            $request->end_time
        );

        return response()->json(['available' => $isAvailable]);
    }
}
