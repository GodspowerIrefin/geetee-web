@extends('layouts.admin')

@section('title', 'Upload Gallery Images')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Upload Gallery Images</h3>
                    <a href="{{ route('admin.galleries.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Gallery
                    </a>
                </div>
                
                <form id="batch-gallery-form" action="{{ route('admin.galleries.batch-upload') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <!-- Upload Zone -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <div id="upload-zone" class="upload-zone border-dashed border-2 border-primary rounded p-5 text-center position-relative">
                                    <div id="upload-prompt" class="upload-prompt">
                                        <i class="fas fa-cloud-upload-alt fa-3x text-primary mb-3"></i>
                                        <h5>Drag & Drop Images Here</h5>
                                        <p class="text-muted mb-3">or click to browse files</p>
                                        <button type="button" class="btn btn-primary" id="browse-files">
                                            <i class="fas fa-folder-open"></i> Browse Files
                                        </button>
                                        <input type="file" id="images" name="images[]" multiple accept="image/*" class="d-none">
                                        <div class="mt-3">
                                            <small class="text-muted">
                                                Supported formats: JPG, PNG, GIF, WebP | Max size: 5MB per image | Max files: 20
                                            </small>
                                        </div>
                                    </div>
                                    <div id="upload-progress" class="upload-progress d-none">
                                        <div class="progress mb-3">
                                            <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%"></div>
                                        </div>
                                        <p class="mb-0">Uploading images...</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Shared Fields -->
                        <div class="row mb-4" id="shared-fields" style="display: none;">
                            <div class="col-12">
                                <h5 class="mb-3"><i class="fas fa-share-alt"></i> Shared Information</h5>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="shared_title">Default Title</label>
                                            <input type="text" class="form-control" id="shared_title" name="shared_title" placeholder="Default title for all images">
                                            <small class="form-text text-muted">This will be used as default for images without individual titles</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="shared_description">Default Description</label>
                                            <textarea class="form-control" id="shared_description" name="shared_description" rows="3" placeholder="Default description for all images"></textarea>
                                            <small class="form-text text-muted">This will be used as default for images without individual descriptions</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="shared_category">Default Category</label>
                                            <input type="text" class="form-control" id="shared_category" name="shared_category" placeholder="e.g., Workshop, Summit, Community">
                                            <small class="form-text text-muted">Default category for all images</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="shared_tags">Default Tags</label>
                                            <input type="text" class="form-control" id="shared_tags" name="shared_tags" placeholder="leadership,community,workshop">
                                            <small class="form-text text-muted">Comma-separated tags</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="shared_event_id">Associated Event</label>
                                            <select class="form-control" id="shared_event_id" name="shared_event_id">
                                                <option value="">No Event Association</option>
                                                @foreach($events as $event)
                                                    <option value="{{ $event->id }}">{{ $event->title }} - {{ $event->formatted_date }}</option>
                                                @endforeach
                                            </select>
                                            <small class="form-text text-muted">Link images to a specific event</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="shared_status">Default Status</label>
                                            <select class="form-control" id="shared_status" name="shared_status">
                                                <option value="active">Active</option>
                                                <option value="inactive">Inactive</option>
                                            </select>
                                            <small class="form-text text-muted">Default status for all images</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="shared_caption">Default Caption</label>
                                            <input type="text" class="form-control" id="shared_caption" name="shared_caption" placeholder="Default caption for images">
                                            <small class="form-text text-muted">Default caption for all images</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Image Previews and Individual Metadata -->
                        <div id="image-previews" class="row"></div>
                    </div>

                    <div class="card-footer" id="form-footer" style="display: none;">
                        <button type="submit" class="btn btn-primary btn-lg" id="upload-btn">
                            <i class="fas fa-upload"></i> Upload <span id="image-count">0</span> Image(s)
                        </button>
                        <button type="button" class="btn btn-secondary ml-2" id="clear-all">
                            <i class="fas fa-trash"></i> Clear All
                        </button>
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

