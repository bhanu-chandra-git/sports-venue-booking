@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>
                    <i class="fas fa-plus-circle me-2"></i>
                    Add New Ground
                </h1>
                <a href="{{ route('admin.grounds.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back to Grounds
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Ground Information</h5>
                </div>
                <div class="card-body">
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Please fix the following errors:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('admin.grounds.store') }}" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Ground Name *</label>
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
                                            Active Ground
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="venue_id" class="form-label">Venue *</label>
                            <select class="form-select @error('venue_id') is-invalid @enderror" 
                                    id="venue_id" name="venue_id" required>
                                <option value="">Select Venue</option>
                                @foreach($venues as $venue)
                                    <option value="{{ $venue->id }}" {{ old('venue_id') == $venue->id ? 'selected' : '' }}>
                                        {{ $venue->name }} - {{ $venue->city }}
                                    </option>
                                @endforeach
                            </select>
                            @error('venue_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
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
                            <label for="surface_type" class="form-label">Surface Type *</label>
                            <select class="form-select @error('surface_type') is-invalid @enderror" 
                                    id="surface_type" name="surface_type" required>
                                <option value="">Select Surface Type</option>
                                <option value="Natural Grass" {{ old('surface_type') == 'Natural Grass' ? 'selected' : '' }}>Natural Grass</option>
                                <option value="Artificial Turf" {{ old('surface_type') == 'Artificial Turf' ? 'selected' : '' }}>Artificial Turf</option>
                                <option value="Concrete" {{ old('surface_type') == 'Concrete' ? 'selected' : '' }}>Concrete</option>
                                <option value="Wooden" {{ old('surface_type') == 'Wooden' ? 'selected' : '' }}>Wooden</option>
                                <option value="Clay" {{ old('surface_type') == 'Clay' ? 'selected' : '' }}>Clay</option>
                                <option value="Synthetic" {{ old('surface_type') == 'Synthetic' ? 'selected' : '' }}>Synthetic</option>
                                <option value="Rubber" {{ old('surface_type') == 'Rubber' ? 'selected' : '' }}>Rubber</option>
                            </select>
                            @error('surface_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="length" class="form-label">Length (meters)</label>
                                    <input type="number" step="0.01" class="form-control @error('length') is-invalid @enderror" 
                                           id="length" name="length" value="{{ old('length') }}" min="0">
                                    @error('length')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="width" class="form-label">Width (meters)</label>
                                    <input type="number" step="0.01" class="form-control @error('width') is-invalid @enderror" 
                                           id="width" name="width" value="{{ old('width') }}" min="0">
                                    @error('width')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="hourly_rate" class="form-label">Hourly Rate (₹) *</label>
                                    <input type="number" step="0.01" class="form-control @error('hourly_rate') is-invalid @enderror" 
                                           id="hourly_rate" name="hourly_rate" value="{{ old('hourly_rate') }}" required min="0">
                                    @error('hourly_rate')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Available Sports *</label>
                            <div class="row">
                                @foreach($sports as $sport)
                                <div class="col-md-4 mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="available_sports[]" 
                                               value="{{ $sport->id }}" id="sport{{ $sport->id }}"
                                               {{ in_array($sport->id, old('available_sports', [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="sport{{ $sport->id }}">
                                            <i class="fas {{ $sport->icon ?? 'fa-running' }} me-1"></i>
                                            {{ $sport->name }}
                                        </label>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            @error('available_sports')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Ground Facilities</label>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="facilities[]" value="Floodlights" id="floodlights"
                                               {{ in_array('Floodlights', old('facilities', [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="floodlights">Floodlights</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="facilities[]" value="Covered" id="covered"
                                               {{ in_array('Covered', old('facilities', [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="covered">Covered</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="facilities[]" value="Air Conditioned" id="ac"
                                               {{ in_array('Air Conditioned', old('facilities', [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="ac">Air Conditioned</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="facilities[]" value="Equipment Rental" id="equipment"
                                               {{ in_array('Equipment Rental', old('facilities', [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="equipment">Equipment Rental</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="facilities[]" value="Spectator Seating" id="seating"
                                               {{ in_array('Spectator Seating', old('facilities', [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="seating">Spectator Seating</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="facilities[]" value="Sound System" id="sound"
                                               {{ in_array('Sound System', old('facilities', [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="sound">Sound System</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="facilities[]" value="Scoreboard" id="scoreboard"
                                               {{ in_array('Scoreboard', old('facilities', [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="scoreboard">Scoreboard</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="facilities[]" value="Changing Rooms" id="changing_rooms"
                                               {{ in_array('Changing Rooms', old('facilities', [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="changing_rooms">Changing Rooms</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>
                                Create Ground
                            </button>
                            <a href="{{ route('admin.grounds.index') }}" class="btn btn-outline-secondary">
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
                    <h6>Sports Selection</h6>
                    <p class="small text-muted">
                        Select all sports that can be played on this ground. Users will only see this ground when booking for selected sports.
                    </p>
                    
                    <h6>Hourly Rate</h6>
                    <p class="small text-muted">
                        Set the base hourly rate for this ground. This will be used to calculate booking costs.
                    </p>
                    
                    <h6>Surface Type</h6>
                    <p class="small text-muted">
                        Choose the appropriate surface type for this ground. This affects which sports can be played.
                    </p>
                    
                    <h6>Dimensions</h6>
                    <p class="small text-muted">
                        Enter the length and width in meters. This helps users understand the ground size.
                    </p>
                    
                    <h6>Facilities</h6>
                    <p class="small text-muted">
                        Select all facilities available for this ground. This helps users choose the right facility.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
