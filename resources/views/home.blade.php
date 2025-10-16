@extends('layouts.app')

@section('content')
<div class="hero-section" style="margin-top: -2rem;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Find & Book Sports Venues Near You</h1>
                <p class="lead mb-4">Discover amazing sports facilities in your area and book them instantly. From football fields to tennis courts, we have it all!</p>
                <a href="{{ route('venues.search') }}" class="btn btn-light btn-lg">
                    <i class="fas fa-search me-2"></i>Find Venues
                </a>
            </div>
            <div class="col-lg-6 text-center">
                <i class="fas fa-map-marker-alt" style="font-size: 8rem; opacity: 0.3;"></i>
            </div>
        </div>
    </div>
</div>

<div class="container my-5">
    <!-- Sports Filter -->
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="text-center mb-4">Popular Sports</h2>
            <div class="row g-3">
                @foreach($sports as $sport)
                <div class="col-md-2 col-sm-4 col-6">
                    <a href="{{ route('venues.search', ['sport_id' => $sport->id]) }}" class="text-decoration-none">
                        <div class="card text-center h-100 sport-card">
                            <div class="card-body">
                                <i class="fas {{ $sport->icon ?? 'fa-running' }} sport-icon text-primary"></i>
                                <h6 class="card-title">{{ $sport->name }}</h6>
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Location-based Search -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title text-center mb-4">Find Venues Near You</h3>
                    <form action="{{ route('venues.search') }}" method="GET" class="row g-3">
                        <div class="col-md-4">
                            <label for="city" class="form-label">City</label>
                            <input type="text" class="form-control" id="city" name="city" placeholder="Enter city name">
                        </div>
                        <div class="col-md-4">
                            <label for="sport_id" class="form-label">Sport</label>
                            <select class="form-select" id="sport_id" name="sport_id">
                                <option value="">All Sports</option>
                                @foreach($sports as $sport)
                                    <option value="{{ $sport->id }}">{{ $sport->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search me-2"></i>Search Venues
                            </button>
                        </div>
                    </form>
                    
                    <div class="text-center mt-3">
                        <button type="button" class="btn btn-outline-primary" onclick="getCurrentLocation()">
                            <i class="fas fa-location-arrow me-2"></i>Use My Current Location
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Featured Venues -->
    @if($venues->count() > 0)
    <div class="row">
        <div class="col-12">
            <h2 class="text-center mb-4">Featured Venues</h2>
            <div class="row g-4">
                @foreach($venues->take(6) as $venue)
                <div class="col-lg-4 col-md-6">
                    <div class="card venue-card h-100">
                        <div class="card-body">
                            <h5 class="card-title">{{ $venue->name }}</h5>
                            <p class="card-text text-muted">
                                <i class="fas fa-map-marker-alt me-1"></i>
                                {{ $venue->city }}, {{ $venue->state }}
                            </p>
                            <p class="card-text">{{ Str::limit($venue->description, 100) }}</p>
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    {{ $venue->activeGrounds->count() }} grounds available
                                </small>
                                @if(isset($venue->distance))
                                    <small class="text-primary">
                                        {{ number_format($venue->distance, 1) }} km away
                                    </small>
                                @endif
                            </div>
                        </div>
                        <div class="card-footer bg-transparent">
                            <a href="{{ route('venues.show', $venue) }}" class="btn btn-primary w-100">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif
</div>

@push('scripts')
<script>
function getCurrentLocation() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(position) {
            const lat = position.coords.latitude;
            const lng = position.coords.longitude;
            
            // Redirect to search with location parameters
            window.location.href = `{{ route('venues.search') }}?latitude=${lat}&longitude=${lng}`;
        }, function(error) {
            alert('Unable to get your location. Please enter city manually.');
        });
    } else {
        alert('Geolocation is not supported by this browser.');
    }
}
</script>
@endpush
@endsection
