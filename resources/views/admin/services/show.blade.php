@extends('layouts.admin')

@section('title', 'Service Details')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Service Details</h3>
                    <div>
                        <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-warning mr-2">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <button type="button" class="btn btn-danger mr-2" data-toggle="modal" data-target="#deleteModal">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                        <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Services
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="row">
                        <!-- Main Content -->
                        <div class="col-md-8">
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <h4 class="text-primary">{{ $service->title }}</h4>
                                    @if($service->icon)
                                        <p class="text-muted mb-2">
                                            <i class="{{ $service->icon }} mr-2"></i>
                                            Icon: {{ $service->icon }}
                                        </p>
                                    @endif
                                </div>
                                <div class="col-md-6 text-right">
                                    <span class="badge bg-{{ $service->status ? 'success' : 'secondary' }} bglg">
                                        {{ $service->status ? 'Active' : 'Inactive' }}
                                    </span>
                                    @if($service->sort_order)
                                        <br><small class="text-muted">Sort Order: {{ $service->sort_order }}</small>
                                    @endif
                                </div>
                            </div>

                            @if($service->short_description)
                            <div class="mb-4">
                                <h5>Short Description</h5>
                                <p class="text-muted">{{ $service->short_description }}</p>
                            </div>
                            @endif

                            <div class="mb-4">
                                <h5>Full Description</h5>
                                <div class="border p-3 rounded bg-light">
                                    {!! nl2br(e($service->description)) !!}
                                </div>
                            </div>

                            @if($service->features)
                                @php
                                    $rawFeatures = $service->features;
                                    if (is_string($rawFeatures)) {
                                        $features = json_decode($rawFeatures, true);
                                        if (!is_array($features)) {
                                            $features = [];
                                        }
                                    } elseif (is_array($rawFeatures)) {
                                        $features = $rawFeatures;
                                    } else {
                                        $features = [];
                                    }
                                @endphp
                                @if(!empty($features))
                                <div class="mb-4">
                                    <h5>Features</h5>
                                    <ul class="list-group">
                                        @foreach($features as $feature)
                                            @if(trim($feature))
                                                <li class="list-group-item d-flex align-items-center">
                                                    <i class="fas fa-check-circle text-success mr-2"></i>
                                                    {{ $feature }}
                                                </li>
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>
                                @endif
                            @endif

                            <!-- SEO Information -->
                            @if($service->meta_title || $service->meta_description || $service->meta_keywords)
                            <div class="mb-4">
                                <h5>SEO Information</h5>
                                <div class="card">
                                    <div class="card-body">
                                        @if($service->meta_title)
                                        <div class="mb-3">
                                            <strong>Meta Title:</strong>
                                            <p class="mb-0">{{ $service->meta_title }}</p>
                                        </div>
                                        @endif
                                        
                                        @if($service->meta_description)
                                        <div class="mb-3">
                                            <strong>Meta Description:</strong>
                                            <p class="mb-0">{{ $service->meta_description }}</p>
                                        </div>
                                        @endif
                                        
                                        @if($service->meta_keywords)
                                        <div class="mb-0">
                                            <strong>Meta Keywords:</strong>
                                            <p class="mb-0">
                                                @foreach(explode(',', $service->meta_keywords) as $keyword)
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
                            @if($service->image)
                            <div class="mb-4">
                                <h5>Service Image</h5>
                                <div class="text-center">
                                    <img src="{{ Storage::url($service->image) }}" 
                                         alt="{{ $service->title }}" 
                                         class="img-fluid rounded shadow">
                                </div>
                            </div>
                            @endif

                            <!-- Service Information -->
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="card-title mb-0">Service Information</h6>
                                </div>
                                <div class="card-body">
                                    <table class="table table-sm table-borderless">
                                        <tr>
                                            <td><strong>ID:</strong></td>
                                            <td>{{ $service->id }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Status:</strong></td>
                                            <td>
                                                <span class="badge bg-{{ $service->status ? 'success' : 'secondary' }}">
                                                    {{ $service->status ? 'Active' : 'Inactive' }}
                                                </span>
                                            </td>
                                        </tr>
                                        @if($service->sort_order)
                                        <tr>
                                            <td><strong>Sort Order:</strong></td>
                                            <td>{{ $service->sort_order }}</td>
                                        </tr>
                                        @endif
                                        <tr>
                                            <td><strong>Created:</strong></td>
                                            <td>{{ $service->created_at->format('M d, Y H:i') }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Updated:</strong></td>
                                            <td>{{ $service->updated_at->format('M d, Y H:i') }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>

                            <!-- Quick Actions -->
                            <div class="card mt-3">
                                <div class="card-header">
                                    <h6 class="card-title mb-0">Quick Actions</h6>
                                </div>
                                <div class="card-body">
                                    <div class="d-grid gap-2">
                                        <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-warning btn-sm mb-2">
                                            <i class="fas fa-edit"></i> Edit Service
                                        </a>
                                        
                                        @if($service->status)
                                            <form action="{{ route('admin.services.update', $service) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="status" value="inactive">
                                                <button type="submit" class="btn btn-secondary btn-sm mb-2 w-100">
                                                    <i class="fas fa-eye-slash"></i> Deactivate
                                                </button>
                                            </form>
                                        @else
                                            <form action="{{ route('admin.services.update', $service) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="status" value="active">
                                                <button type="submit" class="btn btn-success btn-sm mb-2 w-100">
                                                    <i class="fas fa-eye"></i> Activate
                                                </button>
                                            </form>
                                        @endif
                                        
                                        <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#deleteModal">
                                            <i class="fas fa-trash"></i> Delete Service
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
                <p>Are you sure you want to delete the service <strong>"{{ $service->title }}"</strong>?</p>
                <p class="text-danger"><small>This action cannot be undone.</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form action="{{ route('admin.services.destroy', $service) }}" method="POST" class="d-inline" id="delete-form">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Delete Service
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
    
    // Handle quick status change forms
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