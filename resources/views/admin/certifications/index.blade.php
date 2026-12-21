@extends('layouts.admin')

@section('title', 'Certifications Management')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Certifications Management</h3>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.certifications.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add Certification
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Filters -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <form method="GET" action="{{ route('admin.certifications.index') }}" class="row g-3">
                                <div class="col-md-4">
                                    <input type="text" name="search" class="form-control" placeholder="Search certifications..." value="{{ request('search') }}">
                                </div>
                                <div class="col-md-2">
                                    <select name="status" class="form-select">
                                        <option value="">All Status</option>
                                        <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <button type="submit" class="btn btn-outline-primary">
                                        <i class="fas fa-search"></i> Filter
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Certifications Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Image</th>
                                    <th>Title</th>
                                    <th>Issuer</th>
                                    <th>Issue Date</th>
                                    <th>Expiry Date</th>
                                    <th>Status</th>
                                    <th>Sort Order</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($certifications as $certification)
                                    <tr>
                                        <td>
                                            @if($certification->image_path)
                                                <img src="{{ asset('storage/' . $certification->image_path) }}" 
                                                     alt="{{ $certification->title }}" 
                                                     class="img-thumbnail" 
                                                     style="width: 60px; height: 60px; object-fit: cover;">
                                            @else
                                                <div class="bg-light d-flex align-items-center justify-content-center" 
                                                     style="width: 60px; height: 60px;">
                                                    <i class="fas fa-certificate text-muted"></i>
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            <strong>{{ $certification->title }}</strong>
                                            @if($certification->certificate_number)
                                                <br><small class="text-muted">#{{ $certification->certificate_number }}</small>
                                            @endif
                                        </td>
                                        <td>{{ $certification->issuer }}</td>
                                        <td>
                                            @if($certification->issue_date)
                                                {{ $certification->issue_date->format('M d, Y') }}
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($certification->expiry_date)
                                                {{ $certification->expiry_date->format('M d, Y') }}
                                                @if($certification->expiry_date->isPast())
                                                    <span class="badge bg-danger ms-1">Expired</span>
                                                @endif
                                            @else
                                                <span class="text-muted">No Expiry</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge {{ $certification->status ? 'bg-success' : 'bg-secondary' }}">
                                                {{ $certification->status ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>{{ $certification->sort_order }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('admin.certifications.show', $certification) }}" 
                                                   class="btn btn-sm btn-outline-info" title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.certifications.edit', $certification) }}" 
                                                   class="btn btn-sm btn-outline-primary" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('admin.certifications.destroy', $certification) }}" 
                                                      method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                            title="Delete" 
                                                            onclick="return confirm('Are you sure you want to delete this certification?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="fas fa-certificate fa-3x mb-3"></i>
                                                <p>No certifications found.</p>
                                                <a href="{{ route('admin.certifications.create') }}" class="btn btn-primary">
                                                    <i class="fas fa-plus"></i> Add First Certification
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($certifications->hasPages())
                        <div class="d-flex justify-content-center mt-4">
                            {{ $certifications->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection