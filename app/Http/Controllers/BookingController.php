<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Venue;
use App\Models\Ground;
use App\Models\Sport;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function create(Request $request)
    {
        $venue = null;
        $ground = null;
        $sport = null;

        if ($request->filled('venue_id')) {
            $venue = Venue::findOrFail($request->venue_id);
        }

        if ($request->filled('ground_id')) {
            $ground = Ground::findOrFail($request->ground_id);
            $venue = $ground->venue;
        }

        if ($request->filled('sport_id')) {
            $sport = Sport::findOrFail($request->sport_id);
        }

        $venues = Venue::where('is_active', true)->get();
        $sports = Sport::where('is_active', true)->get();

        return view('bookings.create', compact('venue', 'ground', 'sport', 'venues', 'sports'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'venue_id' => 'required|exists:venues,id',
            'ground_id' => 'required|exists:grounds,id',
            'sport_id' => 'required|exists:sports,id',
            'booking_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'notes' => 'nullable|string|max:500',
            'player_details' => 'nullable|array',
            'player_details.*.name' => 'required_with:player_details|string|max:100',
            'player_details.*.phone' => 'nullable|string|max:20'
        ]);

        $ground = Ground::findOrFail($request->ground_id);
        $sport = Sport::findOrFail($request->sport_id);

        // Verify ground supports the sport
        if (!$ground->supportsSport($request->sport_id)) {
            return back()->withErrors(['sport_id' => 'Selected sport is not available for this ground.']);
        }

        // Check availability
        if (!$ground->isAvailable($request->booking_date, $request->start_time, $request->end_time)) {
            return back()->withErrors(['time' => 'Selected time slot is not available.']);
        }

        // Calculate duration and total amount
        $startTime = Carbon::createFromFormat('H:i', $request->start_time);
        $endTime = Carbon::createFromFormat('H:i', $request->end_time);
        $durationHours = $endTime->diffInHours($startTime);
        $totalAmount = $ground->hourly_rate * $durationHours;

        $booking = Booking::create([
            'user_id' => auth()->id(),
            'venue_id' => $request->venue_id,
            'ground_id' => $request->ground_id,
            'sport_id' => $request->sport_id,
            'booking_date' => $request->booking_date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'total_amount' => $totalAmount,
            'notes' => $request->notes,
            'player_details' => $request->player_details,
            'status' => 'pending'
        ]);

        return redirect()->route('bookings.show', $booking)
                        ->with('success', 'Booking created successfully! Please proceed with payment.');
    }

    public function show(Booking $booking)
    {
        $this->authorize('view', $booking);
        
        $booking->load(['venue', 'ground', 'sport']);
        return view('bookings.show', compact('booking'));
    }

    public function index()
    {
        $bookings = auth()->user()->bookings()
                         ->with(['venue', 'ground', 'sport'])
                         ->orderBy('booking_date', 'desc')
                         ->orderBy('start_time', 'desc')
                         ->paginate(10);

        return view('bookings.index', compact('bookings'));
    }

    public function cancel(Booking $booking)
    {
        $this->authorize('update', $booking);

        if (!$booking->canBeCancelled()) {
            return back()->withErrors(['error' => 'This booking cannot be cancelled.']);
        }

        $booking->update(['status' => 'cancelled']);

        return redirect()->route('bookings.index')
                        ->with('success', 'Booking cancelled successfully.');
    }

    public function payment(Booking $booking)
    {
        $this->authorize('view', $booking);

        if ($booking->status !== 'pending') {
            return redirect()->route('bookings.show', $booking)
                           ->with('error', 'Payment is not required for this booking.');
        }

        return view('bookings.payment', compact('booking'));
    }

    public function processPayment(Request $request, Booking $booking)
    {
        $this->authorize('update', $booking);

        $request->validate([
            'payment_method' => 'required|in:cash,card,upi,bank_transfer'
        ]);

        // In a real application, you would integrate with a payment gateway here
        // For now, we'll just mark it as confirmed
        $booking->update([
            'status' => 'confirmed',
            'payment_at' => now(),
            'payment_method' => $request->payment_method,
            'payment_reference' => 'PAY_' . strtoupper(uniqid())
        ]);

        return redirect()->route('bookings.show', $booking)
                        ->with('success', 'Payment processed successfully! Your booking is confirmed.');
    }

    /**
     * Get grounds for a specific venue
     */
    public function getVenueGrounds(Venue $venue)
    {
        $grounds = $venue->grounds()
                         ->where('is_active', true)
                         ->select('id', 'name', 'hourly_rate', 'surface_type')
                         ->get();

        return response()->json($grounds);
    }

    /**
     * Get sports available for a specific ground
     */
    public function getGroundSports(Ground $ground)
    {
        if (!$ground->available_sports) {
            return response()->json([]);
        }

        $sports = Sport::whereIn('id', $ground->available_sports)
                      ->where('is_active', true)
                      ->select('id', 'name', 'icon', 'min_players', 'max_players', 'duration_minutes')
                      ->get();

        return response()->json($sports);
    }

    /**
     * Check availability for a ground at specific date and time
     */
    public function checkAvailability(Request $request, Ground $ground)
    {
        $request->validate([
            'date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time'
        ]);

        $isAvailable = $ground->isAvailable(
            $request->date,
            $request->start_time,
            $request->end_time
        );

        return response()->json([
            'available' => $isAvailable,
            'ground_id' => $ground->id,
            'ground_name' => $ground->name,
            'date' => $request->date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time
        ]);
    }
}
