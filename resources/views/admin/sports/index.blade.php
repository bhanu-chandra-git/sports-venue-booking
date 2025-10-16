@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>
                    <i class="fas fa-running me-2"></i>
                    Sports Management
                </h1>
                <div>
                    <a href="{{ route('admin.sports.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Add Sport
                    </a>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">All Sports ({{ $sports->total() }})</h5>
                </div>
                <div class="card-body">
                    @if($sports->count() > 0)
                        <div class="row">
                            @foreach($sports as $sport)
                            <div class="col-lg-4 col-md-6 mb-4">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <div class="text-center">
                                                <i class="fas {{ $sport->icon ?? 'fa-running' }} text-primary mb-2" style="font-size: 2rem;"></i>
                                                <h5 class="card-title">{{ $sport->name }}</h5>
                                            </div>
                                            <span class="badge bg-{{ $sport->is_active ? 'success' : 'danger' }}">
                                                {{ $sport->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </div>
                                        
                                        @if($sport->description)
                                            <p class="card-text text-muted">{{ Str::limit($sport->description, 100) }}</p>
                                        @endif
                                        
                                        <div class="row text-center mb-3">
                                            <div class="col-4">
                                                <small class="text-muted d-block">Min Players</small>
                                                <strong>{{ $sport->min_players }}</strong>
                                            </div>
                                            <div class="col-4">
                                                <small class="text-muted d-block">Max Players</small>
                                                <strong>{{ $sport->max_players ?? 'N/A' }}</strong>
                                            </div>
                                            <div class="col-4">
                                                <small class="text-muted d-block">Duration</small>
                                                <strong>{{ $sport->duration_minutes }}m</strong>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer bg-transparent">
                                        <div class="btn-group w-100" role="group">
                                            <a href="{{ route('admin.sports.show', $sport) }}" 
                                               class="btn btn-outline-primary btn-sm">
                                                <i class="fas fa-eye"></i> View
                                            </a>
                                            <a href="{{ route('admin.sports.edit', $sport) }}" 
                                               class="btn btn-outline-warning btn-sm">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <form action="{{ route('admin.sports.destroy', $sport) }}" 
                                                  method="POST" class="d-inline"
                                                  onsubmit="return confirm('Are you sure you want to delete this sport?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center mt-4">
                            {{ $sports->links() }}
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-running text-muted mb-3" style="font-size: 3rem;"></i>
                            <h5>No sports found</h5>
                            <p class="text-muted">Start by adding your first sport.</p>
                            <a href="{{ route('admin.sports.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Add First Sport
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
