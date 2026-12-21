@extends('layouts.admin')

@section('title', 'Newsletter Management')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Newsletter Management</h3>
                    <div>
                        <a href="{{ route('admin.newsletters.create') }}" class="btn btn-primary mr-2">
                            <i class="fas fa-plus"></i> Add Subscriber
                        </a>
                        <a href="{{ route('admin.newsletters.export') }}" class="btn btn-success">
                            <i class="fas fa-download"></i> Export
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Filters -->
                    <form method="GET" action="{{ route('admin.newsletters.index') }}" class="mb-4">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="search">Search</label>
                                    <input type="text" class="form-control" id="search" name="search"
                                           value="{{ request('search') }}" placeholder="Search by email or name...">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select class="form-control" id="status" name="status">
                                        <option value="">All Status</option>
                                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                        <option value="unsubscribed" {{ request('status') === 'unsubscribed' ? 'selected' : '' }}>Unsubscribed</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="verified">Verification</label>
                                    <select class="form-control" id="verified" name="verified">
                                        <option value="">All</option>
                                        <option value="1" {{ request('verified') === '1' ? 'selected' : '' }}>Verified</option>
                                        <option value="0" {{ request('verified') === '0' ? 'selected' : '' }}>Unverified</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="date_range">Date Range</label>
                                    <select class="form-control" id="date_range" name="date_range">
                                        <option value="">All Time</option>
                                        <option value="today" {{ request('date_range') === 'today' ? 'selected' : '' }}>Today</option>
                                        <option value="week" {{ request('date_range') === 'week' ? 'selected' : '' }}>This Week</option>
                                        <option value="month" {{ request('date_range') === 'month' ? 'selected' : '' }}>This Month</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="sort">Sort By</label>
                                    <select class="form-control" id="sort" name="sort">
                                        <option value="created_at" {{ request('sort') === 'created_at' ? 'selected' : '' }}>Date Subscribed</option>
                                        <option value="email" {{ request('sort') === 'email' ? 'selected' : '' }}>Email</option>
                                        <option value="name" {{ request('sort') === 'name' ? 'selected' : '' }}>Name</option>
                                        <option value="status" {{ request('sort') === 'status' ? 'selected' : '' }}>Status</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-1">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <div>
                                        <button type="submit" class="btn btn-info btn-block">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>

                    <!-- Quick Stats -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-info"><i class="fas fa-users"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Total Subscribers</span>
                                    <span class="info-box-number">{{ $stats['total'] ?? 0 }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-success"><i class="fas fa-check-circle"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Active</span>
                                    <span class="info-box-number">{{ $stats['active'] ?? 0 }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-warning"><i class="fas fa-envelope"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Unverified</span>
                                    <span class="info-box-number">{{ $stats['unverified'] ?? 0 }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-danger"><i class="fas fa-user-times"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Unsubscribed</span>
                                    <span class="info-box-number">{{ $stats['unsubscribed'] ?? 0 }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bulk Actions -->
                    <form id="bulkForm" method="POST" action="{{ route('admin.newsletters.bulk-action') }}">
                        @csrf
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="input-group">
                                    <select name="action" class="form-control" required>
                                        <option value="">Select Bulk Action</option>
                                        <option value="activate">Activate</option>
                                        <option value="deactivate">Deactivate</option>
                                        <option value="verify">Mark as Verified</option>
                                        <option value="unverify">Mark as Unverified</option>
                                        <option value="unsubscribe">Unsubscribe</option>
                                        <option value="delete">Delete</option>
                                    </select>
                                    <div class="input-group-append">
                                        <button type="submit" class="btn btn-warning" onclick="return confirmBulkAction()">
                                            Apply
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 text-right">
                                <span class="text-muted">{{ $newsletters->total() }} total subscribers</span>
                            </div>
                        </div>

                        <!-- Newsletters Table -->
                        <div id="table-container">
                            @include('admin.newsletters.partials.table')
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this newsletter subscription?</p>
                <div class="alert alert-warning">
                    <strong>Warning:</strong> This action cannot be undone.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.info-box {
    display: flex;
    align-items: center;
    padding: 1rem;
    background: #fff;
    border-radius: 0.25rem;
    box-shadow: 0 0 1px rgba(0,0,0,.125), 0 1px 3px rgba(0,0,0,.2);
    margin-bottom: 1rem;
}

.info-box-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 60px;
    height: 60px;
    border-radius: 0.25rem;
    color: #fff;
    font-size: 1.5rem;
    margin-right: 1rem;
}

.info-box-content {
    flex: 1;
}

.info-box-text {
    display: block;
    font-size: 0.875rem;
    color: #6c757d;
    margin-bottom: 0.25rem;
}

.info-box-number {
    display: block;
    font-size: 1.5rem;
    font-weight: 600;
    color: #495057;
}

.avatar-circle {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background-color: #02134F;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 1.1rem;
}

.table-warning {
    background-color: rgba(255, 193, 7, 0.1);
}
</style>
@endpush

@push('scripts')
<script>
// Select All functionality
$('#selectAll').change(function() {
    $('.newsletter-checkbox').prop('checked', this.checked);
});

$('.newsletter-checkbox').change(function() {
    if (!this.checked) {
        $('#selectAll').prop('checked', false);
    } else if ($('.newsletter-checkbox:checked').length === $('.newsletter-checkbox').length) {
        $('#selectAll').prop('checked', true);
    }
});

// Bulk action confirmation
function confirmBulkAction() {
    const selectedNewsletters = $('.newsletter-checkbox:checked').length;
    const action = $('select[name="action"]').val();

    if (selectedNewsletters === 0) {
        alert('Please select at least one subscriber.');
        return false;
    }

    if (action === '') {
        alert('Please select an action.');
        return false;
    }

    const actionText = action.replace('_', ' ');
    return confirm(`Are you sure you want to ${actionText} ${selectedNewsletters} selected subscriber(s)?`);
}

// Toggle newsletter status
function toggleStatus(newsletterId) {
    $.ajax({
        url: `/admin/newsletters/${newsletterId}/toggle-status`,
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            if (response.success) {
                location.reload();
            } else {
                alert('Error updating newsletter status');
            }
        },
        error: function() {
            alert('Error updating newsletter status');
        }
    });
}

// Verify subscriber
function verifySubscriber(newsletterId) {
    $.ajax({
        url: `/admin/newsletters/${newsletterId}/verify`,
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            if (response.success) {
                location.reload();
            } else {
                alert('Error verifying subscriber');
            }
        },
        error: function() {
            alert('Error verifying subscriber');
        }
    });
}

// Delete newsletter
function deleteNewsletter(newsletterId) {
    $('#deleteForm').attr('action', `/admin/newsletters/${newsletterId}`);
    $('#deleteModal').modal('show');
}

// Auto-submit form on filter change with AJAX
$('#status, #verified, #date_range, #sort').change(function() {
    loadNewsletters();
});

// Clear search on escape
$('#search').keyup(function(e) {
    if (e.keyCode === 27) { // Escape key
        $(this).val('');
        loadNewsletters();
    }
});

// Filter form submission with AJAX
$('form[method="GET"]').on('submit', function(e) {
    e.preventDefault();
    loadNewsletters();
});

// Load newsletters with AJAX
function loadNewsletters(page = 1) {
    const formData = new FormData($('form[method="GET"]')[0]);
    formData.append('page', page);
    
    $.ajax({
        url: '{{ route("admin.newsletters.index") }}',
        method: 'GET',
        data: Object.fromEntries(formData),
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        beforeSend: function() {
            $('.table-responsive').addClass('opacity-50');
        },
        success: function(response) {
            if (response.table) {
                $('.table-responsive').html(response.table);
            }
            if (response.pagination) {
                $('.d-flex.justify-content-between.align-items-center.mt-4').html(response.pagination);
            }
            if (response.stats) {
                updateStats(response.stats);
            }
            
            // Re-bind events for new content
            bindTableEvents();
        },
        error: function(xhr) {
            console.error('Error loading newsletters:', xhr);
            alert('Error loading newsletters');
        },
        complete: function() {
            $('.table-responsive').removeClass('opacity-50');
        }
    });
}

// Update stats
function updateStats(stats) {
    $('.info-box-number').eq(0).text(stats.total || 0);
    $('.info-box-number').eq(1).text(stats.active || 0);
    $('.info-box-number').eq(2).text(stats.unverified || 0);
    $('.info-box-number').eq(3).text(stats.unsubscribed || 0);
}

// Bind table events
function bindTableEvents() {
    // Select all functionality
    $('#selectAll').off('change').on('change', function() {
        $('.newsletter-checkbox').prop('checked', this.checked);
        updateBulkActionButton();
    });

    // Individual checkbox change
    $('.newsletter-checkbox').off('change').on('change', function() {
        updateBulkActionButton();
        
        // Update select all checkbox
        const totalCheckboxes = $('.newsletter-checkbox').length;
        const checkedCheckboxes = $('.newsletter-checkbox:checked').length;
        $('#selectAll').prop('indeterminate', checkedCheckboxes > 0 && checkedCheckboxes < totalCheckboxes);
        $('#selectAll').prop('checked', checkedCheckboxes === totalCheckboxes);
    });

    // Status toggle buttons
    $('.btn-warning, .btn-success').off('click').on('click', function(e) {
        if ($(this).text().trim() === 'Deactivate' || $(this).text().trim() === 'Activate') {
            e.preventDefault();
            const newsletterId = $(this).closest('tr').find('.newsletter-checkbox').val();
            toggleStatus(newsletterId);
        }
    });

    // Verification buttons
    $('.btn-success').off('click').on('click', function(e) {
        if ($(this).text().trim() === 'Verify') {
            e.preventDefault();
            const newsletterId = $(this).closest('tr').find('.newsletter-checkbox').val();
            verifySubscriber(newsletterId);
        }
    });

    // Pagination links
    $(document).off('click', '.pagination a').on('click', '.pagination a', function(e) {
        e.preventDefault();
        const url = $(this).attr('href');
        const page = new URL(url).searchParams.get('page');
        if (page) {
            loadNewsletters(page);
        }
    });
}

// Update bulk action button state
function updateBulkActionButton() {
    const checkedCount = $('.newsletter-checkbox:checked').length;
    const bulkButton = $('button[type="submit"]').filter(function() {
        return $(this).text().trim() === 'Apply';
    });
    
    if (checkedCount > 0) {
        bulkButton.prop('disabled', false).removeClass('btn-secondary').addClass('btn-warning');
    } else {
        bulkButton.prop('disabled', true).removeClass('btn-warning').addClass('btn-secondary');
    }
}

// Enhanced bulk action with AJAX
$('#bulkForm').off('submit').on('submit', function(e) {
    e.preventDefault();
    
    if (!confirmBulkAction()) {
        return false;
    }
    
    const formData = new FormData(this);
    
    $.ajax({
        url: $(this).attr('action'),
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        beforeSend: function() {
            $('.table-responsive').addClass('opacity-50');
        },
        success: function(response) {
            if (response.success) {
                loadNewsletters();
                $('#selectAll').prop('checked', false);
                alert(response.message || 'Bulk action completed successfully');
            } else {
                alert(response.message || 'Error performing bulk action');
            }
        },
        error: function(xhr) {
            console.error('Error performing bulk action:', xhr);
            alert('Error performing bulk action');
        },
        complete: function() {
            $('.table-responsive').removeClass('opacity-50');
        }
    });
});

// Toggle status function
function toggleStatus(newsletterId) {
    $.ajax({
        url: `/admin/newsletters/${newsletterId}/toggle-status`,
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            if (response.success) {
                loadNewsletters();
                alert(response.message || 'Status updated successfully');
            } else {
                alert(response.message || 'Error updating status');
            }
        },
        error: function(xhr) {
            console.error('Error toggling status:', xhr);
            alert('Error updating status');
        }
    });
}

