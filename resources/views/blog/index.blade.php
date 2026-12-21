@extends('layouts.app')

@section('title', 'Blog - Latest Articles and Insights | Geetee Management Services')
@section('meta_description', 'Read our latest blog posts covering topics on tax preparation, immigration services, financial protection, and business management. Stay informed with expert insights and practical advice from Geetee Management Services.')
@section('meta_keywords', 'blog, articles, tax preparation, immigration services, financial protection, business management, Geetee Management Services, insights')

@push('meta')
<!-- Open Graph Meta Tags -->
<meta property="og:title" content="Blog - Latest Articles and Insights | Geetee Management Services">
<meta property="og:description" content="Read our latest blog posts covering topics on tax preparation, immigration services, financial protection, and business management. Stay informed with expert insights and practical advice.">
<meta property="og:type" content="website">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="{{ asset('assets/images/blog/blog-og-image.jpg') }}">
<meta property="og:site_name" content="{{ config('app.name') }}">

<!-- Twitter Card Meta Tags -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Blog - Latest Articles and Insights | Geetee Management Services">
<meta name="twitter:description" content="Read our latest blog posts covering topics on tax preparation, immigration services, financial protection, and business management.">
<meta name="twitter:image" content="{{ asset('assets/images/blog/blog-og-image.jpg') }}">

<!-- Canonical URL -->
<link rel="canonical" href="{{ url()->current() }}">

<!-- JSON-LD Structured Data -->
@php
$schema = [
  '@context' => 'https://schema.org',
  '@type' => 'Blog',
  'name' => config('app.name') . ' Blog',
  'description' => 'Latest articles and insights on tax preparation, immigration services, financial protection, and business management',
  'url' => route('blog.index'),
  'publisher' => [
    '@type' => 'Organization',
    'name' => config('app.name'),
    'url' => url('/')
  ]
];

if (isset($posts) && $posts->count() > 0) {
  $blogPosts = [];
  foreach ($posts as $post) {
    $blogPost = [
      '@type' => 'BlogPosting',
      'headline' => $post->title,
      'description' => $post->excerpt ?? Str::limit(strip_tags($post->content), 150),
      'url' => route('blog.show', $post->slug),
      'datePublished' => $post->published_at->toISOString(),
      'dateModified' => $post->updated_at->toISOString(),
      'author' => [
        '@type' => 'Person',
        'name' => $post->admin->name ?? 'Admin'
      ],
      'publisher' => [
        '@type' => 'Organization',
        'name' => config('app.name')
      ]
    ];
    if ($post->featured_image) {
      $blogPost['image'] = asset('storage/' . $post->featured_image);
    }
    $blogPosts[] = $blogPost;
  }
  $schema['blogPost'] = $blogPosts;
}
@endphp
<script type="application/ld+json">
{{ json_encode($schema, JSON_UNESCAPED_SLASHES) }}
</script>
@endpush

@section('content')
<!-- tp-breadcrumb-area-start -->
<div class="tp-breadcrumb-area tp-breadcrumb-spacing bg-position pt-100" data-background="{{ asset('assets/img/breadcrumb/bg-4.jpg') }}">
    <div class="container">
        <div class="row">
            <div class="col-xl-6 col-lg-7 col-md-10">
                <div class="tp-breadcrumb-content mr-80">
                    <h2 class="tp-breadcrumb-title fw-600 fs-60 fs-xs-40 ls-m-3 tp-text-common-white lh-1">Our Blog</h2>
                    <div class="tp-breadcrumb-dvdr">
                        <ul>
                            <li><a href="{{ route('home') }}">Home</a></li>
                            <li class="dvdr">/</li>
                            <li>Our Blog</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- tp-breadcrumb-area-end -->

