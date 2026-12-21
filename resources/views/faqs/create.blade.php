@extends('layouts.app')

@section('title', 'Submit New Question - FAQ - CKLS')
@section('meta_description', 'Submit a new question to our FAQ section. Help us improve our knowledge base.')

@section('content')
    <!-- Breadcrumb Area -->
    <div class="breadcrumb-area bg-light py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('faqs.index') }}">FAQs</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Submit Question</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <!-- FAQ Create Section -->
    <div class="faq-create-area rts-section-gap">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <!-- Header -->
                    <div class="text-center mb-5">
                        <h1 class="title mb-3">Submit a New Question</h1>
                        <p class="lead">Have a question that's not answered in our FAQ? Submit it here and help us improve our knowledge base.</p>
                    </div>

                    <!-- Create Form -->
                    <div class="faq-create-form">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-primary text-white">
                                <h4 class="mb-0">
                                    <i class="fas fa-question-circle me-2"></i>
                                    New FAQ Submission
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

                                <form method="POST" action="{{ route('faqs.store') }}" id="faqForm">
                                    @csrf
                                    
                                    <!-- Question Field -->
                                    <div class="mb-4">
                                        <label for="question" class="form-label fw-bold">
                                            <i class="fas fa-question me-2 text-primary"></i>
                                            Question <span class="text-danger">*</span>
                                        </label>
                                        <textarea name="question" id="question" class="form-control @error('question') is-invalid @enderror" 
                                                rows="3" placeholder="Enter your question here..." required>{{ old('question') }}</textarea>
                                        <div class="form-text">Be specific and clear with your question (max 500 characters)</div>
                                        <div class="character-count text-end">
                                            <small class="text-muted"><span id="questionCount">0</span>/500</small>
                                        </div>
                                        @error('question')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Answer Field -->
                                    <div class="mb-4">
                                        <label for="answer" class="form-label fw-bold">
                                            <i class="fas fa-lightbulb me-2 text-success"></i>
                                            Answer <span class="text-danger">*</span>
                                        </label>
                                        <textarea name="answer" id="answer" class="form-control @error('answer') is-invalid @enderror" 
                                                rows="6" placeholder="Provide a detailed answer to your question..." required>{{ old('answer') }}</textarea>
                                        <div class="form-text">Provide a comprehensive answer that will help others with the same question</div>
                                        @error('answer')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Category Field -->
                                    <div class="mb-4">
                                        <label for="category" class="form-label fw-bold">
                                            <i class="fas fa-tag me-2 text-info"></i>
                                            Category
                                        </label>
                                        <select name="category" id="category" class="form-select @error('category') is-invalid @enderror">
                                            <option value="">Select a category (optional)</option>
                                            <option value="general" {{ old('category') == 'general' ? 'selected' : '' }}>General</option>
                                            <option value="programs" {{ old('category') == 'programs' ? 'selected' : '' }}>Programs</option>
                                            <option value="enrollment" {{ old('category') == 'enrollment' ? 'selected' : '' }}>Enrollment</option>
                                            <option value="technical" {{ old('category') == 'technical' ? 'selected' : '' }}>Technical</option>
                                            <option value="payment" {{ old('category') == 'payment' ? 'selected' : '' }}>Payment</option>
                                            <option value="support" {{ old('category') == 'support' ? 'selected' : '' }}>Support</option>
                                            @foreach($categories as $cat)
                                                @if(!in_array($cat, ['general', 'programs', 'enrollment', 'technical', 'payment', 'support']))
                                                    <option value="{{ $cat }}" {{ old('category') == $cat ? 'selected' : '' }}>{{ ucfirst($cat) }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <div class="form-text">Choose the most appropriate category for your question</div>
                                        @error('category')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Custom Category -->
                                    <div class="mb-4" id="customCategoryDiv" style="display: none;">
                                        <label for="custom_category" class="form-label fw-bold">
                                            <i class="fas fa-plus me-2 text-warning"></i>
                                            Custom Category
                                        </label>
                                        <input type="text" name="custom_category" id="custom_category" class="form-control" 
                                               placeholder="Enter custom category name..." maxlength="100">
                                        <div class="form-text">Create a new category if none of the existing ones fit</div>
                                    </div>

                                    <!-- Sort Order -->
                                    <div class="mb-4">
                                        <label for="sort_order" class="form-label fw-bold">
                                            <i class="fas fa-sort-numeric-up me-2 text-secondary"></i>
                                            Priority Order
                                        </label>
                                        <input type="number" name="sort_order" id="sort_order" class="form-control @error('sort_order') is-invalid @enderror" 
                                               value="{{ old('sort_order', 1) }}" min="0" max="999">
                                        <div class="form-text">Lower numbers appear first (0 = highest priority)</div>
                                        @error('sort_order')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Status and Featured Checkboxes -->
                                    <div class="row mb-4">
                                        <div class="col-md-6">
                                            <div class="form-check">
                                                <input type="checkbox" name="status" id="status" class="form-check-input" value="1" 
                                                       {{ old('status', true) ? 'checked' : '' }}>
                                                <label for="status" class="form-check-label fw-bold">
                                                    <i class="fas fa-eye me-2 text-success"></i>
                                                    Active (Visible to public)
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-check">
                                                <input type="checkbox" name="featured" id="featured" class="form-check-input" value="1" 
                                                       {{ old('featured') ? 'checked' : '' }}>
                                                <label for="featured" class="form-check-label fw-bold">
                                                    <i class="fas fa-star me-2 text-warning"></i>
                                                    Featured (Show in highlights)
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Submit Buttons -->
                                    <div class="d-flex justify-content-between align-items-center">
                                        <a href="{{ route('faqs.index') }}" class="btn btn-outline-secondary">
                                            <i class="fas fa-arrow-left me-2"></i>
                                            Back to FAQs
                                        </a>
                                        <div>
                                            <button type="reset" class="btn btn-outline-warning me-2">
                                                <i class="fas fa-undo me-2"></i>
                                                Reset Form
                                            </button>
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-paper-plane me-2"></i>
                                                Submit Question
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Help Section -->
                    <div class="help-section mt-5">
                        <div class="card border-0 bg-light">
                            <div class="card-body">
                                <h5 class="mb-3">
                                    <i class="fas fa-info-circle me-2 text-info"></i>
                                    Submission Guidelines
                                </h5>
                                <div class="row">
                                    <div class="col-md-6">
                                        <ul class="list-unstyled">
                                            <li class="mb-2">
                                                <i class="fas fa-check text-success me-2"></i>
                                                Be clear and specific with your question
                                            </li>
                                            <li class="mb-2">
                                                <i class="fas fa-check text-success me-2"></i>
                                                Provide a comprehensive answer
                                            </li>
                                            <li class="mb-2">
                                                <i class="fas fa-check text-success me-2"></i>
                                                Choose the appropriate category
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="col-md-6">
                                        <ul class="list-unstyled">
                                            <li class="mb-2">
                                                <i class="fas fa-check text-success me-2"></i>
                                                Check if the question already exists
                                            </li>
                                            <li class="mb-2">
                                                <i class="fas fa-check text-success me-2"></i>
                                                Use proper grammar and spelling
                                            </li>
                                            <li class="mb-2">
                                                <i class="fas fa-check text-success me-2"></i>
                                                Make it helpful for others
                                            </li>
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
.faq-create-form .form-label {
    color: #2c3e50;
}

.character-count {
    margin-top: 0.25rem;
}

.form-check-label {
    color: #495057;
}

.help-section ul li {
    font-size: 0.95rem;
}

.card-header h4 {
    font-weight: 600;
}

@media (max-width: 768px) {
    .d-flex.justify-content-between {
        flex-direction: column;
        gap: 1rem;
    }
    
    .d-flex.justify-content-between > div {
        text-align: center;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Character counter for question
    const questionTextarea = document.getElementById('question');
    const questionCount = document.getElementById('questionCount');
    
    questionTextarea.addEventListener('input', function() {
        const length = this.value.length;
        questionCount.textContent = length;
        
        if (length > 450) {
            questionCount.parentElement.classList.add('text-warning');
        } else if (length > 500) {
            questionCount.parentElement.classList.remove('text-warning');
            questionCount.parentElement.classList.add('text-danger');
        } else {
            questionCount.parentElement.classList.remove('text-warning', 'text-danger');
        }
    });
    
    // Custom category toggle
    const categorySelect = document.getElementById('category');
    const customCategoryDiv = document.getElementById('customCategoryDiv');
    
    categorySelect.addEventListener('change', function() {
        if (this.value === 'custom') {
            customCategoryDiv.style.display = 'block';
        } else {
            customCategoryDiv.style.display = 'none';
        }
    });
    
    // Add custom category option
    const customOption = document.createElement('option');
    customOption.value = 'custom';
    customOption.textContent = 'Create New Category...';
    categorySelect.appendChild(customOption);
    
    // Form validation
    const form = document.getElementById('faqForm');
    form.addEventListener('submit', function(e) {
        const question = questionTextarea.value.trim();
        const answer = document.getElementById('answer').value.trim();
        
        if (question.length === 0) {
            e.preventDefault();
            alert('Please enter a question.');
            questionTextarea.focus();
            return;
        }
        
        if (answer.length === 0) {
            e.preventDefault();
            alert('Please provide an answer.');
            document.getElementById('answer').focus();
            return;
        }
        
        if (question.length > 500) {
            e.preventDefault();
            alert('Question is too long. Please keep it under 500 characters.');
            questionTextarea.focus();
            return;
        }
    });
});
</script>
@endpush