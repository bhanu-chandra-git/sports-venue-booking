@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>
                    <i class="fas fa-edit me-2"></i>
                    Edit Sport: {{ $sport->name }}
                </h1>
                <a href="{{ route('admin.sports.show', $sport) }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back to Sport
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
                    <form action="{{ route('admin.sports.update', $sport) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Sport Name *</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name', $sport->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <div class="form-check mt-4">
                                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                                               value="1" {{ old('is_active', $sport->is_active) ? 'checked' : '' }}>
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
                                      id="description" name="description" rows="3">{{ old('description', $sport->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="icon" class="form-label">Icon Class</label>
                            <input type="text" class="form-control @error('icon') is-invalid @enderror" 
                                   id="icon" name="icon" value="{{ old('icon', $sport->icon) }}" 
                                   placeholder="e.g., fa-futbol, fa-basketball-ball">
                            <div class="form-text">
                                Use Font Awesome icon classes. Preview: 
                                <i id="icon-preview" class="fas {{ $sport->icon ?? 'fa-running' }}"></i>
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
                                           id="min_players" name="min_players" value="{{ old('min_players', $sport->min_players) }}" 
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
                                           id="max_players" name="max_players" value="{{ old('max_players', $sport->max_players) }}" min="1">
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
                                           id="duration_minutes" name="duration_minutes" value="{{ old('duration_minutes', $sport->duration_minutes) }}" 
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
                                Update Sport
                            </button>
                            <a href="{{ route('admin.sports.show', $sport) }}" class="btn btn-outline-secondary">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Sport Summary -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Sport Summary</h5>
                </div>
                <div class="card-body text-center">
                    <i class="fas {{ $sport->icon ?? 'fa-running' }} text-primary mb-3" style="font-size: 3rem;"></i>
                    
                    <div class="mb-3">
                        <strong>Sport ID:</strong><br>
                        <span class="text-muted">#{{ $sport->id }}</span>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Available Grounds:</strong><br>
                        <span class="text-muted">{{ $sport->grounds_count }}</span>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Total Bookings:</strong><br>
                        <span class="text-muted">{{ $sport->bookings->count() }}</span>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Active Bookings:</strong><br>
                        <span class="text-muted">{{ $sport->bookings->whereIn('status', ['confirmed', 'pending'])->count() }}</span>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Total Revenue:</strong><br>
                        <span class="text-muted">₹{{ number_format($sport->bookings->where('status', 'confirmed')->sum('total_amount'), 2) }}</span>
                    </div>
                </div>
            </div>

            <div class="card mt-4">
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
                    <h5 class="mb-0">Danger Zone</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">Permanently delete this sport and all associated data.</p>
                    
                    @if($sport->bookings->whereIn('status', ['confirmed', 'pending'])->count() > 0)
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Cannot delete sport with active bookings.
                        </div>
                    @else
                        <form action="{{ route('admin.sports.destroy', $sport) }}" method="POST" 
                              onsubmit="return confirm('Are you sure you want to delete this sport? This action cannot be undone.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash me-2"></i>
                                Delete Sport
                            </button>
                        </form>
                    @endif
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
