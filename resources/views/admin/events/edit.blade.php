@extends('layouts.admin')

@section('title', 'Edit Event - Admin Panel')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0 text-gray-800">Edit Event</h1>
                <a href="{{ route('admin.events.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Events
                </a>
            </div>
        </div>
    </div>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-white">Event Details</h6>
            </div>
            <div class="card-body">
                <form id="eventForm" action="{{ route('admin.events.update', $event) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="title" class="form-label">Event Title *</label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                   id="title" name="title" value="{{ old('title', $event->title ?? '') }}" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="event_date" class="form-label">Event Date & Time *</label>
                            <input type="datetime-local" class="form-control @error('event_date') is-invalid @enderror" 
                                   id="event_date" name="event_date" 
                                   value="{{ old('event_date', isset($event) ? $event->event_date->format('Y-m-d\TH:i') : '') }}" required>
                            @error('event_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="location" class="form-label">Location *</label>
                            <input type="text" class="form-control @error('location') is-invalid @enderror" 
                                   id="location" name="location" value="{{ old('location', $event->location ?? '') }}" required>
                            @error('location')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="price" class="form-label">Price (Optional)</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" class="form-control @error('price') is-invalid @enderror" 
                                       id="price" name="price" value="{{ old('price', $event->price ?? '') }}" step="0.01" min="0">
                            </div>
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="max_participants" class="form-label">Max Participants (Optional)</label>
                            <input type="number" class="form-control @error('max_participants') is-invalid @enderror" 
                                   id="max_participants" name="max_participants" value="{{ old('max_participants', $event->max_participants ?? '') }}" min="1">
                            @error('max_participants')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="short_description" class="form-label">Short Description</label>
                        <textarea class="form-control @error('short_description') is-invalid @enderror" 
                                  id="short_description" name="short_description" rows="3">{{ old('short_description', $event->short_description ?? '') }}</textarea>
                        @error('short_description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Full Description *</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="6" required>{{ old('description', $event->description ?? '') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label">Event Image</label>
                        @if(isset($event) && $event->image)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $event->image) }}" alt="Current Image" class="img-thumbnail" style="max-width: 200px;">
                                <p class="text-muted small">Current image</p>
                            </div>
                        @endif
                        <input type="file" class="form-control @error('image') is-invalid @enderror" 
                               id="image" name="image" accept="image/*">
                        <div class="form-text">Leave empty to keep current image. Supported formats: JPEG, PNG, JPG, GIF. Max size: 2MB</div>
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-control @error('status') is-invalid @enderror" id="status" name="status">
                                <option value="upcoming" {{ old('status', $event->status ?? '') === 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                                <option value="ongoing" {{ old('status', $event->status ?? '') === 'ongoing' ? 'selected' : '' }}>Ongoing</option>
                                <option value="completed" {{ old('status', $event->status ?? '') === 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="cancelled" {{ old('status', $event->status ?? '') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="is_active" class="form-label">Visibility</label>
                            <select class="form-control @error('is_active') is-invalid @enderror" id="is_active" name="is_active">
                                <option value="1" {{ old('is_active', $event->is_active ?? '1') == '1' ? 'selected' : '' }}>Active (Visible)</option>
                                <option value="0" {{ old('is_active', $event->is_active ?? '1') == '0' ? 'selected' : '' }}>Inactive (Hidden)</option>
                            </select>
                            @error('is_active')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <h5 class="mb-3">Contact Information</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <label for="contact_email" class="form-label">Contact Email</label>
                                <input type="email" class="form-control @error('contact_info.email') is-invalid @enderror" 
                                       id="contact_email" name="contact_info[email]" 
                                       value="{{ old('contact_info.email', isset($event) && $event->contact_info && is_array($event->contact_info) ? $event->contact_info['email'] ?? '' : '') }}"
                                       placeholder="contact@ckls.org">
                                @error('contact_info.email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="contact_phone" class="form-label">Contact Phone</label>
                                <input type="text" class="form-control @error('contact_info.phone') is-invalid @enderror" 
                                       id="contact_phone" name="contact_info[phone]" 
                                       value="{{ old('contact_info.phone', isset($event) && $event->contact_info && is_array($event->contact_info) ? $event->contact_info['phone'] ?? '' : '') }}"
                                       placeholder="+1234567890">
                                @error('contact_info.phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <label for="contact_person" class="form-label">Contact Person</label>
                                <input type="text" class="form-control @error('contact_info.person') is-invalid @enderror" 
                                       id="contact_person" name="contact_info[person]" 
                                       value="{{ old('contact_info.person', isset($event) && $event->contact_info && is_array($event->contact_info) ? $event->contact_info['person'] ?? '' : '') }}"
                                       placeholder="John Doe">
                                @error('contact_info.person')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="contact_website" class="form-label">Website (Optional)</label>
                                <input type="url" class="form-control @error('contact_info.website') is-invalid @enderror" 
                                       id="contact_website" name="contact_info[website]" 
                                       value="{{ old('contact_info.website', isset($event) && $event->contact_info && is_array($event->contact_info) ? $event->contact_info['website'] ?? '' : '') }}"
                                       placeholder="https://www.ckls.org">
                                @error('contact_info.website')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <a href="{{ route('admin.events.index') }}" class="btn btn-secondary me-2">Cancel</a>
                        <button type="submit" id="saveBtn" class="btn btn-primary">
                            <i class="fas fa-save"></i> <span>Update Event</span>
                        </button>
                        <button type="submit" id="saveAndContinueBtn" name="save_and_continue" value="1" class="btn btn-success ms-2">
                            <i class="fas fa-save"></i> <span>Save & Continue Editing</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-white">Event Information</h6>
            </div>
            <div class="card-body">
                @if(isset($event))
                    <p><strong>Created:</strong> {{ $event->created_at->format('M d, Y H:i') ?? 'N/A' }}</p>
                    <p><strong>Last Updated:</strong> {{ $event->updated_at->format('M d, Y H:i') ?? 'N/A' }}</p>
                    <p><strong>Event ID:</strong> {{ $event->id ?? $id }}</p>
                @else
                    <p class="text-muted">Event information will be available after creation.</p>
                @endif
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
        const preview = $('#imagePreview');
        
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                if (!preview.length) {
                    $('#image').after('<div id="imagePreview" class="mt-2"></div>');
                }
                $('#imagePreview').html(`
                    <div class="position-relative d-inline-block">
                        <img src="${e.target.result}" class="img-thumbnail" style="max-width: 200px; max-height: 200px;">
                        <button type="button" class="btn btn-sm btn-danger position-absolute" style="top: 5px; right: 5px;" onclick="clearImagePreview()">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                `);
            };
            reader.readAsDataURL(file);
        } else {
            preview.remove();
        }
    });

    // AJAX form submission
    $('#eventForm').on('submit', function(e) {
        e.preventDefault();
        
        const form = $(this);
        const formData = new FormData(this);
        const submitBtn = $(document.activeElement);
        const isAndContinue = submitBtn.attr('name') === 'save_and_continue';
        
        // Show loading state
        const originalText = submitBtn.find('span').text();
        submitBtn.prop('disabled', true).find('span').text('Saving...');
        $('#saveBtn, #saveAndContinueBtn').prop('disabled', true);
        
        // Clear previous errors
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').remove();
        
        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    
                    if (!isAndContinue) {
                        // Redirect to index
                        window.location.href = '{{ route("admin.events.index") }}';
                    } else {
                        // Stay on edit page, just reload to show updated data
                        window.location.reload();
                    }
                } else {
                    toastr.error(response.message || 'An error occurred');
                }
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    // Validation errors
                    const errors = xhr.responseJSON.errors;
                    
                    $.each(errors, function(field, messages) {
                        const input = $(`[name="${field}"]`);
                        input.addClass('is-invalid');
                        
                        const errorDiv = $('<div class="invalid-feedback"></div>');
                        errorDiv.text(messages[0]);
                        input.after(errorDiv);
                    });
                    
                    toastr.error('Please check the form for errors');
                } else {
                    toastr.error('An error occurred while updating the event');
                }
            },
            complete: function() {
                // Reset button state
                $('#saveBtn, #saveAndContinueBtn').prop('disabled', false);
                submitBtn.find('span').text(originalText);
            }
        });
    });
});

// Clear image preview
function clearImagePreview() {
    $('#image').val('');
    $('#imagePreview').remove();
}
</script>
@endpush