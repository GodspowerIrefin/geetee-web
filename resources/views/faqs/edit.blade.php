@extends('layouts.app')

@section('title', 'Edit FAQ - ' . Str::limit($faq->question, 50) . ' - CKLS')
@section('meta_description', 'Edit FAQ: ' . Str::limit($faq->question, 160))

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
                            <li class="breadcrumb-item"><a href="{{ route('faqs.show', $faq) }}">{{ Str::limit($faq->question, 30) }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Edit</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <!-- FAQ Edit Section -->
    <div class="faq-edit-area rts-section-gap">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <!-- Header -->
                    <div class="text-center mb-5">
                        <h1 class="title mb-3">Edit FAQ</h1>
                        <p class="lead">Update the question and answer to improve our knowledge base.</p>
                    </div>

                    <!-- Edit Form -->
                    <div class="faq-edit-form">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-warning text-dark">
                                <h4 class="mb-0">
                                    <i class="fas fa-edit me-2"></i>
                                    Edit FAQ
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

                                <form method="POST" action="{{ route('faqs.update', $faq) }}" id="faqEditForm">
                                    @csrf
                                    @method('PUT')
                                    
                                    <!-- Question Field -->
                                    <div class="mb-4">
                                        <label for="question" class="form-label fw-bold">
                                            <i class="fas fa-question me-2 text-primary"></i>
                                            Question <span class="text-danger">*</span>
                                        </label>
                                        <textarea name="question" id="question" class="form-control @error('question') is-invalid @enderror" 
                                                rows="3" placeholder="Enter your question here..." required>{{ old('question', $faq->question) }}</textarea>
                                        <div class="form-text">Be specific and clear with your question (max 500 characters)</div>
                                        <div class="character-count text-end">
                                            <small class="text-muted"><span id="questionCount">{{ strlen($faq->question) }}</span>/500</small>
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
                                                rows="6" placeholder="Provide a detailed answer to your question..." required>{{ old('answer', $faq->answer) }}</textarea>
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
                                            <option value="general" {{ old('category', $faq->category) == 'general' ? 'selected' : '' }}>General</option>
                                            <option value="programs" {{ old('category', $faq->category) == 'programs' ? 'selected' : '' }}>Programs</option>
                                            <option value="enrollment" {{ old('category', $faq->category) == 'enrollment' ? 'selected' : '' }}>Enrollment</option>
                                            <option value="technical" {{ old('category', $faq->category) == 'technical' ? 'selected' : '' }}>Technical</option>
                                            <option value="payment" {{ old('category', $faq->category) == 'payment' ? 'selected' : '' }}>Payment</option>
                                            <option value="support" {{ old('category', $faq->category) == 'support' ? 'selected' : '' }}>Support</option>
                                            @foreach($categories as $cat)
                                                @if(!in_array($cat, ['general', 'programs', 'enrollment', 'technical', 'payment', 'support']))
                                                    <option value="{{ $cat }}" {{ old('category', $faq->category) == $cat ? 'selected' : '' }}>{{ ucfirst($cat) }}</option>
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
                                               value="{{ old('sort_order', $faq->sort_order) }}" min="0" max="999">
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
                                                       {{ old('status', $faq->status) ? 'checked' : '' }}>
                                                <label for="status" class="form-check-label fw-bold">
                                                    <i class="fas fa-eye me-2 text-success"></i>
                                                    Active (Visible to public)
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-check">
                                                <input type="checkbox" name="featured" id="featured" class="form-check-input" value="1" 
                                                       {{ old('featured', $faq->featured) ? 'checked' : '' }}>
                                                <label for="featured" class="form-check-label fw-bold">
                                                    <i class="fas fa-star me-2 text-warning"></i>
                                                    Featured (Show in highlights)
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Submit Buttons -->
                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('faqs.show', $faq) }}" class="btn btn-outline-secondary">
                                                <i class="fas fa-arrow-left me-2"></i>
                                                Back to FAQ
                                            </a>
                                            <a href="{{ route('faqs.index') }}" class="btn btn-outline-info">
                                                <i class="fas fa-list me-2"></i>
                                                All FAQs
                                            </a>
                                        </div>
                                        <div class="d-flex gap-2">
                                            <button type="reset" class="btn btn-outline-warning">
                                                <i class="fas fa-undo me-2"></i>
                                                Reset
                                            </button>
                                            <button type="submit" class="btn btn-success">
                                                <i class="fas fa-save me-2"></i>
                                                Update FAQ
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- FAQ Info -->
                    <div class="faq-info mt-4">
                        <div class="card border-0 bg-light">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h6 class="mb-2">
                                            <i class="fas fa-info-circle me-2 text-info"></i>
                                            FAQ Information
                                        </h6>
                                        <ul class="list-unstyled small">
                                            <li><strong>Created:</strong> {{ $faq->created_at->format('M d, Y \a\t g:i A') }}</li>
                                            <li><strong>Last Updated:</strong> {{ $faq->updated_at->format('M d, Y \a\t g:i A') }}</li>
                                            <li><strong>Current Status:</strong> 
                                                <span class="badge {{ $faq->status ? 'bg-success' : 'bg-secondary' }}">
                                                    {{ $faq->status ? 'Active' : 'Inactive' }}
                                                </span>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="mb-2">
                                            <i class="fas fa-cog me-2 text-secondary"></i>
                                            Quick Actions
                                        </h6>
                                        <div class="d-flex flex-wrap gap-2">
                                            <form method="POST" action="{{ route('faqs.destroy', $faq) }}" class="d-inline" 
                                                  onsubmit="return confirm('Are you sure you want to delete this FAQ? This action cannot be undone.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="fas fa-trash me-1"></i>
                                                    Delete
                                                </button>
                                            </form>
                                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="duplicateFaq()">
                                                <i class="fas fa-copy me-1"></i>
                                                Duplicate
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Help Section -->
                    <div class="help-section mt-4">
                        <div class="card border-0 bg-info bg-opacity-10">
                            <div class="card-body">
                                <h6 class="mb-3">
                                    <i class="fas fa-lightbulb me-2 text-info"></i>
                                    Editing Tips
                                </h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <ul class="list-unstyled small">
                                            <li class="mb-1">
                                                <i class="fas fa-check text-success me-2"></i>
                                                Keep questions clear and concise
                                            </li>
                                            <li class="mb-1">
                                                <i class="fas fa-check text-success me-2"></i>
                                                Provide comprehensive answers
                                            </li>
                                            <li class="mb-1">
                                                <i class="fas fa-check text-success me-2"></i>
                                                Use appropriate categories
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="col-md-6">
                                        <ul class="list-unstyled small">
                                            <li class="mb-1">
                                                <i class="fas fa-check text-success me-2"></i>
                                                Check for spelling and grammar
                                            </li>
                                            <li class="mb-1">
                                                <i class="fas fa-check text-success me-2"></i>
                                                Set appropriate priority order
                                            </li>
                                            <li class="mb-1">
                                                <i class="fas fa-check text-success me-2"></i>
                                                Mark as featured if important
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
.faq-edit-form .form-label {
    color: #2c3e50;
}

