@extends('layouts.app')

@section('title', $faq->question . ' - FAQ - CKLS')
@section('meta_description', Str::limit(strip_tags($faq->answer), 160))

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
                            <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($faq->question, 50) }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <!-- FAQ Detail Section -->
    <div class="faq-detail-area rts-section-gap">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <!-- Main FAQ Content -->
                    <div class="faq-detail-content">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body p-4">
                                <!-- FAQ Header -->
                                <div class="faq-header mb-4">
                                    <div class="d-flex align-items-start mb-3">
                                        <div class="faq-icon me-3">
                                            <i class="fas fa-question-circle text-primary fs-2"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h1 class="faq-question mb-3">{{ $faq->question }}</h1>
                                            <div class="faq-meta d-flex flex-wrap gap-3">
                                                @if($faq->category)
                                                    <span class="badge bg-primary">
                                                        <i class="fas fa-tag me-1"></i>
                                                        {{ ucfirst($faq->category) }}
                                                    </span>
                                                @endif
                                                @if($faq->featured)
                                                    <span class="badge bg-warning">
                                                        <i class="fas fa-star me-1"></i>
                                                        Featured
                                                    </span>
                                                @endif
                                                <span class="badge bg-light text-dark">
                                                    <i class="fas fa-clock me-1"></i>
                                                    Updated {{ $faq->updated_at->diffForHumans() }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- FAQ Answer -->
                                <div class="faq-answer">
                                    <div class="answer-icon mb-3">
                                        <i class="fas fa-lightbulb text-success fs-4"></i>
                                        <span class="ms-2 fw-bold text-success">Answer</span>
                                    </div>
                                    <div class="answer-content">
                                        {!! nl2br(e($faq->answer)) !!}
                                    </div>
                                </div>

                                <!-- Action Buttons -->
                                <div class="faq-actions mt-4 pt-4 border-top">
                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                                        <div class="action-buttons">
                                            <a href="{{ route('faqs.index') }}" class="btn btn-outline-primary">
                                                <i class="fas fa-arrow-left me-2"></i>
                                                Back to FAQs
                                            </a>
                                            <a href="{{ route('faqs.edit', $faq) }}" class="btn btn-outline-secondary ms-2">
                                                <i class="fas fa-edit me-2"></i>
                                                Suggest Edit
                                            </a>
                                        </div>
                                        <div class="share-buttons">
                                            <span class="text-muted me-2">Share:</span>
                                            <a href="https://twitter.com/intent/tweet?text={{ urlencode($faq->question) }}&url={{ urlencode(request()->url()) }}" 
                                               target="_blank" class="btn btn-sm btn-outline-info me-1">
                                                <i class="fab fa-twitter"></i>
                                            </a>
                                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" 
                                               target="_blank" class="btn btn-sm btn-outline-primary me-1">
                                                <i class="fab fa-facebook-f"></i>
                                            </a>
                                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(request()->url()) }}" 
                                               target="_blank" class="btn btn-sm btn-outline-dark">
                                                <i class="fab fa-linkedin-in"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Helpful Section -->
                    <div class="helpful-section mt-4">
                        <div class="card border-0 bg-light">
                            <div class="card-body text-center py-4">
                                <h5 class="mb-3">Was this answer helpful?</h5>
                                <div class="helpful-buttons">
                                    <button class="btn btn-success me-2" onclick="markHelpful(true)">
                                        <i class="fas fa-thumbs-up me-2"></i>
                                        Yes, helpful
                                    </button>
                                    <button class="btn btn-outline-danger" onclick="markHelpful(false)">
                                        <i class="fas fa-thumbs-down me-2"></i>
                                        Not helpful
                                    </button>
                                </div>
                                <div id="helpfulMessage" class="mt-3" style="display: none;">
                                    <p class="text-success mb-0">Thank you for your feedback!</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <!-- Related FAQs -->
                    @if($relatedFaqs->count() > 0)
                    <div class="related-faqs-widget mb-4">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">
                                    <i class="fas fa-question-circle me-2"></i>
                                    Related Questions
                                </h5>
                            </div>
                            <div class="card-body p-0">
                                @foreach($relatedFaqs as $relatedFaq)
                                <div class="related-faq-item p-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                                    <a href="{{ route('faqs.show', $relatedFaq) }}" class="text-decoration-none">
                                        <h6 class="mb-2 text-dark">{{ Str::limit($relatedFaq->question, 80) }}</h6>
                                        <p class="text-muted small mb-0">{{ Str::limit(strip_tags($relatedFaq->answer), 100) }}</p>
                                    </a>
                                </div>
                                @endforeach
                            </div>
                            <div class="card-footer bg-light">
                                <a href="{{ route('faqs.index', ['category' => $faq->category]) }}" class="btn btn-sm btn-outline-primary w-100">
                                    View All {{ ucfirst($faq->category) }} FAQs
                                </a>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Quick Actions -->
                    <div class="quick-actions-widget mb-4">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-success text-white">
                                <h5 class="mb-0">
                                    <i class="fas fa-bolt me-2"></i>
                                    Quick Actions
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="d-grid gap-2">
                                    <a href="{{ route('faqs.create') }}" class="btn btn-outline-primary">
                                        <i class="fas fa-plus me-2"></i>
                                        Ask New Question
                                    </a>
                                    <a href="{{ route('contact') }}" class="btn btn-outline-success">
                                        <i class="fas fa-envelope me-2"></i>
                                        Contact Support
                                    </a>
                                    <a href="{{ route('programs.index') }}" class="btn btn-outline-info">
                                        <i class="fas fa-graduation-cap me-2"></i>
                                        View Programs
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Search Widget -->
                    <div class="search-widget">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-info text-white">
                                <h5 class="mb-0">
                                    <i class="fas fa-search me-2"></i>
                                    Search FAQs
                                </h5>
                            </div>
                            <div class="card-body">
                                <form method="GET" action="{{ route('faqs.index') }}">
                                    <div class="mb-3">
                                        <input type="text" name="search" class="form-control" placeholder="Search questions..." value="{{ request('search') }}">
                                    </div>
                                    <div class="mb-3">
                                        <select name="category" class="form-select">
                                            <option value="">All Categories</option>
                                            <option value="general">General</option>
                                            <option value="programs">Programs</option>
                                            <option value="enrollment">Enrollment</option>
                                            <option value="technical">Technical</option>
                                        </select>
                                    </div>
                                    <button type="submit" class="btn btn-info w-100">
                                        <i class="fas fa-search me-2"></i>
                                        Search
                                    </button>
                                </form>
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
.faq-question {
    color: #2c3e50;
    font-weight: 700;
    line-height: 1.3;
}