// Verify subscriber function
function verifySubscriber(newsletterId) {
    $.ajax({
        url: `/admin/newsletters/${newsletterId}/verify`,
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            if (response.success) {
                loadNewsletters();
                alert(response.message || 'Subscriber verified successfully');
            } else {
                alert(response.message || 'Error verifying subscriber');
            }
        },
        error: function(xhr) {
            console.error('Error verifying subscriber:', xhr);
            alert('Error verifying subscriber');
        }
    });
}

// Delete newsletter function
function deleteNewsletter(newsletterId) {
    $.ajax({
        url: `/admin/newsletters/${newsletterId}`,
        method: 'DELETE',
        data: {
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            if (response.success) {
                $('#deleteModal').modal('hide');
                loadNewsletters();
                alert(response.message || 'Newsletter subscription deleted successfully');
            } else {
                alert(response.message || 'Error deleting subscription');
            }
        },
        error: function(xhr) {
            console.error('Error deleting newsletter:', xhr);
            alert('Error deleting subscription');
        }
    });
}

// Confirm bulk action
function confirmBulkAction() {
    const action = $('#bulk_action').val();
    const checkedCount = $('.newsletter-checkbox:checked').length;
    
    if (!action) {
        alert('Please select an action');
        return false;
    }
    
    if (checkedCount === 0) {
        alert('Please select at least one newsletter subscription');
        return false;
    }
    
    const actionText = $('#bulk_action option:selected').text();
    return confirm(`Are you sure you want to ${actionText.toLowerCase()} ${checkedCount} newsletter subscription(s)?`);
}

// Initial binding
bindTableEvents();
updateBulkActionButton();
</script>
@endpush
