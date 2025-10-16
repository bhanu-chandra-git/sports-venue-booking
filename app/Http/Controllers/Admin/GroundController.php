<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ground;
use App\Models\Venue;
use App\Models\Sport;
use Illuminate\Http\Request;

class GroundController extends Controller
{
    public function index()
    {
        $grounds = Ground::with('venue')->paginate(15);
        return view('admin.grounds.index', compact('grounds'));
    }

    public function create()
    {
        $venues = Venue::where('is_active', true)->get();
        $sports = Sport::where('is_active', true)->get();
        return view('admin.grounds.create', compact('venues', 'sports'));
    }

    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'venue_id' => 'required|exists:venues,id',
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'surface_type' => 'required|string|max:100',
                'length' => 'nullable|numeric|min:0',
                'width' => 'nullable|numeric|min:0',
                'hourly_rate' => 'required|numeric|min:0',
                'available_sports' => 'required|array|min:1',
                'available_sports.*' => 'exists:sports,id',
                'facilities' => 'nullable|array',
                'is_active' => 'boolean'
            ]);

            // Ensure is_active is set properly
            $validatedData['is_active'] = $request->has('is_active') ? true : false;

            $ground = Ground::create($validatedData);

            return redirect()->route('admin.grounds.index')
                            ->with('success', 'Ground created successfully.');
        } catch (\Exception $e) {
            \Log::error('Ground creation failed: ' . $e->getMessage());
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'Failed to create ground. Please try again.');
        }
    }

    public function show(Ground $ground)
    {
        $ground->load(['venue', 'bookings' => function($query) {
            $query->with(['user', 'sport'])
                  ->whereDate('booking_date', '>=', now())
                  ->orderBy('booking_date')
                  ->orderBy('start_time');
        }]);
        return view('admin.grounds.show', compact('ground'));
    }

    public function edit(Ground $ground)
    {
        $venues = Venue::where('is_active', true)->get();
        $sports = Sport::where('is_active', true)->get();
        return view('admin.grounds.edit', compact('ground', 'venues', 'sports'));
    }

    public function update(Request $request, Ground $ground)
    {
        $request->validate([
            'venue_id' => 'required|exists:venues,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'surface_type' => 'required|string|max:100',
            'length' => 'nullable|numeric|min:0',
            'width' => 'nullable|numeric|min:0',
            'hourly_rate' => 'required|numeric|min:0',
            'available_sports' => 'required|array|min:1',
            'available_sports.*' => 'exists:sports,id',
            'facilities' => 'nullable|array',
            'is_active' => 'boolean'
        ]);

        $ground->update($request->all());

        return redirect()->route('admin.grounds.index')
                        ->with('success', 'Ground updated successfully.');
    }

    public function destroy(Ground $ground)
    {
        if ($ground->bookings()->whereIn('status', ['confirmed', 'pending'])->exists()) {
            return redirect()->back()
                           ->with('error', 'Cannot delete ground with active bookings.');
        }

        $ground->delete();

        return redirect()->route('admin.grounds.index')
                        ->with('success', 'Ground deleted successfully.');
    }
}
