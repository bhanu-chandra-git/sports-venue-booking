@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>
                    <i class="fas fa-user me-2"></i>
                    User Details: {{ $user->name }}
                </h1>
                <div>
                    <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-2"></i>Edit User
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Back to Users
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- User Information -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">User Information</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>Name:</strong><br>
                        <span class="text-muted">{{ $user->name }}</span>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Email:</strong><br>
                        <span class="text-muted">{{ $user->email }}</span>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Phone:</strong><br>
                        <span class="text-muted">{{ $user->phone ?? 'Not provided' }}</span>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Date of Birth:</strong><br>
                        <span class="text-muted">
                            @if($user->date_of_birth)
                                {{ $user->date_of_birth->format('M d, Y') }} ({{ $user->date_of_birth->age }} years old)
                            @else
                                Not provided
                            @endif
                        </span>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Gender:</strong><br>
                        <span class="text-muted">{{ $user->gender ? ucfirst($user->gender) : 'Not provided' }}</span>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Status:</strong><br>
                        <span class="badge bg-{{ $user->is_active ? 'success' : 'danger' }}">
                            {{ $user->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Member Since:</strong><br>
                        <span class="text-muted">{{ $user->created_at->format('M d, Y') }}</span>
                    </div>
                </div>
            </div>

            @if($user->address || $user->city || $user->state)
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">Address Information</h5>
                </div>
                <div class="card-body">
                    @if($user->address)
                    <div class="mb-3">
                        <strong>Address:</strong><br>
                        <span class="text-muted">{{ $user->address }}</span>
                    </div>
                    @endif
                    
                    @if($user->city)
                    <div class="mb-3">
                        <strong>City:</strong><br>
                        <span class="text-muted">{{ $user->city }}</span>
                    </div>
                    @endif
                    
                    @if($user->state)
                    <div class="mb-3">
                        <strong>State:</strong><br>
                        <span class="text-muted">{{ $user->state }}</span>
                    </div>
                    @endif
                    
                    @if($user->postal_code)
                    <div class="mb-3">
                        <strong>Postal Code:</strong><br>
                        <span class="text-muted">{{ $user->postal_code }}</span>
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>

        <!-- User Bookings -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Booking History ({{ $user->bookings->count() }})</h5>
                </div>
                <div class="card-body">
                    @if($user->bookings->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>ID</th>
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
                                    @foreach($user->bookings as $booking)
                                    <tr>
                                        <td>#{{ $booking->id }}</td>
                                        <td>
                                            {{ $booking->booking_date->format('M d, Y') }}<br>
                                            <small class="text-muted">{{ $booking->start_time }} - {{ $booking->end_time }}</small>
                                        </td>
                                        <td>{{ $booking->venue->name }}</td>
                                        <td>{{ $booking->ground->name }}</td>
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
                            <p class="text-muted">No bookings found for this user.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Booking Statistics -->
            @if($user->bookings->count() > 0)
            <div class="row mt-4">
                <div class="col-md-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h4 class="text-primary">{{ $user->bookings->where('status', 'confirmed')->count() }}</h4>
                            <p class="mb-0">Confirmed</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h4 class="text-warning">{{ $user->bookings->where('status', 'pending')->count() }}</h4>
                            <p class="mb-0">Pending</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h4 class="text-danger">{{ $user->bookings->where('status', 'cancelled')->count() }}</h4>
                            <p class="mb-0">Cancelled</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h4 class="text-success">₹{{ number_format($user->bookings->where('status', 'confirmed')->sum('total_amount'), 2) }}</h4>
                            <p class="mb-0">Total Spent</p>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
