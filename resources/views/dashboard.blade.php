@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">
                <i class="fas fa-tachometer-alt me-2"></i>
                Welcome back, {{ auth()->user()->name }}!
            </h1>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-plus-circle text-primary mb-3" style="font-size: 2rem;"></i>
                    <h5 class="card-title">Book a Venue</h5>
                    <p class="card-text">Find and book your next sports session</p>
                    <a href="{{ route('bookings.create') }}" class="btn btn-primary">Book Now</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-search text-success mb-3" style="font-size: 2rem;"></i>
                    <h5 class="card-title">Find Venues</h5>
                    <p class="card-text">Explore sports facilities near you</p>
                    <a href="{{ route('venues.search') }}" class="btn btn-success">Search</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-calendar-alt text-info mb-3" style="font-size: 2rem;"></i>
                    <h5 class="card-title">My Bookings</h5>
                    <p class="card-text">View and manage your bookings</p>
                    <a href="{{ route('bookings.index') }}" class="btn btn-info">View All</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Upcoming Bookings -->
    @if($upcomingBookings->count() > 0)
    <div class="row mb-4">
        <div class="col-12">
            <h3>Upcoming Bookings</h3>
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Date & Time</th>
                                    <th>Venue</th>
                                    <th>Ground</th>
                                    <th>Sport</th>
                                    <th>Status</th>
                                    <th>Amount</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($upcomingBookings as $booking)
                                <tr>
                                    <td>
                                        <strong>{{ $booking->booking_date->format('M d, Y') }}</strong><br>
                                        <small class="text-muted">{{ $booking->start_time }} - {{ $booking->end_time }}</small>
                                    </td>
                                    <td>{{ $booking->venue->name }}</td>
                                    <td>{{ $booking->ground->name }}</td>
                                    <td>
                                        <i class="fas {{ $booking->sport->icon ?? 'fa-running' }} me-1"></i>
                                        {{ $booking->sport->name }}
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $booking->status === 'confirmed' ? 'success' : ($booking->status === 'pending' ? 'warning' : 'secondary') }}">
                                            {{ ucfirst($booking->status) }}
                                        </span>
                                    </td>
                                    <td>₹{{ number_format($booking->total_amount, 2) }}</td>
                                    <td>
                                        <a href="{{ route('bookings.show', $booking) }}" class="btn btn-sm btn-outline-primary">
                                            View
                                        </a>
                                        @if($booking->status === 'pending')
                                            <a href="{{ route('bookings.payment', $booking) }}" class="btn btn-sm btn-success">
                                                Pay
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Recent Bookings -->
    @if($recentBookings->count() > 0)
    <div class="row">
        <div class="col-12">
            <h3>Recent Bookings</h3>
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Date & Time</th>
                                    <th>Venue</th>
                                    <th>Ground</th>
                                    <th>Sport</th>
                                    <th>Status</th>
                                    <th>Amount</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentBookings as $booking)
                                <tr>
                                    <td>
                                        <strong>{{ $booking->booking_date->format('M d, Y') }}</strong><br>
                                        <small class="text-muted">{{ $booking->start_time }} - {{ $booking->end_time }}</small>
                                    </td>
                                    <td>{{ $booking->venue->name }}</td>
                                    <td>{{ $booking->ground->name }}</td>
                                    <td>
                                        <i class="fas {{ $booking->sport->icon ?? 'fa-running' }} me-1"></i>
                                        {{ $booking->sport->name }}
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $booking->status === 'confirmed' ? 'success' : ($booking->status === 'pending' ? 'warning' : ($booking->status === 'cancelled' ? 'danger' : 'secondary')) }}">
                                            {{ ucfirst($booking->status) }}
                                        </span>
                                    </td>
                                    <td>₹{{ number_format($booking->total_amount, 2) }}</td>
                                    <td>
                                        <a href="{{ route('bookings.show', $booking) }}" class="btn btn-sm btn-outline-primary">
                                            View
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="text-center mt-3">
                        <a href="{{ route('bookings.index') }}" class="btn btn-primary">View All Bookings</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    @if($upcomingBookings->count() === 0 && $recentBookings->count() === 0)
    <div class="row">
        <div class="col-12">
            <div class="card text-center">
                <div class="card-body py-5">
                    <i class="fas fa-calendar-times text-muted mb-3" style="font-size: 4rem;"></i>
                    <h4>No bookings yet</h4>
                    <p class="text-muted">Start by booking your first sports venue!</p>
                    <a href="{{ route('bookings.create') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-plus me-2"></i>Make Your First Booking
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
