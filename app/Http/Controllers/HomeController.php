<?php

namespace App\Http\Controllers;

use App\Models\Venue;
use App\Models\Sport;
use App\Models\Booking;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $sports = Sport::where('is_active', true)->get();
        
        $venues = Venue::where('is_active', true)
                      ->with(['activeGrounds'])
                      ->when($request->filled('sport_id'), function($query) use ($request) {
                          $query->whereHas('activeGrounds', function($q) use ($request) {
                              $q->whereJsonContains('available_sports', (int)$request->sport_id);
                          });
                      })
                      ->when($request->filled('city'), function($query) use ($request) {
                          $query->where('city', 'like', '%' . $request->city . '%');
                      })
                      ->get();

        // If user provided location, calculate distances
        if ($request->filled('latitude') && $request->filled('longitude')) {
            $userLat = $request->latitude;
            $userLng = $request->longitude;
            
            $venues = $venues->map(function($venue) use ($userLat, $userLng) {
                $venue->distance = $venue->getDistanceFrom($userLat, $userLng);
                return $venue;
            })->sortBy('distance');
        }

        return view('home', compact('venues', 'sports'));
    }

    public function dashboard()
    {
        $user = auth()->user();
        
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $upcomingBookings = $user->upcomingBookings()->with(['venue', 'ground', 'sport'])->get();
        $recentBookings = $user->bookings()
                              ->with(['venue', 'ground', 'sport'])
                              ->latest()
                              ->take(5)
                              ->get();

        return view('dashboard', compact('upcomingBookings', 'recentBookings'));
    }
}
