@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>
                    <i class="fas fa-map me-2"></i>
                    Ground Management
                </h1>
                <div>
                    <a href="{{ route('admin.grounds.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Add Ground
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
                    <h5 class="mb-0">All Grounds ({{ $grounds->total() }})</h5>
                </div>
                <div class="card-body">
                    @if($grounds->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Venue</th>
                                        <th>Sports</th>
                                        <th>Hourly Rate</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($grounds as $ground)
                                    <tr>
                                        <td>#{{ $ground->id }}</td>
                                        <td>
                                            <div>
                                                <strong>{{ $ground->name }}</strong>
                                                @if($ground->description)
                                                    <br><small class="text-muted">{{ Str::limit($ground->description, 50) }}</small>
                                                @endif
                                            </div>
                                        </td>
                                        <td>{{ $ground->venue->name }}</td>
                                        <td>
                                            @foreach($ground->sports as $sport)
                                                <span class="badge bg-info me-1">
                                                    <i class="fas {{ $sport->icon ?? 'fa-running' }} me-1"></i>
                                                    {{ $sport->name }}
                                                </span>
                                            @endforeach
                                        </td>
                                        <td>₹{{ number_format($ground->hourly_rate, 2) }}</td>
                                        <td>
                                            <span class="badge bg-{{ $ground->is_active ? 'success' : 'danger' }}">
                                                {{ $ground->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('admin.grounds.show', $ground) }}" 
                                                   class="btn btn-sm btn-outline-primary" title="View Details">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.grounds.edit', $ground) }}" 
                                                   class="btn btn-sm btn-outline-warning" title="Edit Ground">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('admin.grounds.destroy', $ground) }}" 
                                                      method="POST" class="d-inline"
                                                      onsubmit="return confirm('Are you sure you want to delete this ground?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Ground">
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
                            {{ $grounds->links() }}
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-map text-muted mb-3" style="font-size: 3rem;"></i>
                            <h5>No grounds found</h5>
                            <p class="text-muted">Start by adding your first ground.</p>
                            <a href="{{ route('admin.grounds.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Add First Ground
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
