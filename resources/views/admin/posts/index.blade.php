@extends('layouts.admin')

@section('title', 'Posts Management')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Posts Management</h3>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
                            <i class="fas fa-folder"></i> Manage Categories
                        </a>
                        <a href="{{ route('admin.tags.index') }}" class="btn btn-secondary">
                            <i class="fas fa-tags"></i> Manage Tags
                        </a>
                        <a href="{{ route('admin.posts.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Create Post
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Filters -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <form id="filter-form">
                                <!-- Primary Filters Row -->
                                <div class="row align-items-end mb-3">
                                    <div class="col-md-4 mb-2">
                                        <label for="search-input" class="form-label text-muted small mb-1">Search Posts</label>
                                        <input type="text" name="search" id="search-input" class="form-control" 
                                               placeholder="Search by title, content..." value="{{ request('search') }}">
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <label for="category-filter" class="form-label text-muted small mb-1">Category</label>
                                        <select name="category_id" id="category-filter" class="form-control">
                                            <option value="">All Categories</option>
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <label for="status-filter" class="form-label text-muted small mb-1">Status</label>
                                        <select name="status" id="status-filter" class="form-control">
                                            <option value="">All Status</option>
                                            <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published</option>
                                            <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                                            <option value="scheduled" {{ request('status') == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2 mb-2">
                                        <div class="d-flex gap-2">
                                            <button type="button" id="apply-filters" class="btn btn-primary btn-sm flex-fill">
                                                <i class="fas fa-search"></i> Filter
                                            </button>
                                            <button type="button" id="clear-filters" class="btn btn-secondary btn-sm" title="Clear Filters">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Secondary Filters Row (Collapsible) -->
                                <div class="row">
                                    <div class="col-12">
                                        <div class="collapse" id="advancedFilters">
                                            <div class="row align-items-end">
                                                <div class="col-md-4 mb-2">
                                                    <label for="featured-filter" class="form-label text-muted small mb-1">Featured</label>
                                                    <select name="featured" id="featured-filter" class="form-control">
                                                        <option value="">All Posts</option>
                                                        <option value="1" {{ request('featured') == '1' ? 'selected' : '' }}>Featured Only</option>
                                                        <option value="0" {{ request('featured') == '0' ? 'selected' : '' }}>Non-Featured</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-4 mb-2">
                                                    <label for="author-filter" class="form-label text-muted small mb-1">Author</label>
                                                    <select name="admin_id" id="author-filter" class="form-control">
                                                        <option value="">All Authors</option>
                                                        @foreach($admins as $admin)
                                                            <option value="{{ $admin->id }}" {{ request('admin_id') == $admin->id ? 'selected' : '' }}>
                                                                {{ $admin->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <button class="btn btn-link btn-sm p-0 text-decoration-none" type="button" 
                                                data-bs-toggle="collapse" data-bs-target="#advancedFilters" 
                                                aria-expanded="false" aria-controls="advancedFilters">
                                            <i class="fas fa-chevron-down me-1"></i> Advanced Filters
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Bulk Actions -->
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <div class="form-inline">
                                <select id="bulk-action" class="form-control mr-2">
                                    <option value="">Bulk Actions</option>
                                    <option value="publish">Publish</option>
                                    <option value="draft">Move to Draft</option>
                                    <option value="scheduled">Move to Scheduled</option>
                                    <option value="feature">Mark as Featured</option>
                                    <option value="unfeature">Remove Featured</option>
                                    <option value="delete">Delete</option>
                                </select>
                                <button type="button" id="apply-bulk-action" class="btn btn-warning mt-3">
                                    Apply
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Posts Table -->
                    <div id="posts-table-container">
                        @include('admin.posts.partials.table', ['posts' => $posts])
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Debug: Check if user is authenticated
    console.log('Admin authenticated:', {{ auth('admin')->check() ? 'true' : 'false' }});
    @if(!auth('admin')->check())
        console.warn('Admin not authenticated - redirecting to login');
        window.location.href = '{{ route("admin.login") }}';
        return;
    @endif
    let currentPage = 1;
    let currentSort = '{{ request("sort", "created_at") }}';
    let currentDirection = '{{ request("direction", "desc") }}';
    
    // Load posts with AJAX
    function loadPosts(page = 1, resetPage = false) {
        if (resetPage) {
            page = 1;
            currentPage = 1;
        }
        
        const formData = new FormData($('#filter-form')[0]);
        formData.append('page', page);
        formData.append('sort', currentSort);
        formData.append('direction', currentDirection);
        
        $.ajax({
            url: '{{ route("admin.posts.index") }}',
            method: 'GET',
            data: Object.fromEntries(formData),
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            beforeSend: function() {
                $('#posts-table-container').html('<div class="text-center py-4"><i class="fas fa-spinner fa-spin fa-2x"></i></div>');
            },
            success: function(response) {
                $('#posts-table-container').html(response.html);
                currentPage = page;
                
                // Update URL without page reload
                const url = new URL(window.location);
                const params = Object.fromEntries(formData);
                Object.keys(params).forEach(key => {
                    if (params[key]) {
                        url.searchParams.set(key, params[key]);
                    } else {
                        url.searchParams.delete(key);
                    }
                });
                window.history.pushState({}, '', url);
            },
            error: function() {
                $('#posts-table-container').html('<div class="alert alert-danger">Error loading posts. Please try again.</div>');
            }
        });
    }
    
    // Search with debounce
    let searchTimeout;
    $('#search-input').on('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(function() {
            loadPosts(1, true);
        }, 500);
    });
    
    // Filter changes
    $('#category-filter, #status-filter, #featured-filter, #author-filter').on('change', function() {
        loadPosts(1, true);
    });
    
    // Apply filters button
    $('#apply-filters').on('click', function() {
        loadPosts(1, true);
    });
    
    // Clear filters
    $('#clear-filters').on('click', function() {
        $('#filter-form')[0].reset();
        loadPosts(1, true);
    });
    
    // Pagination clicks (delegated)
    $(document).on('click', '.pagination a', function(e) {
        e.preventDefault();
        const url = new URL($(this).attr('href'));
        const page = url.searchParams.get('page') || 1;
        loadPosts(page);
    });
    
    // Sorting (delegated)
    $(document).on('click', '.sortable', function(e) {
        e.preventDefault();
        const sort = $(this).data('sort');
        
        if (currentSort === sort) {
            currentDirection = currentDirection === 'asc' ? 'desc' : 'asc';
        } else {
            currentSort = sort;
            currentDirection = 'asc';
        }
        
        loadPosts(1, true);
    });
    
    // Select all checkboxes (delegated)
    $(document).on('change', '#select-all', function() {
        $('.post-checkbox').prop('checked', $(this).prop('checked'));
    });
    
    // Individual checkbox change (delegated)
    $(document).on('change', '.post-checkbox', function() {
        const totalCheckboxes = $('.post-checkbox').length;
        const checkedCheckboxes = $('.post-checkbox:checked').length;
        $('#select-all').prop('checked', totalCheckboxes === checkedCheckboxes);
    });
    
    // Bulk actions
    $('#apply-bulk-action').on('click', function() {
        const action = $('#bulk-action').val();
        const selectedIds = $('.post-checkbox:checked').map(function() {
            return $(this).val();
        }).get();
        
        if (!action) {
            alert('Please select an action.');
            return;
        }
        
        if (selectedIds.length === 0) {
            alert('Please select at least one post.');
            return;
        }
        
        if (!confirm(`Are you sure you want to ${action} ${selectedIds.length} post(s)?`)) {
            return;
        }
        
        $.ajax({
            url: '{{ route("admin.posts.bulk-action") }}',
            method: 'POST',
            data: {
                action: action,
                ids: selectedIds,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    loadPosts(currentPage);
                    $('#bulk-action').val('');
                    showAlert('success', response.message || 'Bulk action completed successfully.');
                } else {
                    showAlert('danger', response.message || 'Error performing bulk action.');
                }
            },
            error: function(xhr, status, error) {
                console.error('Bulk action error:', {
                    status: xhr.status,
                    statusText: xhr.statusText,
                    responseText: xhr.responseText,
                    error: error
                });
                
                if (xhr.status === 401) {
                    try {
                        const response = JSON.parse(xhr.responseText);
                        showAlert('danger', response.message || 'Please log in to continue');
                        if (response.redirect) {
                            window.location.href = response.redirect;
                        } else {
                            window.location.href = '{{ route("admin.login") }}';
                        }
                    } catch (e) {
                        showAlert('danger', 'Authentication required');
                        window.location.href = '{{ route("admin.login") }}';
                    }
                    return;
                }
                
                let errorMessage = 'Error performing bulk action.';
                if (xhr.status === 404) {
                    errorMessage = 'Route not found. Please check if you are logged in.';
                } else if (xhr.status === 403) {
                    errorMessage = 'Access denied. You do not have permission to perform this action.';
                }
                showAlert('danger', errorMessage);
            }
        });
    });
    
    // Toggle status (delegated)
    $(document).on('click', '.toggle-status', function() {
        const postId = $(this).data('id');
        
        $.ajax({
            url: '{{ route("admin.posts.toggle-status", ":id") }}'.replace(':id', postId),
            method: 'PATCH',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    loadPosts(currentPage);
                    showAlert('success', response.message || 'Status updated successfully.');
                } else {
                    showAlert('danger', response.message || 'Error updating status.');
                }
            },
            error: function(xhr, status, error) {
                console.error('Toggle status error:', {
                    status: xhr.status,
                    statusText: xhr.statusText,
                    responseText: xhr.responseText,
                    error: error
                });
                
                if (xhr.status === 401) {
                    try {
                        const response = JSON.parse(xhr.responseText);
                        showAlert('danger', response.message || 'Please log in to continue');
                        if (response.redirect) {
                            window.location.href = response.redirect;
                        } else {
                            window.location.href = '{{ route("admin.login") }}';
                        }
                    } catch (e) {
                        showAlert('danger', 'Authentication required');
                        window.location.href = '{{ route("admin.login") }}';
                    }
                    return;
                }
                
                let errorMessage = 'Error updating status.';
                if (xhr.status === 404) {
                    errorMessage = 'Route not found. Please check if you are logged in.';
                } else if (xhr.status === 403) {
                    errorMessage = 'Access denied. You do not have permission to perform this action.';
                }
                showAlert('danger', errorMessage);
            }
        });
    });
    
    // Toggle featured (delegated)
    $(document).on('click', '.toggle-featured', function() {
        const postId = $(this).data('id');
        
        $.ajax({
            url: '{{ route("admin.posts.toggle-featured", ":id") }}'.replace(':id', postId),
            method: 'PATCH',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    loadPosts(currentPage);
                    showAlert('success', response.message || 'Featured status updated successfully.');
                } else {
                    showAlert('danger', response.message || 'Error updating featured status.');
                }
            },
            error: function(xhr, status, error) {
                console.error('Toggle featured error:', {
                    status: xhr.status,
                    statusText: xhr.statusText,
                    responseText: xhr.responseText,
                    error: error
                });
                
                if (xhr.status === 401) {
                    try {
                        const response = JSON.parse(xhr.responseText);
                        showAlert('danger', response.message || 'Please log in to continue');
                        if (response.redirect) {
                            window.location.href = response.redirect;
                        } else {
                            window.location.href = '{{ route("admin.login") }}';
                        }
                    } catch (e) {
                        showAlert('danger', 'Authentication required');
                        window.location.href = '{{ route("admin.login") }}';
                    }
                    return;
                }
                
                let errorMessage = 'Error updating featured status.';
                if (xhr.status === 404) {
                    errorMessage = 'Route not found. Please check if you are logged in.';
                } else if (xhr.status === 403) {
                    errorMessage = 'Access denied. You do not have permission to perform this action.';
                }
                showAlert('danger', errorMessage);
            }
        });
    });
    

    
    // Show alert function
    function showAlert(type, message) {
        const alertHtml = `
            <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                ${message}
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>
        `;
        
        $('.content-header').after(alertHtml);
        
        // Auto dismiss after 5 seconds
        setTimeout(function() {
            $('.alert').fadeOut();
        }, 5000);
    }
});
</script>
@endpush