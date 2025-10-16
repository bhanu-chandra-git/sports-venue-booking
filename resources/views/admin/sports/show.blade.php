@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>
                    <i class="fas {{ $sport->icon ?? 'fa-running' }} me-2"></i>
                    Sport Details: {{ $sport->name }}
                </h1>
                <div>
                    <a href="{{ route('admin.sports.edit', $sport) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-2"></i>Edit Sport
                    </a>
                    <a href="{{ route('admin.sports.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Back to Sports
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Sport Information -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Sport Information</h5>
                </div>
                <div class="card-body text-center">
                    <i class="fas {{ $sport->icon ?? 'fa-running' }} text-primary mb-3" style="font-size: 4rem;"></i>
                    
                    <h4>{{ $sport->name }}</h4>
                    
                    @if($sport->description)
                        <p class="text-muted">{{ $sport->description }}</p>
                    @endif
                    
                    <div class="row text-center mt-4">
                        <div class="col-4">
                            <h5 class="text-primary">{{ $sport->min_players }}</h5>
                            <small class="text-muted">Min Players</small>
                        </div>
                        <div class="col-4">
                            <h5 class="text-success">{{ $sport->max_players ?? '∞' }}</h5>
                            <small class="text-muted">Max Players</small>
                        </div>
                        <div class="col-4">
                            <h5 class="text-info">{{ $sport->duration_minutes }}m</h5>
                            <small class="text-muted">Duration</small>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <span class="badge bg-{{ $sport->is_active ? 'success' : 'danger' }} fs-6">
                            {{ $sport->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">Statistics</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>Available Grounds:</strong><br>
                        <span class="text-muted">{{ $sport->grounds_count }}</span>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Total Bookings:</strong><br>
                        <span class="text-muted">{{ $sport->bookings->count() }}</span>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Active Bookings:</strong><br>
                        <span class="text-muted">{{ $sport->bookings->whereIn('status', ['confirmed', 'pending'])->count() }}</span>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Total Revenue:</strong><br>
                        <span class="text-muted">₹{{ number_format($sport->bookings->where('status', 'confirmed')->sum('total_amount'), 2) }}</span>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Created:</strong><br>
                        <span class="text-muted">{{ $sport->created_at->format('M d, Y') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Available Grounds -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Available Grounds ({{ $sport->grounds_count }})</h5>
                </div>
                <div class="card-body">
                    @if($sport->grounds_count > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Ground</th>
                                        <th>Venue</th>
                                        <th>Location</th>
                                        <th>Rate</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($sport->grounds as $ground)
                                    <tr>
                                        <td>
                                            <strong>{{ $ground->name }}</strong>
                                            @if($ground->description)
                                                <br><small class="text-muted">{{ Str::limit($ground->description, 50) }}</small>
                                            @endif
                                        </td>
                                        <td>{{ $ground->venue->name }}</td>
                                        <td>{{ $ground->venue->city }}, {{ $ground->venue->state }}</td>
                                        <td>₹{{ number_format($ground->hourly_rate, 2) }}/hr</td>
                                        <td>
                                            <span class="badge bg-{{ $ground->is_active ? 'success' : 'danger' }}">
                                                {{ $ground->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.grounds.show', $ground) }}" 
                                               class="btn btn-sm btn-outline-primary">
                                                View
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-map text-muted mb-3" style="font-size: 2rem;"></i>
                            <p class="text-muted">No grounds available for this sport yet.</p>
                            <a href="{{ route('admin.grounds.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Add Ground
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
                    @if($sport->bookings->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>User</th>
                                        <th>Venue</th>
                                        <th>Ground</th>
                                        <th>Date & Time</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($sport->bookings->take(10) as $booking)
                                    <tr>
                                        <td>#{{ $booking->id }}</td>
                                        <td>{{ $booking->user->name }}</td>
                                        <td>{{ $booking->venue->name }}</td>
                                        <td>{{ $booking->ground->name }}</td>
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
                            <p class="text-muted">No bookings found for this sport.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Booking Statistics -->
            @if($sport->bookings->count() > 0)
            <div class="row mt-4">
                <div class="col-md-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h4 class="text-primary">{{ $sport->bookings->where('status', 'confirmed')->count() }}</h4>
                            <p class="mb-0">Confirmed</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h4 class="text-warning">{{ $sport->bookings->where('status', 'pending')->count() }}</h4>
                            <p class="mb-0">Pending</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h4 class="text-danger">{{ $sport->bookings->where('status', 'cancelled')->count() }}</h4>
                            <p class="mb-0">Cancelled</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h4 class="text-success">₹{{ number_format($sport->bookings->where('status', 'confirmed')->sum('total_amount'), 2) }}</h4>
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
