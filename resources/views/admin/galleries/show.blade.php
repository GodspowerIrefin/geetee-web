@extends('layouts.admin')

@section('title', 'Gallery Image Details')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Gallery Image Details</h3>
                    <div>
                        <a href="{{ route('admin.galleries.edit', $gallery) }}" class="btn btn-warning mr-2">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <button type="button" class="btn btn-danger mr-2" data-toggle="modal" data-target="#deleteModal">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                        <a href="{{ route('admin.galleries.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Gallery
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="row">
                        <!-- Main Image Display -->
                        <div class="col-md-8">
                            @if($gallery->image)
                                <div class="text-center mb-4">
                                    <img src="{{ Storage::url($gallery->image) }}" 
                                         alt="{{ $gallery->alt_text ?: $gallery->title }}" 
                                         class="img-fluid rounded shadow" 
                                         style="max-height: 600px;">
                                </div>
                            @else
                                <div class="text-center mb-4 p-5 bg-light rounded">
                                    <i class="fas fa-image fa-4x text-muted mb-3"></i>
                                    <p class="text-muted">No image available</p>
                                </div>
                            @endif

                            <!-- Image Information -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <h4 class="text-primary">{{ $gallery->title ?: 'Untitled Image' }}</h4>
                                    @if($gallery->category)
                                        <p class="mb-2">
                                            <span class="badge bg-primary">{{ $gallery->category }}</span>
                                        </p>
                                    @endif
                                </div>
                                <div class="col-md-6 text-right">
                                    <span class="badge bg-{{ $gallery->status == 'active' ? 'success' : 'secondary' }} bglg">
                                        {{ ucfirst($gallery->status) }}
                                    </span>
                                    @if($gallery->is_featured)
                                        <br><span class="badge bg-warning mt-1">Featured</span>
                                    @endif
                                    @if($gallery->sort_order)
                                        <br><small class="text-muted">Sort Order: {{ $gallery->sort_order }}</small>
                                    @endif
                                </div>
                            </div>

                            @if($gallery->description)
                            <div class="mb-4">
                                <h5>Description</h5>
                                <div class="border p-3 rounded bg-light">
                                    {!! nl2br(e($gallery->description)) !!}
                                </div>
                            </div>
                            @endif

                            @if($gallery->alt_text)
                            <div class="mb-4">
                                <h5>Alt Text</h5>
                                <p class="text-muted">{{ $gallery->alt_text }}</p>
                            </div>
                            @endif

                            <!-- SEO Information -->
                            @if($gallery->meta_title || $gallery->meta_description || $gallery->meta_keywords)
                            <div class="mb-4">
                                <h5>SEO Information</h5>
                                <div class="card">
                                    <div class="card-body">
                                        @if($gallery->meta_title)
                                        <div class="mb-3">
                                            <strong>Meta Title:</strong>
                                            <p class="mb-0">{{ $gallery->meta_title }}</p>
                                        </div>
                                        @endif
                                        
                                        @if($gallery->meta_description)
                                        <div class="mb-3">
                                            <strong>Meta Description:</strong>
                                            <p class="mb-0">{{ $gallery->meta_description }}</p>
                                        </div>
                                        @endif
                                        
                                        @if($gallery->meta_keywords)
                                        <div class="mb-0">
                                            <strong>Meta Keywords:</strong>
                                            <p class="mb-0">
                                                @foreach(explode(',', $gallery->meta_keywords) as $keyword)
                                                    <span class="badge bg-info mr-1">{{ trim($keyword) }}</span>
                                                @endforeach
                                            </p>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>

                        <!-- Sidebar -->
                        <div class="col-md-4">
                            <!-- Image Information -->
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="card-title mb-0">Image Information</h6>
                                </div>
                                <div class="card-body">
                                    <table class="table table-sm table-borderless">
                                        <tr>
                                            <td><strong>ID:</strong></td>
                                            <td>{{ $gallery->id }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Status:</strong></td>
                                            <td>
                                                <span class="badge bg-{{ $gallery->status == 'active' ? 'success' : 'secondary' }}">
                                                    {{ ucfirst($gallery->status) }}
                                                </span>
                                            </td>
                                        </tr>
                                        @if($gallery->category)
                                        <tr>
                                            <td><strong>Category:</strong></td>
                                            <td>{{ $gallery->category }}</td>
                                        </tr>
                                        @endif
                                        @if($gallery->sort_order)
                                        <tr>
                                            <td><strong>Sort Order:</strong></td>
                                            <td>{{ $gallery->sort_order }}</td>
                                        </tr>
                                        @endif
                                        <tr>
                                            <td><strong>Featured:</strong></td>
                                            <td>
                                                @if($gallery->is_featured)
                                                    <span class="badge bg-warning">Yes</span>
                                                @else
                                                    <span class="badge bg-secondary">No</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Created:</strong></td>
                                            <td>{{ $gallery->created_at->format('M d, Y H:i') }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Updated:</strong></td>
                                            <td>{{ $gallery->updated_at->format('M d, Y H:i') }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>

                            <!-- Image File Information -->
                            @if($gallery->image)
                            <div class="card mt-3">
                                <div class="card-header">
                                    <h6 class="card-title mb-0">File Information</h6>
                                </div>
                                <div class="card-body">
                                    @php
                                        $imagePath = Storage::path($gallery->image);
                                        $imageUrl = Storage::url($gallery->image);
                                        $fileSize = file_exists($imagePath) ? filesize($imagePath) : 0;
                                        $imageInfo = file_exists($imagePath) ? getimagesize($imagePath) : null;
                                    @endphp
                                    <table class="table table-sm table-borderless">
                                        <tr>
                                            <td><strong>File Name:</strong></td>
                                            <td>{{ basename($gallery->image) }}</td>
                                        </tr>
                                        @if($fileSize > 0)
                                        <tr>
                                            <td><strong>File Size:</strong></td>
                                            <td>{{ number_format($fileSize / 1024, 2) }} KB</td>
                                        </tr>
                                        @endif
                                        @if($imageInfo)
                                        <tr>
                                            <td><strong>Dimensions:</strong></td>
                                            <td>{{ $imageInfo[0] }} × {{ $imageInfo[1] }} px</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Type:</strong></td>
                                            <td>{{ strtoupper(pathinfo($gallery->image, PATHINFO_EXTENSION)) }}</td>
                                        </tr>
                                        @endif
                                        <tr>
                                            <td><strong>URL:</strong></td>
                                            <td>
                                                <a href="{{ $imageUrl }}" target="_blank" class="btn btn-sm btn-primary">
                                                    <i class="fas fa-external-link-alt"></i> View Full Size
                                                </a>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            @endif

                            <!-- Quick Actions -->
                            <div class="card mt-3">
                                <div class="card-header">
                                    <h6 class="card-title mb-0">Quick Actions</h6>
                                </div>
                                <div class="card-body">
                                    <div class="d-grid gap-2">
                                        <a href="{{ route('admin.galleries.edit', $gallery) }}" class="btn btn-warning btn-sm mb-2">
                                            <i class="fas fa-edit"></i> Edit Image
                                        </a>
                                        
                                        @if($gallery->status == 'active')
                                            <form action="{{ route('admin.galleries.update', $gallery) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="status" value="inactive">
                                                <button type="submit" class="btn btn-secondary btn-sm mb-2 w-100">
                                                    <i class="fas fa-eye-slash"></i> Deactivate
                                                </button>
                                            </form>
                                        @else
                                            <form action="{{ route('admin.galleries.update', $gallery) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="status" value="active">
                                                <button type="submit" class="btn btn-success btn-sm mb-2 w-100">
                                                    <i class="fas fa-eye"></i> Activate
                                                </button>
                                            </form>
                                        @endif
                                        
                                        @if(!$gallery->is_featured)
                                            <form action="{{ route('admin.galleries.update', $gallery) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="is_featured" value="1">
                                                <button type="submit" class="btn btn-warning btn-sm mb-2 w-100">
                                                    <i class="fas fa-star"></i> Mark as Featured
                                                </button>
                                            </form>
                                        @else
                                            <form action="{{ route('admin.galleries.update', $gallery) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="is_featured" value="0">
                                                <button type="submit" class="btn btn-warning btn-sm mb-2 w-100">
                                                    <i class="fas fa-star-o"></i> Remove Featured
                                                </button>
                                            </form>
                                        @endif
                                        
                                        <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#deleteModal">
                                            <i class="fas fa-trash"></i> Delete Image
                                        </button>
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

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Confirm Delete</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this gallery image?</p>
                @if($gallery->title)
                    <p><strong>Title:</strong> {{ $gallery->title }}</p>
                @endif
                <p class="text-danger"><small>This action cannot be undone and will permanently delete the image file.</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form action="{{ route('admin.galleries.destroy', $gallery) }}" method="POST" class="d-inline" id="delete-form">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Delete Image
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Handle delete form submission
    $('#delete-form').on('submit', function(e) {
        e.preventDefault();
        
        const form = $(this);
        const submitBtn = form.find('button[type="submit"]');
        const originalText = submitBtn.html();
        
        submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Deleting...');
        
        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: form.serialize(),
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    $('#deleteModal').modal('hide');
                    if (response.redirect) {
                        window.location.href = response.redirect;
                    }
                }
            },
            error: function(xhr) {
                toastr.error('An error occurred. Please try again.');
            },
            complete: function() {
                submitBtn.prop('disabled', false).html(originalText);
            }
        });
    });
    
    // Handle quick action forms
    $('form[action*="update"]').on('submit', function(e) {
        e.preventDefault();
        
        const form = $(this);
        const submitBtn = form.find('button[type="submit"]');
        const originalText = submitBtn.html();
        
        submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Updating...');
        
        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: form.serialize(),
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    if (response.redirect) {
                        window.location.href = response.redirect;
                    } else {
                        location.reload();
                    }
                }
            },
            error: function(xhr) {
                toastr.error('An error occurred. Please try again.');
            },
            complete: function() {
                submitBtn.prop('disabled', false).html(originalText);
            }
        });
    });
});
</script>
@endpush

@push('styles')
<style>
.bglg {
    font-size: 0.9rem;
    padding: 0.5rem 0.75rem;
}

.d-grid {
    display: grid;
}

.gap-2 {
    gap: 0.5rem;
}
</style>
@endpush