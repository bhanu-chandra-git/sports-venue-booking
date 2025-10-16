<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sport;
use Illuminate\Http\Request;

class SportController extends Controller
{
    public function index()
    {
        $sports = Sport::paginate(15);
        return view('admin.sports.index', compact('sports'));
    }

    public function create()
    {
        return view('admin.sports.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:sports',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:255',
            'min_players' => 'required|integer|min:1',
            'max_players' => 'nullable|integer|min:1|gte:min_players',
            'duration_minutes' => 'required|integer|min:15|max:480',
            'is_active' => 'boolean'
        ]);

        Sport::create($request->all());

        return redirect()->route('admin.sports.index')
                        ->with('success', 'Sport created successfully.');
    }

    public function show(Sport $sport)
    {
        $sport->load(['bookings' => function($query) {
            $query->with(['user', 'venue', 'ground'])
                  ->whereDate('booking_date', '>=', now())
                  ->orderBy('booking_date')
                  ->orderBy('start_time');
        }]);
        return view('admin.sports.show', compact('sport'));
    }

    public function edit(Sport $sport)
    {
        return view('admin.sports.edit', compact('sport'));
    }

    public function update(Request $request, Sport $sport)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:sports,name,' . $sport->id,
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:255',
            'min_players' => 'required|integer|min:1',
            'max_players' => 'nullable|integer|min:1|gte:min_players',
            'duration_minutes' => 'required|integer|min:15|max:480',
            'is_active' => 'boolean'
        ]);

        $sport->update($request->all());

        return redirect()->route('admin.sports.index')
                        ->with('success', 'Sport updated successfully.');
    }

    public function destroy(Sport $sport)
    {
        if ($sport->bookings()->whereIn('status', ['confirmed', 'pending'])->exists()) {
            return redirect()->back()
                           ->with('error', 'Cannot delete sport with active bookings.');
        }

        $sport->delete();

        return redirect()->route('admin.sports.index')
                        ->with('success', 'Sport deleted successfully.');
    }
}
