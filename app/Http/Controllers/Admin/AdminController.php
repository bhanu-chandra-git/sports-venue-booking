<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Venue;
use App\Models\Ground;
use App\Models\Sport;
use App\Models\Booking;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_users' => User::where('role', 'user')->count(),
            'total_venues' => Venue::count(),
            'total_grounds' => Ground::count(),
            'total_sports' => Sport::count(),
            'total_bookings' => Booking::count(),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
            'today_bookings' => Booking::whereDate('booking_date', today())->count(),
            'monthly_revenue' => Booking::whereMonth('created_at', now()->month)
                                      ->whereYear('created_at', now()->year)
                                      ->where('status', 'confirmed')
                                      ->sum('total_amount')
        ];

        $recent_bookings = Booking::with(['user', 'venue', 'ground', 'sport'])
                                 ->latest()
                                 ->take(10)
                                 ->get();

        return view('admin.dashboard', compact('stats', 'recent_bookings'));
    }
}
