@extends('layouts.admin')

@section('title', 'Gallery Management')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Gallery Management</h3>
                    <a href="{{ route('admin.galleries.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add New Image
                    </a>
                </div>
                
                <!-- Filters -->
                <div class="card-body border-bottom">
                    <form id="filter-form" class="row align-items-end">
                        <div class="col-md-3">
                            <label for="search" class="form-label">Search</label>
                            <input type="text" class="form-control" id="search" name="search" 
                                   placeholder="Search by title or description..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-2">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-control" id="status" name="status">
                                <option value="">All Status</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="category" class="form-label">Category</label>
                            <input type="text" class="form-control" id="category" name="category" 
                                   placeholder="Category..." value="{{ request('category') }}">
                        </div>
                        <div class="col-md-2">
                            <label for="event_id" class="form-label">Event</label>
                            <select class="form-control" id="event_id" name="event_id">
                                <option value="">All Events</option>
                                @foreach($events as $event)
                                    <option value="{{ $event->id }}" {{ request('event_id') == $event->id ? 'selected' : '' }}>
                                        {{ $event->title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-1">
                            <label for="sort" class="form-label">Sort By</label>
                            <select class="form-control" id="sort" name="sort">
                                <option value="created_at_desc" {{ request('sort') == 'created_at_desc' ? 'selected' : '' }}>Newest First</option>
                                <option value="created_at_asc" {{ request('sort') == 'created_at_asc' ? 'selected' : '' }}>Oldest First</option>
                                <option value="title_asc" {{ request('sort') == 'title_asc' ? 'selected' : '' }}>Title A-Z</option>
                                <option value="title_desc" {{ request('sort') == 'title_desc' ? 'selected' : '' }}>Title Z-A</option>
                                <option value="sort_order_asc" {{ request('sort') == 'sort_order_asc' ? 'selected' : '' }}>Sort Order</option>
                            </select>
                        </div>
                        <div class="col-md-3 mt-3">
                            <button type="submit" class="btn btn-info mr-2">
                                <i class="fas fa-search"></i> Filter
                            </button>
                            <a href="{{ route('admin.galleries.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Clear
                            </a>
                        </div>
                    </form>
                </div>
                
                <!-- Gallery Table Container -->
                <div id="gallery-table-container">
                    @include('admin.galleries.partials.table')
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Confirm Delete</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this gallery image?</p>
                <p class="text-danger"><small>This action cannot be undone.</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirm-delete">
                    <i class="fas fa-trash"></i> Delete Image
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    let deleteUrl = '';
    
    // Filter form submission
    $('#filter-form').on('submit', function(e) {
        e.preventDefault();
        loadGalleries();
    });
    
    // Auto-submit on filter change
    $('#status, #sort').on('change', function() {
        loadGalleries();
    });
    
    // Search with debounce
    let searchTimeout;
    $('#search, #category').on('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(function() {
            loadGalleries();
        }, 500);
    });
    
    // Load galleries via AJAX
    function loadGalleries(page = 1) {
        const formData = $('#filter-form').serialize() + '&page=' + page;
        
        $.ajax({
            url: '{{ route("admin.galleries.index") }}',
            type: 'GET',
            data: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            beforeSend: function() {
                $('#gallery-table-container').html('<div class="text-center p-4"><i class="fas fa-spinner fa-spin fa-2x"></i></div>');
            },
            success: function(response) {
                $('#gallery-table-container').html(response);
            },
            error: function() {
                $('#gallery-table-container').html('<div class="alert alert-danger">Error loading galleries. Please try again.</div>');
            }
        });
    }
    
    // Pagination click handler
    $(document).on('click', '.pagination a', function(e) {
        e.preventDefault();
        const url = $(this).attr('href');
        const page = new URL(url).searchParams.get('page');
        loadGalleries(page);
    });
    
    // Delete button click
    $(document).on('click', '.delete-gallery', function() {
        deleteUrl = $(this).data('url');
        $('#deleteModal').modal('show');
    });
    
    // Confirm delete
    $('#confirm-delete').on('click', function() {
        if (!deleteUrl) return;
        
        const button = $(this);
        const originalText = button.html();
        
        button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Deleting...');
        
        $.ajax({
            url: deleteUrl,
            type: 'POST',
            data: {
                '_token': '{{ csrf_token() }}',
                '_method': 'DELETE'
            },
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    $('#deleteModal').modal('hide');
                    loadGalleries();
                }
            },
            error: function() {
                toastr.error('An error occurred. Please try again.');
            },
            complete: function() {
                button.prop('disabled', false).html(originalText);
                deleteUrl = '';
            }
        });
    });
    
    // Status toggle
    $(document).on('click', '.toggle-status', function() {
        const button = $(this);
        const url = button.data('url');
        const currentStatus = button.data('status');
        const newStatus = currentStatus === 'active' ? 'inactive' : 'active';
        
        $.ajax({
            url: url,
            type: 'POST',
            data: {
                '_token': '{{ csrf_token() }}',
                '_method': 'PUT',
                'status': newStatus
            },
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    loadGalleries();
                }
            },
            error: function() {
                toastr.error('An error occurred. Please try again.');
            }
        });
    });
});
</script>
@endpush