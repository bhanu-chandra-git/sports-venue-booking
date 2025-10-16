@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>
                    <i class="fas fa-map me-2"></i>
                    Ground Details: {{ $ground->name }}
                </h1>
                <div>
                    <a href="{{ route('admin.grounds.edit', $ground) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-2"></i>Edit Ground
                    </a>
                    <a href="{{ route('admin.grounds.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Back to Grounds
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Ground Information -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Ground Information</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>Name:</strong><br>
                        <span class="text-muted">{{ $ground->name }}</span>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Venue:</strong><br>
                        <span class="text-muted">{{ $ground->venue->name }}</span>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Hourly Rate:</strong><br>
                        <span class="text-muted">₹{{ number_format($ground->hourly_rate, 2) }}</span>
                    </div>
                    
                    @if($ground->capacity)
                    <div class="mb-3">
                        <strong>Capacity:</strong><br>
                        <span class="text-muted">{{ $ground->capacity }} players</span>
                    </div>
                    @endif
                    
                    <div class="mb-3">
                        <strong>Status:</strong><br>
                        <span class="badge bg-{{ $ground->is_active ? 'success' : 'danger' }}">
                            {{ $ground->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Created:</strong><br>
                        <span class="text-muted">{{ $ground->created_at->format('M d, Y') }}</span>
                    </div>
                </div>
            </div>

            @if($ground->features && count($ground->features) > 0)
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">Features</h5>
                </div>
                <div class="card-body">
                    @foreach($ground->features as $feature)
                        <span class="badge bg-info me-1 mb-1">{{ $feature }}</span>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <!-- Available Sports -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Available Sports ({{ $ground->sports->count() }})</h5>
                </div>
                <div class="card-body">
                    @if($ground->sports->count() > 0)
                        <div class="row">
                            @foreach($ground->sports as $sport)
                            <div class="col-md-4 mb-3">
                                <div class="card">
                                    <div class="card-body text-center">
                                        <i class="fas {{ $sport->icon ?? 'fa-running' }} text-primary mb-2" style="font-size: 2rem;"></i>
                                        <h6 class="card-title">{{ $sport->name }}</h6>
                                        @if($sport->description)
                                            <p class="card-text small text-muted">{{ Str::limit($sport->description, 60) }}</p>
                                        @endif
                                        <div class="row text-center">
                                            <div class="col-6">
                                                <small class="text-muted d-block">Min Players</small>
                                                <strong>{{ $sport->min_players }}</strong>
                                            </div>
                                            <div class="col-6">
                                                <small class="text-muted d-block">Duration</small>
                                                <strong>{{ $sport->duration_minutes }}m</strong>
                                            </div>
                                        </div>
                                        <div class="row text-center">
                                            <div class="col-6">
                                                <small class="text-muted d-block">max players</small>
                                                <strong>{{ $sport->max_players }}</strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-running text-muted mb-3" style="font-size: 2rem;"></i>
                            <p class="text-muted">No sports assigned to this ground.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Recent Bookings -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">Recent Bookings ({{ $ground->bookings->count() }})</h5>
                </div>
                <div class="card-body">
                    @if($ground->bookings->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>User</th>
                                        <th>Date & Time</th>
                                        <th>Sport</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($ground->bookings->take(10) as $booking)
                                    <tr>
                                        <td>#{{ $booking->id }}</td>
                                        <td>{{ $booking->user->name }}</td>
                                        <td>
                                            {{ $booking->booking_date->format('M d, Y') }}<br>
                                            <small class="text-muted">{{ $booking->start_time }} - {{ $booking->end_time }}</small>
                                        </td>
                                        <td>
                                            <i class="fas {{ $booking->sport->icon ?? 'fa-running' }} me-1"></i>
                                            {{ $booking->sport->name }}
                                        </td>
                                        <td>₹{{ number_format($booking->total_amount, 2) }}</td>
                                        <td>
                                            <span class="badge bg-{{ $booking->status === 'confirmed' ? 'success' : ($booking->status === 'pending' ? 'warning' : ($booking->status === 'cancelled' ? 'danger' : 'secondary')) }}">
                                                {{ ucfirst($booking->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.bookings.show', $booking) }}" 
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
                            <i class="fas fa-calendar-times text-muted mb-3" style="font-size: 2rem;"></i>
                            <p class="text-muted">No bookings found for this ground.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Booking Statistics -->
            @if($ground->bookings->count() > 0)
            <div class="row mt-4">
                <div class="col-md-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h4 class="text-primary">{{ $ground->bookings->where('status', 'confirmed')->count() }}</h4>
                            <p class="mb-0">Confirmed</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h4 class="text-warning">{{ $ground->bookings->where('status', 'pending')->count() }}</h4>
                            <p class="mb-0">Pending</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h4 class="text-danger">{{ $ground->bookings->where('status', 'cancelled')->count() }}</h4>
                            <p class="mb-0">Cancelled</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h4 class="text-success">₹{{ number_format($ground->bookings->where('status', 'confirmed')->sum('total_amount'), 2) }}</h4>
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
