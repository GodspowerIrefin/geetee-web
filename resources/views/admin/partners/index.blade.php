@extends('layouts.admin')

@section('title', 'Partners Management')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Partners Management</h3>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.partners.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Create Partner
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
                                        <label for="search-input" class="form-label text-muted small mb-1">Search Partners</label>
                                        <input type="text" name="search" id="search-input" class="form-control" 
                                               placeholder="Search by name, organization, email..." value="{{ request('search') }}">
                                    </div>
                                    <div class="col-md-2 mb-2">
                                        <label for="status-filter" class="form-label text-muted small mb-1">Status</label>
                                        <select name="status" id="status-filter" class="form-control">
                                            <option value="">All Status</option>
                                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2 mb-2">
                                        <label for="approval-filter" class="form-label text-muted small mb-1">Approval</label>
                                        <select name="approval" id="approval-filter" class="form-control">
                                            <option value="">All Partners</option>
                                            <option value="approved" {{ request('approval') == 'approved' ? 'selected' : '' }}>Approved</option>
                                            <option value="pending" {{ request('approval') == 'pending' ? 'selected' : '' }}>Pending</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2 mb-2">
                                        <label for="featured-filter" class="form-label text-muted small mb-1">Featured</label>
                                        <select name="featured" id="featured-filter" class="form-control">
                                            <option value="">All Partners</option>
                                            <option value="1" {{ request('featured') == '1' ? 'selected' : '' }}>Featured Only</option>
                                            <option value="0" {{ request('featured') == '0' ? 'selected' : '' }}>Non-Featured</option>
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
                                                    <label for="partnership-type-filter" class="form-label text-muted small mb-1">Partnership Type</label>
                                                    <select name="partnership_type" id="partnership-type-filter" class="form-control">
                                                        <option value="">All Types</option>
                                                        <option value="sponsor" {{ request('partnership_type') == 'sponsor' ? 'selected' : '' }}>Sponsor</option>
                                                        <option value="vendor" {{ request('partnership_type') == 'vendor' ? 'selected' : '' }}>Vendor</option>
                                                        <option value="community" {{ request('partnership_type') == 'community' ? 'selected' : '' }}>Community Partner</option>
                                                        <option value="academic" {{ request('partnership_type') == 'academic' ? 'selected' : '' }}>Academic Institution</option>
                                                        <option value="government" {{ request('partnership_type') == 'government' ? 'selected' : '' }}>Government Agency</option>
                                                        <option value="other" {{ request('partnership_type') == 'other' ? 'selected' : '' }}>Other</option>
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
                                    <option value="activate">Activate</option>
                                    <option value="deactivate">Deactivate</option>
                                    <option value="approve">Approve</option>
                                    <option value="unapprove">Mark as Pending</option>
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

                    <!-- Partners Table -->
                    <div id="partners-table-container">
                        @include('admin.partners.partials.table', ['partners' => $partners])
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this partner? This action cannot be undone.</p>
                <input type="hidden" id="deletePartnerId" value="">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" id="confirmDelete" class="btn btn-danger">Delete</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    let currentPage = 1;
    let currentSort = '{{ request("sort", "created_at") }}';
    let currentDirection = '{{ request("direction", "desc") }}';
    
    // Load partners with AJAX
    function loadPartners(page = 1, resetPage = false) {
        if (resetPage) {
            page = 1;
            currentPage = 1;
        }
        
        const formData = new FormData($('#filter-form')[0]);
        formData.append('page', page);
        formData.append('sort', currentSort);
        formData.append('direction', currentDirection);
        
        $.ajax({
            url: '{{ route("admin.partners.index") }}',
            method: 'GET',
            data: Object.fromEntries(formData),
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            beforeSend: function() {
                $('#partners-table-container').html('<div class="text-center py-4"><i class="fas fa-spinner fa-spin fa-2x"></i></div>');
            },
            success: function(response) {
                $('#partners-table-container').html(response.html);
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
                $('#partners-table-container').html('<div class="alert alert-danger">Error loading partners. Please try again.</div>');
            }
        });
    }
    
    // Search with debounce
    let searchTimeout;
    $('#search-input').on('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(function() {
            loadPartners(1, true);
        }, 500);
    });
    
    // Filter changes
    $('#status-filter, #approval-filter, #featured-filter, #partnership-type-filter').on('change', function() {
        loadPartners(1, true);
    });
    
    // Apply filters button
    $('#apply-filters').on('click', function() {
        loadPartners(1, true);
    });
    
    // Clear filters
    $('#clear-filters').on('click', function() {
        $('#filter-form')[0].reset();
        loadPartners(1, true);
    });
    
    // Pagination clicks (delegated)
    $(document).on('click', '.pagination a', function(e) {
        e.preventDefault();
        const url = new URL($(this).attr('href'));
        const page = url.searchParams.get('page') || 1;
        loadPartners(page);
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
        
        loadPartners(currentPage);
    });
    
    // Status toggle (delegated)
    $(document).on('click', '.toggle-status', function(e) {
        e.preventDefault();
        const partnerId = $(this).data('id');
        const button = $(this);
        
        $.ajax({
            url: `/admin/partners/${partnerId}/toggle-status`,
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    loadPartners(currentPage);
                    toastr.success(response.message);
                }
            },
            error: function() {
                toastr.error('Error updating partner status');
            }
        });
    });
    
    // Approval toggle (delegated)
    $(document).on('click', '.toggle-approval', function(e) {
        e.preventDefault();
        const partnerId = $(this).data('id');
        
        $.ajax({
            url: `/admin/partners/${partnerId}/toggle-approval`,
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    loadPartners(currentPage);
                    toastr.success(response.message);
                }
            },
            error: function() {
                toastr.error('Error updating partner approval status');
            }
        });
    });
    
    // Featured toggle (delegated)
    $(document).on('click', '.toggle-featured', function(e) {
        e.preventDefault();
        const partnerId = $(this).data('id');
        
        $.ajax({
            url: `/admin/partners/${partnerId}/toggle-featured`,
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    loadPartners(currentPage);
                    toastr.success(response.message);
                }
            },
            error: function() {
                toastr.error('Error updating partner featured status');
            }
        });
    });
    
    // Delete partner (delegated)
    $(document).on('click', '.delete-partner', function(e) {
        e.preventDefault();
        const partnerId = $(this).data('id');
        $('#deletePartnerId').val(partnerId);
        $('#deleteModal').modal('show');
    });
    
    // Confirm delete
    $('#confirmDelete').on('click', function() {
        const partnerId = $('#deletePartnerId').val();
        
        $.ajax({
            url: `/admin/partners/${partnerId}`,
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                $('#deleteModal').modal('hide');
                loadPartners(currentPage);
                toastr.success('Partner deleted successfully');
            },
            error: function() {
                toastr.error('Error deleting partner');
            }
        });
    });
    
    // Bulk actions
    $('#apply-bulk-action').on('click', function() {
        const action = $('#bulk-action').val();
        const selectedIds = [];
        
        $('.partner-checkbox:checked').each(function() {
            selectedIds.push($(this).val());
        });
        
        if (!action) {
            toastr.warning('Please select an action');
            return;
        }
        
        if (selectedIds.length === 0) {
            toastr.warning('Please select at least one partner');
            return;
        }
        
        if (action === 'delete' && !confirm('Are you sure you want to delete the selected partners?')) {
            return;
        }
        
        $.ajax({
            url: '{{ route("admin.partners.bulk-action") }}',
            method: 'POST',
            data: {
                action: action,
                partner_ids: selectedIds
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                loadPartners(currentPage);
                toastr.success('Bulk action completed successfully');
                $('#bulk-action').val('');
            },
            error: function() {
                toastr.error('Error performing bulk action');
            }
        });
    });
    
    // Select all checkbox
    $(document).on('change', '#select-all', function() {
        $('.partner-checkbox').prop('checked', $(this).is(':checked'));
    });
});
</script>
@endpush