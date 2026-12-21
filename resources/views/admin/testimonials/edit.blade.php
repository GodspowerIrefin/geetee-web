@extends('layouts.admin')

@section('title', 'Edit Testimonial')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">Edit Testimonial</h4>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.testimonials.show', $testimonial) }}" class="btn btn-info btn-sm">
                            <i class="fas fa-eye me-1"></i> View
                        </a>
                        <a href="{{ route('admin.testimonials.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Back to List
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.testimonials.update', $testimonial) }}" method="POST" enctype="multipart/form-data" id="testimonialForm">
                        @csrf
                        @method('PUT')
                        
                        <!-- Basic Information Section -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-primary border-bottom pb-2 mb-3">Basic Information</h5>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                       id="name" name="name" value="{{ old('name', $testimonial->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="position" class="form-label">Position <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('position') is-invalid @enderror" 
                                       id="position" name="position" value="{{ old('position', $testimonial->position) }}" required>
                                @error('position')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="company" class="form-label">Company <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('company') is-invalid @enderror" 
                                       id="company" name="company" value="{{ old('company', $testimonial->company) }}" required>
                                @error('company')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="rating" class="form-label">Rating <span class="text-danger">*</span></label>
                                <select class="form-select @error('rating') is-invalid @enderror" id="rating" name="rating" required>
                                    <option value="">Select Rating</option>
                                    <option value="1" {{ old('rating', $testimonial->rating) == '1' ? 'selected' : '' }}>1 Star</option>
                                    <option value="2" {{ old('rating', $testimonial->rating) == '2' ? 'selected' : '' }}>2 Stars</option>
                                    <option value="3" {{ old('rating', $testimonial->rating) == '3' ? 'selected' : '' }}>3 Stars</option>
                                    <option value="4" {{ old('rating', $testimonial->rating) == '4' ? 'selected' : '' }}>4 Stars</option>
                                    <option value="5" {{ old('rating', $testimonial->rating) == '5' ? 'selected' : '' }}>5 Stars</option>
                                </select>
                                @error('rating')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <!-- Testimonial Content Section -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-primary border-bottom pb-2 mb-3">Testimonial Content</h5>
                            </div>
                            
                            <div class="col-12 mb-3">
                                <label for="testimonial" class="form-label">Testimonial <span class="text-danger">*</span></label>
                                <textarea class="form-control @error('testimonial') is-invalid @enderror" 
                                          id="testimonial" name="testimonial" rows="6" required>{{ old('testimonial', $testimonial->testimonial) }}</textarea>
                                @error('testimonial')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Share your experience and feedback.</div>
                            </div>
                        </div>
                        
                        <!-- Image Upload Section -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-primary border-bottom pb-2 mb-3">Profile Image</h5>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="image" class="form-label">Profile Image</label>
                                <input type="file" class="form-control @error('image') is-invalid @enderror" 
                                       id="image" name="image" accept="image/*">
                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Upload a new profile image to replace the current one (JPG, PNG, GIF - Max: 2MB)</div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Current/Preview Image</label>
                                <div class="border rounded p-2">
                                    @if($testimonial->image)
                                        <img id="currentImg" src="{{ asset('storage/' . $testimonial->image) }}" 
                                             alt="{{ $testimonial->name }}" class="img-fluid rounded" style="max-height: 150px;">
                                    @else
                                        <div class="text-center py-4 text-muted">
                                            <i class="fas fa-image fa-3x mb-2"></i>
                                            <p>No image uploaded</p>
                                        </div>
                                    @endif
                                    <img id="previewImg" src="" alt="Preview" class="img-fluid rounded d-none" style="max-height: 150px;">
                                </div>
                            </div>
                        </div>
                        
                        <!-- Settings Section -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-primary border-bottom pb-2 mb-3">Settings</h5>
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select @error('status') is-invalid @enderror" id="status" name="status">
                                    <option value="1" {{ old('status', $testimonial->status) == '1' ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ old('status', $testimonial->status) == '0' ? 'selected' : '' }}>Inactive</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label for="featured" class="form-label">Featured</label>
                                <select class="form-select @error('featured') is-invalid @enderror" id="featured" name="featured">
                                    <option value="0" {{ old('featured', $testimonial->featured) == '0' ? 'selected' : '' }}>No</option>
                                    <option value="1" {{ old('featured', $testimonial->featured) == '1' ? 'selected' : '' }}>Yes</option>
                                </select>
                                @error('featured')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label for="sort_order" class="form-label">Sort Order</label>
                                <input type="number" class="form-control @error('sort_order') is-invalid @enderror" 
                                       id="sort_order" name="sort_order" value="{{ old('sort_order', $testimonial->sort_order) }}" min="0">
                                @error('sort_order')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Lower numbers appear first</div>
                            </div>
                        </div>
                        
                        <!-- Form Actions -->
                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('admin.testimonials.index') }}" class="btn btn-secondary">Cancel</a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-1"></i> Update Testimonial
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Image preview functionality
    const imageInput = document.getElementById('image');
    const currentImg = document.getElementById('currentImg');
    const previewImg = document.getElementById('previewImg');
    
    imageInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                previewImg.classList.remove('d-none');
                if (currentImg) {
                    currentImg.classList.add('d-none');
                }
            };
            reader.readAsDataURL(file);
        } else {
            previewImg.classList.add('d-none');
            if (currentImg) {
                currentImg.classList.remove('d-none');
            }
        }
    });
    
    // Form validation
    const form = document.getElementById('testimonialForm');
    form.addEventListener('submit', function(e) {
        const name = document.getElementById('name').value.trim();
        const position = document.getElementById('position').value.trim();
        const company = document.getElementById('company').value.trim();
        const testimonial = document.getElementById('testimonial').value.trim();
        const rating = document.getElementById('rating').value;
        
        if (!name || !position || !company || !testimonial || !rating) {
            e.preventDefault();
            alert('Please fill in all required fields.');
            return false;
        }
    });
});
</script>
@endsection