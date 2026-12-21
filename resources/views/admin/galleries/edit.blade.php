@extends('layouts.admin')

@section('title', 'Edit Gallery Image')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Edit Gallery Image</h3>
                    <div>
                        <a href="{{ route('admin.galleries.show', $gallery) }}" class="btn btn-info mr-2">
                            <i class="fas fa-eye"></i> View
                        </a>
                        <a href="{{ route('admin.galleries.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Gallery
                        </a>
                    </div>
                </div>
                
                <form id="gallery-form" action="{{ route('admin.galleries.update', $gallery) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="row">
                            <!-- Main Content -->
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="title">Image Title</label>
                                    <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                           id="title" name="title" value="{{ old('title', $gallery->title) }}" 
                                           placeholder="Enter image title (optional)">
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="description">Description</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                              id="description" name="description" rows="4" 
                                              placeholder="Enter image description (optional)">{{ old('description', $gallery->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="alt_text">Alt Text</label>
                                    <input type="text" class="form-control @error('alt_text') is-invalid @enderror" 
                                           id="alt_text" name="alt_text" value="{{ old('alt_text', $gallery->alt_text) }}" 
                                           placeholder="Alternative text for accessibility">
                                    <small class="form-text text-muted">Describe the image for screen readers and SEO</small>
                                    @error('alt_text')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="category">Category</label>
                                    <input type="text" class="form-control @error('category') is-invalid @enderror" 
                                           id="category" name="category" value="{{ old('category', $gallery->category) }}" 
                                           placeholder="e.g., Events, Projects, Team">
                                    <small class="form-text text-muted">Group similar images together</small>
                                    @error('category')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Sidebar -->
                            <div class="col-md-4">
                                <!-- Current Image -->
                                @if($gallery->image)
                                <div class="form-group">
                                    <label>Current Image</label>
                                    <div class="text-center mb-3">
                                        <img src="{{ Storage::url($gallery->image) }}" 
                                             alt="{{ $gallery->alt_text ?: $gallery->title }}" 
                                             class="img-thumbnail" 
                                             style="max-width: 100%; max-height: 300px;">
                                    </div>
                                </div>
                                @endif

                                <!-- Image Upload -->
                                <div class="form-group">
                                    <label for="image">{{ $gallery->image ? 'Replace Image' : 'Gallery Image' }}</label>
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input @error('image') is-invalid @enderror" 
                                               id="image" name="image" accept="image/*">
                                        <label class="custom-file-label" for="image">Choose image...</label>
                                    </div>
                                    <small class="form-text text-muted">Max size: 5MB. Formats: JPG, PNG, GIF, WebP</small>
                                    @error('image')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    <div id="image-preview" class="mt-3"></div>
                                </div>

                                <!-- Status -->
                                <div class="form-group">
                                    <label for="status" class="required">Status</label>
                                    <select class="form-control @error('status') is-invalid @enderror" id="status" name="status" required>
                                        <option value="active" {{ old('status', $gallery->status) == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="inactive" {{ old('status', $gallery->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Event Association -->
                                <div class="form-group">
                                    <label for="event_id">Associated Event (Optional)</label>
                                    <select class="form-control @error('event_id') is-invalid @enderror" id="event_id" name="event_id">
                                        <option value="">No Event Association</option>
                                        @foreach($events as $event)
                                            <option value="{{ $event->id }}" {{ old('event_id', $gallery->event_id) == $event->id ? 'selected' : '' }}>
                                                {{ $event->title }} - {{ $event->formatted_date }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="form-text text-muted">Link this gallery image to a specific event</small>
                                    @error('event_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Sort Order -->
                                <div class="form-group">
                                    <label for="sort_order">Sort Order</label>
                                    <input type="number" class="form-control @error('sort_order') is-invalid @enderror" 
                                           id="sort_order" name="sort_order" value="{{ old('sort_order', $gallery->sort_order) }}" min="0">
                                    <small class="form-text text-muted">Lower numbers appear first (0 = auto)</small>
                                    @error('sort_order')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Featured -->
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="is_featured" 
                                               name="is_featured" value="1" {{ old('is_featured', $gallery->is_featured) ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="is_featured">
                                            Featured Image
                                        </label>
                                    </div>
                                    <small class="form-text text-muted">Featured images may be highlighted on the website</small>
                                </div>
                            </div>
                        </div>

                        <!-- SEO Section -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <h5 class="mb-3">SEO Information</h5>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="meta_title">Meta Title</label>
                                            <input type="text" class="form-control @error('meta_title') is-invalid @enderror" 
                                                   id="meta_title" name="meta_title" value="{{ old('meta_title', $gallery->meta_title) }}">
                                            @error('meta_title')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="meta_keywords">Meta Keywords</label>
                                            <input type="text" class="form-control @error('meta_keywords') is-invalid @enderror" 
                                                   id="meta_keywords" name="meta_keywords" value="{{ old('meta_keywords', $gallery->meta_keywords) }}" 
                                                   placeholder="keyword1, keyword2, keyword3">
                                            @error('meta_keywords')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group">
                                            <label for="meta_description">Meta Description</label>
                                            <textarea class="form-control @error('meta_description') is-invalid @enderror" 
                                                      id="meta_description" name="meta_description" rows="3">{{ old('meta_description', $gallery->meta_description) }}</textarea>
                                            <small class="form-text text-muted">Maximum 500 characters</small>
                                            @error('meta_description')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Image
                        </button>
                        <a href="{{ route('admin.galleries.show', $gallery) }}" class="btn btn-info ml-2">
                            <i class="fas fa-eye"></i> View
                        </a>
                        <a href="{{ route('admin.galleries.index') }}" class="btn btn-secondary ml-2">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Image preview
    $('#image').on('change', function() {
        const file = this.files[0];
        const preview = $('#image-preview');
        
        if (file) {
            // Validate file size (5MB)
            if (file.size > 5 * 1024 * 1024) {
                toastr.error('File size must be less than 5MB');
                $(this).val('');
                $('.custom-file-label').text('Choose image...');
                preview.empty();
                return;
            }
            
            // Validate file type
            const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
            if (!allowedTypes.includes(file.type)) {
                toastr.error('Please select a valid image file (JPG, PNG, GIF, WebP)');
                $(this).val('');
                $('.custom-file-label').text('Choose image...');
                preview.empty();
                return;
            }
            
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.html(`
                    <div class="text-center">
                        <img src="${e.target.result}" class="img-thumbnail" style="max-width: 100%; max-height: 300px;">
                        <div class="mt-2 small text-muted">
                            <strong>New File:</strong> ${file.name}<br>
                            <strong>Size:</strong> ${(file.size / 1024 / 1024).toFixed(2)} MB
                        </div>
                    </div>
                `);
            };
            reader.readAsDataURL(file);
            
            // Update file label
            $('.custom-file-label').text(file.name);
        } else {
            preview.empty();
            $('.custom-file-label').text('Choose image...');
        }
    });
    
    // Form submission
    $('#gallery-form').on('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const submitBtn = $(this).find('button[type="submit"]');
        const originalText = submitBtn.html();
        
        submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Updating...');
        
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    if (response.redirect) {
                        window.location.href = response.redirect;
                    }
                }
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    $('.is-invalid').removeClass('is-invalid');
                    $('.invalid-feedback').remove();
                    
                    $.each(errors, function(field, messages) {
                        const input = $(`[name="${field}"]`);
                        input.addClass('is-invalid');
                        input.after(`<div class="invalid-feedback">${messages[0]}</div>`);
                    });
                } else {
                    toastr.error('An error occurred. Please try again.');
                }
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
.required::after {
    content: ' *';
    color: red;
}

.custom-file-label::after {
    content: "Browse";
}
</style>
@endpush