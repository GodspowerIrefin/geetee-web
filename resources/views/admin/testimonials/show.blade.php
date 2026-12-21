@extends('layouts.admin')

@section('title', 'View Testimonial')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">Testimonial Details</h4>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit me-1"></i> Edit
                        </a>
                        <a href="{{ route('admin.testimonials.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Back to List
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Profile Image and Status -->
                        <div class="col-md-4 mb-4">
                            <div class="text-center">
                                @if($testimonial->image)
                                    <img src="{{ asset('storage/' . $testimonial->image) }}" 
                                         alt="{{ $testimonial->name }}" 
                                         class="img-fluid rounded-circle mb-3" 
                                         style="width: 200px; height: 200px; object-fit: cover;">
                                @else
                                    <div class="bg-secondary rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" 
                                         style="width: 200px; height: 200px;">
                                        <i class="fas fa-user fa-5x text-white"></i>
                                    </div>
                                @endif
                                
                                <div class="mb-3">
                                    @if($testimonial->status)
                                        <span class="badge bg-success fs-6">Active</span>
                                    @else
                                        <span class="badge bg-danger fs-6">Inactive</span>
                                    @endif
                                    
                                    @if($testimonial->featured)
                                        <span class="badge bg-warning text-dark fs-6 ms-2">Featured</span>
                                    @endif
                                </div>
                                
                                <div class="mb-3">
                                    <div class="text-warning fs-5">
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <= $testimonial->rating)
                                                <i class="fas fa-star"></i>
                                            @else
                                                <i class="far fa-star"></i>
                                            @endif
                                        @endfor
                                        <span class="text-muted ms-2">({{ $testimonial->rating }}/5)</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Basic Information -->
                        <div class="col-md-8">
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h5 class="text-primary border-bottom pb-2 mb-3">Basic Information</h5>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Name</label>
                                    <p class="form-control-plaintext">{{ $testimonial->name }}</p>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Position</label>
                                    <p class="form-control-plaintext">{{ $testimonial->position }}</p>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Company</label>
                                    <p class="form-control-plaintext">{{ $testimonial->company }}</p>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Sort Order</label>
                                    <p class="form-control-plaintext">{{ $testimonial->sort_order }}</p>
                                </div>
                            </div>
                            
                            <!-- Testimonial Content -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h5 class="text-primary border-bottom pb-2 mb-3">Testimonial Content</h5>
                                </div>
                                
                                <div class="col-12">
                                    <div class="bg-light p-4 rounded">
                                        <i class="fas fa-quote-left text-primary fa-2x mb-3"></i>
                                        <p class="fs-5 mb-3 fst-italic">{{ $testimonial->testimonial }}</p>
                                        <i class="fas fa-quote-right text-primary fa-2x float-end"></i>
                                        <div class="clearfix"></div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Metadata -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h5 class="text-primary border-bottom pb-2 mb-3">Metadata</h5>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Created At</label>
                                    <p class="form-control-plaintext">{{ $testimonial->created_at->format('M d, Y h:i A') }}</p>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Last Updated</label>
                                    <p class="form-control-plaintext">{{ $testimonial->updated_at->format('M d, Y h:i A') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex justify-content-center gap-2 flex-wrap">
                                <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="btn btn-warning">
                                    <i class="fas fa-edit me-1"></i> Edit Testimonial
                                </a>
                                
                                <form action="{{ route('admin.testimonials.toggle-status', $testimonial) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn {{ $testimonial->status ? 'btn-danger' : 'btn-success' }}">
                                        <i class="fas fa-{{ $testimonial->status ? 'eye-slash' : 'eye' }} me-1"></i>
                                        {{ $testimonial->status ? 'Deactivate' : 'Activate' }}
                                    </button>
                                </form>
                                
                                <form action="{{ route('admin.testimonials.toggle-featured', $testimonial) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn {{ $testimonial->featured ? 'btn-outline-warning' : 'btn-warning' }}">
                                        <i class="fas fa-star me-1"></i>
                                        {{ $testimonial->featured ? 'Remove from Featured' : 'Mark as Featured' }}
                                    </button>
                                </form>
                                
                                <form action="{{ route('admin.testimonials.duplicate', $testimonial) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-info">
                                        <i class="fas fa-copy me-1"></i> Duplicate
                                    </button>
                                </form>
                                
                                <form action="{{ route('admin.testimonials.destroy', $testimonial) }}" method="POST" class="d-inline" 
                                      onsubmit="return confirm('Are you sure you want to delete this testimonial?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">
                                        <i class="fas fa-trash me-1"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.form-control-plaintext {
    background-color: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 0.375rem;
    padding: 0.375rem 0.75rem;
    margin-bottom: 0;
}
</style>
@endsection