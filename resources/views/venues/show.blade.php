@extends('layouts.app')

@section('content')
<div class="container">
    <!-- Venue Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h1 class="mb-2">{{ $venue->name }}</h1>
                            <p class="text-muted mb-0">
                                <i class="fas fa-map-marker-alt me-2"></i>
                                {{ $venue->address }}, {{ $venue->city }}, {{ $venue->state }} {{ $venue->postal_code }}
                            </p>
                        </div>
                        <div class="text-end">
                            @if($venue->is_active)
                                <span class="badge bg-success fs-6">Open</span>
                            @else
                                <span class="badge bg-danger fs-6">Closed</span>
                            @endif
                        </div>
                    </div>

                    @if($venue->description)
                    <p class="mb-3">{{ $venue->description }}</p>
                    @endif

                    <div class="row">
                        <div class="col-md-3">
                            <strong>Operating Hours:</strong><br>
                            <span class="text-muted">{{ $venue->opening_time }} - {{ $venue->closing_time }}</span>
                        </div>
                        @if($venue->phone)
                        <div class="col-md-3">
                            <strong>Phone:</strong><br>
                            <a href="tel:{{ $venue->phone }}" class="text-decoration-none">{{ $venue->phone }}</a>
                        </div>
                        @endif
                        @if($venue->email)
                        <div class="col-md-3">
                            <strong>Email:</strong><br>
                            <a href="mailto:{{ $venue->email }}" class="text-decoration-none">{{ $venue->email }}</a>
                        </div>
                        @endif
                        <div class="col-md-3">
                            <strong>Total Grounds:</strong><br>
                            <span class="text-muted">{{ $venue->activeGrounds->count() }}</span>
                        </div>
                    </div>

                    @if($venue->amenities && count($venue->amenities) > 0)
                    <div class="mt-3">
                        <strong>Amenities:</strong>
                        <div class="mt-2">
                            @foreach($venue->amenities as $amenity)
                                <span class="badge bg-primary me-1 mb-1">{{ $amenity }}</span>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Available Grounds -->
    <div class="row">
        <div class="col-12">
            <h3 class="mb-4">Available Grounds</h3>
            
            @if($venue->activeGrounds->count() > 0)
                <div class="row g-4">
                    @foreach($venue->activeGrounds as $ground)
                    <div class="col-lg-6">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title">{{ $ground->name }}</h5>
                                @if($ground->description)
                                    <p class="card-text text-muted">{{ $ground->description }}</p>
                                @endif
                                
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <small class="text-muted">Surface Type</small>
                                        <div><strong>{{ $ground->surface_type }}</strong></div>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted">Hourly Rate</small>
                                        <div><strong>₹{{ number_format($ground->hourly_rate, 2) }}</strong></div>
                                    </div>
                                </div>

                                @if($ground->length && $ground->width)
                                <div class="mb-3">
                                    <small class="text-muted">Dimensions</small>
                                    <div><strong>{{ $ground->length }}m × {{ $ground->width }}m</strong></div>
                                </div>
                                @endif

                                <div class="mb-3">
                                    <small class="text-muted">Available Sports</small>
                                    <div class="mt-1">
                                        @foreach($ground->sports as $sport)
                                            <span class="badge bg-success me-1">
                                                <i class="fas {{ $sport->icon ?? 'fa-running' }} me-1"></i>
                                                {{ $sport->name }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>

                                @if($ground->facilities && count($ground->facilities) > 0)
                                <div class="mb-3">
                                    <small class="text-muted">Facilities</small>
                                    <div class="mt-1">
                                        @foreach($ground->facilities as $facility)
                                            <span class="badge bg-light text-dark me-1">{{ $facility }}</span>
                                        @endforeach
                                    </div>
                                </div>
                                @endif
                            </div>
                            <div class="card-footer bg-transparent">
                                @auth
                                    <a href="{{ route('bookings.create', ['ground_id' => $ground->id]) }}" class="btn btn-primary w-100">
                                        <i class="fas fa-calendar-plus me-2"></i>Book This Ground
                                    </a>
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-primary w-100">
                                        <i class="fas fa-sign-in-alt me-2"></i>Login to Book
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-exclamation-circle text-muted mb-3" style="font-size: 3rem;"></i>
                    <h4>No grounds available</h4>
                    <p class="text-muted">This venue currently has no active grounds for booking.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Quick Booking Section -->
    @auth
    @if($venue->activeGrounds->count() > 0)
    <div class="row mt-5">
        <div class="col-12">
            <div class="card bg-light">
                <div class="card-body">
                    <h4 class="card-title">Quick Booking</h4>
                    <p class="card-text">Select a sport to see available grounds and book instantly.</p>
                    
                    <form id="quickBookingForm" action="{{ route('bookings.create') }}" method="GET" class="row g-3">
                        <input type="hidden" name="venue_id" value="{{ $venue->id }}">
                        
                        <div class="col-md-4">
                            <label for="sport_select" class="form-label">Select Sport</label>
                            <select class="form-select" id="sport_select" name="sport_id" required>
                                <option value="">Choose a sport...</option>
                                @foreach($sports as $sport)
                                    <option value="{{ $sport->id }}">{{ $sport->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="col-md-4">
                            <label for="date_select" class="form-label">Preferred Date</label>
                            <input type="date" class="form-control" id="date_select" name="booking_date" 
                                   min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}">
                        </div>
                        
                        <div class="col-md-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-success w-100">
                                <i class="fas fa-rocket me-2"></i>Quick Book
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif
    @endauth

    <!-- Navigation -->
    <div class="row mt-4">
        <div class="col-12">
            <a href="{{ route('venues.search') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Search
            </a>
        </div>
    </div>
</div>
@endsection
