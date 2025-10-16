@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>
                    <i class="fas fa-building me-2"></i>
                    Venue Management
                </h1>
                <div>
                    <a href="{{ route('admin.venues.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Add Venue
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
                    <h5 class="mb-0">All Venues ({{ $venues->total() }})</h5>
                </div>
                <div class="card-body">
                    @if($venues->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Location</th>
                                        <th>Grounds</th>
                                        <th>Operating Hours</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($venues as $venue)
                                    <tr>
                                        <td>#{{ $venue->id }}</td>
                                        <td>
                                            <div>
                                                <strong>{{ $venue->name }}</strong>
                                                @if($venue->description)
                                                    <br><small class="text-muted">{{ Str::limit($venue->description, 50) }}</small>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <div>{{ $venue->city }}, {{ $venue->state }}</div>
                                            <small class="text-muted">{{ $venue->address }}</small>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ $venue->grounds_count }} grounds</span>
                                        </td>
                                        <td>
                                            {{ $venue->opening_time }} - {{ $venue->closing_time }}
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $venue->is_active ? 'success' : 'danger' }}">
                                                {{ $venue->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('admin.venues.show', $venue) }}" 
                                                   class="btn btn-sm btn-outline-primary" title="View Details">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.venues.edit', $venue) }}" 
                                                   class="btn btn-sm btn-outline-warning" title="Edit Venue">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('admin.venues.destroy', $venue) }}" 
                                                      method="POST" class="d-inline"
                                                      onsubmit="return confirm('Are you sure you want to delete this venue?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Venue">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center mt-4">
                            {{ $venues->links() }}
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-building text-muted mb-3" style="font-size: 3rem;"></i>
                            <h5>No venues found</h5>
                            <p class="text-muted">Start by adding your first venue.</p>
                            <a href="{{ route('admin.venues.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Add First Venue
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
