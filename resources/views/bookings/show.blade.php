@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">
                <i class="fas fa-calendar-check me-2"></i>
                Booking Details
            </h1>
        </div>
    </div>

    <div class="row">
        <!-- Booking Information -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Booking #{{ $booking->id }}</h5>
                    <span class="badge bg-{{ $booking->status === 'confirmed' ? 'success' : ($booking->status === 'pending' ? 'warning' : ($booking->status === 'cancelled' ? 'danger' : 'secondary')) }} fs-6">
                        {{ ucfirst($booking->status) }}
                    </span>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-muted">Venue Information</h6>
                            <p class="mb-1"><strong>{{ $booking->venue->name }}</strong></p>
                            <p class="text-muted mb-3">
                                <i class="fas fa-map-marker-alt me-1"></i>
                                {{ $booking->venue->address }}, {{ $booking->venue->city }}
                            </p>
                            
                            <h6 class="text-muted">Ground & Sport</h6>
                            <p class="mb-1"><strong>{{ $booking->ground->name }}</strong></p>
                            <p class="mb-3">
                                <i class="fas {{ $booking->sport->icon ?? 'fa-running' }} me-1"></i>
                                {{ $booking->sport->name }}
                            </p>
                        </div>
                        
                        <div class="col-md-6">
                            <h6 class="text-muted">Booking Details</h6>
                            <p class="mb-1"><strong>Date:</strong> {{ $booking->booking_date->format('l, M d, Y') }}</p>
                            <p class="mb-1"><strong>Time:</strong> {{ $booking->start_time }} - {{ $booking->end_time }}</p>
                            <p class="mb-1"><strong>Duration:</strong> {{ $booking->getDurationHours() }} hour(s)</p>
                            <p class="mb-3"><strong>Amount:</strong> ₹{{ number_format($booking->total_amount, 2) }}</p>
                            
                            <h6 class="text-muted">Booking Status</h6>
                            <p class="mb-1"><strong>Created:</strong> {{ $booking->created_at->format('M d, Y H:i') }}</p>
                            @if($booking->payment_at)
                                <p class="mb-1"><strong>Paid:</strong> {{ $booking->payment_at->format('M d, Y H:i') }}</p>
                                <p class="mb-1"><strong>Payment Method:</strong> {{ ucfirst(str_replace('_', ' ', $booking->payment_method)) }}</p>
                                @if($booking->payment_reference)
                                    <p class="mb-1"><strong>Reference:</strong> {{ $booking->payment_reference }}</p>
                                @endif
                            @endif
                        </div>
                    </div>

                    @if($booking->notes)
                    <div class="mt-4">
                        <h6 class="text-muted">Additional Notes</h6>
                        <p class="mb-0">{{ $booking->notes }}</p>
                    </div>
                    @endif

                    @if($booking->player_details && count($booking->player_details) > 0)
                    <div class="mt-4">
                        <h6 class="text-muted">Player Details</h6>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Phone</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($booking->player_details as $player)
                                    <tr>
                                        <td>{{ $player['name'] ?? 'N/A' }}</td>
                                        <td>{{ $player['phone'] ?? 'N/A' }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Venue Contact Information -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">Venue Contact Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            @if($booking->venue->phone)
                            <p class="mb-2">
                                <i class="fas fa-phone me-2"></i>
                                <a href="tel:{{ $booking->venue->phone }}" class="text-decoration-none">
                                    {{ $booking->venue->phone }}
                                </a>
                            </p>
                            @endif
                            
                            @if($booking->venue->email)
                            <p class="mb-2">
                                <i class="fas fa-envelope me-2"></i>
                                <a href="mailto:{{ $booking->venue->email }}" class="text-decoration-none">
                                    {{ $booking->venue->email }}
                                </a>
                            </p>
                            @endif
                        </div>
                        
                        <div class="col-md-6">
                            <p class="mb-2">
                                <i class="fas fa-clock me-2"></i>
                                Operating Hours: {{ $booking->venue->opening_time }} - {{ $booking->venue->closing_time }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions Sidebar -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Actions</h5>
                </div>
                <div class="card-body">
                    @if($booking->status === 'pending')
                        <div class="d-grid gap-2 mb-3">
                            <a href="{{ route('bookings.payment', $booking) }}" class="btn btn-success">
                                <i class="fas fa-credit-card me-2"></i>
                                Complete Payment
                            </a>
                        </div>
                        
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Payment Required:</strong> Please complete your payment to confirm this booking.
                        </div>
                    @endif

                    @if($booking->canBeCancelled())
                        <form action="{{ route('bookings.cancel', $booking) }}" method="POST" 
                              onsubmit="return confirm('Are you sure you want to cancel this booking?')">
                            @csrf
                            @method('PATCH')
                            <div class="d-grid gap-2 mb-3">
                                <button type="submit" class="btn btn-outline-danger">
                                    <i class="fas fa-times me-2"></i>
                                    Cancel Booking
                                </button>
                            </div>
                        </form>
                    @endif

                    @if($booking->status === 'confirmed' && $booking->isUpcoming())
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-2"></i>
                            <strong>Confirmed:</strong> Your booking is confirmed. See you at the venue!
                        </div>
                    @endif

                    @if($booking->status === 'cancelled')
                        <div class="alert alert-danger">
                            <i class="fas fa-times-circle me-2"></i>
                            <strong>Cancelled:</strong> This booking has been cancelled.
                        </div>
                    @endif

                    @if($booking->status === 'completed')
                        <div class="alert alert-secondary">
                            <i class="fas fa-flag-checkered me-2"></i>
                            <strong>Completed:</strong> This booking has been completed.
                        </div>
                    @endif

                    <div class="d-grid gap-2">
                        <a href="{{ route('bookings.index') }}" class="btn btn-outline-primary">
                            <i class="fas fa-list me-2"></i>
                            My Bookings
                        </a>
                        
                        <a href="{{ route('venues.show', $booking->venue) }}" class="btn btn-outline-secondary">
                            <i class="fas fa-building me-2"></i>
                            View Venue
                        </a>
                        
                        <a href="{{ route('bookings.create', ['venue_id' => $booking->venue_id, 'sport_id' => $booking->sport_id]) }}" class="btn btn-outline-success">
                            <i class="fas fa-plus me-2"></i>
                            Book Again
                        </a>
                    </div>
                </div>
            </div>

            <!-- Booking Timeline -->
            @if($booking->status !== 'pending')
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">Booking Timeline</h5>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-marker bg-primary"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Booking Created</h6>
                                <small class="text-muted">{{ $booking->created_at->format('M d, Y H:i') }}</small>
                            </div>
                        </div>
                        
                        @if($booking->payment_at)
                        <div class="timeline-item">
                            <div class="timeline-marker bg-success"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Payment Completed</h6>
                                <small class="text-muted">{{ $booking->payment_at->format('M d, Y H:i') }}</small>
                            </div>
                        </div>
                        @endif
                        
                        @if($booking->status === 'cancelled')
                        <div class="timeline-item">
                            <div class="timeline-marker bg-danger"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Booking Cancelled</h6>
                                <small class="text-muted">{{ $booking->updated_at->format('M d, Y H:i') }}</small>
                            </div>
                        </div>
                        @endif
                        
                        @if($booking->status === 'completed')
                        <div class="timeline-item">
                            <div class="timeline-marker bg-secondary"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Booking Completed</h6>
                                <small class="text-muted">{{ $booking->updated_at->format('M d, Y H:i') }}</small>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

@push('styles')
<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 15px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #dee2e6;
}

.timeline-item {
    position: relative;
    margin-bottom: 20px;
}

.timeline-marker {
    position: absolute;
    left: -22px;
    top: 0;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    border: 2px solid #fff;
}

.timeline-content {
    background: #f8f9fa;
    padding: 10px 15px;
    border-radius: 5px;
    border-left: 3px solid #dee2e6;
}
</style>
@endpush
@endsection
