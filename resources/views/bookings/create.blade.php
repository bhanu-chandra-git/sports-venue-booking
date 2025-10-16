@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">
                <i class="fas fa-calendar-plus me-2"></i>
                Book a Sports Venue
            </h1>
        </div>
    </div>

    <form action="{{ route('bookings.store') }}" method="POST" id="bookingForm">
        @csrf
        
        <div class="row">
            <!-- Booking Form -->
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Booking Details</h5>
                    </div>
                    <div class="card-body">
                        <!-- Venue Selection -->
                        <div class="mb-3">
                            <label for="venue_id" class="form-label">Select Venue *</label>
                            <select class="form-select @error('venue_id') is-invalid @enderror" 
                                    id="venue_id" name="venue_id" required>
                                <option value="">Choose a venue...</option>
                                @foreach($venues as $venueOption)
                                    <option value="{{ $venueOption->id }}" 
                                            {{ (old('venue_id', $venue?->id) == $venueOption->id) ? 'selected' : '' }}>
                                        {{ $venueOption->name }} - {{ $venueOption->city }}
                                    </option>
                                @endforeach
                            </select>
                            @error('venue_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Ground Selection -->
                        <div class="mb-3">
                            <label for="ground_id" class="form-label">Select Ground *</label>
                            <select class="form-select @error('ground_id') is-invalid @enderror" 
                                    id="ground_id" name="ground_id" required>
                                <option value="">First select a venue...</option>
                            </select>
                            @error('ground_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                <i class="fas fa-info-circle me-1"></i>
                                Select a ground to see available sports for that ground
                            </div>
                        </div>

                        <!-- Sport Selection -->
                        <div class="mb-3">
                            <label for="sport_id" class="form-label">Select Sport *</label>
                            <select class="form-select @error('sport_id') is-invalid @enderror" 
                                    id="sport_id" name="sport_id" required>
                                <option value="">First select a ground...</option>
                            </select>
                            @error('sport_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                <i class="fas fa-running me-1"></i>
                                Only sports available for the selected ground will be shown
                            </div>
                        </div>

                        <!-- Date Selection -->
                        <div class="mb-3">
                            <label for="booking_date" class="form-label">Booking Date *</label>
                            <input type="date" class="form-control @error('booking_date') is-invalid @enderror" 
                                   id="booking_date" name="booking_date" 
                                   min="{{ date('Y-m-d') }}" 
                                   value="{{ old('booking_date', request('booking_date', date('Y-m-d'))) }}" required>
                            @error('booking_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Time Selection -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="start_time" class="form-label">Start Time *</label>
                                    <input type="time" class="form-control @error('start_time') is-invalid @enderror" 
                                           id="start_time" name="start_time" 
                                           value="{{ old('start_time') }}" required>
                                    @error('start_time')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="end_time" class="form-label">End Time *</label>
                                    <input type="time" class="form-control @error('end_time') is-invalid @enderror" 
                                           id="end_time" name="end_time" 
                                           value="{{ old('end_time') }}" required>
                                    @error('end_time')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Availability Check -->
                        <div id="availability-check" class="mb-3" style="display: none;">
                            <div class="alert alert-info">
                                <i class="fas fa-spinner fa-spin me-2"></i>
                                Checking availability...
                            </div>
                        </div>

                        <!-- Notes -->
                        <div class="mb-3">
                            <label for="notes" class="form-label">Additional Notes</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3" 
                                      placeholder="Any special requirements or notes...">{{ old('notes') }}</textarea>
                        </div>

                        <!-- Player Details -->
                        <div class="mb-3">
                            <label class="form-label">Player Details *</label>
                            <div id="player-details">
                                <div class="row player-row mb-2">
                                    <div class="col-md-6">
                                        <input type="text" class="form-control" name="player_details[0][name]" 
                                               placeholder="Player name" value="{{ old('player_details.0.name') }}">
                                    </div>
                                    <div class="col-md-5">
                                        <input type="text" class="form-control" name="player_details[0][phone]" 
                                               placeholder="Phone number" value="{{ old('player_details.0.phone') }}">
                                    </div>
                                    <div class="col-md-1">
                                        <button type="button" class="btn btn-outline-danger btn-sm remove-player" disabled>
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <button type="button" class="btn btn-outline-primary btn-sm" id="add-player">
                                <i class="fas fa-plus me-1"></i>Add Player
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Booking Summary -->
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Booking Summary</h5>
                    </div>
                    <div class="card-body">
                        <div id="booking-summary">
                            <p class="text-muted">Please fill in the booking details to see the summary.</p>
                        </div>
                        
                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-primary btn-lg" id="submit-booking" disabled>
                                <i class="fas fa-calendar-check me-2"></i>
                                Create Booking
                            </button>
                            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Cancel
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
let playerCount = 1;

document.addEventListener('DOMContentLoaded', function() {
    const venueSelect = document.getElementById('venue_id');
    const sportSelect = document.getElementById('sport_id');
    const groundSelect = document.getElementById('ground_id');
    const dateInput = document.getElementById('booking_date');
    const startTimeInput = document.getElementById('start_time');
    const endTimeInput = document.getElementById('end_time');
    const submitButton = document.getElementById('submit-booking');

    // Load grounds when venue changes
    function loadGrounds() {
        const venueId = venueSelect.value;
        
        if (!venueId) {
            groundSelect.innerHTML = '<option value="">First select a venue...</option>';
            sportSelect.innerHTML = '<option value="">First select a ground...</option>';
            return;
        }

        groundSelect.innerHTML = '<option value="">Loading grounds...</option>';
        sportSelect.innerHTML = '<option value="">First select a ground...</option>';
        
        fetch(`/venues/${venueId}/grounds`)
            .then(response => response.json())
            .then(grounds => {
                groundSelect.innerHTML = '<option value="">Choose a ground...</option>';
                grounds.forEach(ground => {
                    const option = document.createElement('option');
                    option.value = ground.id;
                    option.textContent = `${ground.name} - ₹${ground.hourly_rate}/hour`;
                    groundSelect.appendChild(option);
                });
                updateSummary();
            })
            .catch(error => {
                console.error('Error loading grounds:', error);
                groundSelect.innerHTML = '<option value="">Error loading grounds</option>';
            });
    }

    // Load sports when ground changes
    function loadSports() {
        const groundId = groundSelect.value;
        
        if (!groundId) {
            sportSelect.innerHTML = '<option value="">First select a ground...</option>';
            return;
        }

        sportSelect.innerHTML = '<option value="">Loading sports...</option>';
        
        fetch(`/grounds/${groundId}/sports`)
            .then(response => response.json())
            .then(sports => {
                sportSelect.innerHTML = '<option value="">Choose a sport...</option>';
                sports.forEach(sport => {
                    const option = document.createElement('option');
                    option.value = sport.id;
                    option.innerHTML = `<i class="fas ${sport.icon || 'fa-running'}"></i> ${sport.name}`;
                    option.textContent = `${sport.name}`;
                    sportSelect.appendChild(option);
                });
                updateSummary();
            })
            .catch(error => {
                console.error('Error loading sports:', error);
                sportSelect.innerHTML = '<option value="">Error loading sports</option>';
            });
    }

    // Check availability
    function checkAvailability() {
        const groundId = groundSelect.value;
        const date = dateInput.value;
        const startTime = startTimeInput.value;
        const endTime = endTimeInput.value;
        
        if (!groundId || !date || !startTime || !endTime) {
            return;
        }

        const availabilityDiv = document.getElementById('availability-check');
        availabilityDiv.style.display = 'block';
        availabilityDiv.innerHTML = '<div class="alert alert-info"><i class="fas fa-spinner fa-spin me-2"></i>Checking availability...</div>';
        
        fetch(`/grounds/${groundId}/check-availability`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                date: date,
                start_time: startTime,
                end_time: endTime
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.available) {
                availabilityDiv.innerHTML = '<div class="alert alert-success"><i class="fas fa-check me-2"></i>Time slot is available!</div>';
                submitButton.disabled = false;
            } else {
                availabilityDiv.innerHTML = '<div class="alert alert-danger"><i class="fas fa-times me-2"></i>Time slot is not available. Please choose different time.</div>';
                submitButton.disabled = true;
            }
            updateSummary();
        })
        .catch(error => {
            console.error('Error checking availability:', error);
            availabilityDiv.innerHTML = '<div class="alert alert-warning"><i class="fas fa-exclamation-triangle me-2"></i>Could not check availability. Please try again.</div>';
        });
    }

    // Update booking summary
    function updateSummary() {
        const groundId = groundSelect.value;
        const date = dateInput.value;
        const startTime = startTimeInput.value;
        const endTime = endTimeInput.value;
        
        if (!groundId || !date || !startTime || !endTime) {
            document.getElementById('booking-summary').innerHTML = '<p class="text-muted">Please fill in all required details.</p>';
            return;
        }

        const selectedGround = groundSelect.options[groundSelect.selectedIndex];
        const selectedVenue = venueSelect.options[venueSelect.selectedIndex];
        const selectedSport = sportSelect.options[sportSelect.selectedIndex];
        
        if (selectedGround.value && selectedVenue.value && selectedSport.value) {
            const hourlyRate = parseFloat(selectedGround.textContent.match(/₹([\d,]+)/)[1].replace(',', ''));
            const duration = calculateDuration(startTime, endTime);
            const totalAmount = hourlyRate * duration;
            
            document.getElementById('booking-summary').innerHTML = `
                <div class="mb-3">
                    <strong>Venue:</strong><br>
                    <span class="text-muted">${selectedVenue.textContent}</span>
                </div>
                <div class="mb-3">
                    <strong>Ground:</strong><br>
                    <span class="text-muted">${selectedGround.textContent.split(' - ')[0]}</span>
                </div>
                <div class="mb-3">
                    <strong>Sport:</strong><br>
                    <span class="text-muted">${selectedSport.textContent}</span>
                </div>
                <div class="mb-3">
                    <strong>Date & Time:</strong><br>
                    <span class="text-muted">${date}<br>${startTime} - ${endTime}</span>
                </div>
                <div class="mb-3">
                    <strong>Duration:</strong><br>
                    <span class="text-muted">${duration} hour(s)</span>
                </div>
                <hr>
                <div class="mb-3">
                    <strong>Total Amount:</strong><br>
                    <span class="h5 text-primary">₹${totalAmount.toFixed(2)}</span>
                </div>
            `;
        }
    }

    function calculateDuration(startTime, endTime) {
        const start = new Date(`2000-01-01 ${startTime}`);
        const end = new Date(`2000-01-01 ${endTime}`);
        return (end - start) / (1000 * 60 * 60);
    }

    // Event listeners
    venueSelect.addEventListener('change', loadGrounds);
    groundSelect.addEventListener('change', loadSports);
    sportSelect.addEventListener('change', updateSummary);
    dateInput.addEventListener('change', checkAvailability);
    startTimeInput.addEventListener('change', checkAvailability);
    endTimeInput.addEventListener('change', checkAvailability);

    // Player management
    document.getElementById('add-player').addEventListener('click', function() {
        const playerDetails = document.getElementById('player-details');
        const newRow = document.createElement('div');
        newRow.className = 'row player-row mb-2';
        newRow.innerHTML = `
            <div class="col-md-6">
                <input type="text" class="form-control" name="player_details[${playerCount}][name]" placeholder="Player name">
            </div>
            <div class="col-md-5">
                <input type="text" class="form-control" name="player_details[${playerCount}][phone]" placeholder="Phone number">
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-outline-danger btn-sm remove-player">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `;
        playerDetails.appendChild(newRow);
        playerCount++;
        updateRemoveButtons();
    });

    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-player') || e.target.parentElement.classList.contains('remove-player')) {
            const row = e.target.closest('.player-row');
            row.remove();
            updateRemoveButtons();
        }
    });

    function updateRemoveButtons() {
        const removeButtons = document.querySelectorAll('.remove-player');
        removeButtons.forEach((button, index) => {
            button.disabled = removeButtons.length === 1;
        });
    }

    // Initialize
    if (venueSelect.value) {
        loadGrounds();
        if (groundSelect.value) {
            loadSports();
        }
    }
});
</script>
@endpush
@endsection