.character-count {
    margin-top: 0.25rem;
}

.form-check-label {
    color: #495057;
}

.faq-info .list-unstyled li {
    margin-bottom: 0.25rem;
}

.help-section ul li {
    font-size: 0.9rem;
}

.card-header h4 {
    font-weight: 600;
}

@media (max-width: 768px) {
    .d-flex.justify-content-between {
        flex-direction: column;
    }
    
    .d-flex.gap-2 {
        justify-content: center;
        margin-top: 0.5rem;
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
    const form = document.getElementById('faqEditForm');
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

function duplicateFaq() {
    if (confirm('Create a duplicate of this FAQ?')) {
        // Create a form to duplicate the FAQ
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("faqs.store") }}';
        
        // Add CSRF token
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        form.appendChild(csrfToken);
        
        // Add form data
        const question = document.createElement('input');
        question.type = 'hidden';
        question.name = 'question';
        question.value = document.getElementById('question').value + ' (Copy)';
        form.appendChild(question);
        
        const answer = document.createElement('input');
        answer.type = 'hidden';
        answer.name = 'answer';
        answer.value = document.getElementById('answer').value;
        form.appendChild(answer);
        
        const category = document.createElement('input');
        category.type = 'hidden';
        category.name = 'category';
        category.value = document.getElementById('category').value;
        form.appendChild(category);
        
        const sortOrder = document.createElement('input');
        sortOrder.type = 'hidden';
        sortOrder.name = 'sort_order';
        sortOrder.value = parseInt(document.getElementById('sort_order').value) + 1;
        form.appendChild(sortOrder);
        
        // Submit form
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endpush