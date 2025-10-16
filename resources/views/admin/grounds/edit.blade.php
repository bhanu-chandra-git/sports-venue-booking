@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>
                    <i class="fas fa-edit me-2"></i>
                    Edit Ground: {{ $ground->name }}
                </h1>
                <a href="{{ route('admin.grounds.show', $ground) }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back to Ground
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

                    <form action="{{ route('admin.grounds.update', $ground) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Ground Name *</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name', $ground->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <div class="form-check mt-4">
                                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                                               value="1" {{ old('is_active', $ground->is_active) ? 'checked' : '' }}>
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
                                    <option value="{{ $venue->id }}" {{ old('venue_id', $ground->venue_id) == $venue->id ? 'selected' : '' }}>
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
                                      id="description" name="description" rows="3">{{ old('description', $ground->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="surface_type" class="form-label">Surface Type *</label>
                            <select class="form-select @error('surface_type') is-invalid @enderror" 
                                    id="surface_type" name="surface_type" required>
                                <option value="">Select Surface Type</option>
                                <option value="Natural Grass" {{ old('surface_type', $ground->surface_type) == 'Natural Grass' ? 'selected' : '' }}>Natural Grass</option>
                                <option value="Artificial Turf" {{ old('surface_type', $ground->surface_type) == 'Artificial Turf' ? 'selected' : '' }}>Artificial Turf</option>
                                <option value="Concrete" {{ old('surface_type', $ground->surface_type) == 'Concrete' ? 'selected' : '' }}>Concrete</option>
                                <option value="Wooden" {{ old('surface_type', $ground->surface_type) == 'Wooden' ? 'selected' : '' }}>Wooden</option>
                                <option value="Clay" {{ old('surface_type', $ground->surface_type) == 'Clay' ? 'selected' : '' }}>Clay</option>
                                <option value="Synthetic" {{ old('surface_type', $ground->surface_type) == 'Synthetic' ? 'selected' : '' }}>Synthetic</option>
                                <option value="Rubber" {{ old('surface_type', $ground->surface_type) == 'Rubber' ? 'selected' : '' }}>Rubber</option>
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
                                           id="length" name="length" value="{{ old('length', $ground->length) }}" min="0">
                                    @error('length')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="width" class="form-label">Width (meters)</label>
                                    <input type="number" step="0.01" class="form-control @error('width') is-invalid @enderror" 
                                           id="width" name="width" value="{{ old('width', $ground->width) }}" min="0">
                                    @error('width')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="hourly_rate" class="form-label">Hourly Rate (₹) *</label>
                                    <input type="number" step="0.01" class="form-control @error('hourly_rate') is-invalid @enderror" 
                                           id="hourly_rate" name="hourly_rate" value="{{ old('hourly_rate', $ground->hourly_rate) }}" required min="0">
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
                                               {{ in_array($sport->id, old('available_sports', $ground->available_sports ?? [])) ? 'checked' : '' }}>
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
                                @php
                                    $availableFeatures = ['Floodlights', 'Covered', 'Air Conditioned', 'Equipment Rental', 'Spectator Seating', 'Sound System', 'Scoreboard', 'Changing Rooms'];
                                    $currentFeatures = old('facilities', $ground->facilities ?? []);
                                @endphp
                                @foreach($availableFeatures as $feature)
                                <div class="col-md-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="facilities[]" 
                                               value="{{ $feature }}" id="{{ Str::slug($feature) }}"
                                               {{ in_array($feature, $currentFeatures) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="{{ Str::slug($feature) }}">{{ $feature }}</label>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>
                                Update Ground
                            </button>
                            <a href="{{ route('admin.grounds.show', $ground) }}" class="btn btn-outline-secondary">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Ground Summary -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Ground Summary</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>Ground ID:</strong><br>
                        <span class="text-muted">#{{ $ground->id }}</span>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Current Venue:</strong><br>
                        <span class="text-muted">{{ $ground->venue->name }}</span>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Total Bookings:</strong><br>
                        <span class="text-muted">{{ $ground->bookings->count() }}</span>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Active Bookings:</strong><br>
                        <span class="text-muted">{{ $ground->bookings->whereIn('status', ['confirmed', 'pending'])->count() }}</span>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Total Revenue:</strong><br>
                        <span class="text-muted">₹{{ number_format($ground->bookings->where('status', 'confirmed')->sum('total_amount'), 2) }}</span>
                    </div>
                </div>
            </div>

            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">Danger Zone</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">Permanently delete this ground and all associated data.</p>
                    
                    @if($ground->bookings->whereIn('status', ['confirmed', 'pending'])->count() > 0)
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Cannot delete ground with active bookings.
                        </div>
                    @else
                        <form action="{{ route('admin.grounds.destroy', $ground) }}" method="POST" 
                              onsubmit="return confirm('Are you sure you want to delete this ground? This action cannot be undone.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash me-2"></i>
                                Delete Ground
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
