@extends('layouts.admin')

@section('title', 'Create Partner')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Create New Partner</h3>
                    <a href="{{ route('admin.partners.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Partners
                    </a>
                </div>
                <div class="card-body">
                    <form id="partnerForm" action="{{ route('admin.partners.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-8">
                                <!-- Organization Name -->
                                <div class="form-group">
                                    <label for="organization_name">Organization Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('organization_name') is-invalid @enderror" 
                                           id="organization_name" name="organization_name" value="{{ old('organization_name') }}" required>
                                    @error('organization_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Legacy Name (for backward compatibility) -->
                                <div class="form-group">
                                    <label for="name">Display Name</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name') }}" placeholder="Leave empty to use organization name">
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Optional. If left empty, organization name will be used.</small>
                                </div>

                                <!-- Contact Information -->
                                <div class="card mt-3">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Contact Information</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <!-- Contact Person -->
                                                <div class="form-group">
                                                    <label for="contact_person">Contact Person</label>
                                                    <input type="text" class="form-control @error('contact_person') is-invalid @enderror" 
                                                           id="contact_person" name="contact_person" value="{{ old('contact_person') }}">
                                                    @error('contact_person')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <!-- Email -->
                                                <div class="form-group">
                                                    <label for="email">Email</label>
                                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                                           id="email" name="email" value="{{ old('email') }}">
                                                    @error('email')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <!-- Phone -->
                                                <div class="form-group">
                                                    <label for="phone">Phone</label>
                                                    <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                                                           id="phone" name="phone" value="{{ old('phone') }}">
                                                    @error('phone')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <!-- Website -->
                                                <div class="form-group">
                                                    <label for="website">Website</label>
                                                    <input type="url" class="form-control @error('website') is-invalid @enderror" 
                                                           id="website" name="website" value="{{ old('website') }}" placeholder="https://">
                                                    @error('website')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Description -->
                                <div class="form-group mt-3">
                                    <label for="description">Description</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                              id="description" name="description" rows="5" placeholder="Brief description of the partner organization...">{{ old('description') }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Message/Notes -->
                                <div class="form-group">
                                    <label for="message">Partnership Message</label>
                                    <textarea class="form-control @error('message') is-invalid @enderror" 
                                              id="message" name="message" rows="3" placeholder="Partnership details, goals, or special notes...">{{ old('message') }}</textarea>
                                    @error('message')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Admin Notes -->
                                <div class="form-group">
                                    <label for="admin_notes">Admin Notes</label>
                                    <textarea class="form-control @error('admin_notes') is-invalid @enderror" 
                                              id="admin_notes" name="admin_notes" rows="3" placeholder="Internal notes for admin use only...">{{ old('admin_notes') }}</textarea>
                                    @error('admin_notes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">These notes are only visible to administrators.</small>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <!-- Partnership Options -->
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Partnership Options</h5>
                                    </div>
                                    <div class="card-body">
                                        <!-- Partnership Type -->
                                        <div class="form-group">
                                            <label for="partnership_type">Partnership Type</label>
                                            <select class="form-control @error('partnership_type') is-invalid @enderror" id="partnership_type" name="partnership_type">
                                                <option value="">Select Type</option>
                                                <option value="sponsor" {{ old('partnership_type') == 'sponsor' ? 'selected' : '' }}>Sponsor</option>
                                                <option value="vendor" {{ old('partnership_type') == 'vendor' ? 'selected' : '' }}>Vendor</option>
                                                <option value="affiliate" {{ old('partnership_type') == 'affiliate' ? 'selected' : '' }}>Affiliate</option>
                                                <option value="strategic" {{ old('partnership_type') == 'strategic' ? 'selected' : '' }}>Strategic Partner</option>
                                                <option value="technology" {{ old('partnership_type') == 'technology' ? 'selected' : '' }}>Technology Partner</option>
                                                <option value="other" {{ old('partnership_type') == 'other' ? 'selected' : '' }}>Other</option>
                                            </select>
                                            @error('partnership_type')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Status -->
                                        <div class="form-group">
                                            <label for="status">Status <span class="text-danger">*</span></label>
                                            <select class="form-control @error('status') is-invalid @enderror" id="status" name="status" required>
                                                <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Active</option>
                                                <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                            </select>
                                            @error('status')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Approval Status -->
                                        <div class="form-group">
                                            <div class="form-check">
                                                <input type="checkbox" class="form-check-input" id="is_approved" name="is_approved" value="1" {{ old('is_approved', true) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="is_approved">
                                                    Approved
                                                </label>
                                            </div>
                                            <small class="form-text text-muted">Partners created by admin are approved by default.</small>
                                        </div>

                                        <!-- Featured -->
                                        <div class="form-group">
                                            <div class="form-check">
                                                <input type="checkbox" class="form-check-input" id="featured" name="featured" value="1" {{ old('featured') ? 'checked' : '' }}>
                                                <label class="form-check-label" for="featured">
                                                    Featured Partner
                                                </label>
                                            </div>
                                            <small class="form-text text-muted">Featured partners appear prominently on the site.</small>
                                        </div>

                                        <!-- Sort Order -->
                                        <div class="form-group">
                                            <label for="sort_order">Sort Order</label>
                                            <input type="number" class="form-control @error('sort_order') is-invalid @enderror" 
                                                   id="sort_order" name="sort_order" value="{{ old('sort_order', 0) }}" min="0">
                                            @error('sort_order')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <small class="form-text text-muted">Lower numbers appear first.</small>
                                        </div>
                                    </div>
                                </div>

                                <!-- Logo -->
                                <div class="card mt-3">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Partner Logo</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group">
                                            <input type="file" class="form-control-file @error('logo') is-invalid @enderror" 
                                                   id="logo" name="logo" accept="image/*">
                                            @error('logo')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <small class="form-text text-muted">Supported formats: JPEG, PNG, JPG, GIF, SVG. Max size: 5MB</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-primary" id="saveBtn">
                                <i class="fas fa-save"></i> <span>Create Partner</span>
                            </button>
                            <button type="submit" name="save_and_continue" value="1" class="btn btn-success" id="saveAndContinueBtn">
                                <i class="fas fa-save"></i> <span>Save & Continue Editing</span>
                            </button>
                            <a href="{{ route('admin.partners.index') }}" class="btn btn-secondary ml-2">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Auto-fill name field from organization_name if empty
    $('#organization_name').on('input', function() {
        const orgName = $(this).val();
        const nameField = $('#name');
        if (!nameField.val()) {
            nameField.val(orgName);
        }
    });

    // Form submission handling
    $('#partnerForm').on('submit', function(e) {
        const submitBtn = $(e.originalEvent.submitter);
        const btnText = submitBtn.find('span');
        const btnIcon = submitBtn.find('i');
        
        // Disable button and show loading state
        submitBtn.prop('disabled', true);
        btnIcon.removeClass().addClass('fas fa-spinner fa-spin');
        btnText.text('Saving...');
    });

    // Preview logo on file selection
    $('#logo').on('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                // Remove existing preview
                $('.logo-preview').remove();
                
                // Create preview
                const preview = $('<div class="logo-preview mt-2"><img src="' + e.target.result + '" class="img-thumbnail" style="max-width: 200px; max-height: 150px;"><br><small class="text-muted">Logo Preview</small></div>');
                $('#logo').parent().append(preview);
            };
            reader.readAsDataURL(file);
        }
    });
});
</script>
@endpush