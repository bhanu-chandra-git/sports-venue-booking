@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>
                    <i class="fas fa-plus-circle me-2"></i>
                    Add New Sport
                </h1>
                <a href="{{ route('admin.sports.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back to Sports
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Sport Information</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.sports.store') }}" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Sport Name *</label>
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
                                            Active Sport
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
                            <label for="icon" class="form-label">Icon Class</label>
                            <input type="text" class="form-control @error('icon') is-invalid @enderror" 
                                   id="icon" name="icon" value="{{ old('icon') }}" 
                                   placeholder="e.g., fa-futbol, fa-basketball-ball">
                            <div class="form-text">
                                Use Font Awesome icon classes. Preview: 
                                <i id="icon-preview" class="fas fa-running"></i>
                            </div>
                            @error('icon')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="min_players" class="form-label">Minimum Players *</label>
                                    <input type="number" class="form-control @error('min_players') is-invalid @enderror" 
                                           id="min_players" name="min_players" value="{{ old('min_players', 1) }}" 
                                           min="1" required>
                                    @error('min_players')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="max_players" class="form-label">Maximum Players</label>
                                    <input type="number" class="form-control @error('max_players') is-invalid @enderror" 
                                           id="max_players" name="max_players" value="{{ old('max_players') }}" min="1">
                                    <div class="form-text">Leave empty for no limit</div>
                                    @error('max_players')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="duration_minutes" class="form-label">Default Duration (minutes) *</label>
                                    <input type="number" class="form-control @error('duration_minutes') is-invalid @enderror" 
                                           id="duration_minutes" name="duration_minutes" value="{{ old('duration_minutes', 60) }}" 
                                           min="15" max="480" required>
                                    @error('duration_minutes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>
                                Create Sport
                            </button>
                            <a href="{{ route('admin.sports.index') }}" class="btn btn-outline-secondary">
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
                    <h5 class="mb-0">Popular Sports Icons</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-4 mb-3">
                            <i class="fas fa-futbol fa-2x text-primary"></i>
                            <br><small>fa-futbol</small>
                        </div>
                        <div class="col-4 mb-3">
                            <i class="fas fa-basketball-ball fa-2x text-primary"></i>
                            <br><small>fa-basketball-ball</small>
                        </div>
                        <div class="col-4 mb-3">
                            <i class="fas fa-table-tennis fa-2x text-primary"></i>
                            <br><small>fa-table-tennis</small>
                        </div>
                        <div class="col-4 mb-3">
                            <i class="fas fa-baseball-ball fa-2x text-primary"></i>
                            <br><small>fa-baseball-ball</small>
                        </div>
                        <div class="col-4 mb-3">
                            <i class="fas fa-volleyball-ball fa-2x text-primary"></i>
                            <br><small>fa-volleyball-ball</small>
                        </div>
                        <div class="col-4 mb-3">
                            <i class="fas fa-running fa-2x text-primary"></i>
                            <br><small>fa-running</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">Guidelines</h5>
                </div>
                <div class="card-body">
                    <h6>Player Count</h6>
                    <p class="small text-muted">
                        Set realistic minimum and maximum player counts for the sport.
                    </p>
                    
                    <h6>Duration</h6>
                    <p class="small text-muted">
                        Default booking duration in minutes. Users can adjust this when booking.
                    </p>
                    
                    <h6>Icons</h6>
                    <p class="small text-muted">
                        Use Font Awesome 6 icon classes for consistent styling.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const iconInput = document.getElementById('icon');
    const iconPreview = document.getElementById('icon-preview');
    
    iconInput.addEventListener('input', function() {
        const iconClass = this.value || 'fa-running';
        iconPreview.className = `fas ${iconClass}`;
    });
});
</script>
@endpush
@endsection
