@extends('layouts.app')

@section('title', ($category->meta_title ?? null) ? $category->meta_title : ($category->name . ' - Geetee Management Services'))
@section('description', ($category->meta_description ?? null) ? $category->meta_description : ('Posts in ' . $category->name))
@section('keywords', $category->meta_keywords ?? null)

@section('content')

         <!-- tp-breadcrumb-area-start -->
         <div class="tp-breadcrumb-area tp-breadcrumb-spacing bg-position pt-100 tp-bg-theme-primary">
            <div class="container">
               <div class="row">
                  <div class="col-xl-6 col-lg-7 col-md-10">
                     <div class="tp-breadcrumb-content mr-80">
                        <h2 class="tp-breadcrumb-title fw-600 fs-60 fs-xs-40 ls-m-3 tp-text-common-white lh-1">{{ $category->name }}</h2>
                        <div class="tp-breadcrumb-dvdr">
                           <ul>
                              <li><a href="{{ route('home') }}">Home</a></li>
                              <li class="dvdr">/</li>
                              <li><a href="{{ route('blog.index') }}">Our Blog</a></li>
                              <li class="dvdr">/</li>
                              <li>{{ $category->name }}</li>
                           </ul>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <!-- tp-breadcrumb-area-end -->

         <!-- postbox-area-start -->
         <div class="tp-postbox-area pt-140 pb-90">
            <div class="container">
               <div class="row">
                  <div class="col-lg-8">
                     @forelse($posts as $post)
                        <article class="tp-postbox-details-item mb-50">
                           <div class="tp-postbox-thumb mb-30">
                              <a href="{{ route('blog.show', $post->slug) }}">
                                @if($post->featured_image)
                                  <img class="w-100 tp-round-4" src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}">
                                @else
                                  <img class="w-100 tp-round-4" src="{{ asset('assets/img/blog/sidebar/thumb-4.jpg') }}" alt="{{ $post->title }}">
                                @endif
                              </a>
                           </div>
                           <div class="tp-postbox-content">
                              <div class="tp-postbox-meta-item mb-20">
                                 <span class="fw-400 fs-14 tp-text-grey-1">By {{ $post->admin->name ?? 'Admin' }}</span>
                                 <span class="fw-400 fs-14 tp-text-grey-1">• {{ optional($post->published_at)->format('F d, Y') }}</span>
                              </div>
                              <h3 class="fw-600 fs-32 ls-m-2 mb-15 fs-lg-28 fs-sm-24"><a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a></h3>
                              <p class="mb-20">{{ $post->excerpt ?? Str::limit(strip_tags($post->content), 180) }}</p>
                              <a class="tp-common-btn tp-btn" href="{{ route('blog.show', $post->slug) }}">Read More</a>
                           </div>
                        </article>
                     @empty
                        <p class="tp-text-grey-1">No posts found in this category.</p>
                     @endforelse

                     @if(method_exists($posts, 'links'))
                        <div class="tp-pagination">
                           {{ $posts->links() }}
                        </div>
                     @endif
                  </div>
                  <div class="col-lg-4">
                     <aside class="tp-blog-sidebar">
                        <div class="tp-blog-widget mb-40">
                           <h5 class="fw-600 mb-20">Categories</h5>
                           <ul>
                              @foreach($categories as $cat)
                                 <li>
                                    <a href="{{ route('blog.category', $cat->slug) }}">{{ $cat->name }}
                                       @php $count = $cat->posts_count ?? ($cat->relationLoaded('posts') ? $cat->posts->count() : $cat->posts()->count()); @endphp
                                       ({{ $count }})
                                    </a>
                                 </li>
                              @endforeach
                           </ul>
                        </div>

                        <div class="tp-blog-widget mb-40">
                           <h5 class="fw-600 mb-20">Tags</h5>
                           <div class="tag-list">
                              @foreach($tags as $tag)
                                 <a class="tag-item" href="{{ route('blog.tag', $tag->slug) }}">{{ $tag->name }}</a>
                              @endforeach
                           </div>
                        </div>

                        <div class="tp-blog-widget">
                           <h5 class="fw-600 mb-20">Recent Posts</h5>
                           <ul>
                              @foreach($recentPosts as $rp)
                                 <li><a href="{{ route('blog.show', $rp->slug) }}">{{ $rp->title }}</a></li>
                              @endforeach
                           </ul>
                        </div>
                     </aside>
                  </div>
               </div>
            </div>
         </div>
         <!-- postbox-area-end -->

@endsection