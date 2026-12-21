@extends('layouts.admin')

@section('title', 'Edit FAQ')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Edit FAQ</h5>
        <div>
            <a href="{{ route('admin.faqs.show', $faq) }}" class="btn btn-info btn-sm me-2">
                <i class="fas fa-eye"></i> View
            </a>
            <a href="{{ route('admin.faqs.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Back to FAQs
            </a>
        </div>
    </div>

    <div class="card-body">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.faqs.update', $faq) }}" method="POST" id="faqForm">
            @csrf
            @method('PUT')
            
            <!-- Basic Information Section -->
            <div class="form-section mb-5">
                <h6 class="section-title mb-4">
                    <i class="fas fa-info-circle me-2 text-primary"></i>
                    Basic Information
                </h6>
                
                <div class="row">
                    <div class="col-12">
                        <!-- Question Field -->
                        <div class="mb-4">
                            <label for="question" class="form-label fw-bold">
                                <i class="fas fa-question me-2 text-primary"></i>
                                Question <span class="text-danger">*</span>
                            </label>
                            <textarea name="question" id="question" class="form-control @error('question') is-invalid @enderror" 
                                    rows="3" placeholder="Enter the FAQ question..." required>{{ old('question', $faq->question) }}</textarea>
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
                                <i class="fas fa-comment-dots me-2 text-success"></i>
                                Answer <span class="text-danger">*</span>
                            </label>
                            <textarea name="answer" id="answer" class="form-control @error('answer') is-invalid @enderror" 
                                    rows="6" placeholder="Provide a comprehensive answer..." required>{{ old('answer', $faq->answer) }}</textarea>
                            <div class="form-text">Provide a detailed and helpful answer</div>
                            @error('answer')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Category Field -->
                        <div class="mb-4">
                            <label for="category" class="form-label fw-bold">
                                <i class="fas fa-tags me-2 text-info"></i>
                                Category
                            </label>
                            <select name="category" id="category" class="form-select @error('category') is-invalid @enderror">
                                <option value="">Select Category</option>
                                <option value="General" {{ old('category', $faq->category) === 'General' ? 'selected' : '' }}>General</option>
                                <option value="Services" {{ old('category', $faq->category) === 'Services' ? 'selected' : '' }}>Services</option>
                                <option value="Pricing" {{ old('category', $faq->category) === 'Pricing' ? 'selected' : '' }}>Pricing</option>
                                <option value="Technical" {{ old('category', $faq->category) === 'Technical' ? 'selected' : '' }}>Technical</option>
                                <option value="Support" {{ old('category', $faq->category) === 'Support' ? 'selected' : '' }}>Support</option>
                                <option value="Account" {{ old('category', $faq->category) === 'Account' ? 'selected' : '' }}>Account</option>
                                <option value="Billing" {{ old('category', $faq->category) === 'Billing' ? 'selected' : '' }}>Billing</option>
                                <option value="Other" {{ old('category', $faq->category) === 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                            <div class="form-text">Choose the most appropriate category for this FAQ</div>
                            @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Related Service -->
                        <div class="mb-4">
                            <label for="service_id" class="form-label fw-bold">
                                <i class="fas fa-concierge-bell me-2 text-primary"></i>
                                Related Service
                            </label>
                            <select name="service_id" id="service_id" class="form-select @error('service_id') is-invalid @enderror">
                                <option value="">None</option>
                                @foreach($services as $service)
                                    <option value="{{ $service->id }}" {{ (string)old('service_id', (string)$faq->service_id) === (string)$service->id ? 'selected' : '' }}>{{ $service->title }}</option>
                                @endforeach
                            </select>
                            <div class="form-text">Link this FAQ to a specific service (optional)</div>
                            @error('service_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Settings Section -->
            <div class="form-section mb-5">
                <h6 class="section-title mb-4">
                    <i class="fas fa-cogs me-2 text-warning"></i>
                    Settings
                </h6>
                
                <div class="row">
                    <div class="col-md-4">
                        <!-- Status Field -->
                        <div class="mb-4">
                            <label for="status" class="form-label fw-bold">
                                <i class="fas fa-toggle-on me-2 text-success"></i>
                                Status
                            </label>
                            <select name="status" id="status" class="form-select @error('status') is-invalid @enderror">
                                <option value="1" {{ old('status', $faq->status ? '1' : '0') === '1' ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ old('status', $faq->status ? '1' : '0') === '0' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            <div class="form-text">Set the FAQ visibility status</div>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <!-- Featured Field -->
                        <div class="mb-4">
                            <label for="featured" class="form-label fw-bold">
                                <i class="fas fa-star me-2 text-warning"></i>
                                Featured
                            </label>
                            <select name="featured" id="featured" class="form-select @error('featured') is-invalid @enderror">
                                <option value="0" {{ old('featured', $faq->featured ? '1' : '0') === '0' ? 'selected' : '' }}>No</option>
                                <option value="1" {{ old('featured', $faq->featured ? '1' : '0') === '1' ? 'selected' : '' }}>Yes</option>
                            </select>
                            <div class="form-text">Mark as featured FAQ</div>
                            @error('featured')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <!-- Sort Order Field -->
                        <div class="mb-4">
                            <label for="sort_order" class="form-label fw-bold">
                                <i class="fas fa-sort-numeric-down me-2 text-secondary"></i>
                                Sort Order
                            </label>
                            <input type="number" name="sort_order" id="sort_order" 
                                   class="form-control @error('sort_order') is-invalid @enderror" 
                                   value="{{ old('sort_order', $faq->sort_order) }}" min="0" step="1">
                            <div class="form-text">Lower numbers appear first</div>
                            @error('sort_order')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="d-flex justify-content-between">
                <a href="{{ route('admin.faqs.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
                <div>
                    <button type="button" class="btn btn-info me-2" onclick="duplicateFaq()">
                        <i class="fas fa-copy"></i> Duplicate
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update FAQ
                    </button>
                </div>
            </div>
        </form>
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

.character-count .text-warning {
    color: #ffc107 !important;
}

.character-count .text-danger {
    color: #dc3545 !important;
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const questionTextarea = document.getElementById('question');
    const questionCount = document.getElementById('questionCount');
    const form = document.getElementById('faqForm');

    // Character count for question
    function updateQuestionCount() {
        const length = questionTextarea.value.length;
        questionCount.textContent = length;
        
        const countElement = questionCount.parentElement;
        countElement.className = 'text-muted';
        
        if (length > 400) {
            countElement.className = 'text-warning';
        }
        if (length > 500) {
            countElement.className = 'text-danger';
        }
    }

    questionTextarea.addEventListener('input', updateQuestionCount);
    updateQuestionCount(); // Initial count

    // Form validation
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
        form.action = '{{ route("admin.faqs.store") }}';
        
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
        
        const status = document.createElement('input');
        status.type = 'hidden';
        status.name = 'status';
        status.value = '0'; // Set as inactive by default
        form.appendChild(status);
        
        const featured = document.createElement('input');
        featured.type = 'hidden';
        featured.name = 'featured';
        featured.value = '0'; // Set as not featured by default
        form.appendChild(featured);
        
        const sortOrder = document.createElement('input');
        sortOrder.type = 'hidden';
        sortOrder.name = 'sort_order';
        sortOrder.value = document.getElementById('sort_order').value;
        form.appendChild(sortOrder);
        
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endpush
