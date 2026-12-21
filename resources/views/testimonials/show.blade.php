@extends('layouts.app')

@section('title', $testimonial->name . ' - Testimonial - CKLS')
@section('meta_description', 'Read ' . $testimonial->name . '\'s inspiring testimonial about their experience with CKLS programs.')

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
                            <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($testimonial->name, 30) }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <!-- Testimonial Detail Section -->
    <div class="testimonial-detail-area rts-section-gap">
        <div class="container">
            <div class="row">
                <!-- Main Content -->
                <div class="col-lg-8">
                    <div class="testimonial-detail-content">
                        <!-- Testimonial Header -->
                        <div class="testimonial-header mb-5">
                            <div class="card border-0 shadow-sm">
                                @if($testimonial->featured)
                                    <div class="card-header bg-warning text-dark">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-star me-2"></i>
                                            <span class="fw-bold">Featured Testimonial</span>
                                        </div>
                                    </div>
                                @endif
                                
                                <div class="card-body p-4">
                                    <div class="row align-items-center">
                                        @if($testimonial->image)
                                            <div class="col-md-3 text-center mb-3 mb-md-0">
                                                <img src="{{ Storage::url($testimonial->image) }}" 
                                                     alt="{{ $testimonial->name }}" 
                                                     class="rounded-circle shadow" 
                                                     style="width: 120px; height: 120px; object-fit: cover;">
                                            </div>
                                            <div class="col-md-9">
                                        @else
                                            <div class="col-12">
                                        @endif
                                            <h1 class="testimonial-name mb-2">{{ $testimonial->name }}</h1>
                                            
                                            @if($testimonial->position)
                                                <p class="testimonial-position text-muted mb-2">
                                                    <i class="fas fa-briefcase me-2"></i>
                                                    {{ $testimonial->position }}
                                                </p>
                                            @endif
                                            
                                            @if($testimonial->location)
                                                <p class="testimonial-location text-muted mb-3">
                                                    <i class="fas fa-map-marker-alt me-2"></i>
                                                    {{ $testimonial->location }}
                                                </p>
                                            @endif
                                            
                                            <!-- Rating -->
                                            @if($testimonial->rating)
                                                <div class="testimonial-rating mb-3">
                                                    <div class="d-flex align-items-center">
                                                        <div class="stars me-3">
                                                            @for($i = 1; $i <= 5; $i++)
                                                                <i class="fas fa-star {{ $i <= $testimonial->rating ? 'text-warning' : 'text-muted' }}"></i>
                                                            @endfor
                                                        </div>
                                                        <span class="rating-text text-muted">
                                                            {{ $testimonial->rating }}/5 stars
                                                        </span>
                                                    </div>
                                                </div>
                                            @endif
                                            
                                            <!-- Badges -->
                                            <div class="testimonial-badges">
                                                @if($testimonial->program)
                                                    <span class="badge bg-primary me-2">
                                                        <i class="fas fa-graduation-cap me-1"></i>
                                                        {{ ucfirst(str_replace('_', ' ', $testimonial->program)) }}
                                                    </span>
                                                @endif
                                                
                                                @if($testimonial->status)
                                                    <span class="badge bg-success me-2">
                                                        <i class="fas fa-check me-1"></i>
                                                        Verified
                                                    </span>
                                                @endif
                                                
                                                <span class="badge bg-info">
                                                    <i class="fas fa-calendar me-1"></i>
                                                    {{ $testimonial->created_at->format('M Y') }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Testimonial Content -->
                        <div class="testimonial-content mb-5">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-light">
                                    <h3 class="mb-0">
                                        <i class="fas fa-quote-left me-2 text-primary"></i>
                                        Testimonial
                                    </h3>
                                </div>
                                <div class="card-body p-4">
                                    <blockquote class="blockquote mb-0">
                                        <p class="lead" style="line-height: 1.8; font-style: italic;">
                                            "{{ $testimonial->content }}"
                                        </p>
                                    </blockquote>
                                </div>
                            </div>
                        </div>

                        <!-- Additional Information -->
                        @if($testimonial->program_duration || $testimonial->completion_date)
                            <div class="testimonial-additional-info mb-5">
                                <div class="card border-0 shadow-sm">
                                    <div class="card-header bg-light">
                                        <h4 class="mb-0">
                                            <i class="fas fa-info-circle me-2 text-info"></i>
                                            Program Details
                                        </h4>
                                    </div>
                                    <div class="card-body p-4">
                                        <div class="row">
                                            @if($testimonial->program_duration)
                                                <div class="col-md-6 mb-3">
                                                    <h6 class="text-muted mb-1">
                                                        <i class="fas fa-clock me-2"></i>
                                                        Program Duration
                                                    </h6>
                                                    <p class="mb-0">{{ $testimonial->program_duration }}</p>
                                                </div>
                                            @endif
                                            
                                            @if($testimonial->completion_date)
                                                <div class="col-md-6 mb-3">
                                                    <h6 class="text-muted mb-1">
                                                        <i class="fas fa-calendar-check me-2"></i>
                                                        Completion Date
                                                    </h6>
                                                    <p class="mb-0">{{ Carbon\Carbon::parse($testimonial->completion_date)->format('F Y') }}</p>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Action Buttons -->
                        <div class="testimonial-actions mb-5">
                            <div class="d-flex flex-wrap gap-3">
                                <a href="{{ route('testimonials.index') }}" class="btn btn-outline-primary">
                                    <i class="fas fa-arrow-left me-2"></i>
                                    Back to Testimonials
                                </a>
                                
                                @if($testimonial->program)
                                    <a href="{{ route('programs.index', ['search' => str_replace('_', ' ', $testimonial->program)]) }}" class="btn btn-primary">
                                        <i class="fas fa-graduation-cap me-2"></i>
                                        Explore {{ ucfirst(str_replace('_', ' ', $testimonial->program)) }} Programs
                                    </a>
                                @endif
                                
                                <a href="{{ route('testimonials.create') }}" class="btn btn-success">
                                    <i class="fas fa-plus me-2"></i>
                                    Share Your Story
                                </a>
                                
                                <!-- Social Share Buttons -->
                                <div class="dropdown">
                                    <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                        <i class="fas fa-share me-2"></i>
                                        Share
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <a class="dropdown-item" href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->fullUrl()) }}" target="_blank">
                                                <i class="fab fa-facebook me-2"></i>
                                                Facebook
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="https://twitter.com/intent/tweet?url={{ urlencode(request()->fullUrl()) }}&text={{ urlencode('Check out this inspiring testimonial from ' . $testimonial->name) }}" target="_blank">
                                                <i class="fab fa-twitter me-2"></i>
                                                Twitter
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(request()->fullUrl()) }}" target="_blank">
                                                <i class="fab fa-linkedin me-2"></i>
                                                LinkedIn
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <a class="dropdown-item" href="#" onclick="copyToClipboard('{{ request()->fullUrl() }}')">  
                                                <i class="fas fa-copy me-2"></i>
                                                Copy Link
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Helpful Feedback -->
                        <div class="testimonial-feedback">
                            <div class="card border-0 bg-light">
                                <div class="card-body p-4 text-center">
                                    <h5 class="mb-3">Was this testimonial helpful?</h5>
                                    <div class="d-flex justify-content-center gap-3">
                                        <button type="button" class="btn btn-outline-success" onclick="markHelpful(true)">
                                            <i class="fas fa-thumbs-up me-2"></i>
                                            Yes, helpful
                                        </button>
                                        <button type="button" class="btn btn-outline-danger" onclick="markHelpful(false)">
                                            <i class="fas fa-thumbs-down me-2"></i>
                                            Not helpful
                                        </button>
                                    </div>
                                    <div id="feedback-message" class="mt-3" style="display: none;">
                                        <div class="alert alert-success mb-0">
                                            <i class="fas fa-check me-2"></i>
                                            Thank you for your feedback!
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <div class="testimonial-sidebar">
                        <!-- Related Testimonials -->
                        @if($relatedTestimonials->count() > 0)
                            <div class="related-testimonials mb-4">
                                <div class="card border-0 shadow-sm">
                                    <div class="card-header bg-primary text-white">
                                        <h5 class="mb-0">
                                            <i class="fas fa-comments me-2"></i>
                                            Related Stories
                                        </h5>
                                    </div>
                                    <div class="card-body p-0">
                                        @foreach($relatedTestimonials as $related)
                                            <div class="related-testimonial-item p-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                                                <div class="d-flex">
                                                    @if($related->image)
                                                        <img src="{{ Storage::url($related->image) }}" 
                                                             alt="{{ $related->name }}" 
                                                             class="rounded-circle me-3" 
                                                             style="width: 50px; height: 50px; object-fit: cover;">
                                                    @else
                                                        <div class="avatar-placeholder me-3 d-flex align-items-center justify-content-center rounded-circle bg-light" 
                                                             style="width: 50px; height: 50px; min-width: 50px;">
                                                            <i class="fas fa-user text-muted"></i>
                                                        </div>
                                                    @endif
                                                    
                                                    <div class="flex-grow-1">
                                                        <h6 class="mb-1">
                                                            <a href="{{ route('testimonials.show', $related) }}" class="text-decoration-none">
                                                                {{ $related->name }}
                                                            </a>
                                                        </h6>
                                                        <p class="small text-muted mb-1">{{ Str::limit($related->content, 80) }}</p>
                                                        
                                                        @if($related->rating)
                                                            <div class="rating">
                                                                @for($i = 1; $i <= 5; $i++)
                                                                    <i class="fas fa-star {{ $i <= $related->rating ? 'text-warning' : 'text-muted' }}" style="font-size: 0.8rem;"></i>
                                                                @endfor
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="card-footer bg-transparent">
                                        <a href="{{ route('testimonials.index') }}" class="btn btn-outline-primary btn-sm w-100">
                                            <i class="fas fa-eye me-2"></i>
                                            View All Testimonials
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Quick Actions -->
                        <div class="quick-actions mb-4">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-success text-white">
                                    <h5 class="mb-0">
                                        <i class="fas fa-bolt me-2"></i>
                                        Quick Actions
                                    </h5>
                                </div>
                                <div class="card-body p-3">
                                    <div class="d-grid gap-2">
                                        <a href="{{ route('programs.index') }}" class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-graduation-cap me-2"></i>
                                            Browse Programs
                                        </a>
                                        
                                        <a href="{{ route('testimonials.create') }}" class="btn btn-outline-success btn-sm">
                                            <i class="fas fa-plus me-2"></i>
                                            Share Your Story
                                        </a>
                                        
                                        <a href="{{ route('contact') }}" class="btn btn-outline-info btn-sm">
                                            <i class="fas fa-envelope me-2"></i>
                                            Contact Us
                                        </a>
                                        
                                        @if($testimonial->program)
                                            <a href="{{ route('programs.index', ['search' => str_replace('_', ' ', $testimonial->program)]) }}" class="btn btn-outline-warning btn-sm">
                                                <i class="fas fa-search me-2"></i>
                                                Similar Programs
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Testimonial Stats -->
                        <div class="testimonial-stats">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-info text-white">
                                    <h5 class="mb-0">
                                        <i class="fas fa-chart-bar me-2"></i>
                                        Community Impact
                                    </h5>
                                </div>
                                <div class="card-body p-3">
                                    <div class="stats-grid">
                                        <div class="stat-item text-center mb-3">
                                            <div class="stat-number h4 text-primary mb-1">{{ $totalTestimonials }}</div>
                                            <div class="stat-label small text-muted">Total Stories</div>
                                        </div>
                                        
                                        @if($averageRating)
                                            <div class="stat-item text-center mb-3">
                                                <div class="stat-number h4 text-warning mb-1">{{ number_format($averageRating, 1) }}</div>
                                                <div class="stat-label small text-muted">Average Rating</div>
                                            </div>
                                        @endif
                                        
                                        @if($testimonial->program && $programTestimonials)
                                            <div class="stat-item text-center">
                                                <div class="stat-number h4 text-success mb-1">{{ $programTestimonials }}</div>
                                                <div class="stat-label small text-muted">{{ ucfirst(str_replace('_', ' ', $testimonial->program)) }} Stories</div>
                                            </div>
                                        @endif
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
.testimonial-name {
    color: #2c3e50;
    font-weight: 700;
}

