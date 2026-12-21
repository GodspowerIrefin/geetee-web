@forelse($posts as $post)
<div class="single-blog-area-start border-none mb--30">
    <a href="{{ route('blog.show', $post->slug) }}" class="thumbnail">
        <img loading="lazy" src="{{ $post->featured_image ? asset('storage/' . $post->featured_image) : asset('assets/images/blog/default.jpg') }}" alt="{{ $post->title }}">
    </a>
    <div class="inner-content-area">
        <div class="top-area">
            <span>{{ $post->category->name ?? 'Uncategorized' }}</span>
            <a href="{{ route('blog.show', $post->slug) }}">
                <h3 class="title animated fadeIn">{{ $post->title }}</h3>
            </a>
            <p class="disc">
                {{ $post->excerpt ?? Str::limit(strip_tags($post->content), 150) }}
            </p>
            <div class="bottom-author-area">
                <img loading="lazy" src="{{ asset('assets/images/testimonials/01.png') }}" alt="author">
                <div class="author-area-info">
                    <h6 class="title">{{ $post->admin->name ?? 'Admin' }}</h6>
                    <span>{{ $post->published_at->format('d M Y') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@empty
<div class="col-12">
    <div class="text-center py-5">
        <h4>No blog posts found</h4>
        <p>Check back later for new content.</p>
    </div>
</div>
@endforelse

<!-- Pagination -->
<div class="row mt--30">
    <div class="col-lg-12">
        <div class="pagination-one" id="blog-pagination">
            {{ $posts->appends(request()->query())->links('pagination.custom') }}
        </div>
    </div>
</div>