@extends('layouts.admin')

@section('title', 'FAQ Details')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">FAQ Details</h5>
        <div>
            <a href="{{ route('admin.faqs.edit', $faq) }}" class="btn btn-warning btn-sm me-2">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="{{ route('admin.faqs.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Back to FAQs
            </a>
        </div>
    </div>

    <div class="card-body">
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                <!-- Status Badge -->
                <div class="mb-4">
                    @if($faq->status)
                        <span class="badge bg-success fs-6">
                            <i class="fas fa-check-circle me-1"></i> Active
                        </span>
                    @else
                        <span class="badge bg-secondary fs-6">
                            <i class="fas fa-times-circle me-1"></i> Inactive
                        </span>
                    @endif
                    
                    @if($faq->featured)
                        <span class="badge bg-warning text-dark fs-6 ms-2">
                            <i class="fas fa-star me-1"></i> Featured
                        </span>
                    @endif
                </div>

                <!-- Question Section -->
                <div class="info-section mb-4">
                    <h6 class="section-title mb-3">
                        <i class="fas fa-question-circle me-2 text-primary"></i>
                        Question
                    </h6>
                    <div class="content-box">
                        <p class="mb-0 fs-5 fw-semibold text-dark">{{ $faq->question }}</p>
                    </div>
                </div>

                <!-- Answer Section -->
                <div class="info-section mb-4">
                    <h6 class="section-title mb-3">
                        <i class="fas fa-comment-dots me-2 text-success"></i>
                        Answer
                    </h6>
                    <div class="content-box">
                        <div class="answer-content">
                            {!! nl2br(e($faq->answer)) !!}
                        </div>
                    </div>
                </div>

                <!-- Category Section -->
                @if($faq->category)
                <div class="info-section mb-4">
                    <h6 class="section-title mb-3">
                        <i class="fas fa-tags me-2 text-info"></i>
                        Category
                    </h6>
                    <div class="content-box">
                        <span class="badge bg-info fs-6">{{ $faq->category }}</span>
                    </div>
                </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Quick Actions -->
                <div class="card bg-light mb-4">
                    <div class="card-header">
                        <h6 class="mb-0">
                            <i class="fas fa-bolt me-2"></i>
                            Quick Actions
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="{{ route('admin.faqs.edit', $faq) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit me-2"></i> Edit FAQ
                            </a>
                            
                            <form action="{{ route('admin.faqs.update', $faq) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="question" value="{{ $faq->question }}">
                                <input type="hidden" name="answer" value="{{ $faq->answer }}">
                                <input type="hidden" name="category" value="{{ $faq->category }}">
                                <input type="hidden" name="status" value="{{ $faq->status ? '0' : '1' }}">
                                <input type="hidden" name="featured" value="{{ $faq->featured ? '1' : '0' }}">
                                <input type="hidden" name="sort_order" value="{{ $faq->sort_order }}">
                                <button type="submit" class="btn btn-{{ $faq->status ? 'secondary' : 'success' }} btn-sm w-100">
                                    <i class="fas fa-toggle-{{ $faq->status ? 'off' : 'on' }} me-2"></i>
                                    {{ $faq->status ? 'Deactivate' : 'Activate' }}
                                </button>
                            </form>
                            
                            <form action="{{ route('admin.faqs.update', $faq) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="question" value="{{ $faq->question }}">
                                <input type="hidden" name="answer" value="{{ $faq->answer }}">
                                <input type="hidden" name="category" value="{{ $faq->category }}">
                                <input type="hidden" name="status" value="{{ $faq->status ? '1' : '0' }}">
                                <input type="hidden" name="featured" value="{{ $faq->featured ? '0' : '1' }}">
                                <input type="hidden" name="sort_order" value="{{ $faq->sort_order }}">
                                <button type="submit" class="btn btn-{{ $faq->featured ? 'outline-warning' : 'warning' }} btn-sm w-100">
                                    <i class="fas fa-star me-2"></i>
                                    {{ $faq->featured ? 'Remove Featured' : 'Mark Featured' }}
                                </button>
                            </form>
                            
                            <button type="button" class="btn btn-info btn-sm" onclick="duplicateFaq()">
                                <i class="fas fa-copy me-2"></i> Duplicate
                            </button>
                            
                            <form action="{{ route('admin.faqs.destroy', $faq) }}" method="POST" 
                                  onsubmit="return confirm('Are you sure you want to delete this FAQ?')" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm w-100">
                                    <i class="fas fa-trash me-2"></i> Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- FAQ Information -->
                <div class="card bg-light">
                    <div class="card-header">
                        <h6 class="mb-0">
                            <i class="fas fa-info-circle me-2"></i>
                            FAQ Information
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="info-item mb-3">
                            <strong class="text-muted">ID:</strong>
                            <span class="ms-2">#{{ $faq->id }}</span>
                        </div>
                        
                        <div class="info-item mb-3">
                            <strong class="text-muted">Status:</strong>
                            <span class="ms-2">
                                @if($faq->status)
                                    <span class="text-success">Active</span>
                                @else
                                    <span class="text-secondary">Inactive</span>
                                @endif
                            </span>
                        </div>
                        
                        <div class="info-item mb-3">
                            <strong class="text-muted">Featured:</strong>
                            <span class="ms-2">
                                @if($faq->featured)
                                    <span class="text-warning">Yes</span>
                                @else
                                    <span class="text-muted">No</span>
                                @endif
                            </span>
                        </div>
                        
                        <div class="info-item mb-3">
                            <strong class="text-muted">Sort Order:</strong>
                            <span class="ms-2">{{ $faq->sort_order }}</span>
                        </div>
                        
                        @if($faq->category)
                        <div class="info-item mb-3">
                            <strong class="text-muted">Category:</strong>
                            <span class="ms-2">{{ $faq->category }}</span>
                        </div>
                        @endif
                        
                        <div class="info-item mb-3">
                            <strong class="text-muted">Created:</strong>
                            <span class="ms-2">{{ $faq->created_at->format('M d, Y') }}</span>
                        </div>
                        
                        <div class="info-item">
                            <strong class="text-muted">Updated:</strong>
                            <span class="ms-2">{{ $faq->updated_at->format('M d, Y') }}</span>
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
.info-section {
    border-left: 4px solid #007bff;
    padding-left: 1rem;
}

.section-title {
    color: #2c3e50;
    font-weight: 600;
    border-bottom: 2px solid #e9ecef;
    padding-bottom: 0.5rem;
}

.content-box {
    background: #f8f9fa;
    border: 1px solid #e9ecef;
    border-radius: 0.375rem;
    padding: 1.5rem;
}

.answer-content {
    line-height: 1.6;
    color: #495057;
}

.info-item {
    display: flex;
    align-items: center;
    padding: 0.25rem 0;
}

.info-item strong {
    min-width: 80px;
    font-size: 0.875rem;
}

.badge {
    font-size: 0.75rem !important;
}
</style>
@endpush

@push('scripts')
<script>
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
        question.value = '{{ $faq->question }} (Copy)';
        form.appendChild(question);
        
        const answer = document.createElement('input');
        answer.type = 'hidden';
        answer.name = 'answer';
        answer.value = `{{ $faq->answer }}`;
        form.appendChild(answer);
        
        const category = document.createElement('input');
        category.type = 'hidden';
        category.name = 'category';
        category.value = '{{ $faq->category }}';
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
        sortOrder.value = '{{ $faq->sort_order }}';
        form.appendChild(sortOrder);
        
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endpush