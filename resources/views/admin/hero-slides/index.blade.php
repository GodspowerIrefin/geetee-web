@extends('layouts.admin')

@section('title', 'Hero Slides Management')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Hero Slides Management</h3>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.hero-slides.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add Hero Slide
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Hero Slides Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Sort Order</th>
                                    <th>Image</th>
                                    <th>Title</th>
                                    <th>Subtitle</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($heroSlides as $slide)
                                    <tr>
                                        <td>
                                            <span class="badge bg-secondary">{{ $slide->sort_order }}</span>
                                        </td>
                                        <td>
                                            @if($slide->background_image)
                                                <img src="{{ asset('storage/' . $slide->background_image) }}" 
                                                     alt="Hero Image" 
                                                     class="img-thumbnail" 
                                                     style="width: 80px; height: 50px; object-fit: cover;">
                                            @else
                                                <span class="text-muted">No image</span>
                                            @endif
                                        </td>
                                        <td>
                                            <strong>{{ Str::limit($slide->title, 30) }}</strong>
                                        </td>
                                        <td>{{ Str::limit($slide->subtitle, 30) }}</td>
                                        <td>
                                            @if($slide->is_active)
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-danger">Inactive</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('admin.hero-slides.show', $slide) }}" 
                                                   class="btn btn-sm btn-outline-info" title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.hero-slides.edit', $slide) }}" 
                                                   class="btn btn-sm btn-outline-warning" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('admin.hero-slides.destroy', $slide) }}" 
                                                      method="POST" 
                                                      class="d-inline"
                                                      onsubmit="return confirm('Are you sure you want to delete this hero slide?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="fas fa-images fa-3x mb-3"></i>
                                                <p>No hero slides found.</p>
                                                <a href="{{ route('admin.hero-slides.create') }}" class="btn btn-primary">
                                                    <i class="fas fa-plus"></i> Create First Hero Slide
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection