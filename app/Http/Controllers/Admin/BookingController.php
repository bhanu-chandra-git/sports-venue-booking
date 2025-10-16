<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with(['user', 'venue', 'ground', 'sport']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('booking_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('booking_date', '<=', $request->date_to);
        }

        if ($request->filled('venue_id')) {
            $query->where('venue_id', $request->venue_id);
        }

        $bookings = $query->orderBy('booking_date', 'desc')
                         ->orderBy('start_time', 'desc')
                         ->paginate(15);

        $venues = \App\Models\Venue::where('is_active', true)->get();

        return view('admin.bookings.index', compact('bookings', 'venues'));
    }

    public function show(Booking $booking)
    {
        $booking->load(['user', 'venue', 'ground', 'sport']);
        return view('admin.bookings.show', compact('booking'));
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled,completed',
            'notes' => 'nullable|string'
        ]);

        $booking->update([
            'status' => $request->status,
            'notes' => $request->notes
        ]);

        // If confirming payment
        if ($request->status === 'confirmed' && !$booking->payment_at) {
            $booking->update([
                'payment_at' => now(),
                'payment_method' => 'admin_confirmed'
            ]);
        }

        return redirect()->back()
                        ->with('success', 'Booking status updated successfully.');
    }

    public function destroy(Booking $booking)
    {
        if (in_array($booking->status, ['confirmed', 'completed'])) {
            return redirect()->back()
                           ->with('error', 'Cannot delete confirmed or completed bookings.');
        }

        $booking->delete();

        return redirect()->route('admin.bookings.index')
                        ->with('success', 'Booking deleted successfully.');
    }

    public function calendar()
    {
        $bookings = Booking::with(['user', 'venue', 'ground', 'sport'])
                          ->where('status', '!=', 'cancelled')
                          ->whereDate('booking_date', '>=', now()->subDays(30))
                          ->whereDate('booking_date', '<=', now()->addDays(90))
                          ->get();

        return view('admin.bookings.calendar', compact('bookings'));
    }
}
