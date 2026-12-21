@extends('layouts.admin')

@section('title', 'Edit Service')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Edit Service: {{ $service->title }}</h3>
                    <div>
                        <a href="{{ route('admin.services.show', $service) }}" class="btn btn-info mr-2">
                            <i class="fas fa-eye"></i> View
                        </a>
                        <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Services
                        </a>
                    </div>
                </div>
                
                <form id="service-form" action="{{ route('admin.services.update', $service) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="row">
                            <!-- Basic Information -->
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="title" class="required">Service Title</label>
                                    <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                           id="title" name="title" value="{{ old('title', $service->title) }}" required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="short_description">Short Description</label>
                                    <textarea class="form-control @error('short_description') is-invalid @enderror" 
                                              id="short_description" name="short_description" rows="3" 
                                              placeholder="Brief description for listings...">{{ old('short_description', $service->short_description) }}</textarea>
                                    <small class="form-text text-muted">Maximum 500 characters</small>
                                    @error('short_description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="description" class="required">Full Description</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                              id="description" name="description" rows="8" required>{{ old('description', $service->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Features Section -->
                                <div class="form-group">
                                    <label>Service Features</label>
                                    <div id="features-container">
                                        @php
                                            $rawFeatures = old('features', $service->features);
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

                                            if (empty($features)) {
                                                $features = [''];
                                            }
                                        @endphp
                                        @foreach($features as $index => $feature)
                                            <div class="input-group mb-2 feature-item">
                                                <input type="text" class="form-control" name="features[]" value="{{ $feature }}" placeholder="Enter feature...">
                                                <div class="input-group-append">
                                                    <button type="button" class="btn btn-danger remove-feature">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    <button type="button" class="btn btn-sm btn-primary" id="add-feature">
                                        <i class="fas fa-plus"></i> Add Feature
                                    </button>
                                </div>
                            </div>

                            <!-- Sidebar -->
                            <div class="col-md-4">
                                <!-- Current Image -->
                                @if($service->image)
                                <div class="form-group">
                                    <label>Current Image</label>
                                    <div class="mb-2">
                                        <img src="{{ Storage::url($service->image) }}" 
                                             alt="{{ $service->title }}" 
                                             class="img-thumbnail" 
                                             style="max-width: 200px; max-height: 200px;">
                                    </div>
                                </div>
                                @endif

                                <!-- Image Upload -->
                                <div class="form-group">
                                    <label for="image">{{ $service->image ? 'Replace Image' : 'Service Image' }}</label>
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input @error('image') is-invalid @enderror" 
                                               id="image" name="image" accept="image/*">
                                        <label class="custom-file-label" for="image">Choose image...</label>
                                    </div>
                                    <small class="form-text text-muted">Max size: 2MB. Formats: JPG, PNG, GIF</small>
                                    @error('image')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    <div id="image-preview" class="mt-2"></div>
                                </div>

                                <!-- Icon -->
                                <div class="form-group">
                                    <label for="icon">Icon Class</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control @error('icon') is-invalid @enderror" 
                                               id="icon" name="icon" value="{{ old('icon', $service->icon) }}" 
                                               placeholder="e.g., fas fa-cog">
                                        @if($service->icon)
                                            <div class="input-group-append">
                                                <span class="input-group-text">
                                                    <i class="{{ $service->icon }}"></i>
                                                </span>
                                            </div>
                                        @endif
                                    </div>
                                    <small class="form-text text-muted">FontAwesome icon class</small>
                                    @error('icon')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Category -->
                                <div class="form-group">
                                    <label for="category_ids">Service Categories</label>
                                    @php
                                        $selectedCategoryIds = old('category_ids', $service->categories->pluck('id')->all());
                                        if (!is_array($selectedCategoryIds)) {
                                            $selectedCategoryIds = [];
                                        }
                                    @endphp
                                    <select class="form-control @error('category_ids') is-invalid @enderror" id="category_ids" name="category_ids[]" multiple>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ in_array($category->id, $selectedCategoryIds) ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="form-text text-muted">Select one or more categories (optional).</small>
                                    @error('category_ids')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Status -->
                                <div class="form-group">
                                    <label for="status" class="required">Status</label>
                                    @php
                                        $selectedStatus = old('status');
                                        if ($selectedStatus === null) {
                                            $selectedStatus = $service->status ? 'active' : 'inactive';
                                        }
                                    @endphp
                                    <select class="form-control @error('status') is-invalid @enderror" id="status" name="status" required>
                                        <option value="active" {{ $selectedStatus === 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="inactive" {{ $selectedStatus === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Sort Order -->
                                <div class="form-group">
                                    <label for="sort_order">Sort Order</label>
                                    <input type="number" class="form-control @error('sort_order') is-invalid @enderror" 
                                           id="sort_order" name="sort_order" value="{{ old('sort_order', $service->sort_order) }}" min="0">
                                    <small class="form-text text-muted">Lower numbers appear first</small>
                                    @error('sort_order')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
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
                                                   id="meta_title" name="meta_title" value="{{ old('meta_title', $service->meta_title) }}">
                                            @error('meta_title')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="meta_keywords">Meta Keywords</label>
                                            <input type="text" class="form-control @error('meta_keywords') is-invalid @enderror" 
                                                   id="meta_keywords" name="meta_keywords" value="{{ old('meta_keywords', $service->meta_keywords) }}" 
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
                                                      id="meta_description" name="meta_description" rows="3">{{ old('meta_description', $service->meta_description) }}</textarea>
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
                            <i class="fas fa-save"></i> Update Service
                        </button>
                        <a href="{{ route('admin.services.show', $service) }}" class="btn btn-info ml-2">
                            <i class="fas fa-eye"></i> View
                        </a>
                        <a href="{{ route('admin.services.index') }}" class="btn btn-secondary ml-2">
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
<script src="https://cdn.ckeditor.com/ckeditor5/35.3.2/classic/ckeditor.js"></script>
<script>
$(document).ready(function() {
    // Initialize CKEditor for full description
    ClassicEditor
        .create(document.querySelector('#description'), {
            toolbar: {
                items: [
                    'heading', '|',
                    'bold', 'italic', 'link', '|',
                    'bulletedList', 'numberedList', '|',
                    'blockQuote', '|',
                    'undo', 'redo'
                ]
            }
        })
        .then(editor => {
            window.descriptionEditor = editor;
        })
        .catch(error => console.error('CKEditor init error:', error));

    // Image preview
    $('#image').on('change', function() {
        const file = this.files[0];
        const preview = $('#image-preview');
        
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.html(`<img src="${e.target.result}" class="img-thumbnail" style="max-width: 200px; max-height: 200px;">`);
            };
            reader.readAsDataURL(file);
            
            // Update file label
            $('.custom-file-label').text(file.name);
        } else {
            preview.empty();
            $('.custom-file-label').text('Choose image...');
        }
    });
    
    // Add feature
    $('#add-feature').on('click', function() {
        const featureHtml = `
            <div class="input-group mb-2 feature-item">
                <input type="text" class="form-control" name="features[]" placeholder="Enter feature...">
                <div class="input-group-append">
                    <button type="button" class="btn btn-danger remove-feature">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        `;
        $('#features-container').append(featureHtml);
    });
    
    // Remove feature
    $(document).on('click', '.remove-feature', function() {
        if ($('.feature-item').length > 1) {
            $(this).closest('.feature-item').remove();
        }
    });
    
    // Form submission
    $('#service-form').on('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        // Ensure rich text editor HTML is submitted
        if (window.descriptionEditor) {
            formData.set('description', window.descriptionEditor.getData());
        }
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
</style>
@endpush