@push('styles')
<style>
.upload-zone {
    min-height: 200px;
    transition: all 0.3s ease;
    cursor: pointer;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
}

.upload-zone:hover {
    border-color: #007bff !important;
    background-color: rgba(0, 123, 255, 0.05);
}

.upload-zone.dragover {
    border-color: #28a745 !important;
    background-color: rgba(40, 167, 69, 0.1);
    transform: scale(1.02);
}

.image-preview-card {
    border: 1px solid #dee2e6;
    border-radius: 0.375rem;
    transition: all 0.3s ease;
    position: relative;
    margin-bottom: 1.5rem;
}

.image-preview-card:hover {
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    transform: translateY(-2px);
}

.image-preview {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-radius: 0.375rem 0.375rem 0 0;
}

.remove-image {
    position: absolute;
    top: 10px;
    right: 10px;
    z-index: 10;
    background: rgba(220, 53, 69, 0.9);
    border: none;
    border-radius: 50%;
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
}

.remove-image:hover {
    background: rgba(220, 53, 69, 1);
    transform: scale(1.1);
}

.metadata-section {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.3s ease;
}

.metadata-section.expanded {
    max-height: 1000px;
}

.border-dashed {
    border-style: dashed !important;
}

.required::after {
    content: ' *';
    color: red;
}

.form-control:focus {
    border-color: #80bdff;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

.btn-toggle-metadata {
    font-size: 0.875rem;
    transition: all 0.2s ease;
}

.btn-toggle-metadata:hover {
    transform: translateY(-1px);
}

#shared-fields {
    background-color: #f8f9fa;
    border-radius: 0.5rem;
    padding: 1.5rem;
    margin-bottom: 2rem;
    border-left: 4px solid #007bff;
}

#shared-fields h5 {
    color: #007bff;
    margin-bottom: 1rem;
}

.upload-prompt {
    transition: all 0.3s ease;
}

.upload-progress {
    padding: 2rem;
}

/* Responsive Design */
@media (max-width: 992px) {
    .image-preview-card {
        margin-bottom: 1.25rem;
    }
    
    #shared-fields {
        padding: 1.25rem;
    }
}

@media (max-width: 768px) {
    .upload-zone {
        min-height: 150px;
        padding: 2rem 1rem !important;
    }
    
    .image-preview {
        height: 150px;
    }
    
    .card-body {
        padding: 1rem;
    }
    
    .image-preview-card {
        margin-bottom: 1rem;
    }
    
    #shared-fields {
        padding: 1rem;
        margin-bottom: 1.5rem;
    }
    
    .btn-toggle-metadata {
        font-size: 0.8rem;
        padding: 0.375rem 0.75rem;
    }
}

@media (max-width: 576px) {
    .upload-zone {
        min-height: 120px;
        padding: 1.5rem 0.75rem !important;
    }
    
    .image-preview {
        height: 120px;
    }
    
    .image-preview-card {
        margin-bottom: 0.75rem;
    }
    
    .image-preview-card .p-3 {
        padding: 0.75rem !important;
    }
    
    #shared-fields {
        padding: 0.75rem;
        margin-bottom: 1rem;
    }
    
    .card-body {
        padding: 0.75rem;
    }
    
    .remove-image {
        width: 28px;
        height: 28px;
        top: 8px;
        right: 8px;
    }
    
    .btn-toggle-metadata {
        font-size: 0.75rem;
        padding: 0.25rem 0.5rem;
    }
    
    .form-control-sm {
        font-size: 0.8rem;
    }
}

@media (max-width: 480px) {
    .upload-zone {
        min-height: 100px;
        padding: 1rem 0.5rem !important;
    }
    
    .upload-zone h5 {
        font-size: 1rem;
    }
    
    .upload-zone .fa-3x {
        font-size: 2rem !important;
    }
    
    .image-preview {
        height: 100px;
    }
    
    .image-preview-card .p-3 {
        padding: 0.5rem !important;
    }
    
    #shared-fields {
        padding: 0.5rem;
    }
    
    .card-body {
        padding: 0.5rem;
    }
}
</style>
@endpush

