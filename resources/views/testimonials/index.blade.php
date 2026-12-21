@extends('layouts.app')

@section('title', 'Testimonials - CKLS')
@section('meta_description', 'Read inspiring testimonials from our program participants and see how CKLS has made a positive impact in their lives.')

@section('content')
    <!-- Breadcrumb Area -->
    <div class="breadcrumb-area bg-light py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Testimonials</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <!-- Testimonials Header -->
    <div class="testimonials-header rts-section-gap">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="title mb-4">Success Stories</h1>
                    <p class="lead mb-4">
                        Discover how CKLS programs have transformed lives and strengthened communities. 
                        Read inspiring testimonials from our participants and their families.
                    </p>
                    
                    <!-- Add Testimonial Button -->
                    <div class="mb-4">
                        <a href="{{ route('testimonials.create') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-plus me-2"></i>
                            Share Your Story
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Filter Section -->
    <div class="testimonials-filter bg-light py-4">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <form method="GET" action="{{ route('testimonials.index') }}" class="testimonial-search-form">
                        <div class="row g-3 align-items-end">
                            <!-- Search Input -->
                            <div class="col-md-4">
                                <label for="search" class="form-label fw-bold">
                                    <i class="fas fa-search me-2"></i>
                                    Search Testimonials
                                </label>
                                <input type="text" name="search" id="search" class="form-control" 
                                       value="{{ request('search') }}" placeholder="Search by name, content, or program...">
                            </div>
                            
                            <!-- Program Filter -->
                            <div class="col-md-3">
                                <label for="program" class="form-label fw-bold">
                                    <i class="fas fa-filter me-2"></i>
                                    Program
                                </label>
                                <select name="program" id="program" class="form-select">
                                    <option value="">All Programs</option>
                                    @foreach($programs as $program)
                                        <option value="{{ $program }}" {{ request('program') == $program ? 'selected' : '' }}>
                                            {{ ucfirst(str_replace('_', ' ', $program)) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <!-- Rating Filter -->
                            <div class="col-md-2">
                                <label for="rating" class="form-label fw-bold">
                                    <i class="fas fa-star me-2"></i>
                                    Rating
                                </label>
                                <select name="rating" id="rating" class="form-select">
                                    <option value="">All Ratings</option>
                                    <option value="5" {{ request('rating') == '5' ? 'selected' : '' }}>5 Stars</option>
                                    <option value="4" {{ request('rating') == '4' ? 'selected' : '' }}>4+ Stars</option>
                                    <option value="3" {{ request('rating') == '3' ? 'selected' : '' }}>3+ Stars</option>
                                </select>
                            </div>
                            
                            <!-- Sort Order -->
                            <div class="col-md-2">
                                <label for="sort" class="form-label fw-bold">
                                    <i class="fas fa-sort me-2"></i>
                                    Sort By
                                </label>
                                <select name="sort" id="sort" class="form-select">
                                    <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Latest</option>
                                    <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest</option>
                                    <option value="rating" {{ request('sort') == 'rating' ? 'selected' : '' }}>Highest Rated</option>
                                    <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Name A-Z</option>
                                </select>
                            </div>
                            
                            <!-- Search Button -->
                            <div class="col-md-1">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                        
                        <!-- Clear Filters -->
                        @if(request()->hasAny(['search', 'program', 'rating', 'sort']))
                            <div class="row mt-3">
                                <div class="col-12">
                                    <a href="{{ route('testimonials.index') }}" class="btn btn-outline-secondary btn-sm">
                                        <i class="fas fa-times me-2"></i>
                                        Clear Filters
                                    </a>
                                    <span class="ms-3 text-muted">
                                        Showing {{ $testimonials->total() }} result(s)
                                        @if(request('search'))
                                            for "{{ request('search') }}"
                                        @endif
                                    </span>
                                </div>
                            </div>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Featured Testimonials -->
    @if($featuredTestimonials->count() > 0 && !request()->hasAny(['search', 'program', 'rating']))
        <div class="featured-testimonials rts-section-gap">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="section-title text-center mb-5">
                            <h2 class="title">
                                <i class="fas fa-star text-warning me-2"></i>
                                Featured Stories
                            </h2>
                            <p class="subtitle">Highlighted testimonials from our community</p>
                        </div>
                    </div>
                </div>
                
                <div class="row g-4">
                    @foreach($featuredTestimonials as $testimonial)
                        <div class="col-lg-6">
                            <div class="testimonial-card featured-card h-100">
                                <div class="card border-0 shadow-lg h-100">
                                    <div class="card-header bg-warning text-dark">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-star me-2"></i>
                                            <span class="fw-bold">Featured Story</span>
                                            <div class="ms-auto">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <i class="fas fa-star {{ $i <= ($testimonial->rating ?? 5) ? 'text-warning' : 'text-muted' }}"></i>
                                                @endfor
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body p-4">
                                        @if($testimonial->image)
                                            <div class="testimonial-image mb-3 text-center">
                                                <img src="{{ Storage::url($testimonial->image) }}" 
                                                     alt="{{ $testimonial->name }}" 
                                                     class="rounded-circle" 
                                                     style="width: 80px; height: 80px; object-fit: cover;">
                                            </div>
                                        @endif
                                        
                                        <blockquote class="blockquote mb-3">
                                            <p class="mb-0">"{{ Str::limit($testimonial->content, 200) }}"</p>
                                        </blockquote>
                                        
                                        <div class="testimonial-meta">
                                            <h6 class="mb-1">{{ $testimonial->name }}</h6>
                                            @if($testimonial->position)
                                                <p class="text-muted small mb-1">{{ $testimonial->position }}</p>
                                            @endif
                                            @if($testimonial->program)
                                                <span class="badge bg-primary">{{ ucfirst(str_replace('_', ' ', $testimonial->program)) }}</span>
                                            @endif
                                            @if($testimonial->location)
                                                <span class="badge bg-secondary ms-1">{{ $testimonial->location }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="card-footer bg-transparent">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <small class="text-muted">
                                                <i class="fas fa-calendar me-1"></i>
                                                {{ $testimonial->created_at->format('M d, Y') }}
                                            </small>
                                            <a href="{{ route('testimonials.show', $testimonial) }}" class="btn btn-outline-primary btn-sm">
                                                Read More
                                                <i class="fas fa-arrow-right ms-1"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <!-- All Testimonials -->
    <div class="all-testimonials {{ $featuredTestimonials->count() > 0 && !request()->hasAny(['search', 'program', 'rating']) ? 'rts-section-gap-top' : 'rts-section-gap' }}">
        <div class="container">
            @if($testimonials->count() > 0)
                <div class="row">
                    <div class="col-lg-12">
                        <div class="section-title text-center mb-5">
                            <h2 class="title">
                                @if(request()->hasAny(['search', 'program', 'rating']))
                                    <i class="fas fa-search me-2"></i>
                                    Search Results
                                @else
                                    <i class="fas fa-comments me-2"></i>
                                    All Testimonials
                                @endif
                            </h2>
                            <p class="subtitle">
                                @if(request()->hasAny(['search', 'program', 'rating']))
                                    Found {{ $testimonials->total() }} testimonial(s) matching your criteria
                                @else
                                    Stories from our amazing community members
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="row g-4">
                    @foreach($testimonials as $testimonial)
                        <div class="col-lg-4 col-md-6">
                            <div class="testimonial-card h-100">
                                <div class="card border-0 shadow-sm h-100">
                                    @if($testimonial->featured)
                                        <div class="card-header bg-light border-0">
                                            <span class="badge bg-warning text-dark">
                                                <i class="fas fa-star me-1"></i>
                                                Featured
                                            </span>
                                        </div>
                                    @endif
                                    
                                    <div class="card-body p-4">
                                        @if($testimonial->image)
                                            <div class="testimonial-image mb-3 text-center">
                                                <img src="{{ Storage::url($testimonial->image) }}" 
                                                     alt="{{ $testimonial->name }}" 
                                                     class="rounded-circle" 
                                                     style="width: 60px; height: 60px; object-fit: cover;">
                                            </div>
                                        @endif
                                        
                                        <!-- Rating -->
                                        @if($testimonial->rating)
                                            <div class="rating mb-2 text-center">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <i class="fas fa-star {{ $i <= $testimonial->rating ? 'text-warning' : 'text-muted' }}"></i>
                                                @endfor
                                            </div>
                                        @endif
                                        
                                        <blockquote class="blockquote mb-3">
                                            <p class="mb-0 small">"{{ Str::limit($testimonial->content, 150) }}"</p>
                                        </blockquote>
                                        
                                        <div class="testimonial-meta">
                                            <h6 class="mb-1">{{ $testimonial->name }}</h6>
                                            @if($testimonial->position)
                                                <p class="text-muted small mb-2">{{ $testimonial->position }}</p>
                                            @endif
                                            
                                            <div class="badges mb-2">
                                                @if($testimonial->program)
                                                    <span class="badge bg-primary small">{{ ucfirst(str_replace('_', ' ', $testimonial->program)) }}</span>
                                                @endif
                                                @if($testimonial->location)
                                                    <span class="badge bg-secondary small ms-1">{{ $testimonial->location }}</span>
                                                @endif
                                                @if($testimonial->status)
                                                    <span class="badge bg-success small ms-1">Active</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="card-footer bg-transparent">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <small class="text-muted">
                                                <i class="fas fa-calendar me-1"></i>
                                                {{ $testimonial->created_at->format('M d, Y') }}
                                            </small>
                                            <a href="{{ route('testimonials.show', $testimonial) }}" class="btn btn-outline-primary btn-sm">
                                                Read More
                                                <i class="fas fa-arrow-right ms-1"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <!-- Pagination -->
                @if($testimonials->hasPages())
                    <div class="row mt-5">
                        <div class="col-lg-12">
                            <div class="pagination-wrapper d-flex justify-content-center">
                                {{ $testimonials->appends(request()->query())->links() }}
                            </div>
                        </div>
                    </div>
                @endif
            @else
                <!-- No Testimonials Found -->
                <div class="row">
                    <div class="col-lg-8 mx-auto text-center">
                        <div class="no-testimonials py-5">
                            <div class="mb-4">
                                <i class="fas fa-comments fa-4x text-muted"></i>
                            </div>
                            <h3 class="mb-3">No Testimonials Found</h3>
                            @if(request()->hasAny(['search', 'program', 'rating']))
                                <p class="text-muted mb-4">
                                    We couldn't find any testimonials matching your search criteria. 
                                    Try adjusting your filters or search terms.
                                </p>
                                <div class="d-flex justify-content-center gap-3">
                                    <a href="{{ route('testimonials.index') }}" class="btn btn-outline-primary">
                                        <i class="fas fa-list me-2"></i>
                                        View All Testimonials
                                    </a>
                                    <a href="{{ route('testimonials.create') }}" class="btn btn-primary">
                                        <i class="fas fa-plus me-2"></i>
                                        Share Your Story
                                    </a>
                                </div>
                            @else
                                <p class="text-muted mb-4">
                                    Be the first to share your experience with CKLS programs. 
                                    Your story could inspire others to join our community.
                                </p>
                                <a href="{{ route('testimonials.create') }}" class="btn btn-primary btn-lg">
                                    <i class="fas fa-plus me-2"></i>
                                    Share Your Story
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Call to Action -->
    @if($testimonials->count() > 0)
        <div class="testimonials-cta bg-primary text-white py-5">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 mx-auto text-center">
                        <h2 class="mb-3">Ready to Create Your Own Success Story?</h2>
                        <p class="lead mb-4">
                            Join thousands of individuals and families who have transformed their lives through CKLS programs.
                        </p>
                        <div class="d-flex justify-content-center gap-3 flex-wrap">
                            <a href="{{ route('programs.index') }}" class="btn btn-light btn-lg">
                                <i class="fas fa-graduation-cap me-2"></i>
                                Explore Programs
                            </a>
                            <a href="{{ route('testimonials.create') }}" class="btn btn-outline-light btn-lg">
                                <i class="fas fa-share me-2"></i>
                                Share Your Story
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection

@push('styles')
<style>
.testimonial-card .card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.testimonial-card .card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15) !important;
}

.featured-card .card {
    border: 2px solid #ffc107;
}

.testimonial-image img {
    border: 3px solid #f8f9fa;
}

.rating .fa-star {
    font-size: 0.9rem;
}

.blockquote p {
    font-style: italic;
    line-height: 1.6;
}

.testimonial-meta h6 {
    color: #2c3e50;
    font-weight: 600;
}

.badges .badge {
    font-size: 0.75rem;
}

.testimonial-search-form .form-label {
    color: #495057;
    font-size: 0.9rem;
}

.no-testimonials {
    min-height: 400px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
}

.pagination-wrapper .pagination {
    margin-bottom: 0;
}

@media (max-width: 768px) {
    .testimonial-search-form .row {
        --bs-gutter-x: 1rem;
    }
    
    .testimonial-search-form .col-md-1 {
        flex: 0 0 100%;
        max-width: 100%;
    }
    
    .d-flex.gap-3.flex-wrap {
        flex-direction: column;
        align-items: center;
    }
    
    .d-flex.gap-3.flex-wrap .btn {
        width: 100%;
        max-width: 300px;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-submit form on filter change
    const filterSelects = document.querySelectorAll('#program, #rating, #sort');
    filterSelects.forEach(select => {
        select.addEventListener('change', function() {
            this.form.submit();
        });
    });
    
    // Search form enhancement
    const searchInput = document.getElementById('search');
    let searchTimeout;
    
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            if (this.value.length >= 3 || this.value.length === 0) {
                // Auto-submit after 1 second of no typing
                // this.form.submit();
            }
        }, 1000);
    });
    
    // Smooth scroll for pagination
    const paginationLinks = document.querySelectorAll('.pagination a');
    paginationLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            // Scroll to top of testimonials section
            const testimonialsSection = document.querySelector('.all-testimonials');
            if (testimonialsSection) {
                setTimeout(() => {
                    testimonialsSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }, 100);
            }
        });
    });
});
</script>
@endpush