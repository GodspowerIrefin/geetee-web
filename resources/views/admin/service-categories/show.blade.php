@extends('layouts.admin')

@section('title', 'Service Category: ' . $serviceCategory->name)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Service Category: {{ $serviceCategory->name }}</h3>
                    <div>
                        <a href="{{ route('admin.service-categories.edit', $serviceCategory) }}" class="btn btn-warning mr-2">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="{{ route('admin.service-categories.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Categories
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="info-box">
                                        <span class="info-box-icon bg-info">
                                            @if($serviceCategory->icon)
                                                <i class="{{ $serviceCategory->icon }}"></i>
                                            @else
                                                <i class="fas fa-folder"></i>
                                            @endif
                                        </span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Category Name</span>
                                            <span class="info-box-number">{{ $serviceCategory->name }}</span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="info-box">
                                        <span class="info-box-icon bg-success">
                                            <i class="fas fa-link"></i>
                                        </span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Slug</span>
                                            <span class="info-box-number">{{ $serviceCategory->slug }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @if($serviceCategory->description)
                            <div class="card mt-3">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Description</h5>
                                </div>
                                <div class="card-body">
                                    <p class="mb-0">{{ $serviceCategory->description }}</p>
                                </div>
                            </div>
                            @endif

                            <div class="card mt-3">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Associated Services ({{ $serviceCategory->services()->count() }})</h5>
                                </div>
                                <div class="card-body">
                                    @if($serviceCategory->services()->count() > 0)
                                        <div class="table-responsive">
                                            <table class="table table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>Name</th>
                                                        <th>Slug</th>
                                                        <th>Status</th>
                                                        <th>Sort Order</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($serviceCategory->services()->orderBy('sort_order')->get() as $service)
                                                    <tr>
                                                        <td>{{ $service->title }}</td>
                                                        <td><code>{{ $service->slug }}</code></td>
                                                        <td>
                                                            @if($service->status)
                                                                <span class="badge badge-success">Active</span>
                                                            @else
                                                                <span class="badge badge-danger">Inactive</span>
                                                            @endif
                                                        </td>
                                                        <td>{{ $service->sort_order }}</td>
                                                        <td>
                                                            <a href="{{ route('admin.services.show', $service) }}" class="btn btn-sm btn-info">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                            <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-sm btn-warning">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @else
                                        <div class="text-center py-4">
                                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                            <p class="text-muted">No services assigned to this category yet.</p>
                                            <a href="{{ route('admin.services.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus"></i> Add New Service
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="card-title mb-0">Category Details</h6>
                                </div>
                                <div class="card-body">
                                    <table class="table table-sm">
                                        <tr>
                                            <td><strong>Status:</strong></td>
                                            <td>
                                                @if($serviceCategory->status)
                                                    <span class="badge badge-success">Active</span>
                                                @else
                                                    <span class="badge badge-danger">Inactive</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Sort Order:</strong></td>
                                            <td>{{ $serviceCategory->sort_order }}</td>
                                        </tr>
                                        @if($serviceCategory->icon)
                                        <tr>
                                            <td><strong>Icon:</strong></td>
                                            <td>
                                                <i class="{{ $serviceCategory->icon }}"></i> 
                                                <code>{{ $serviceCategory->icon }}</code>
                                            </td>
                                        </tr>
                                        @endif
                                        <tr>
                                            <td><strong>Services Count:</strong></td>
                                            <td>{{ $serviceCategory->services()->count() }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Active Services:</strong></td>
                                            <td>{{ $serviceCategory->activeServices()->count() }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Created:</strong></td>
                                            <td>{{ $serviceCategory->created_at->format('M d, Y H:i') }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Updated:</strong></td>
                                            <td>{{ $serviceCategory->updated_at->format('M d, Y H:i') }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>

                            <div class="card mt-3">
                                <div class="card-header">
                                    <h6 class="card-title mb-0">Quick Actions</h6>
                                </div>
                                <div class="card-body">
                                    <div class="d-grid gap-2">
                                        <a href="{{ route('admin.service-categories.edit', $serviceCategory) }}" class="btn btn-warning btn-block">
                                            <i class="fas fa-edit"></i> Edit Category
                                        </a>
                                        
                                        <form action="{{ route('admin.service-categories.toggle-status', $serviceCategory) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-{{ $serviceCategory->status ? 'secondary' : 'success' }} btn-block">
                                                <i class="fas fa-{{ $serviceCategory->status ? 'eye-slash' : 'eye' }}"></i>
                                                {{ $serviceCategory->status ? 'Deactivate' : 'Activate' }}
                                            </button>
                                        </form>

                                        @if($serviceCategory->services()->count() == 0)
                                        <form action="{{ route('admin.service-categories.destroy', $serviceCategory) }}" method="POST" 
                                              onsubmit="return confirm('Are you sure you want to delete this category?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-block">
                                                <i class="fas fa-trash"></i> Delete Category
                                            </button>
                                        </form>
                                        @else
                                        <button type="button" class="btn btn-danger btn-block" disabled title="Cannot delete category with associated services">
                                            <i class="fas fa-trash"></i> Delete Category
                                        </button>
                                        <small class="text-muted">Cannot delete category with associated services</small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection