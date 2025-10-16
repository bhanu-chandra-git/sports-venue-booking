@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>
                    <i class="fas fa-plus-circle me-2"></i>
                    Add New Venue
                </h1>
                <a href="{{ route('admin.venues.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back to Venues
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Venue Information</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.venues.store') }}" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Venue Name *</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name') }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <div class="form-check mt-4">
                                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                                               value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_active">
                                            Active Venue
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="3">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="address" class="form-label">Address *</label>
                            <input type="text" class="form-control @error('address') is-invalid @enderror" 
                                   id="address" name="address" value="{{ old('address') }}" required>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="city" class="form-label">City *</label>
                                    <input type="text" class="form-control @error('city') is-invalid @enderror" 
                                           id="city" name="city" value="{{ old('city') }}" required>
                                    @error('city')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="state" class="form-label">State *</label>
                                    <input type="text" class="form-control @error('state') is-invalid @enderror" 
                                           id="state" name="state" value="{{ old('state') }}" required>
                                    @error('state')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="postal_code" class="form-label">Postal Code *</label>
                                    <input type="text" class="form-control @error('postal_code') is-invalid @enderror" 
                                           id="postal_code" name="postal_code" value="{{ old('postal_code') }}" required>
                                    @error('postal_code')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Location & Coordinates</label>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="latitude" class="form-label">Latitude</label>
                                        <input type="number" step="any" class="form-control @error('latitude') is-invalid @enderror" 
                                               id="latitude" name="latitude" value="{{ old('latitude') }}" readonly>
                                        @error('latitude')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="longitude" class="form-label">Longitude</label>
                                        <input type="number" step="any" class="form-control @error('longitude') is-invalid @enderror" 
                                               id="longitude" name="longitude" value="{{ old('longitude') }}" readonly>
                                        @error('longitude')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="d-flex gap-2 mb-2">
                                    <button type="button" class="btn btn-outline-primary btn-sm" id="searchAddressBtn">
                                        <i class="fas fa-search me-1"></i>Search Address
                                    </button>
                                    <button type="button" class="btn btn-outline-success btn-sm" id="getCurrentLocationBtn">
                                        <i class="fas fa-location-arrow me-1"></i>Use Current Location
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary btn-sm" id="clearLocationBtn">
                                        <i class="fas fa-times me-1"></i>Clear
                                    </button>
                                </div>
                                <div id="map" style="height: 300px; border: 1px solid #dee2e6; border-radius: 0.375rem;"></div>
                                <small class="text-muted">Click on the map to set coordinates or use the buttons above to search/detect location</small>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="phone" class="form-label">Phone Number</label>
                                    <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                                           id="phone" name="phone" value="{{ old('phone') }}">
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                           id="email" name="email" value="{{ old('email') }}">
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="opening_time" class="form-label">Opening Time *</label>
                                    <input type="time" class="form-control @error('opening_time') is-invalid @enderror" 
                                           id="opening_time" name="opening_time" value="{{ old('opening_time') }}" required>
                                    @error('opening_time')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="closing_time" class="form-label">Closing Time *</label>
                                    <input type="time" class="form-control @error('closing_time') is-invalid @enderror" 
                                           id="closing_time" name="closing_time" value="{{ old('closing_time') }}" required>
                                    @error('closing_time')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Amenities</label>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="amenities[]" value="Parking" id="parking">
                                        <label class="form-check-label" for="parking">Parking</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="amenities[]" value="WiFi" id="wifi">
                                        <label class="form-check-label" for="wifi">WiFi</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="amenities[]" value="Cafeteria" id="cafeteria">
                                        <label class="form-check-label" for="cafeteria">Cafeteria</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="amenities[]" value="Locker Rooms" id="locker_rooms">
                                        <label class="form-check-label" for="locker_rooms">Locker Rooms</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="amenities[]" value="First Aid" id="first_aid">
                                        <label class="form-check-label" for="first_aid">First Aid</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="amenities[]" value="Restaurant" id="restaurant">
                                        <label class="form-check-label" for="restaurant">Restaurant</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="amenities[]" value="Pro Shop" id="pro_shop">
                                        <label class="form-check-label" for="pro_shop">Pro Shop</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="amenities[]" value="Swimming Pool" id="swimming_pool">
                                        <label class="form-check-label" for="swimming_pool">Swimming Pool</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>
                                Create Venue
                            </button>
                            <a href="{{ route('admin.venues.index') }}" class="btn btn-outline-secondary">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Help Section -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Help & Tips</h5>
                </div>
                <div class="card-body">
                    <h6>Interactive Map</h6>
                    <p class="small text-muted">
                        Use the interactive map to set the venue location. You can:
                        <br>• Click directly on the map to set coordinates
                        <br>• Search for an address using the search button
                        <br>• Use your current location as a starting point
                        <br>• The address fields will auto-fill when you select a location
                    </p>
                    
                    <h6>Operating Hours</h6>
                    <p class="small text-muted">
                        Set the general operating hours for the venue. Individual grounds can have different availability.
                    </p>
                    
                    <h6>Amenities</h6>
                    <p class="small text-muted">
                        Select all amenities available at this venue. This helps users choose the right facility.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize map
    const map = L.map('map').setView([12.887654, 77.548749], 10); // Default to Delhi, India
    let currentMarker = null;

    // Add tile layer
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    // Form elements
    const latInput = document.getElementById('latitude');
    const lngInput = document.getElementById('longitude');
    const addressInput = document.getElementById('address');
    const cityInput = document.getElementById('city');
    const stateInput = document.getElementById('state');
    const postalCodeInput = document.getElementById('postal_code');

    // Set initial marker if coordinates exist
    if (latInput.value && lngInput.value) {
        const lat = parseFloat(latInput.value);
        const lng = parseFloat(lngInput.value);
        setMarker(lat, lng);
        map.setView([lat, lng], 15);
    }

    // Function to set marker and update coordinates
    function setMarker(lat, lng) {
        if (currentMarker) {
            map.removeLayer(currentMarker);
        }
        
        currentMarker = L.marker([lat, lng], {
            draggable: true
        }).addTo(map);
        
        latInput.value = lat.toFixed(6);
        lngInput.value = lng.toFixed(6);
        
        // Make marker draggable
        currentMarker.on('dragend', function(e) {
            const position = e.target.getLatLng();
            latInput.value = position.lat.toFixed(6);
            lngInput.value = position.lng.toFixed(6);
            reverseGeocode(position.lat, position.lng);
        });
        
        // Reverse geocode to get address
        reverseGeocode(lat, lng);
    }

    // Map click event
    map.on('click', function(e) {
        setMarker(e.latlng.lat, e.latlng.lng);
    });

    // Reverse geocoding function
    function reverseGeocode(lat, lng) {
        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&addressdetails=1`)
            .then(response => response.json())
            .then(data => {
                if (data && data.address) {
                    const addr = data.address;
                    
                    // Build address string
                    let addressParts = [];
                    if (addr.house_number) addressParts.push(addr.house_number);
                    if (addr.road) addressParts.push(addr.road);
                    if (addr.neighbourhood) addressParts.push(addr.neighbourhood);
                    if (addr.suburb) addressParts.push(addr.suburb);
                    
                    if (addressParts.length > 0 && !addressInput.value) {
                        addressInput.value = addressParts.join(', ');
                    }
                    
                    // Fill other fields if empty
                    if (!cityInput.value && (addr.city || addr.town || addr.village)) {
                        cityInput.value = addr.city || addr.town || addr.village;
                    }
                    
                    if (!stateInput.value && addr.state) {
                        stateInput.value = addr.state;
                    }
                    
                    if (!postalCodeInput.value && addr.postcode) {
                        postalCodeInput.value = addr.postcode;
                    }
                }
            })
            .catch(error => {
                console.log('Reverse geocoding failed:', error);
            });
    }

    // Search address button
    document.getElementById('searchAddressBtn').addEventListener('click', function() {
        const address = addressInput.value;
        const city = cityInput.value;
        const state = stateInput.value;
        
        let searchQuery = [address, city, state].filter(Boolean).join(', ');
        
        if (!searchQuery) {
            alert('Please enter an address to search');
            return;
        }
        
        this.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Searching...';
        this.disabled = true;
        
        fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(searchQuery)}&limit=1&addressdetails=1`)
            .then(response => response.json())
            .then(data => {
                if (data && data.length > 0) {
                    const result = data[0];
                    const lat = parseFloat(result.lat);
                    const lng = parseFloat(result.lon);
                    
                    setMarker(lat, lng);
                    map.setView([lat, lng], 15);
                } else {
                    alert('Address not found. Please try a different search term.');
                }
            })
            .catch(error => {
                console.error('Geocoding failed:', error);
                alert('Search failed. Please try again.');
            })
            .finally(() => {
                this.innerHTML = '<i class="fas fa-search me-1"></i>Search Address';
                this.disabled = false;
            });
    });

    // Get current location button
    document.getElementById('getCurrentLocationBtn').addEventListener('click', function() {
        if (!navigator.geolocation) {
            alert('Geolocation is not supported by this browser.');
            return;
        }
        
        this.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Getting Location...';
        this.disabled = true;
        
        navigator.geolocation.getCurrentPosition(
            function(position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                
                setMarker(lat, lng);
                map.setView([lat, lng], 15);
            },
            function(error) {
                let errorMessage = 'Unable to get your location.';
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
            },
            {
                enableHighAccuracy: true,
                timeout: 10000,
                maximumAge: 60000
            }
        );
        
        // Reset button after timeout
        setTimeout(() => {
            this.innerHTML = '<i class="fas fa-location-arrow me-1"></i>Use Current Location';
            this.disabled = false;
        }, 3000);
    });

    // Clear location button
    document.getElementById('clearLocationBtn').addEventListener('click', function() {
        if (currentMarker) {
            map.removeLayer(currentMarker);
            currentMarker = null;
        }
        latInput.value = '';
        lngInput.value = '';
        map.setView([12.887654, 77.548749], 10);
    });

    // Address field change event to trigger search
    addressInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            document.getElementById('searchAddressBtn').click();
        }
    });
});
</script>
@endpush

@endsection