.faq-answer {
    font-size: 1.1rem;
    line-height: 1.7;
    color: #495057;
}

.answer-content {
    background-color: #f8f9fa;
    padding: 1.5rem;
    border-radius: 0.5rem;
    border-left: 4px solid #28a745;
}

.related-faq-item:hover {
    background-color: #f8f9fa;
}

.related-faq-item a:hover h6 {
    color: #007bff !important;
}

.helpful-buttons button {
    min-width: 120px;
}

.share-buttons a {
    width: 35px;
    height: 35px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.faq-icon {
    flex-shrink: 0;
}

.answer-icon {
    display: flex;
    align-items: center;
}

@media (max-width: 768px) {
    .faq-actions .d-flex {
        flex-direction: column;
        align-items: stretch !important;
    }
    
    .share-buttons {
        justify-content: center;
        margin-top: 1rem;
    }
}
</style>
@endpush

@push('scripts')
<script>
function markHelpful(isHelpful) {
    // Here you could send an AJAX request to track helpful votes
    document.getElementById('helpfulMessage').style.display = 'block';
    
    // Hide the buttons after voting
    document.querySelector('.helpful-buttons').style.display = 'none';
    
    // Optional: Send to analytics or backend
    console.log('FAQ marked as ' + (isHelpful ? 'helpful' : 'not helpful'));
}
</script>
@endpush