.testimonial-position,
.testimonial-location {
    font-size: 1.1rem;
}

.testimonial-rating .stars {
    font-size: 1.2rem;
}

.testimonial-content blockquote p {
    font-size: 1.1rem;
    color: #495057;
}

.related-testimonial-item:hover {
    background-color: #f8f9fa;
    transition: background-color 0.3s ease;
}

.related-testimonial-item h6 a:hover {
    color: #007bff !important;
}

.avatar-placeholder {
    background-color: #e9ecef;
    border: 2px solid #dee2e6;
}

.stats-grid .stat-number {
    font-weight: 700;
}

.testimonial-actions .btn {
    white-space: nowrap;
}

@media (max-width: 768px) {
    .testimonial-actions .d-flex {
        flex-direction: column;
    }
    
    .testimonial-actions .btn {
        width: 100%;
        margin-bottom: 0.5rem;
    }
    
    .testimonial-header .row {
        text-align: center;
    }
    
    .testimonial-header .col-md-9 {
        margin-top: 1rem;
    }
}
</style>
@endpush

@push('scripts')
<script>
function markHelpful(isHelpful) {
    // Here you would typically send an AJAX request to record the feedback
    // For now, we'll just show a thank you message
    
    const feedbackMessage = document.getElementById('feedback-message');
    feedbackMessage.style.display = 'block';
    
    // Hide the buttons
    const buttons = document.querySelectorAll('.testimonial-feedback button');
    buttons.forEach(button => {
        button.style.display = 'none';
    });
    
    // Optional: Send AJAX request to record feedback
    // fetch('/testimonials/{{ $testimonial->id }}/feedback', {
    //     method: 'POST',
    //     headers: {
    //         'Content-Type': 'application/json',
    //         'X-CSRF-TOKEN': '{{ csrf_token() }}'
    //     },
    //     body: JSON.stringify({ helpful: isHelpful })
    // });
}

function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        // Show success message
        const toast = document.createElement('div');
        toast.className = 'alert alert-success position-fixed';
        toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 250px;';
        toast.innerHTML = '<i class="fas fa-check me-2"></i>Link copied to clipboard!';
        
        document.body.appendChild(toast);
        
        setTimeout(() => {
            toast.remove();
        }, 3000);
    }).catch(function(err) {
        console.error('Could not copy text: ', err);
        alert('Failed to copy link. Please copy manually.');
    });
}

// Smooth scroll for related testimonials
document.addEventListener('DOMContentLoaded', function() {
    const relatedLinks = document.querySelectorAll('.related-testimonial-item a');
    relatedLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            // Add loading state or smooth transition here if needed
        });
    });
});
</script>
@endpush