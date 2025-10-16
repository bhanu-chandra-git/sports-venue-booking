@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>
                    <i class="fas fa-calendar-check me-2"></i>
                    Booking Details #{{ $booking->id }}
                </h1>
                <div>
                    <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Back to Bookings
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Booking Information -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Booking Information</h5>
                    <span class="badge bg-{{ $booking->status === 'confirmed' ? 'success' : ($booking->status === 'pending' ? 'warning' : ($booking->status === 'cancelled' ? 'danger' : 'secondary')) }} fs-6">
                        {{ ucfirst($booking->status) }}
                    </span>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-muted">Customer Information</h6>
                            <p class="mb-1"><strong>{{ $booking->user->name }}</strong></p>
                            <p class="mb-1">{{ $booking->user->email }}</p>
                            @if($booking->user->phone)
                                <p class="mb-3">{{ $booking->user->phone }}</p>
                            @endif
                            
                            <h6 class="text-muted">Venue & Ground</h6>
                            <p class="mb-1"><strong>{{ $booking->venue->name }}</strong></p>
                            <p class="mb-1">{{ $booking->ground->name }}</p>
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
                            
                            <h6 class="text-muted">Timestamps</h6>
                            <p class="mb-1"><strong>Created:</strong> {{ $booking->created_at->format('M d, Y H:i') }}</p>
                            @if($booking->payment_at)
                                <p class="mb-1"><strong>Paid:</strong> {{ $booking->payment_at->format('M d, Y H:i') }}</p>
                            @endif
                            <p class="mb-1"><strong>Last Updated:</strong> {{ $booking->updated_at->format('M d, Y H:i') }}</p>
                        </div>
                    </div>

                    @if($booking->notes)
                    <div class="mt-4">
                        <h6 class="text-muted">Notes</h6>
                        <div class="alert alert-light">{{ $booking->notes }}</div>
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

                    @if($booking->payment_at)
                    <div class="mt-4">
                        <h6 class="text-muted">Payment Information</h6>
                        <div class="row">
                            <div class="col-md-4">
                                <strong>Payment Method:</strong><br>
                                <span class="text-muted">{{ ucfirst(str_replace('_', ' ', $booking->payment_method)) }}</span>
                            </div>
                            <div class="col-md-4">
                                <strong>Payment Date:</strong><br>
                                <span class="text-muted">{{ $booking->payment_at->format('M d, Y H:i') }}</span>
                            </div>
                            @if($booking->payment_reference)
                            <div class="col-md-4">
                                <strong>Reference:</strong><br>
                                <span class="text-muted">{{ $booking->payment_reference }}</span>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif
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
                        <form action="{{ route('admin.bookings.update-status', $booking) }}" method="POST" class="mb-3">
                            @csrf
                            @method('PATCH')
                            <div class="mb-3">
                                <label for="status" class="form-label">Update Status</label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="confirmed">Confirmed</option>
                                    <option value="cancelled">Cancelled</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="notes" class="form-label">Notes</label>
                                <textarea class="form-control" id="notes" name="notes" rows="3">{{ $booking->notes }}</textarea>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Update Status
                                </button>
                            </div>
                        </form>
                    @endif

                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.users.show', $booking->user) }}" class="btn btn-outline-info">
                            <i class="fas fa-user me-2"></i>View Customer
                        </a>
                        
                        <a href="{{ route('admin.venues.show', $booking->venue) }}" class="btn btn-outline-secondary">
                            <i class="fas fa-building me-2"></i>View Venue
                        </a>
                        
                        @if(!in_array($booking->status, ['confirmed', 'completed']))
                            <form action="{{ route('admin.bookings.destroy', $booking) }}" method="POST" 
                                  onsubmit="return confirm('Are you sure you want to delete this booking?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger">
                                    <i class="fas fa-trash me-2"></i>Delete Booking
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Booking Timeline -->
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