<!-- tp-blog-area-start -->
<div class="tp-blog-area pt-140 pb-90" id="blog-content">
    <div class="container">
        <div class="row">
            @if(isset($posts) && $posts->count() > 0)
                @foreach($posts as $post)
                <div class="col-xl-4 col-lg-6 col-md-6">
                    <div class="tp-blog-item mb-40">
                        <div class="tp-blog-thumb fix mb-25 tp-round-4 p-relative">
                            @if($post->featured_image)
                                <img class="w-100 thumbs tp-round-4" src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}">
                            @else
                                <img class="w-100 thumbs tp-round-4" src="{{ asset('assets/img/blog/thumb-1.jpg') }}" alt="{{ $post->title }}">
                            @endif
                            
                            @if($post->categories && $post->categories->count() > 0)
                            <div class="tp-blog-cetagory-wrap p-absolute">
                                @foreach($post->categories->take(2) as $category)
                                <span class="tp-blog-cetagory tp-bg-theme-primary fs-14 fw-500 tp-text-common-white d-inline-block mr-5">{{ $category->name }}</span>
                                @endforeach
                            </div>
                            @else
                            <div class="tp-blog-cetagory-wrap p-absolute">
                                <span class="tp-blog-cetagory tp-bg-theme-primary fs-14 fw-500 tp-text-common-white d-inline-block mr-5">Business</span>
                                <span class="tp-blog-cetagory tp-bg-theme-primary fs-14 fw-500 tp-text-common-white d-inline-block">Services</span>
                            </div>
                            @endif
                            
                            <div class="tp-blog-author-wrap">
                                <div class="tp-blog-author d-flex gap-2 align-items-center">
                                    <img class="rounded-circle" src="{{ asset('assets/img/blog/avatar.jpg') }}" alt="{{ $post->admin->name ?? 'Admin' }}">
                                    <span class="fw-500 tp-text-common-white">{{ $post->admin->name ?? 'Admin' }}</span>
                                </div>
                                <div class="tp-blog-date d-inline-block text-center tp-round-4">
                                    <h6 class="fs-24 tp-text-common-white mb-0 lh-1">{{ $post->published_at->format('d') }}</h6>
                                    <span class="tp-text-common-white">{{ $post->published_at->format('M') }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="tp-blog-content">
                            <h3 class="fw-500 fs-24 lh-34"><a class="underline-black" href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a></h3>
                            <div class="tp-border-bottom mt-15 mb-20"></div>
                            <p class="mb-20">{{ $post->excerpt ?? Str::limit(strip_tags($post->content), 120) }}</p>
                            <a href="{{ route('blog.show', $post->slug) }}" class="tp-btn-border d-inline-block lh-0 tp-round-36 fs-16 border-full-1 ls-0 tp-btn-switch-animation tp-text-theme-primary fw-500">
                                <span class="d-flex align-items-center justify-content-center">
                                    <span class="btn-text">Read continually</span>
                                    <span class="btn-icon"><i class="fa-sharp fa-regular fa-arrow-right"></i></span>
                                    <span class="btn-icon"><i class="fa-sharp fa-regular fa-arrow-right"></i></span>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            @else
                <!-- Fallback static blog posts when no database posts are available -->
                <div class="col-xl-4 col-lg-6 col-md-6">
                    <div class="tp-blog-item mb-40">
                        <div class="tp-blog-thumb fix mb-25 tp-round-4 p-relative">
                            <img class="w-100 thumbs tp-round-4" src="{{ asset('assets/img/blog/thumb-1.jpg') }}" alt="Tax Preparation Tips">
                            <div class="tp-blog-cetagory-wrap p-absolute">
                                <span class="tp-blog-cetagory tp-bg-theme-primary fs-14 fw-500 tp-text-common-white d-inline-block mr-5">Tax Services</span>
                                <span class="tp-blog-cetagory tp-bg-theme-primary fs-14 fw-500 tp-text-common-white d-inline-block">Business</span>
                            </div>
                            <div class="tp-blog-author-wrap">
                                <div class="tp-blog-author d-flex gap-2 align-items-center">
                                    <img class="rounded-circle" src="{{ asset('assets/img/blog/avatar.jpg') }}" alt="Geetee Team">
                                    <span class="fw-500 tp-text-common-white">Geetee Team</span>
                                </div>
                                <div class="tp-blog-date d-inline-block text-center tp-round-4">
                                    <h6 class="fs-24 tp-text-common-white mb-0 lh-1">15</h6>
                                    <span class="tp-text-common-white">Jan</span>
                                </div>
                            </div>
                        </div>
                        <div class="tp-blog-content">
                            <h3 class="fw-500 fs-24 lh-34"><a class="underline-black" href="{{ route('blog.show', 'tax-preparation-tips') }}">Tax Preparation Tips for Small Business Owners</a></h3>
                            <div class="tp-border-bottom mt-15 mb-20"></div>
                            <p class="mb-20">Learn essential tax preparation strategies that can help small business owners maximize deductions and ensure compliance with current tax regulations.</p>
                            <a href="{{ route('blog.show', 'tax-preparation-tips') }}" class="tp-btn-border d-inline-block lh-0 tp-round-36 fs-16 border-full-1 ls-0 tp-btn-switch-animation tp-text-theme-primary fw-500">
                                <span class="d-flex align-items-center justify-content-center">
                                    <span class="btn-text">Read continually</span>
                                    <span class="btn-icon"><i class="fa-sharp fa-regular fa-arrow-right"></i></span>
                                    <span class="btn-icon"><i class="fa-sharp fa-regular fa-arrow-right"></i></span>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-6 col-md-6">
                    <div class="tp-blog-item mb-40">
                        <div class="tp-blog-thumb fix mb-25 tp-round-4 p-relative">
                            <img class="w-100 thumbs tp-round-4" src="{{ asset('assets/img/blog/thumb-2.jpg') }}" alt="Immigration Documents">
                            <div class="tp-blog-cetagory-wrap p-absolute">
                                <span class="tp-blog-cetagory tp-bg-theme-primary fs-14 fw-500 tp-text-common-white d-inline-block mr-5">Immigration</span>
                                <span class="tp-blog-cetagory tp-bg-theme-primary fs-14 fw-500 tp-text-common-white d-inline-block">Legal</span>
                            </div>
                            <div class="tp-blog-author-wrap">
                                <div class="tp-blog-author d-flex gap-2 align-items-center">
                                    <span class="fw-500 tp-text-common-white">Geetee Team</span>
                                </div>
                                <div class="tp-blog-date d-inline-block text-center tp-round-4">
                                    <h6 class="fs-24 tp-text-common-white mb-0 lh-1">12</h6>
                                    <span class="tp-text-common-white">Jan</span>
                                </div>
                            </div>
                        </div>
                        <div class="tp-blog-content">
                            <h3 class="fw-500 fs-24 lh-34"><a class="underline-black" href="{{ route('blog.show', 'immigration-document-requirements') }}">Understanding Immigration Document Requirements</a></h3>
                            <div class="tp-border-bottom mt-15 mb-20"></div>
                            <p class="mb-20">Navigate the complex world of immigration documentation with our comprehensive guide to required forms, supporting documents, and application processes.</p>
                            <a href="{{ route('blog.show', 'immigration-document-requirements') }}" class="tp-btn-border d-inline-block lh-0 tp-round-36 fs-16 border-full-1 ls-0 tp-btn-switch-animation tp-text-theme-primary fw-500">
                                <span class="d-flex align-items-center justify-content-center">
                                    <span class="btn-text">Read continually</span>
                                    <span class="btn-icon"><i class="fa-sharp fa-regular fa-arrow-right"></i></span>
                                    <span class="btn-icon"><i class="fa-sharp fa-regular fa-arrow-right"></i></span>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-6 col-md-6">
                    <div class="tp-blog-item mb-40">
                        <div class="tp-blog-thumb fix mb-25 tp-round-4 p-relative">
                            <img class="w-100 thumbs tp-round-4" src="{{ asset('assets/img/blog/thumb-3.jpg') }}" alt="Financial Security">
                            <div class="tp-blog-cetagory-wrap p-absolute">
                                <span class="tp-blog-cetagory tp-bg-theme-primary fs-14 fw-500 tp-text-common-white d-inline-block mr-5">Financial</span>
                                <span class="tp-blog-cetagory tp-bg-theme-primary fs-14 fw-500 tp-text-common-white d-inline-block">Protection</span>
                            </div>
                            <div class="tp-blog-author-wrap">
                                <div class="tp-blog-author d-flex gap-2 align-items-center">
                                    <img class="rounded-circle" src="{{ asset('assets/img/blog/avatar-3.jpg') }}" alt="Geetee Team">
                                    <span class="fw-500 tp-text-common-white">Geetee Team</span>
                                </div>
                                <div class="tp-blog-date d-inline-block text-center tp-round-4">
                                    <h6 class="fs-24 tp-text-common-white mb-0 lh-1">08</h6>
                                    <span class="tp-text-common-white">Jan</span>
                                </div>
                            </div>
                        </div>
                        <div class="tp-blog-content">
                            <h3 class="fw-500 fs-24 lh-34"><a class="underline-black" href="{{ route('blog.show', 'financial-security-strategies') }}">Building Financial Security: Protection Strategies That Work</a></h3>
                            <div class="tp-border-bottom mt-15 mb-20"></div>
                            <p class="mb-20">Discover proven financial protection strategies to safeguard your assets and secure your family's future with comprehensive planning approaches.</p>
                            <a href="{{ route('blog.show', 'financial-security-strategies') }}" class="tp-btn-border d-inline-block lh-0 tp-round-36 fs-16 border-full-1 ls-0 tp-btn-switch-animation tp-text-theme-primary fw-500">
                                <span class="d-flex align-items-center justify-content-center">
                                    <span class="btn-text">Read continually</span>
                                    <span class="btn-icon"><i class="fa-sharp fa-regular fa-arrow-right"></i></span>
                                    <span class="btn-icon"><i class="fa-sharp fa-regular fa-arrow-right"></i></span>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            @endif

            @if(isset($posts) && $posts->hasPages())
            <div class="col-12">
                <div class="tp-pagination-wrap mt-40" id="blog-pagination">
                    {{ $posts->links() }}
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
<!-- tp-blog-area-end -->
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Get CSRF token from meta tag
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

    // Handle pagination clicks
    document.addEventListener('click', function(e) {
        const link = e.target.closest('#blog-pagination a');
        if (link) {
            e.preventDefault();
            const url = link.getAttribute('href');
            loadBlogPosts(url);
        }
    });

    // Handle search form submission
    const searchForm = document.querySelector('.rts-search-wrapper form');
    if (searchForm) {
        searchForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const searchQuery = this.querySelector('input[name="q"]').value;
            const url = '{{ route("blog.index") }}' + '?q=' + encodeURIComponent(searchQuery);
            loadBlogPosts(url);
        });
    }

    // Handle category clicks
    document.addEventListener('click', function(e) {
        const categoryLink = e.target.closest('.single-categories a');
        if (categoryLink) {
            e.preventDefault();
            const url = categoryLink.getAttribute('href');
            loadBlogPosts(url);
        }
    });

    function loadBlogPosts(url) {
        const blogContent = document.getElementById('blog-content');
        if (!blogContent) return;

        // Show loading indicator
        blogContent.innerHTML = '<div class="text-center py-5"><div class="spinner-border" role="status"><span class="sr-only">Loading...</span></div></div>';

        fetch(url, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if (data.html) {
                blogContent.innerHTML = data.html;
                window.history.pushState({}, '', url);
                window.scrollTo({
                    top: blogContent.offsetTop - 100,
                    behavior: 'smooth'
                });
            } else {
                throw new Error('Invalid response format');
            }
        })
        .catch(error => {
            console.error('Fetch Error:', error);
            blogContent.innerHTML = '<div class="alert alert-danger">Error loading content. Please try again.</div>';
        });
    }
});
</script>
@endpush