@push('scripts')
<script>
    $(document).ready(function() {
        let selectedFiles = [];
        let fileCounter = 0;
        
        // Events data for dropdowns
        const events = @json($events->map(function($event) {
            return [
                'id' => $event->id,
                'title' => $event->title,
                'formatted_date' => $event->formatted_date
            ];
        }));
    
    const $uploadZone = $('#upload-zone');
    const $fileInput = $('#images');
    const $imagePreviewsContainer = $('#image-previews');
    const $sharedFields = $('#shared-fields');
    const $formFooter = $('#form-footer');
    const $imageCount = $('#image-count');
    
    // File input change handler
    $fileInput.on('change', function(e) {
        handleFiles(e.target.files);
    });
    
    // Browse files button
    $('#browse-files').on('click', function() {
        $fileInput.click();
    });
    
    // Upload zone click handler
    $uploadZone.on('click', function(e) {
        // Prevent recursion by checking if the click originated from the file input
        if (e.target === $fileInput[0]) {
            return;
        }
        if (e.target === this || e.target.closest('#upload-prompt')) {
            $fileInput.click();
        }
    });
    
    // Drag and drop handlers
    $uploadZone.on('dragover dragenter', function(e) {
        e.preventDefault();
        e.stopPropagation();
        $(this).addClass('dragover');
    });
    
    $uploadZone.on('dragleave dragend', function(e) {
        e.preventDefault();
        e.stopPropagation();
        $(this).removeClass('dragover');
    });
    
    $uploadZone.on('drop', function(e) {
        e.preventDefault();
        e.stopPropagation();
        $(this).removeClass('dragover');
        
        const files = e.originalEvent.dataTransfer.files;
        handleFiles(files);
    });
    
    // Handle file selection
    function handleFiles(files) {
        if (files.length === 0) return;
        
        // Validate upload count first
        if (!validateUploadCount(files.length)) {
            return;
        }
        
        const validFiles = [];
        const errors = [];
        
        Array.from(files).forEach(file => {
            if (validateFile(file)) {
                // Check for duplicates
                const isDuplicate = selectedFiles.some(existing => 
                    existing.file.name === file.name && 
                    existing.file.size === file.size
                );
                
                if (isDuplicate) {
                    errors.push(`File "${file.name}" is already selected.`);
                    return;
                }
                
                const fileObj = {
                    file: file,
                    id: fileCounter++,
                    metadata: {
                        ...getDefaultMetadata(),
                        title: getSharedValue('title'),
                        description: getSharedValue('description'),
                        caption: getSharedValue('caption'),
                        category: getSharedValue('category'),
                        tags: getSharedValue('tags'),
                        status: getSharedValue('status') || 'active',
                        event_id: getSharedValue('event_id')
                    }
                };
                
                validFiles.push(fileObj);
            }
        });
        
        // Add valid files to selection
        selectedFiles.push(...validFiles);
        
        // Show summary
        if (validFiles.length > 0) {
            toastr.success(`Successfully added ${validFiles.length} file(s) for upload.`);
        }
        
        if (errors.length > 0) {
            errors.forEach(error => toastr.warning(error));
        }
        
        updateUI();
        renderPreviews();
    }
    
    // Get shared field values
    function getSharedValue(fieldName) {
        const element = document.getElementById(`shared_${fieldName}`);
        return element ? element.value : '';
    }

    // File validation
    function validateFile(file) {
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp', 'image/svg+xml'];
        const maxSize = 10 * 1024 * 1024; // 10MB
        const minSize = 1024; // 1KB minimum
        
        if (!allowedTypes.includes(file.type)) {
            toastr.error(`Invalid file type "${file.type}": ${file.name}. Please upload JPEG, PNG, GIF, WebP, or SVG images only.`);
            return false;
        }
        
        if (file.size > maxSize) {
            toastr.error(`File "${file.name}" is too large (${(file.size / 1024 / 1024).toFixed(2)}MB). Maximum size allowed is 10MB.`);
            return false;
        }
        
        if (file.size < minSize) {
            toastr.error(`File "${file.name}" is too small. Minimum size is 1KB.`);
            return false;
        }
        
        return true;
    }
    
    // Validate total upload count
    function validateUploadCount(newFilesCount) {
        const maxFiles = 50;
        const currentCount = selectedFiles.length;
        
        if (currentCount + newFilesCount > maxFiles) {
            toastr.error(`Cannot upload ${newFilesCount} more files. Maximum ${maxFiles} files allowed. Currently have ${currentCount} files.`);
            return false;
        }
        
        return true;
    }
    
    // Get default metadata for new images
    function getDefaultMetadata() {
        return {
            title: '',
            description: '',
            alt_text: '',
            caption: '',
            category: '',
            tags: '',
            status: 'active',
            sort_order: 0,
            is_featured: false,
            event_id: '',
            meta_title: '',
            meta_keywords: '',
            meta_description: ''
        };
    }
    
    // Update UI visibility
    function updateUI() {
        const hasFiles = selectedFiles.length > 0;
        
        if (hasFiles) {
            $('#upload-prompt').hide();
            $sharedFields.show();
            $formFooter.show();
        } else {
            $('#upload-prompt').show();
            $sharedFields.hide();
            $formFooter.hide();
        }
        
        $imageCount.text(selectedFiles.length);
    }
    
    // Render image previews
    function renderPreviews() {
        $imagePreviewsContainer.empty();
        
        selectedFiles.forEach((fileObj, index) => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const previewHtml = createPreviewCard(fileObj, index, e.target.result);
                $imagePreviewsContainer.append(previewHtml);
            };
            reader.readAsDataURL(fileObj.file);
        });
    }
    
    // Create preview card HTML
    function createPreviewCard(fileObj, index, imageSrc) {
        const events = @json($events);
        const eventOptions = events.map(event => 
            `<option value="${event.id}" ${fileObj.metadata.event_id == event.id ? 'selected' : ''}>
                ${event.title} - ${event.formatted_date}
            </option>`
        ).join('');
        
        function getEventOptions(selectedEventId) {
            return events.map(event => 
                `<option value="${event.id}" ${selectedEventId == event.id ? 'selected' : ''}>
                    ${event.title} - ${event.formatted_date}
                </option>`
            ).join('');
        }
        
        return `
            <div class="col-lg-4 col-md-6 col-sm-12 mb-4" data-file-id="${fileObj.id}">
                <div class="image-preview-card position-relative">
                    <button type="button" class="btn btn-danger btn-sm remove-image" data-file-id="${fileObj.id}">
                        <i class="fas fa-times"></i>
                    </button>
                    <img src="${imageSrc}" alt="Preview" class="image-preview">
                    <div class="p-3">
                        <h6 class="mb-2">${fileObj.file.name}</h6>
                        <small class="text-muted d-block mb-3">
                            Size: ${(fileObj.file.size / 1024 / 1024).toFixed(2)} MB
                        </small>
                        
                        <!-- Basic Fields -->
                        <div class="form-group mb-2">
                            <label class="small font-weight-bold">Title</label>
                            <input type="text" class="form-control form-control-sm" 
                                   name="metadata[${index}][title]" 
                                   value="${fileObj.metadata.title || ''}"
                                   placeholder="Individual title (overrides shared)">
                        </div>
                        
                        <div class="form-group mb-2">
                            <label class="small font-weight-bold">Description</label>
                            <textarea class="form-control form-control-sm" rows="2"
                                      name="metadata[${index}][description]"
                                      placeholder="Individual description (overrides shared)">${fileObj.metadata.description || ''}</textarea>
                        </div>
                        
                        <div class="form-group mb-2">
                            <label class="small font-weight-bold">Alt Text</label>
                            <input type="text" class="form-control form-control-sm" 
                                   name="metadata[${index}][alt_text]" 
                                   value="${fileObj.metadata.alt_text || ''}"
                                   placeholder="Describe this image">
                        </div>
                        
                        <div class="form-group mb-2">
                            <label class="small font-weight-bold">Caption</label>
                            <input type="text" class="form-control form-control-sm" 
                                   name="metadata[${index}][caption]" 
                                   value="${fileObj.metadata.caption || ''}"
                                   placeholder="Individual caption (overrides shared)">
                        </div>
                        
                        <div class="form-group mb-2">
                            <label class="small font-weight-bold">Category</label>
                            <input type="text" class="form-control form-control-sm" 
                                   name="metadata[${index}][category]" 
                                   value="${fileObj.metadata.category || ''}"
                                   placeholder="Individual category (overrides shared)">
                        </div>
                        
                        <div class="form-group mb-2">
                            <label class="small font-weight-bold">Tags</label>
                            <input type="text" class="form-control form-control-sm" 
                                   name="metadata[${index}][tags]" 
                                   value="${fileObj.metadata.tags || ''}"
                                   placeholder="Individual tags (overrides shared)">
                        </div>
                        
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group mb-2">
                                    <label class="small font-weight-bold required">Status</label>
                                    <select class="form-control form-control-sm" name="metadata[${index}][status]">
                                        <option value="active" ${fileObj.metadata.status === 'active' ? 'selected' : ''}>Active</option>
                                        <option value="inactive" ${fileObj.metadata.status === 'inactive' ? 'selected' : ''}>Inactive</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group mb-2">
                                    <label class="small font-weight-bold">Sort Order</label>
                                    <input type="number" class="form-control form-control-sm" 
                                           name="metadata[${index}][sort_order]" 
                                           value="${fileObj.metadata.sort_order}" min="0">
                                </div>
                            </div>
                        </div>
                        
                        <!-- Toggle Advanced Metadata -->
                        <button type="button" class="btn btn-secondary btn-sm btn-toggle-metadata mb-2" 
                                data-target="#metadata-${fileObj.id}">
                            <i class="fas fa-cog"></i> Advanced Options
                        </button>
                        
                        <!-- Advanced Metadata Section -->
                        <div id="metadata-${fileObj.id}" class="metadata-section">
                            <div class="form-group mb-2">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" 
                                           id="featured-${fileObj.id}" name="metadata[${index}][is_featured]" 
                                           value="1" ${fileObj.metadata.is_featured ? 'checked' : ''}>
                                    <label class="custom-control-label small" for="featured-${fileObj.id}">
                                        Featured Image
                                    </label>
                                </div>
                            </div>
                            
                            <div class="form-group mb-2">
                                <label class="small font-weight-bold">Associated Event</label>
                                <select class="form-control form-control-sm" name="metadata[${index}][event_id]">
                                    <option value="">No Event Association</option>
                                    ${eventOptions}
                                </select>
                            </div>
                            
                            <div class="form-group mb-2">
                                <label class="small font-weight-bold">Meta Title</label>
                                <input type="text" class="form-control form-control-sm" 
                                       name="metadata[${index}][meta_title]" 
                                       value="${fileObj.metadata.meta_title || ''}">
                            </div>
                            
                            <div class="form-group mb-2">
                                <label class="small font-weight-bold">Meta Keywords</label>
                                <input type="text" class="form-control form-control-sm" 
                                       name="metadata[${index}][meta_keywords]" 
                                       value="${fileObj.metadata.meta_keywords || ''}"
                                       placeholder="keyword1, keyword2">
                            </div>
                            
                            <div class="form-group mb-0">
                                <label class="small font-weight-bold">Meta Description</label>
                                <textarea class="form-control form-control-sm" rows="2"
                                          name="metadata[${index}][meta_description]"
                                          placeholder="SEO description">${fileObj.metadata.meta_description || ''}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }
    
    // Remove image handler
    $(document).on('click', '.remove-image', function() {
        const fileId = parseInt($(this).data('file-id'));
        selectedFiles = selectedFiles.filter(f => f.id !== fileId);
        $(this).closest('.col-lg-4').remove();
        updateUI();
        
        if (selectedFiles.length === 0) {
            $fileInput.val('');
        }
    });
    
    // Toggle metadata sections
    $(document).on('click', '.btn-toggle-metadata', function() {
        const target = $($(this).data('target'));
        target.toggleClass('expanded');
        
        const icon = $(this).find('i');
        if (target.hasClass('expanded')) {
            icon.removeClass('fa-cog').addClass('fa-cog fa-spin');
            $(this).removeClass('btn-secondary').addClass('btn-secondary');
        } else {
            icon.removeClass('fa-spin');
            $(this).removeClass('btn-secondary').addClass('btn-secondary');
        }
    });
    
    // Clear all images
    $('#clear-all').on('click', function() {
        if (confirm('Are you sure you want to remove all selected images?')) {
            selectedFiles = [];
            $fileInput.val('');
            updateUI();
            renderPreviews();
        }
    });
    
    // Form submission
    $('#batch-gallery-form').on('submit', function(e) {
        e.preventDefault();
        
        if (selectedFiles.length === 0) {
            toastr.error('Please select at least one image to upload.');
            return;
        }
        
        const formData = new FormData();
        
        // Add CSRF token
        formData.append('_token', $('meta[name="csrf-token"]').attr('content'));
        
        // Add shared fields
        formData.append('shared_title', $('#shared_title').val());
        formData.append('shared_description', $('#shared_description').val());
        formData.append('shared_category', $('#shared_category').val());
        formData.append('shared_tags', $('#shared_tags').val());
        formData.append('shared_status', $('#shared_status').val());
        formData.append('shared_caption', $('#shared_caption').val());
        formData.append('shared_event_id', $('#shared_event_id').val());
        
        // Add images and metadata
        selectedFiles.forEach((fileObj, index) => {
            formData.append(`images[${index}]`, fileObj.file);
            
            // Add metadata for each image with correct indexing
            const metadataInputs = $(`.col-lg-4[data-file-id="${fileObj.id}"] input, .col-lg-4[data-file-id="${fileObj.id}"] select, .col-lg-4[data-file-id="${fileObj.id}"] textarea`);
            metadataInputs.each(function() {
                const originalName = $(this).attr('name');
                let value = $(this).val();
                
                if ($(this).attr('type') === 'checkbox') {
                    value = $(this).is(':checked') ? '1' : '0';
                }
                
                if (originalName) {
                    // Replace the template index with the actual array index
                    const correctedName = originalName.replace(/metadata\[\d+\]/, `metadata[${index}]`);
                    formData.append(correctedName, value || '');
                }
            });
        });
        
        const $submitBtn = $('#upload-btn');
        const originalText = $submitBtn.html();
        
        $submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Uploading...');
        
        // Show progress
        $('#upload-prompt').hide();
        $('#upload-progress').removeClass('d-none');
        
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            xhr: function() {
                const xhr = new window.XMLHttpRequest();
                xhr.upload.addEventListener('progress', function(evt) {
                    if (evt.lengthComputable) {
                        const percentComplete = (evt.loaded / evt.total) * 100;
                        $('.progress-bar').css('width', percentComplete + '%');
                    }
                }, false);
                return xhr;
            },
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    if (response.redirect) {
                        setTimeout(() => {
                            window.location.href = response.redirect;
                        }, 1500);
                    }
                } else {
                    toastr.error(response.message || 'Upload failed');
                }
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    let errorMessage = 'Validation errors occurred:\n';
                    $.each(errors, function(field, messages) {
                        errorMessage += `- ${messages[0]}\n`;
                    });
                    toastr.error(errorMessage);
                } else {
                    toastr.error('An error occurred during upload. Please try again.');
                }
            },
            complete: function() {
                $submitBtn.prop('disabled', false).html(originalText);
                $('#upload-progress').addClass('d-none');
                $('#upload-prompt').show();
            }
        });
    });
});
</script>
@endpush