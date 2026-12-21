@extends('layouts.admin')

@section('title', 'Events Management - CKLS Admin')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3">Events Management</h1>
            <a href="{{ route('admin.events.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add New Event
            </a>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form id="filterForm" class="row g-3">
                    <div class="col-md-3">
                        <input type="text" class="form-control" id="search" name="search" placeholder="Search events..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <select class="form-control" id="status" name="status">
                            <option value="">All Status</option>
                            <option value="upcoming" {{ request('status') == 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                            <option value="ongoing" {{ request('status') == 'ongoing' ? 'selected' : '' }}>Ongoing</option>
                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select class="form-control" id="is_active" name="is_active">
                            <option value="">All Events</option>
                            <option value="1" {{ request('is_active') == '1' ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ request('is_active') == '0' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="date" class="form-control" id="date_from" name="date_from" value="{{ request('date_from') }}" placeholder="From Date">
                    </div>
                    <div class="col-md-2">
                        <input type="date" class="form-control" id="date_to" name="date_to" value="{{ request('date_to') }}" placeholder="To Date">
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-secondary" id="clearFilters">Clear</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-white">All Events</h6>
                <div class="bulk-actions" style="display: none;">
                    <select id="bulkAction" class="form-control form-control-sm d-inline-block" style="width: auto;">
                        <option value="">Bulk Actions</option>
                        <option value="activate">Activate</option>
                        <option value="deactivate">Deactivate</option>
                        <option value="upcoming">Mark as Upcoming</option>
                        <option value="ongoing">Mark as Ongoing</option>
                        <option value="completed">Mark as Completed</option>
                        <option value="cancelled">Mark as Cancelled</option>
                        <option value="delete">Delete</option>
                    </select>
                    <button type="button" class="btn btn-sm btn-primary ml-2" id="applyBulkAction">Apply</button>
                </div>
            </div>
            <div class="card-body">
                <div id="eventsTableContainer">
                    @include('admin.events.partials.table')
                </div>
            </div>
        </div>
    </div>
</div>


@endsection

@section('scripts')
<script>
$(document).ready(function() {
    let searchTimeout;
    
    // Load events with AJAX
    function loadEvents(url = '{{ route("admin.events.index") }}') {
        const formData = $('#filterForm').serialize();
        const currentSort = $('.sortable.active').data('sort');
        const currentOrder = $('.sortable.active').hasClass('desc') ? 'desc' : 'asc';
        
        let params = formData;
        if (currentSort) {
            params += `&sort=${currentSort}&order=${currentOrder}`;
        }
        
        $.ajax({
            url: url,
            data: params,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            success: function(response) {
                if (response.success) {
                    $('#eventsTableContainer').html(response.html);
                    updateBulkActionsVisibility();
                    updateUrl(params);
                }
            },
            error: function() {
                toastr.error('Failed to load events');
            }
        });
    }
    
    // Search with debounce
    $('#search').on('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(function() {
            loadEvents();
        }, 500);
    });
    
    // Filter changes
    $('#status, #is_active, #date_from, #date_to').on('change', function() {
        loadEvents();
    });
    
    // Clear filters
    $('#clearFilters').on('click', function() {
        $('#filterForm')[0].reset();
        loadEvents();
    });
    
    // Sorting
    $(document).on('click', '.sortable', function(e) {
        e.preventDefault();
        
        const sort = $(this).data('sort');
        const isActive = $(this).hasClass('active');
        const isDesc = $(this).hasClass('desc');
        
        // Reset all sortable links
        $('.sortable').removeClass('active asc desc').find('i').removeClass('fa-sort-up fa-sort-down').addClass('fa-sort');
        
        // Set current sort
        $(this).addClass('active');
        if (isActive && !isDesc) {
            $(this).addClass('desc').find('i').removeClass('fa-sort fa-sort-up').addClass('fa-sort-down');
        } else {
            $(this).addClass('asc').find('i').removeClass('fa-sort fa-sort-down').addClass('fa-sort-up');
        }
        
        loadEvents();
    });
    
    // Select all checkbox
    $(document).on('change', '#selectAll', function() {
        $('.event-checkbox').prop('checked', this.checked);
        updateBulkActionsVisibility();
    });
    
    // Individual checkboxes
    $(document).on('change', '.event-checkbox', function() {
        const totalCheckboxes = $('.event-checkbox').length;
        const checkedCheckboxes = $('.event-checkbox:checked').length;
        
        $('#selectAll').prop('checked', totalCheckboxes === checkedCheckboxes);
        updateBulkActionsVisibility();
    });
    
    // Update bulk actions visibility
    function updateBulkActionsVisibility() {
        const checkedCount = $('.event-checkbox:checked').length;
        if (checkedCount > 0) {
            $('.bulk-actions').show();
        } else {
            $('.bulk-actions').hide();
        }
    }
    
    // Apply bulk action
    $('#applyBulkAction').on('click', function() {
        const action = $('#bulkAction').val();
        const selectedIds = $('.event-checkbox:checked').map(function() {
            return $(this).val();
        }).get();
        
        if (!action) {
            toastr.warning('Please select an action');
            return;
        }
        
        if (selectedIds.length === 0) {
            toastr.warning('Please select at least one event');
            return;
        }
        
        if (action === 'delete' && !confirm('Are you sure you want to delete the selected events?')) {
            return;
        }
        
        $.ajax({
            url: '{{ route("admin.events.bulk-action") }}',
            method: 'POST',
            data: {
                action: action,
                ids: selectedIds,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    loadEvents();
                    $('#bulkAction').val('');
                }
            },
            error: function(xhr) {
                toastr.error(xhr.responseJSON?.message || 'An error occurred');
            }
        });
    });
    
    // Toggle status
    $(document).on('click', '.toggle-status', function() {
        const $btn = $(this);
        const eventId = $btn.data('id');
        const currentStatus = $btn.data('status');
        
        $.ajax({
            url: `{{ route('admin.events.index') }}/${eventId}/toggle-status`,
            method: 'PATCH',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    
                    // Update button appearance
                    if (response.is_active) {
                        $btn.removeClass('btn-secondary').addClass('btn-success')
                            .find('i').removeClass('fa-times').addClass('fa-check');
                        $btn.data('status', 1);
                    } else {
                        $btn.removeClass('btn-success').addClass('btn-secondary')
                            .find('i').removeClass('fa-check').addClass('fa-times');
                        $btn.data('status', 0);
                    }
                }
            },
            error: function() {
                toastr.error('Failed to update event status');
            }
        });
    });
    
    // Delete event
    $(document).on('click', '.delete-event', function() {
        const eventId = $(this).data('id');
        $('#deleteEventId').val(eventId);
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        deleteModal.show();
    });
    
    // Confirm delete
    $('#confirmDelete').on('click', function() {
        const eventId = $('#deleteEventId').val();
        const deleteModal = bootstrap.Modal.getInstance(document.getElementById('deleteModal'));
        
        $.ajax({
            url: `{{ url('admin/events') }}/${eventId}`,
            method: 'DELETE',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    deleteModal.hide();
                    loadEvents();
                }
            },
            error: function() {
                toastr.error('Failed to delete event');
            }
        });
    });
    
    // Update URL without page reload
    function updateUrl(params) {
        const url = new URL(window.location);
        const searchParams = new URLSearchParams(params);
        
        // Clear existing params
        url.search = '';
        
        // Add new params
        for (const [key, value] of searchParams) {
            if (value) {
                url.searchParams.set(key, value);
            }
        }
        
        window.history.replaceState({}, '', url);
    }
    
    // Handle pagination clicks
    $(document).on('click', '.pagination a', function(e) {
        e.preventDefault();
        const url = $(this).attr('href');
        if (url) {
            loadEvents(url);
        }
    });
    
    // Initialize
    updateBulkActionsVisibility();
});
</script>
@endsection