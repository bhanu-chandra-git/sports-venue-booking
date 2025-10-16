@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>
                    <i class="fas fa-building me-2"></i>
                    Venue Details: {{ $venue->name }}
                </h1>
                <div>
                    <a href="{{ route('admin.venues.edit', $venue) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-2"></i>Edit Venue
                    </a>
                    <a href="{{ route('admin.venues.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Back to Venues
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Venue Information -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Venue Information</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>Name:</strong><br>
                        <span class="text-muted">{{ $venue->name }}</span>
                    </div>
                    
                    @if($venue->description)
                    <div class="mb-3">
                        <strong>Description:</strong><br>
                        <span class="text-muted">{{ $venue->description }}</span>
                    </div>
                    @endif
                    
                    <div class="mb-3">
                        <strong>Address:</strong><br>
                        <span class="text-muted">{{ $venue->address }}<br>{{ $venue->city }}, {{ $venue->state }} {{ $venue->postal_code }}</span>
                    </div>
                    
                    @if($venue->phone)
                    <div class="mb-3">
                        <strong>Phone:</strong><br>
                        <span class="text-muted">{{ $venue->phone }}</span>
                    </div>
                    @endif
                    
                    @if($venue->email)
                    <div class="mb-3">
                        <strong>Email:</strong><br>
                        <span class="text-muted">{{ $venue->email }}</span>
                    </div>
                    @endif
                    
                    <div class="mb-3">
                        <strong>Operating Hours:</strong><br>
                        <span class="text-muted">{{ $venue->opening_time }} - {{ $venue->closing_time }}</span>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Status:</strong><br>
                        <span class="badge bg-{{ $venue->is_active ? 'success' : 'danger' }}">
                            {{ $venue->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                </div>
            </div>

            @if($venue->amenities && count($venue->amenities) > 0)
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">Amenities</h5>
                </div>
                <div class="card-body">
                    @foreach($venue->amenities as $amenity)
                        <span class="badge bg-info me-1 mb-1">{{ $amenity }}</span>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <!-- Grounds -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Grounds ({{ $venue->grounds->count() }})</h5>
                    <a href="{{ route('admin.grounds.create', ['venue_id' => $venue->id]) }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-plus me-1"></i>Add Ground
                    </a>
                </div>
                <div class="card-body">
                    @if($venue->grounds->count() > 0)
                        <div class="row">
                            @foreach($venue->grounds as $ground)
                            <div class="col-md-6 mb-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <h6 class="card-title mb-0">{{ $ground->name }}</h6>
                                            <span class="badge bg-{{ $ground->is_active ? 'success' : 'danger' }}">
                                                {{ $ground->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </div>
                                        
                                        @if($ground->description)
                                            <p class="card-text small text-muted">{{ Str::limit($ground->description, 80) }}</p>
                                        @endif
                                        
                                        <p class="card-text mb-2">
                                            <strong>Rate:</strong> ₹{{ number_format($ground->hourly_rate, 2) }}/hour
                                            @if($ground->capacity)
                                                <br><strong>Capacity:</strong> {{ $ground->capacity }} players
                                            @endif
                                        </p>
                                        
                                        <div class="mb-2">
                                            <strong>Sports:</strong><br>
                                            @foreach($ground->sports as $sport)
                                                <span class="badge bg-secondary me-1">
                                                    <i class="fas {{ $sport->icon ?? 'fa-running' }} me-1"></i>
                                                    {{ $sport->name }}
                                                </span>
                                            @endforeach
                                        </div>
                                        
                                        <div class="d-grid">
                                            <a href="{{ route('admin.grounds.show', $ground) }}" class="btn btn-sm btn-outline-primary">
                                                View Details
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-map text-muted mb-3" style="font-size: 2rem;"></i>
                            <p class="text-muted">No grounds added to this venue yet.</p>
                            <a href="{{ route('admin.grounds.create', ['venue_id' => $venue->id]) }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Add First Ground
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Recent Bookings -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">Recent Bookings</h5>
                </div>
                <div class="card-body">
                    @php
                        $recentBookings = $venue->bookings()->with(['user', 'ground', 'sport'])->latest()->take(10)->get();
                    @endphp
                    
                    @if($recentBookings->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>User</th>
                                        <th>Ground</th>
                                        <th>Sport</th>
                                        <th>Date & Time</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentBookings as $booking)
                                    <tr>
                                        <td>#{{ $booking->id }}</td>
                                        <td>{{ $booking->user->name }}</td>
                                        <td>{{ $booking->ground->name }}</td>
                                        <td>
                                            <i class="fas {{ $booking->sport->icon ?? 'fa-running' }} me-1"></i>
                                            {{ $booking->sport->name }}
                                        </td>
                                        <td>
                                            {{ $booking->booking_date->format('M d') }}<br>
                                            <small class="text-muted">{{ $booking->start_time }}</small>
                                        </td>
                                        <td>₹{{ number_format($booking->total_amount, 2) }}</td>
                                        <td>
                                            <span class="badge bg-{{ $booking->status === 'confirmed' ? 'success' : ($booking->status === 'pending' ? 'warning' : 'danger') }}">
                                                {{ ucfirst($booking->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-calendar-times text-muted mb-3" style="font-size: 2rem;"></i>
                            <p class="text-muted">No bookings found for this venue.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Statistics -->
            @if($recentBookings->count() > 0)
            <div class="row mt-4">
                <div class="col-md-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h4 class="text-primary">{{ $venue->bookings()->where('status', 'confirmed')->count() }}</h4>
                            <p class="mb-0">Confirmed</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h4 class="text-warning">{{ $venue->bookings()->where('status', 'pending')->count() }}</h4>
                            <p class="mb-0">Pending</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h4 class="text-danger">{{ $venue->bookings()->where('status', 'cancelled')->count() }}</h4>
                            <p class="mb-0">Cancelled</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h4 class="text-success">₹{{ number_format($venue->bookings()->where('status', 'confirmed')->sum('total_amount'), 2) }}</h4>
                            <p class="mb-0">Revenue</p>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
