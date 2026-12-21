@extends('layouts.admin')

@section('title', 'Create Post')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Create New Post</h3>
                    <a href="{{ route('admin.posts.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Posts
                    </a>
                </div>
                <div class="card-body">
                    <form id="postForm" action="{{ route('admin.posts.store') }}" method="POST" enctype="multipart/form-data" novalidate>
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-8">
                                <!-- Title -->
                                <div class="form-group">
                                    <label for="title">Title <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                           id="title" name="title" value="{{ old('title') }}" required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Excerpt -->
                                <div class="form-group">
                                    <label for="excerpt">Excerpt</label>
                                    <textarea class="form-control @error('excerpt') is-invalid @enderror" 
                                              id="excerpt" name="excerpt" rows="3" placeholder="Brief description of the post...">{{ old('excerpt') }}</textarea>
                                    @error('excerpt')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Optional. If left empty, will be auto-generated from content.</small>
                                </div>

                                <!-- Content -->
                                <div class="form-group">
                                    <label for="post_content">Content <span class="text-danger">*</span></label>
                                    <textarea class="form-control @error('post_content') is-invalid @enderror" 
                                              id="post_content" name="post_content" rows="15">{{ old('post_content') }}</textarea>
                                    @error('post_content')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- SEO Section -->
                                <div class="card mt-3">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">SEO Settings</h5>
                                    </div>
                                    <div class="card-body">
                                        <!-- Meta Title -->
                                        <div class="form-group">
                                            <label for="meta_title">Meta Title</label>
                                            <input type="text" class="form-control @error('meta_title') is-invalid @enderror" 
                                                   id="meta_title" name="meta_title" value="{{ old('meta_title') }}">
                                            @error('meta_title')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <small class="form-text text-muted">If empty, post title will be used.</small>
                                        </div>

                                        <!-- Meta Description -->
                                        <div class="form-group">
                                            <label for="meta_description">Meta Description</label>
                                            <textarea class="form-control @error('meta_description') is-invalid @enderror" 
                                                      id="meta_description" name="meta_description" rows="3">{{ old('meta_description') }}</textarea>
                                            @error('meta_description')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <small class="form-text text-muted">If empty, excerpt will be used.</small>
                                        </div>

                                        <!-- Meta Keywords -->
                                        <div class="form-group">
                                            <label for="meta_keywords">Meta Keywords</label>
                                            <input type="text" class="form-control @error('meta_keywords') is-invalid @enderror"
                                                   id="meta_keywords" name="meta_keywords" value="{{ old('meta_keywords') }}" placeholder="e.g., consulting, finance, audit">
                                            @error('meta_keywords')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <small class="form-text text-muted">Comma-separated keywords to help SEO.</small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <!-- Publishing Options -->
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Publishing Options</h5>
                                    </div>
                                    <div class="card-body">
                                        <!-- Status -->
                                        <div class="form-group">
                                            <label for="status">Status <span class="text-danger">*</span></label>
                                            <select class="form-control @error('status') is-invalid @enderror" id="status" name="status" required>
                                                <option value="draft" {{ old('status', 'draft') == 'draft' ? 'selected' : '' }}>Draft</option>
                                                <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending Review</option>
                                                <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>Published</option>
                                            </select>
                                            @error('status')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Published At -->
                                        <div class="form-group">
                                            <label for="published_at">Publish Date</label>
                                            <input type="datetime-local" class="form-control @error('published_at') is-invalid @enderror" 
                                                   id="published_at" name="published_at" value="{{ old('published_at') }}">
                                            @error('published_at')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <small class="form-text text-muted">Leave empty to publish immediately when status is 'Published'.</small>
                                        </div>

                                        <!-- Featured -->
                                        <div class="form-group">
                                            <div class="form-check">
                                                <input type="checkbox" class="form-check-input" id="featured" name="featured" value="1" {{ old('featured') ? 'checked' : '' }}>
                                                <label class="form-check-label" for="featured">
                                                    Featured Post
                                                </label>
                                            </div>
                                            <small class="form-text text-muted">Featured posts appear prominently on the site.</small>
                                        </div>

                                        <!-- Comments Enabled -->
                                        <div class="form-group">
                                            <div class="form-check">
                                                <input type="checkbox" class="form-check-input" id="comments_enabled" name="comments_enabled" value="1" {{ old('comments_enabled', true) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="comments_enabled">
                                                    Enable Comments
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Category & Tags -->
                                <div class="card mt-3">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Category & Tags</h5>
                                    </div>
                                    <div class="card-body">
                                        <!-- Category -->
                                        <div class="form-group">
                                            <label for="category_id">Category</label>
                                            <select class="form-control @error('category_id') is-invalid @enderror" id="category_id" name="category_id">
                                                <option value="">Select Category</option>
                                                @foreach($categories as $category)
                                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                        {{ $category->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('category_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Tags -->
                                        <div class="form-group">
                                            <label for="tags">Tags</label>
                                            <select class="form-control @error('tags') is-invalid @enderror" id="tags" name="tags[]" multiple>
                                                @foreach($tags as $tag)
                                                    <option value="{{ $tag->id }}" {{ in_array($tag->id, old('tags', [])) ? 'selected' : '' }}>
                                                        {{ $tag->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('tags')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <small class="form-text text-muted">Hold Ctrl/Cmd to select multiple tags.</small>
                                        </div>
                                    </div>
                                </div>

                                <!-- Featured Image -->
                                <div class="card mt-3">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Featured Image</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group">
                                            <input type="file" class="form-control-file @error('featured_image') is-invalid @enderror" 
                                                   id="featured_image" name="featured_image" accept="image/*">
                                            @error('featured_image')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <small class="form-text text-muted">Supported formats: JPEG, PNG, JPG, GIF. Max size: 2MB</small>
                                        </div>
                                    </div>
                                </div>

                                <!-- Gallery Images -->
                                <div class="card mt-3">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Gallery Images</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group">
                                            <input type="file" class="form-control-file @error('gallery_images') is-invalid @enderror" 
                                                   id="gallery_images" name="gallery_images[]" accept="image/*" multiple>
                                            @error('gallery_images')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <small class="form-text text-muted">Select multiple images for post gallery.</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-primary" id="saveBtn">
                                <i class="fas fa-save"></i> <span>Create Post</span>
                            </button>
                            <button type="submit" name="save_and_continue" value="1" class="btn btn-success" id="saveAndContinueBtn">
                                <i class="fas fa-save"></i> <span>Save & Continue Editing</span>
                            </button>
                            <a href="{{ route('admin.posts.index') }}" class="btn btn-secondary ml-2">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
.select2-container--default .select2-selection--multiple {
    border: 1px solid #ced4da;
    border-radius: 0.25rem;
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.ckeditor.com/ckeditor5/35.3.2/classic/ckeditor.js"></script>
<script>
$(document).ready(function() {
    // Initialize Select2 for tags
    $('#tags').select2({
        placeholder: 'Select tags...',
        allowClear: true
    });

    // AJAX form submission
    $('#postForm').on('submit', function(e) {
        e.preventDefault();
        
        // Update CKEditor content to textarea before submission
        if (window.editor) {
            document.querySelector('#post_content').value = window.editor.getData();
        }
        
        // Client-side validation for required fields
        var title = $('#title').val().trim();
        var postContent = $('#post_content').val().trim();
        var hasErrors = false;
        
        // Clear previous errors
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').remove();
        
        // Validate title
        if (!title) {
            $('#title').addClass('is-invalid');
            $('#title').after('<div class="invalid-feedback">The title field is required.</div>');
            hasErrors = true;
        }
        
        // Validate content
        if (!postContent) {
            $('#post_content').addClass('is-invalid');
            $('#post_content').after('<div class="invalid-feedback">The content field is required.</div>');
            hasErrors = true;
        }
        
        // If validation fails, stop submission
        if (hasErrors) {
            toastr.error('Please fill in all required fields.');
            return false;
        }
        
        var formData = new FormData(this);
        var saveAndContinue = $(document.activeElement).attr('name') === 'save_and_continue';
        
        if (saveAndContinue) {
            formData.append('save_and_continue', '1');
        }
        
        // Show loading state
        var $submitBtn = saveAndContinue ? $('#saveAndContinueBtn') : $('#saveBtn');
        var originalText = $submitBtn.find('span').text();
        $submitBtn.prop('disabled', true).find('span').text('Saving...');
        
        $.ajax({
            url: $(this).attr('action'),
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            success: function(response) {
                if (response.success) {
                    // Show success message
                    toastr.success(response.message || 'Post created successfully!');
                    
                    // Redirect based on response
                    if (response.redirect) {
                        setTimeout(function() {
                            window.location.href = response.redirect;
                        }, 1000);
                    }
                } else {
                    toastr.error(response.message || 'Something went wrong!');
                }
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    // Validation errors
                    var errors = xhr.responseJSON.errors;
                    $.each(errors, function(field, messages) {
                        var $field = $('[name="' + field + '"]');
                        if ($field.length) {
                            $field.addClass('is-invalid');
                            $field.after('<div class="invalid-feedback">' + messages[0] + '</div>');
                        }
                    });
                    toastr.error('Please fix the validation errors.');
                } else {
                    toastr.error('An error occurred while saving the post.');
                }
            },
            complete: function() {
                // Reset button state
                $submitBtn.prop('disabled', false).find('span').text(originalText);
            }
        });
    });

    // Initialize CKEditor
    ClassicEditor
        .create(document.querySelector('#post_content'), {
            toolbar: {
                items: [
                    'heading', '|',
                    'bold', 'italic', 'link', '|',
                    'bulletedList', 'numberedList', '|',
                    'outdent', 'indent', '|',
                    'imageUpload', 'blockQuote', 'insertTable', '|',
                    'undo', 'redo'
                ]
            },
            language: 'en',
            image: {
                toolbar: [
                    'imageTextAlternative'
                ]
            },
            table: {
                contentToolbar: [
                    'tableColumn',
                    'tableRow',
                    'mergeTableCells'
                ]
            }
        })
        .then(editor => {
            window.editor = editor;
            
            // Update the hidden textarea when CKEditor content changes
            editor.model.document.on('change:data', () => {
                document.querySelector('#post_content').value = editor.getData();
            });
        })
        .catch(error => {
            console.error(error);
        });

    // Auto-generate slug from title
    $('#title').on('input', function() {
        var title = $(this).val();
        
        // Auto-fill meta title if empty
        if ($('#meta_title').val() === '') {
            $('#meta_title').val(title);
        }
    });

    // Image preview for featured image
    $('#featured_image').change(function() {
        var file = this.files[0];
        if (file) {
            var reader = new FileReader();
            reader.onload = function(e) {
                var preview = '<div class="mt-2"><img src="' + e.target.result + '" class="img-thumbnail" style="max-width: 200px; max-height: 200px;"></div>';
                $('#featured_image').parent().find('.preview').remove();
                $('#featured_image').parent().append('<div class="preview">' + preview + '</div>');
            };
            reader.readAsDataURL(file);
        }
    });

    // Gallery images preview
    $('#gallery_images').change(function() {
        var files = this.files;
        var previewContainer = $('#gallery_images').parent().find('.gallery-preview');
        
        if (previewContainer.length === 0) {
            $('#gallery_images').parent().append('<div class="gallery-preview mt-2"></div>');
            previewContainer = $('#gallery_images').parent().find('.gallery-preview');
        }
        
        previewContainer.empty();
        
        if (files.length > 0) {
            for (let i = 0; i < files.length; i++) {
                let file = files[i];
                let reader = new FileReader();
                reader.onload = function(e) {
                    previewContainer.append('<img src="' + e.target.result + '" class="img-thumbnail mr-2 mb-2" style="width: 80px; height: 80px; object-fit: cover;">');
                };
                reader.readAsDataURL(file);
            }
        }
    });

    // Status change handler
    $('#status').change(function() {
        var status = $(this).val();
        if (status === 'published' && $('#published_at').val() === '') {
            // Set current datetime if publishing
            var now = new Date();
            var datetime = now.getFullYear() + '-' + 
                          String(now.getMonth() + 1).padStart(2, '0') + '-' + 
                          String(now.getDate()).padStart(2, '0') + 'T' + 
                          String(now.getHours()).padStart(2, '0') + ':' + 
                          String(now.getMinutes()).padStart(2, '0');
            $('#published_at').val(datetime);
        }
    });
});
</script>
@endpush
