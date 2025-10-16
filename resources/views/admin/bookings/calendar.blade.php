@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>
                    <i class="fas fa-calendar me-2"></i>
                    Booking Calendar
                </h1>
                <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-list me-2"></i>List View
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Upcoming Bookings</h5>
                </div>
                <div class="card-body">
                    @if($bookings->count() > 0)
                        @php
                            $groupedBookings = $bookings->groupBy(function($booking) {
                                return $booking->booking_date->format('Y-m-d');
                            });
                        @endphp

                        @foreach($groupedBookings as $date => $dayBookings)
                        <div class="mb-4">
                            <h6 class="text-primary border-bottom pb-2">
                                {{ \Carbon\Carbon::parse($date)->format('l, F j, Y') }}
                                <span class="badge bg-primary ms-2">{{ $dayBookings->count() }} bookings</span>
                            </h6>
                            
                            <div class="row">
                                @foreach($dayBookings->sortBy('start_time') as $booking)
                                <div class="col-lg-4 col-md-6 mb-3">
                                    <div class="card border-start border-{{ $booking->status === 'confirmed' ? 'success' : ($booking->status === 'pending' ? 'warning' : 'danger') }} border-3">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <h6 class="card-title mb-0">{{ $booking->start_time }} - {{ $booking->end_time }}</h6>
                                                <span class="badge bg-{{ $booking->status === 'confirmed' ? 'success' : ($booking->status === 'pending' ? 'warning' : 'danger') }}">
                                                    {{ ucfirst($booking->status) }}
                                                </span>
                                            </div>
                                            
                                            <p class="card-text mb-1">
                                                <strong>{{ $booking->user->name }}</strong><br>
                                                <small class="text-muted">{{ $booking->user->email }}</small>
                                            </p>
                                            
                                            <p class="card-text mb-1">
                                                <i class="fas fa-building me-1"></i>{{ $booking->venue->name }}<br>
                                                <i class="fas fa-map-marker-alt me-1"></i>{{ $booking->ground->name }}
                                            </p>
                                            
                                            <p class="card-text mb-2">
                                                <i class="fas {{ $booking->sport->icon ?? 'fa-running' }} me-1"></i>
                                                {{ $booking->sport->name }}
                                                <span class="float-end">
                                                    <strong>₹{{ number_format($booking->total_amount, 2) }}</strong>
                                                </span>
                                            </p>
                                            
                                            <div class="d-grid">
                                                <a href="{{ route('admin.bookings.show', $booking) }}" class="btn btn-sm btn-outline-primary">
                                                    View Details
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-calendar-times text-muted mb-3" style="font-size: 4rem;"></i>
                            <h4>No upcoming bookings</h4>
                            <p class="text-muted">The calendar will show bookings as they are made.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
