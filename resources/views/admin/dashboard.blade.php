@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">
                <i class="fas fa-tachometer-alt me-2"></i>
                Admin Dashboard
            </h1>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $stats['total_users'] }}</h4>
                            <p class="mb-0">Total Users</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="{{ route('admin.users.index') }}" class="text-white text-decoration-none">
                        View Details <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $stats['total_venues'] }}</h4>
                            <p class="mb-0">Total Venues</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-building fa-2x"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="{{ route('admin.venues.index') }}" class="text-white text-decoration-none">
                        View Details <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $stats['total_bookings'] }}</h4>
                            <p class="mb-0">Total Bookings</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-calendar-check fa-2x"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="{{ route('admin.bookings.index') }}" class="text-white text-decoration-none">
                        View Details <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $stats['total_sports'] }}</h4>
                            <p class="mb-0">Total Sports</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-running fa-2x"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="{{ route('admin.sports.index') }}" class="text-white text-decoration-none">
                        View Details <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $stats['total_grounds'] }}</h4>
                            <p class="mb-0">Total Grounds</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-running fa-2x"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="{{ route('admin.grounds.index') }}" class="text-white text-decoration-none">
                        View Details <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">₹{{ number_format($stats['monthly_revenue'], 2) }}</h4>
                            <p class="mb-0">Monthly Revenue</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-rupee-sign fa-2x"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <span class="text-white">This Month</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats Row -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h3 class="text-primary">{{ $stats['total_grounds'] }}</h3>
                    <p class="mb-0">Total Grounds</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h3 class="text-success">{{ $stats['total_sports'] }}</h3>
                    <p class="mb-0">Available Sports</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h3 class="text-warning">{{ $stats['pending_bookings'] }}</h3>
                    <p class="mb-0">Pending Bookings</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h3 class="text-info">{{ $stats['today_bookings'] }}</h3>
                    <p class="mb-0">Today's Bookings</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <h3>Quick Actions</h3>
            <div class="row">
                <div class="col-md-2 mb-3">
                    <a href="{{ route('admin.venues.create') }}" class="btn btn-primary w-100">
                        <i class="fas fa-plus-circle d-block mb-2" style="font-size: 2rem;"></i>
                        Add Venue
                    </a>
                </div>
                <div class="col-md-2 mb-3">
                    <a href="{{ route('admin.grounds.create') }}" class="btn btn-success w-100">
                        <i class="fas fa-plus-square d-block mb-2" style="font-size: 2rem;"></i>
                        Add Ground
                    </a>
                </div>
                <div class="col-md-2 mb-3">
                    <a href="{{ route('admin.sports.create') }}" class="btn btn-info w-100">
                        <i class="fas fa-running d-block mb-2" style="font-size: 2rem;"></i>
                        Add Sport
                    </a>
                </div>
                <div class="col-md-2 mb-3">
                    <a href="{{ route('admin.bookings.index') }}" class="btn btn-warning w-100">
                        <i class="fas fa-calendar-alt d-block mb-2" style="font-size: 2rem;"></i>
                        View Bookings
                    </a>
                </div>
                <div class="col-md-2 mb-3">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary w-100">
                        <i class="fas fa-users d-block mb-2" style="font-size: 2rem;"></i>
                        Manage Users
                    </a>
                </div>
                <div class="col-md-2 mb-3">
                    <a href="{{ route('admin.bookings.calendar') }}" class="btn btn-dark w-100">
                        <i class="fas fa-calendar d-block mb-2" style="font-size: 2rem;"></i>
                        Calendar View
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Bookings -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Recent Bookings</h5>
                    <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm btn-outline-primary">
                        View All
                    </a>
                </div>
                <div class="card-body">
                    @if($recent_bookings->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>User</th>
                                        <th>Venue</th>
                                        <th>Ground</th>
                                        <th>Sport</th>
                                        <th>Date & Time</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recent_bookings as $booking)
                                    <tr>
                                        <td>#{{ $booking->id }}</td>
                                        <td>{{ $booking->user->name }}</td>
                                        <td>{{ $booking->venue->name }}</td>
                                        <td>{{ $booking->ground->name }}</td>
                                        <td>
                                            <i class="fas {{ $booking->sport->icon ?? 'fa-running' }} me-1"></i>
                                            {{ $booking->sport->name }}
                                        </td>
                                        <td>
                                            {{ $booking->booking_date->format('M d, Y') }}<br>
                                            <small class="text-muted">{{ $booking->start_time }} - {{ $booking->end_time }}</small>
                                        </td>
                                        <td>₹{{ number_format($booking->total_amount, 2) }}</td>
                                        <td>
                                            <span class="badge bg-{{ $booking->status === 'confirmed' ? 'success' : ($booking->status === 'pending' ? 'warning' : ($booking->status === 'cancelled' ? 'danger' : 'secondary')) }}">
                                                {{ ucfirst($booking->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.bookings.show', $booking) }}" class="btn btn-sm btn-outline-primary">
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
                            <i class="fas fa-calendar-times text-muted mb-3" style="font-size: 3rem;"></i>
                            <h5>No recent bookings</h5>
                            <p class="text-muted">Bookings will appear here as they are created.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
