@extends('layouts.app')

@section('title', 'Share Your Story - Testimonials - CKLS')
@section('meta_description', 'Share your inspiring story and experience with CKLS programs. Help others by telling them how our programs have impacted your life.')

@section('content')
    <!-- Breadcrumb Area -->
    <div class="breadcrumb-area bg-light py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('testimonials.index') }}">Testimonials</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Share Your Story</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <!-- Testimonial Create Section -->
    <div class="testimonial-create-area rts-section-gap">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <!-- Header -->
                    <div class="text-center mb-5">
                        <h1 class="title mb-3">Share Your Success Story</h1>
                        <p class="lead">
                            Your experience matters! Help inspire others by sharing how CKLS programs 
                            have made a positive impact in your life and community.
                        </p>
                    </div>

                    <!-- Create Form -->
                    <div class="testimonial-create-form">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-primary text-white">
                                <h4 class="mb-0">
                                    <i class="fas fa-heart me-2"></i>
                                    Tell Us Your Story
                                </h4>
                            </div>
                            <div class="card-body p-4">
                                @if($errors->any())
                                    <div class="alert alert-danger">
                                        <h6><i class="fas fa-exclamation-triangle me-2"></i>Please fix the following errors:</h6>
                                        <ul class="mb-0">
                                            @foreach($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <form method="POST" action="{{ route('testimonials.store') }}" enctype="multipart/form-data" id="testimonialCreateForm">
                                    @csrf
                                    
                                    <!-- Personal Information Section -->
                                    <div class="form-section mb-5">
                                        <h5 class="section-title mb-4">
                                            <i class="fas fa-user me-2 text-primary"></i>
                                            Personal Information
                                        </h5>
                                        
                                        <div class="row">
                                            <!-- Name Field -->
                                            <div class="col-md-6 mb-3">
                                                <label for="name" class="form-label fw-bold">
                                                    Full Name <span class="text-danger">*</span>
                                                </label>
                                                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" 
                                                       value="{{ old('name') }}" placeholder="Enter your full name" required maxlength="255">
                                                @error('name')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            
                                            <!-- Email Field -->
                                            <div class="col-md-6 mb-3">
                                                <label for="email" class="form-label fw-bold">
                                                    Email Address <span class="text-danger">*</span>
                                                </label>
                                                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" 
                                                       value="{{ old('email') }}" placeholder="your.email@example.com" required>
                                                <div class="form-text">We'll use this to contact you if needed (not displayed publicly)</div>
                                                @error('email')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <!-- Position Field -->
                                            <div class="col-md-6 mb-3">
                                                <label for="position" class="form-label fw-bold">
                                                    Position/Title
                                                </label>
                                                <input type="text" name="position" id="position" class="form-control @error('position') is-invalid @enderror" 
                                                       value="{{ old('position') }}" placeholder="e.g., Parent, Student, Community Leader" maxlength="255">
                                                <div class="form-text">Optional - helps provide context for your testimonial</div>
                                                @error('position')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            
                                            <!-- Location Field -->
                                            <div class="col-md-6 mb-3">
                                                <label for="location" class="form-label fw-bold">
                                                    Location
                                                </label>
                                                <input type="text" name="location" id="location" class="form-control @error('location') is-invalid @enderror" 
                                                       value="{{ old('location') }}" placeholder="e.g., Chicago, IL" maxlength="255">
                                                <div class="form-text">Optional - city and state/country</div>
                                                @error('location')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        
                                        <!-- Photo Upload -->
                                        <div class="mb-3">
                                            <label for="image" class="form-label fw-bold">
                                                <i class="fas fa-camera me-2"></i>
                                                Your Photo
                                            </label>
                                            <input type="file" name="image" id="image" class="form-control @error('image') is-invalid @enderror" 
                                                   accept="image/*">
                                            <div class="form-text">
                                                Optional - Upload a professional photo (JPG, PNG, max 2MB). 
                                                Photos help make testimonials more personal and trustworthy.
                                            </div>
                                            @error('image')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            
                                            <!-- Image Preview -->
                                            <div id="imagePreview" class="mt-3" style="display: none;">
                                                <img id="previewImg" src="" alt="Preview" class="rounded" style="max-width: 150px; max-height: 150px;">
                                                <button type="button" class="btn btn-sm btn-outline-danger ms-2" onclick="removeImage()">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Program Information Section -->
                                    <div class="form-section mb-5">
                                        <h5 class="section-title mb-4">
                                            <i class="fas fa-graduation-cap me-2 text-success"></i>
                                            Program Experience
                                        </h5>
                                        
                                        <div class="row">
                                            <!-- Program Field -->
                                            <div class="col-md-6 mb-3">
                                                <label for="program" class="form-label fw-bold">
                                                    Which Program? <span class="text-danger">*</span>
                                                </label>
                                                <select name="program" id="program" class="form-select @error('program') is-invalid @enderror" required>
                                                    <option value="">Select a program</option>
                                                    <option value="leadership_development" {{ old('program') == 'leadership_development' ? 'selected' : '' }}>Leadership Development</option>
                                                    <option value="relationship_education" {{ old('program') == 'relationship_education' ? 'selected' : '' }}>Relationship Education</option>
                                                    <option value="family_life" {{ old('program') == 'family_life' ? 'selected' : '' }}>Family Life Programs</option>
                                                    <option value="fatherhood_initiative" {{ old('program') == 'fatherhood_initiative' ? 'selected' : '' }}>Fatherhood Initiative</option>
                                                    <option value="education_programs" {{ old('program') == 'education_programs' ? 'selected' : '' }}>Education Programs</option>
                                                    <option value="community_outreach" {{ old('program') == 'community_outreach' ? 'selected' : '' }}>Community Outreach</option>
                                                    <option value="other" {{ old('program') == 'other' ? 'selected' : '' }}>Other</option>
                                                </select>
                                                @error('program')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            
                                            <!-- Rating Field -->
                                            <div class="col-md-6 mb-3">
                                                <label for="rating" class="form-label fw-bold">
                                                    Overall Rating <span class="text-danger">*</span>
                                                </label>
                                                <select name="rating" id="rating" class="form-select @error('rating') is-invalid @enderror" required>
                                                    <option value="">Rate your experience</option>
                                                    <option value="5" {{ old('rating') == '5' ? 'selected' : '' }}>⭐⭐⭐⭐⭐ Excellent (5 stars)</option>
                                                    <option value="4" {{ old('rating') == '4' ? 'selected' : '' }}>⭐⭐⭐⭐ Very Good (4 stars)</option>
                                                    <option value="3" {{ old('rating') == '3' ? 'selected' : '' }}>⭐⭐⭐ Good (3 stars)</option>
                                                    <option value="2" {{ old('rating') == '2' ? 'selected' : '' }}>⭐⭐ Fair (2 stars)</option>
                                                    <option value="1" {{ old('rating') == '1' ? 'selected' : '' }}>⭐ Poor (1 star)</option>
                                                </select>
                                                @error('rating')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <!-- Program Duration -->
                                            <div class="col-md-6 mb-3">
                                                <label for="program_duration" class="form-label fw-bold">
                                                    Program Duration
                                                </label>
                                                <input type="text" name="program_duration" id="program_duration" class="form-control @error('program_duration') is-invalid @enderror" 
                                                       value="{{ old('program_duration') }}" placeholder="e.g., 6 weeks, 3 months" maxlength="100">
                                                <div class="form-text">How long did you participate in the program?</div>
                                                @error('program_duration')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            
                                            <!-- Completion Date -->
                                            <div class="col-md-6 mb-3">
                                                <label for="completion_date" class="form-label fw-bold">
                                                    Completion Date
                                                </label>
                                                <input type="month" name="completion_date" id="completion_date" class="form-control @error('completion_date') is-invalid @enderror" 
                                                       value="{{ old('completion_date') }}" max="{{ date('Y-m') }}">
                                                <div class="form-text">When did you complete the program?</div>
                                                @error('completion_date')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Testimonial Content Section -->
                                    <div class="form-section mb-5">
                                        <h5 class="section-title mb-4">
                                            <i class="fas fa-quote-left me-2 text-warning"></i>
                                            Your Story
                                        </h5>
                                        
                                        <!-- Content Field -->
                                        <div class="mb-4">
                                            <label for="content" class="form-label fw-bold">
                                                Your Testimonial <span class="text-danger">*</span>
                                            </label>
                                            <textarea name="content" id="content" class="form-control @error('content') is-invalid @enderror" 
                                                    rows="8" placeholder="Share your experience with CKLS programs. How did it impact your life? What would you tell others considering joining?" required>{{ old('content') }}</textarea>
                                            <div class="form-text">
                                                Tell us about your experience, what you learned, how it helped you, and what you'd tell others. 
                                                Be specific and authentic - your story could inspire someone else to take the first step.
                                            </div>
                                            <div class="character-count text-end mt-2">
                                                <small class="text-muted"><span id="contentCount">0</span> characters</small>
                                            </div>
                                            @error('content')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <!-- Writing Tips -->
                                        <div class="alert alert-info">
                                            <h6 class="alert-heading">
                                                <i class="fas fa-lightbulb me-2"></i>
                                                Writing Tips
                                            </h6>
                                            <ul class="mb-0 small">
                                                <li>Be specific about how the program helped you</li>
                                                <li>Share concrete examples or outcomes</li>
                                                <li>Mention what you learned or skills you gained</li>
                                                <li>Include how it impacted your family or community</li>
                                                <li>Be honest and authentic - real stories resonate most</li>
                                            </ul>
                                        </div>
                                    </div>

                                    <!-- Settings Section -->
                                    <div class="form-section mb-5">
                                        <h5 class="section-title mb-4">
                                            <i class="fas fa-cog me-2 text-secondary"></i>
                                            Privacy & Display Settings
                                        </h5>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-check mb-3">
                                                    <input type="checkbox" name="status" id="status" class="form-check-input" value="1" 
                                                           {{ old('status', true) ? 'checked' : '' }}>
                                                    <label for="status" class="form-check-label fw-bold">
                                                        <i class="fas fa-eye me-2 text-success"></i>
                                                        Make my testimonial public
                                                    </label>
                                                    <div class="form-text">Allow others to see and be inspired by your story</div>
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-6">
                                                <div class="form-check mb-3">
                                                    <input type="checkbox" name="allow_contact" id="allow_contact" class="form-check-input" value="1" 
                                                           {{ old('allow_contact') ? 'checked' : '' }}>
                                                    <label for="allow_contact" class="form-check-label fw-bold">
                                                        <i class="fas fa-envelope me-2 text-info"></i>
                                                        Allow CKLS to contact me
                                                    </label>
                                                    <div class="form-text">For follow-up stories or program updates</div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Sort Order -->
                                        <div class="mb-3">
                                            <label for="sort_order" class="form-label fw-bold">
                                                <i class="fas fa-sort-numeric-up me-2 text-secondary"></i>
                                                Priority (Optional)
                                            </label>
                                            <input type="number" name="sort_order" id="sort_order" class="form-control @error('sort_order') is-invalid @enderror" 
                                                   value="{{ old('sort_order', 100) }}" min="0" max="999">
                                            <div class="form-text">Lower numbers appear first (leave as default unless specified)</div>
                                            @error('sort_order')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Agreement Section -->
                                    <div class="form-section mb-4">
                                        <div class="card bg-light border-0">
                                            <div class="card-body p-4">
                                                <h6 class="mb-3">
                                                    <i class="fas fa-shield-alt me-2 text-primary"></i>
                                                    Terms and Agreement
                                                </h6>
                                                
                                                <div class="form-check mb-3">
                                                    <input type="checkbox" name="agree_terms" id="agree_terms" class="form-check-input" value="1" required>
                                                    <label for="agree_terms" class="form-check-label">
                                                        I agree that CKLS may use my testimonial for promotional purposes, including on their website, social media, and marketing materials. <span class="text-danger">*</span>
                                                    </label>
                                                </div>
                                                
                                                <div class="form-check mb-3">
                                                    <input type="checkbox" name="agree_accuracy" id="agree_accuracy" class="form-check-input" value="1" required>
                                                    <label for="agree_accuracy" class="form-check-label">
                                                        I confirm that this testimonial is accurate and based on my genuine experience with CKLS programs. <span class="text-danger">*</span>
                                                    </label>
                                                </div>
                                                
                                                <div class="form-check">
                                                    <input type="checkbox" name="agree_contact" id="agree_contact" class="form-check-input" value="1">
                                                    <label for="agree_contact" class="form-check-label">
                                                        I understand that CKLS may contact me to verify this testimonial or for follow-up purposes.
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Submit Buttons -->
                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('testimonials.index') }}" class="btn btn-outline-secondary">
                                                <i class="fas fa-arrow-left me-2"></i>
                                                Back to Testimonials
                                            </a>
                                        </div>
                                        <div class="d-flex gap-2">
                                            <button type="reset" class="btn btn-outline-warning">
                                                <i class="fas fa-undo me-2"></i>
                                                Reset Form
                                            </button>
                                            <button type="submit" class="btn btn-success btn-lg">
                                                <i class="fas fa-heart me-2"></i>
                                                Share My Story
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Help Section -->
                    <div class="help-section mt-5">
                        <div class="card border-0 bg-info bg-opacity-10">
                            <div class="card-body p-4">
                                <h5 class="mb-3">
                                    <i class="fas fa-question-circle me-2 text-info"></i>
                                    Need Help?
                                </h5>
                                <div class="row">
                                    <div class="col-md-6">
                                        <p class="mb-2"><strong>Having trouble with the form?</strong></p>
                                        <ul class="list-unstyled small">
                                            <li class="mb-1">• Make sure all required fields are filled</li>
                                            <li class="mb-1">• Check that your image is under 2MB</li>
                                            <li class="mb-1">• Use a valid email address</li>
                                        </ul>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="mb-2"><strong>Questions about sharing your story?</strong></p>
                                        <p class="small mb-2">Contact us at:</p>
                                        <ul class="list-unstyled small">
                                            <li class="mb-1">📧 testimonials@ckls.org</li>
                                            <li class="mb-1">📞 (555) 123-4567</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
