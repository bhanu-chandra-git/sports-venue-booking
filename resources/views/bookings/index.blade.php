@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>
                    <i class="fas fa-calendar-alt me-2"></i>
                    My Bookings
                </h1>
                <a href="{{ route('bookings.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>
                    New Booking
                </a>
            </div>
        </div>
    </div>

    @if($bookings->count() > 0)
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Booking ID</th>
                                        <th>Date & Time</th>
                                        <th>Venue</th>
                                        <th>Ground</th>
                                        <th>Sport</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($bookings as $booking)
                                    <tr>
                                        <td>
                                            <strong>#{{ $booking->id }}</strong>
                                        </td>
                                        <td>
                                            <div>
                                                <strong>{{ $booking->booking_date->format('M d, Y') }}</strong>
                                            </div>
                                            <small class="text-muted">
                                                {{ $booking->start_time }} - {{ $booking->end_time }}
                                            </small>
                                        </td>
                                        <td>
                                            <div>{{ $booking->venue->name }}</div>
                                            <small class="text-muted">{{ $booking->venue->city }}</small>
                                        </td>
                                        <td>{{ $booking->ground->name }}</td>
                                        <td>
                                            <i class="fas {{ $booking->sport->icon ?? 'fa-running' }} me-1"></i>
                                            {{ $booking->sport->name }}
                                        </td>
                                        <td>
                                            <strong>₹{{ number_format($booking->total_amount, 2) }}</strong>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $booking->status === 'confirmed' ? 'success' : ($booking->status === 'pending' ? 'warning' : ($booking->status === 'cancelled' ? 'danger' : 'secondary')) }}">
                                                {{ ucfirst($booking->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('bookings.show', $booking) }}" 
                                                   class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                
                                                @if($booking->status === 'pending')
                                                    <a href="{{ route('bookings.payment', $booking) }}" 
                                                       class="btn btn-sm btn-success" title="Complete Payment">
                                                        <i class="fas fa-credit-card"></i>
                                                    </a>
                                                @endif
                                                
                                                @if($booking->canBeCancelled())
                                                    <form action="{{ route('bookings.cancel', $booking) }}" 
                                                          method="POST" class="d-inline"
                                                          onsubmit="return confirm('Are you sure you want to cancel this booking?')">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Cancel Booking">
                                                            <i class="fas fa-times"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $bookings->links() }}
                </div>
            </div>
        </div>
    @else
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-calendar-times text-muted mb-4" style="font-size: 4rem;"></i>
                        <h4>No bookings found</h4>
                        <p class="text-muted mb-4">You haven't made any bookings yet. Start by booking your first sports venue!</p>
                        <a href="{{ route('bookings.create') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-plus me-2"></i>
                            Make Your First Booking
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Quick Stats -->
    @if($bookings->count() > 0)
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h4 class="text-primary">{{ $bookings->where('status', 'confirmed')->count() }}</h4>
                    <p class="mb-0">Confirmed</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h4 class="text-warning">{{ $bookings->where('status', 'pending')->count() }}</h4>
                    <p class="mb-0">Pending</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h4 class="text-danger">{{ $bookings->where('status', 'cancelled')->count() }}</h4>
                    <p class="mb-0">Cancelled</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h4 class="text-success">₹{{ number_format($bookings->where('status', 'confirmed')->sum('total_amount'), 2) }}</h4>
                    <p class="mb-0">Total Spent</p>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
