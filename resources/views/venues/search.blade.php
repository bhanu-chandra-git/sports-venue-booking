@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">
                <i class="fas fa-search me-2"></i>
                Find Sports Venues
            </h1>
        </div>
    </div>

    <!-- Search Filters -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('venues.search') }}" method="GET" class="row g-3" id="searchForm">
                        <input type="hidden" name="latitude" id="latitude" value="{{ request('latitude') }}">
                        <input type="hidden" name="longitude" id="longitude" value="{{ request('longitude') }}">
                        <div class="col-md-3">
                            <label for="search" class="form-label">Search</label>
                            <input type="text" class="form-control" id="search" name="search" 
                                   value="{{ request('search') }}" placeholder="Venue name or location">
                        </div>
                        <div class="col-md-3">
                            <label for="city" class="form-label">City</label>
                            <select class="form-select" id="city" name="city">
                                <option value="">All Cities</option>
                                @foreach($cities as $city)
                                    <option value="{{ $city }}" {{ request('city') == $city ? 'selected' : '' }}>
                                        {{ $city }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="sport_id" class="form-label">Sport</label>
                            <select class="form-select" id="sport_id" name="sport_id">
                                <option value="">All Sports</option>
                                @foreach($sports as $sport)
                                    <option value="{{ $sport->id }}" {{ request('sport_id') == $sport->id ? 'selected' : '' }}>
                                        {{ $sport->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 d-flex align-items-end gap-2">
                            <button type="button" class="btn btn-outline-primary" id="locationBtn" title="Find venues near me">
                                <i class="fas fa-location-arrow"></i>
                            </button>
                            <button type="submit" class="btn btn-primary flex-grow-1">
                                <i class="fas fa-search me-2"></i>Search
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Search Results -->
    <div class="row">
        <div class="col-12">
            @if($venues->count() > 0)
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h4>Found {{ $venues->total() }} venue(s)</h4>
                        @if(request('latitude') && request('longitude'))
                            <small class="text-primary">
                                <i class="fas fa-location-arrow me-1"></i>
                                Sorted by distance from your location
                            </small>
                        @endif
                    </div>
                    <div class="text-muted">
                        Showing {{ $venues->firstItem() }}-{{ $venues->lastItem() }} of {{ $venues->total() }} results
                    </div>
                </div>

                <div class="row g-4">
                    @foreach($venues as $venue)
                    <div class="col-lg-6">
                        <div class="card venue-card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h5 class="card-title mb-0">{{ $venue->name }}</h5>
                                    @if($venue->is_active)
                                        <span class="badge bg-success">Open</span>
                                    @else
                                        <span class="badge bg-danger">Closed</span>
                                    @endif
                                </div>
                                
                                <p class="card-text text-muted mb-2">
                                    <i class="fas fa-map-marker-alt me-1"></i>
                                    {{ $venue->address }}, {{ $venue->city }}, {{ $venue->state }}
                                </p>
                                
                                <p class="card-text">{{ Str::limit($venue->description, 120) }}</p>
                                
                                <div class="row text-center mb-3">
                                    <div class="col-4">
                                        <small class="text-muted d-block">Grounds</small>
                                        <strong>{{ $venue->activeGrounds->count() }}</strong>
                                    </div>
                                    <div class="col-4">
                                        <small class="text-muted d-block">Opens</small>
                                        <strong>{{ $venue->opening_time }}</strong>
                                    </div>
                                    <div class="col-4">
                                        <small class="text-muted d-block">Closes</small>
                                        <strong>{{ $venue->closing_time }}</strong>
                                    </div>
                                </div>

                                @if($venue->amenities && count($venue->amenities) > 0)
                                <div class="mb-3">
                                    <small class="text-muted">Amenities:</small>
                                    <div class="mt-1">
                                        @foreach(array_slice($venue->amenities, 0, 3) as $amenity)
                                            <span class="badge bg-light text-dark me-1">{{ $amenity }}</span>
                                        @endforeach
                                        @if(count($venue->amenities) > 3)
                                            <span class="badge bg-light text-dark">+{{ count($venue->amenities) - 3 }} more</span>
                                        @endif
                                    </div>
                                </div>
                                @endif

                                @if(isset($venue->distance))
                                <div class="mb-2">
                                    <small class="text-primary">
                                        <i class="fas fa-location-arrow me-1"></i>
                                        {{ number_format($venue->distance, 1) }} km away
                                    </small>
                                </div>
                                @endif
                            </div>
                            <div class="card-footer bg-transparent">
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <a href="{{ route('venues.show', $venue) }}" class="btn btn-outline-primary">
                                        View Details
                                    </a>
                                    @auth
                                        <a href="{{ route('bookings.create', ['venue_id' => $venue->id]) }}" class="btn btn-primary">
                                            Book Now
                                        </a>
                                    @else
                                        <a href="{{ route('login') }}" class="btn btn-primary">
                                            Login to Book
                                        </a>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $venues->appends(request()->query())->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-search text-muted mb-3" style="font-size: 4rem;"></i>
                    <h4>No venues found</h4>
                    <p class="text-muted">Try adjusting your search criteria or browse all venues.</p>
                    <a href="{{ route('venues.search') }}" class="btn btn-primary">
                        <i class="fas fa-refresh me-2"></i>Clear Filters
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const locationBtn = document.getElementById('locationBtn');
    const latitudeInput = document.getElementById('latitude');
    const longitudeInput = document.getElementById('longitude');
    const searchForm = document.getElementById('searchForm');

    // Check if location is already set
    if (latitudeInput.value && longitudeInput.value) {
        locationBtn.innerHTML = '<i class="fas fa-location-arrow text-success"></i>';
        locationBtn.title = 'Location detected';
    }

    locationBtn.addEventListener('click', function() {
        if (navigator.geolocation) {
            locationBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            locationBtn.disabled = true;
            
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    latitudeInput.value = position.coords.latitude;
                    longitudeInput.value = position.coords.longitude;
                    locationBtn.innerHTML = '<i class="fas fa-location-arrow text-success"></i>';
                    locationBtn.title = 'Location detected - Click search to find nearby venues';
                    locationBtn.disabled = false;
                    
                    // Auto-submit form to show nearby venues
                    searchForm.submit();
                },
                function(error) {
                    locationBtn.innerHTML = '<i class="fas fa-location-arrow"></i>';
                    locationBtn.disabled = false;
                    
                    let errorMessage = 'Location access denied';
                    switch(error.code) {
                        case error.PERMISSION_DENIED:
                            errorMessage = 'Location access denied. Please enable location services.';
                            break;
                        case error.POSITION_UNAVAILABLE:
                            errorMessage = 'Location information unavailable.';
                            break;
                        case error.TIMEOUT:
                            errorMessage = 'Location request timed out.';
                            break;
                    }
                    
                    alert(errorMessage);
                }
            );
        } else {
            alert('Geolocation is not supported by this browser.');
        }
    });
});
</script>

@endsection
