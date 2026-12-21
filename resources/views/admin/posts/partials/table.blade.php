<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th width="60">
                    <input type="checkbox" id="select-all" class="form-check-input">
                </th>
                <th width="80">Image</th>
                <th>
                    <a href="#" class="sortable text-decoration-none text-dark" data-sort="title">
                        Title
                        @if(request('sort') === 'title')
                            <i class="fas fa-sort-{{ request('direction', 'desc') === 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fas fa-sort text-muted"></i>
                        @endif
                    </a>
                </th>
                <th width="120">
                    <a href="#" class="sortable text-decoration-none text-dark" data-sort="category_id">
                        Category
                        @if(request('sort') === 'category_id')
                            <i class="fas fa-sort-{{ request('direction', 'desc') === 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fas fa-sort text-muted"></i>
                        @endif
                    </a>
                </th>
                <th width="100">
                    <a href="#" class="sortable text-decoration-none text-dark" data-sort="admin_id">
                        Author
                        @if(request('sort') === 'admin_id')
                            <i class="fas fa-sort-{{ request('direction', 'desc') === 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fas fa-sort text-muted"></i>
                        @endif
                    </a>
                </th>
                <th width="100">
                    <a href="#" class="sortable text-decoration-none text-dark" data-sort="status">
                        Status
                        @if(request('sort') === 'status')
                            <i class="fas fa-sort-{{ request('direction', 'desc') === 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fas fa-sort text-muted"></i>
                        @endif
                    </a>
                </th>
                <th width="80">
                    <a href="#" class="sortable text-decoration-none text-dark" data-sort="featured">
                        Featured
                        @if(request('sort') === 'featured')
                            <i class="fas fa-sort-{{ request('direction', 'desc') === 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fas fa-sort text-muted"></i>
                        @endif
                    </a>
                </th>
                <th width="120">
                    <a href="#" class="sortable text-decoration-none text-dark" data-sort="published_at">
                        Published
                        @if(request('sort') === 'published_at')
                            <i class="fas fa-sort-{{ request('direction', 'desc') === 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fas fa-sort text-muted"></i>
                        @endif
                    </a>
                </th>
                <th width="150">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($posts as $post)
                <tr data-id="{{ $post->id }}">
                    <td>
                        <input type="checkbox" name="selected_posts[]" value="{{ $post->id }}" class="form-check-input post-checkbox">
                    </td>
                    <td>
                        @if($post->featured_image)
                            @php
                                // Check if it's a placeholder URL (starts with http)
                                $imageUrl = str_starts_with($post->featured_image, 'http') 
                                    ? $post->featured_image 
                                    : Storage::url($post->featured_image);
                            @endphp
                            <img src="{{ $imageUrl }}" 
                                 alt="{{ $post->title }}" 
                                 class="img-thumbnail" 
                                 style="width: 60px; height: 60px; object-fit: cover;">
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center" 
                                 style="width: 60px; height: 60px; border-radius: 4px;">
                                <i class="fas fa-image text-muted"></i>
                            </div>
                        @endif
                    </td>
                    <td>
                        <div>
                            <a href="{{ route('admin.posts.show', $post) }}" class="text-decoration-none font-weight-bold">
                                {{ Str::limit($post->title, 50) }}
                            </a>
                            @if($post->excerpt)
                                <br><small class="text-muted">{{ Str::limit($post->excerpt, 80) }}</small>
                            @endif
                        </div>
                    </td>
                    <td>
                        @if($post->category)
                            @php
                                $colors = ['primary', 'success', 'info', 'warning', 'danger', 'dark'];
                                $colorIndex = abs(crc32($post->category->name)) % count($colors);
                                $badgeColor = $colors[$colorIndex];
                            @endphp
                            <span class="badge bg-{{ $badgeColor }}">{{ $post->category->name }}</span>
                        @else
                            <span class="badge bg-secondary">No Category</span>
                        @endif
                    </td>
                    <td>
                        <small class="text-muted">{{ $post->admin->name ?? 'Unknown' }}</small>
                    </td>
                    <td>
                        <div class="dropdown">
                            <button class="btn btn-sm dropdown-toggle status-btn 
                                @if($post->status == 'published') btn-success
                                @elseif($post->status == 'draft') btn-secondary
                                @else btn-warning @endif" 
                                type="button" data-toggle="dropdown">
                                {{ ucfirst($post->status) }}
                            </button>
                            <div class="dropdown-menu">
                                @if($post->status != 'published')
                                    <a class="dropdown-item status-change" href="#" data-id="{{ $post->id }}" data-status="published">
                                        <i class="fas fa-check text-success"></i> Publish
                                    </a>
                                @endif
                                @if($post->status != 'draft')
                                    <a class="dropdown-item status-change" href="#" data-id="{{ $post->id }}" data-status="draft">
                                        <i class="fas fa-edit text-secondary"></i> Draft
                                    </a>
                                @endif
                                @if($post->status != 'scheduled')
                                    <a class="dropdown-item status-change" href="#" data-id="{{ $post->id }}" data-status="scheduled">
                                        <i class="fas fa-clock text-warning"></i> Schedule
                                    </a>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td>
                        <button type="button" class="btn btn-sm btn-{{ $post->featured ? 'warning' : 'outline-secondary' }} toggle-featured" 
                                data-id="{{ $post->id }}" title="{{ $post->featured ? 'Remove from Featured' : 'Mark as Featured' }}">
                            <i class="fas fa-star"></i>
                        </button>
                    </td>
                    <td>
                        <small class="text-muted">
                            {{ $post->created_at->format('M d, Y') }}<br>
                            {{ $post->created_at->format('H:i') }}
                        </small>
                    </td>
                    <td>
                        <div class="btn-group" role="group">
                            <a href="{{ route('admin.posts.show', $post) }}" 
                               class="btn btn-sm btn-info" 
                               title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.posts.edit', $post) }}" 
                               class="btn btn-sm btn-primary" 
                               title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.posts.duplicate', $post) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-secondary" title="Duplicate">
                                    <i class="fas fa-copy"></i>
                                </button>
                            </form>
                            <button type="button" class="btn btn-sm btn-{{ $post->status === 'published' ? 'secondary' : 'success' }} toggle-status" 
                                    data-id="{{ $post->id }}" 
                                    title="{{ $post->status === 'published' ? 'Unpublish' : 'Publish' }}">
                                <i class="fas fa-{{ $post->status === 'published' ? 'times' : 'check' }}"></i>
                            </button>
                            <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this post?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center py-4">
                        <div class="empty-state">
                            <i class="fas fa-newspaper fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No posts found</h5>
                            <p class="text-muted">Create your first blog post to get started.</p>
                            <a href="{{ route('admin.posts.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Create Post
                            </a>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($posts->hasPages())
    <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
        <div>
            <small class="text-muted fw-medium">
                Showing <span class="text-dark">{{ $posts->firstItem() }}</span> to <span class="text-dark">{{ $posts->lastItem() }}</span> 
                of <span class="text-dark">{{ $posts->total() }}</span> results
            </small>
        </div>
        <div class="pagination-wrapper">
            <nav aria-label="Posts pagination">
                <ul class="pagination pagination-sm mb-0">
                    {{-- Previous Page Link --}}
                    @if ($posts->onFirstPage())
                        <li class="page-item disabled">
                            <span class="page-link">
                                <i class="fas fa-chevron-left"></i>
                                <span class="sr-only">Previous</span>
                            </span>
                        </li>
                    @else
                        <li class="page-item">
                            <a class="page-link" href="{{ $posts->previousPageUrl() }}" rel="prev">
                                <i class="fas fa-chevron-left"></i>
                                <span class="sr-only">Previous</span>
                            </a>
                        </li>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach ($posts->getUrlRange(1, $posts->lastPage()) as $page => $url)
                        @if ($page == $posts->currentPage())
                            <li class="page-item active">
                                <span class="page-link">{{ $page }}</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($posts->hasMorePages())
                        <li class="page-item">
                            <a class="page-link" href="{{ $posts->nextPageUrl() }}" rel="next">
                                <i class="fas fa-chevron-right"></i>
                                <span class="sr-only">Next</span>
                            </a>
                        </li>
                    @else
                        <li class="page-item disabled">
                            <span class="page-link">
                                <i class="fas fa-chevron-right"></i>
                                <span class="sr-only">Next</span>
                            </span>
                        </li>
                    @endif
                </ul>
            </nav>
        </div>
    </div>
@endif