<style>
.form-section {
    border-left: 4px solid #007bff;
    padding-left: 1rem;
}

.section-title {
    color: #2c3e50;
    font-weight: 600;
    border-bottom: 2px solid #e9ecef;
    padding-bottom: 0.5rem;
}

.form-label {
    color: #495057;
}

.character-count {
    margin-top: 0.25rem;
}

.form-check-label {
    color: #495057;
    line-height: 1.4;
}

.alert-info {
    border-left: 4px solid #17a2b8;
}

#imagePreview img {
    border: 2px solid #dee2e6;
}

@media (max-width: 768px) {
    .d-flex.justify-content-between {
        flex-direction: column;
    }
    
    .d-flex.gap-2 {
        justify-content: center;
        margin-top: 0.5rem;
    }
    
    .form-section {
        border-left: none;
        border-top: 4px solid #007bff;
        padding-left: 0;
        padding-top: 1rem;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Character counter for content
    const contentTextarea = document.getElementById('content');
    const contentCount = document.getElementById('contentCount');
    
    function updateCharacterCount() {
        const length = contentTextarea.value.length;
        contentCount.textContent = length;
        
        if (length < 100) {
            contentCount.parentElement.classList.add('text-warning');
            contentCount.parentElement.classList.remove('text-success');
        } else if (length >= 100) {
            contentCount.parentElement.classList.remove('text-warning');
            contentCount.parentElement.classList.add('text-success');
        }
    }
    
    contentTextarea.addEventListener('input', updateCharacterCount);
    updateCharacterCount(); // Initial count
    
    // Image preview
    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('imagePreview');
    const previewImg = document.getElementById('previewImg');
    
    imageInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            // Check file size (2MB limit)
            if (file.size > 2 * 1024 * 1024) {
                alert('Image size must be less than 2MB. Please choose a smaller image.');
                this.value = '';
                imagePreview.style.display = 'none';
                return;
            }
            
            // Check file type
            if (!file.type.startsWith('image/')) {
                alert('Please select a valid image file.');
                this.value = '';
                imagePreview.style.display = 'none';
                return;
            }
            
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                imagePreview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        } else {
            imagePreview.style.display = 'none';
        }
    });
    
    // Form validation
    const form = document.getElementById('testimonialCreateForm');
    form.addEventListener('submit', function(e) {
        const name = document.getElementById('name').value.trim();
        const email = document.getElementById('email').value.trim();
        const program = document.getElementById('program').value;
        const rating = document.getElementById('rating').value;
        const content = contentTextarea.value.trim();
        const agreeTerms = document.getElementById('agree_terms').checked;
        const agreeAccuracy = document.getElementById('agree_accuracy').checked;
        
        if (!name) {
            e.preventDefault();
            alert('Please enter your full name.');
            document.getElementById('name').focus();
            return;
        }
        
        if (!email) {
            e.preventDefault();
            alert('Please enter your email address.');
            document.getElementById('email').focus();
            return;
        }
        
        if (!program) {
            e.preventDefault();
            alert('Please select which program you participated in.');
            document.getElementById('program').focus();
            return;
        }
        
        if (!rating) {
            e.preventDefault();
            alert('Please rate your experience.');
            document.getElementById('rating').focus();
            return;
        }
        
        if (content.length < 50) {
            e.preventDefault();
            alert('Please provide a more detailed testimonial (at least 50 characters).');
            contentTextarea.focus();
            return;
        }
        
        if (!agreeTerms) {
            e.preventDefault();
            alert('Please agree to allow CKLS to use your testimonial.');
            document.getElementById('agree_terms').focus();
            return;
        }
        
        if (!agreeAccuracy) {
            e.preventDefault();
            alert('Please confirm that your testimonial is accurate.');
            document.getElementById('agree_accuracy').focus();
            return;
        }
        
        // Show loading state
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Submitting...';
        submitBtn.disabled = true;
        
        // Re-enable button after 10 seconds in case of issues
        setTimeout(() => {
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }, 10000);
    });
    
    // Auto-save to localStorage (optional)
    const formFields = ['name', 'email', 'position', 'location', 'program', 'rating', 'program_duration', 'completion_date', 'content'];
    
    // Load saved data
    formFields.forEach(field => {
        const savedValue = localStorage.getItem('testimonial_' + field);
        if (savedValue && !document.getElementById(field).value) {
            document.getElementById(field).value = savedValue;
        }
    });
    
    // Save data on input
    formFields.forEach(field => {
        const element = document.getElementById(field);
        if (element) {
            element.addEventListener('input', function() {
                localStorage.setItem('testimonial_' + field, this.value);
            });
        }
    });
    
    // Clear saved data on successful submit
    form.addEventListener('submit', function() {
        formFields.forEach(field => {
            localStorage.removeItem('testimonial_' + field);
        });
    });
});

function removeImage() {
    document.getElementById('image').value = '';
    document.getElementById('imagePreview').style.display = 'none';
}
</script>
@endpush