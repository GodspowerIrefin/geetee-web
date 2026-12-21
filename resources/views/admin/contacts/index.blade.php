@extends('layouts.admin')

@section('title', 'Contact Management')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Contact Management</h3>
                    <div>
                        <a href="{{ route('admin.contacts.export', request()->query()) }}" class="btn btn-success mr-2">
                            <i class="fas fa-download"></i> Export CSV
                        </a>
                        <a href="{{ route('admin.contacts.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add New Contact
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Filters -->
                    <form method="GET" action="{{ route('admin.contacts.index') }}" class="mb-4">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="search">Search</label>
                                    <input type="text" class="form-control" id="search" name="search"
                                           value="{{ request('search') }}" placeholder="Search by name, email, or subject...">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select class="form-control" id="status" name="status">
                                        <option value="">All Status</option>
                                        <option value="new" {{ request('status') === 'new' ? 'selected' : '' }}>New</option>
                                        <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                        <option value="resolved" {{ request('status') === 'resolved' ? 'selected' : '' }}>Resolved</option>
                                        <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Closed</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="read_status">Read Status</label>
                                    <select class="form-control" id="read_status" name="read_status">
                                        <option value="">All</option>
                                        <option value="read" {{ request('read_status') === 'read' ? 'selected' : '' }}>Read</option>
                                        <option value="unread" {{ request('read_status') === 'unread' ? 'selected' : '' }}>Unread</option>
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
                                        <option value="created_at" {{ request('sort') === 'created_at' ? 'selected' : '' }}>Date</option>
                                        <option value="name" {{ request('sort') === 'name' ? 'selected' : '' }}>Name</option>
                                        <option value="status" {{ request('sort') === 'status' ? 'selected' : '' }}>Status</option>
                                        <option value="subject" {{ request('sort') === 'subject' ? 'selected' : '' }}>Subject</option>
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
                                <span class="info-box-icon bg-info"><i class="fas fa-envelope"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Total Contacts</span>
                                    <span class="info-box-number">{{ $stats['total'] ?? 0 }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-warning"><i class="fas fa-envelope-open"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Unread</span>
                                    <span class="info-box-number">{{ $stats['unread'] ?? 0 }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-primary"><i class="fas fa-clock"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">In Progress</span>
                                    <span class="info-box-number">{{ $stats['in_progress'] ?? 0 }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-box">
                                <span class="info-box-icon bg-success"><i class="fas fa-check"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Resolved</span>
                                    <span class="info-box-number">{{ $stats['resolved'] ?? 0 }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bulk Actions -->
                    <form id="bulkForm" method="POST" action="{{ route('admin.contacts.bulk-action') }}">
                        @csrf
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="input-group">
                                    <select name="action" class="form-control" required>
                                        <option value="">Select Bulk Action</option>
                                        <option value="mark_read">Mark as Read</option>
                                        <option value="mark_unread">Mark as Unread</option>
                                        <option value="status_new">Set Status: New</option>
                                        <option value="status_in_progress">Set Status: In Progress</option>
                                        <option value="status_resolved">Set Status: Resolved</option>
                                        <option value="status_closed">Set Status: Closed</option>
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
                                <span class="text-muted">{{ $contacts->total() }} total contacts</span>
                            </div>
                        </div>

                        <!-- Contacts Table -->
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th width="50">
                                            <input type="checkbox" id="selectAll">
                                        </th>
                                        <th>Contact Info</th>
                                        <th>Subject</th>
                                        <th>Message</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th width="150">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($contacts as $contact)
                                    <tr class="{{ !$contact->is_read ? 'table-warning' : '' }} {{ $contact->status === 'new' ? 'border-left-primary' : '' }}">
                                        <td>
                                            <input type="checkbox" name="selected_ids[]" value="{{ $contact->id }}" class="contact-checkbox">
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if(!$contact->is_read)
                                                    <span class="badge bg-warning bgsm mr-2">NEW</span>
                                                @endif
                                                <div>
                                                    <strong>{{ $contact->name }}</strong>
                                                    <br><small class="text-muted">{{ $contact->email }}</small>
                                                    @if($contact->phone)
                                                        <br><small class="text-info">{{ $contact->phone }}</small>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="subject-preview">
                                                {{ Str::limit($contact->subject, 40) }}
                                            </div>
                                        </td>
                                        <td>
                                            <div class="message-preview">
                                                {{ Str::limit($contact->message, 60) }}
                                            </div>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <span class="badge bg-{{ $contact->status === 'new' ? 'primary' : ($contact->status === 'in_progress' ? 'warning' : ($contact->status === 'resolved' ? 'success' : 'secondary')) }}">
                                                    {{ ucfirst(str_replace('_', ' ', $contact->status)) }}
                                                </span>
                                            </div>
                                            <div class="mt-1">
                                                <select class="form-control form-control-sm" onchange="changeStatus({{ $contact->id }}, this.value)">
                                                    <option value="new" {{ $contact->status === 'new' ? 'selected' : '' }}>New</option>
                                                    <option value="in_progress" {{ $contact->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                                    <option value="resolved" {{ $contact->status === 'resolved' ? 'selected' : '' }}>Resolved</option>
                                                    <option value="closed" {{ $contact->status === 'closed' ? 'selected' : '' }}>Closed</option>
                                                </select>
                                            </div>
                                        </td>
                                        <td>
                                            <small>{{ $contact->created_at->format('M d, Y') }}</small>
                                            <br><small class="text-muted">{{ $contact->created_at->format('H:i') }}</small>
                                            @if($contact->ip_address)
                                                <br><small class="text-muted">{{ $contact->ip_address }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('admin.contacts.show', $contact) }}" class="btn btn-sm btn-info" title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.contacts.edit', $contact) }}" class="btn btn-sm btn-warning" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                @if(!$contact->is_read)
                                                    <button type="button" class="btn btn-sm btn-success" onclick="markAsRead({{ $contact->id }})" title="Mark as Read">
                                                        <i class="fas fa-envelope-open"></i>
                                                    </button>
                                                @else
                                                    <button type="button" class="btn btn-sm btn-secondary" onclick="markAsUnread({{ $contact->id }})" title="Mark as Unread">
                                                        <i class="fas fa-envelope"></i>
                                                    </button>
                                                @endif
                                                <button type="button" class="btn btn-sm btn-danger" onclick="deleteContact({{ $contact->id }})" title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="fas fa-envelope fa-3x mb-3"></i>
                                                <h5>No contacts found</h5>
                                                <p>No contacts match your current filters.</p>
                                                @if(request()->hasAny(['search', 'status', 'read_status', 'date_range']))
                                                    <a href="{{ route('admin.contacts.index') }}" class="btn btn-primary">
                                                        <i class="fas fa-refresh"></i> Clear Filters
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </form>

                    <!-- Pagination -->
                    @if($contacts->hasPages())
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <div class="text-muted">
                            Showing {{ $contacts->firstItem() }} to {{ $contacts->lastItem() }} of {{ $contacts->total() }} results
                        </div>
                        <nav aria-label="Pagination Navigation">
                            <ul class="pagination mb-0">
                                {{-- Previous Page Link --}}
                                @if ($contacts->onFirstPage())
                                    <li class="page-item disabled"><span class="page-link">Previous</span></li>
                                @else
                                    <li class="page-item"><a class="page-link" href="{{ $contacts->previousPageUrl() }}" rel="prev">Previous</a></li>
                                @endif

                                {{-- Pagination Elements --}}
                                @php
                                    $start = max($contacts->currentPage() - 2, 1);
                                    $end = min($start + 4, $contacts->lastPage());
                                    $start = max($end - 4, 1);
                                @endphp

                                @if($start > 1)
                                    <li class="page-item"><a class="page-link" href="{{ $contacts->url(1) }}">1</a></li>
                                    @if($start > 2)
                                        <li class="page-item disabled"><span class="page-link">...</span></li>
                                    @endif
                                @endif

                                @for ($i = $start; $i <= $end; $i++)
                                    @if ($i == $contacts->currentPage())
                                        <li class="page-item active"><span class="page-link">{{ $i }}</span></li>
                                    @else
                                        <li class="page-item"><a class="page-link" href="{{ $contacts->url($i) }}">{{ $i }}</a></li>
                                    @endif
                                @endfor

                                @if($end < $contacts->lastPage())
                                    @if($end < $contacts->lastPage() - 1)
                                        <li class="page-item disabled"><span class="page-link">...</span></li>
                                    @endif
                                    <li class="page-item"><a class="page-link" href="{{ $contacts->url($contacts->lastPage()) }}">{{ $contacts->lastPage() }}</a></li>
                                @endif

                                {{-- Next Page Link --}}
                                @if ($contacts->hasMorePages())
                                    <li class="page-item"><a class="page-link" href="{{ $contacts->nextPageUrl() }}" rel="next">Next</a></li>
                                @else
                                    <li class="page-item disabled"><span class="page-link">Next</span></li>
                                @endif
                            </ul>
                        </nav>
                    </div>
                    @endif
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
                <p>Are you sure you want to delete this contact?</p>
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

.subject-preview, .message-preview {
    max-width: 200px;
    word-wrap: break-word;
}

.table-warning {
    background-color: rgba(255, 193, 7, 0.1);
}

.border-left-primary {
    border-left: 3px solid #02134F;
}

.bgsm {
    font-size: 0.7rem;
}
</style>
@endpush

@push('scripts')
<script>
// Select All functionality
$('#selectAll').change(function() {
    $('.contact-checkbox').prop('checked', this.checked);
});

$('.contact-checkbox').change(function() {
    if (!this.checked) {
        $('#selectAll').prop('checked', false);
    } else if ($('.contact-checkbox:checked').length === $('.contact-checkbox').length) {
        $('#selectAll').prop('checked', true);
    }
});

// Bulk action confirmation
function confirmBulkAction() {
    const selectedContacts = $('.contact-checkbox:checked').length;
    const action = $('select[name="action"]').val();

    if (selectedContacts === 0) {
        alert('Please select at least one contact.');
        return false;
    }

    if (action === '') {
        alert('Please select an action.');
        return false;
    }

    const actionText = action.replace('_', ' ');
    return confirm(`Are you sure you want to ${actionText} ${selectedContacts} selected contact(s)?`);
}

// Change contact status
function changeStatus(contactId, status) {
    $.ajax({
        url: `/admin/contacts/${contactId}/status`,
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            _method: 'POST',
            status: status
        },
        success: function(response) {
            if (response.success) {
                // Update the badge
                const badge = $(`.contact-checkbox[value="${contactId}"]`).closest('tr').find('.badge');
                badge.removeClass('bg-primary bg-warning bg-success bg-secondary');

                if (status === 'new') badge.addClass('bg-primary');
                else if (status === 'in_progress') badge.addClass('bg-warning');
                else if (status === 'resolved') badge.addClass('bg-success');
                else badge.addClass('bg-secondary');

                badge.text(status.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase()));
                
                // Show success message
                toastr.success('Contact status updated successfully');
            } else {
                alert('Error updating contact status: ' + (response.message || 'Unknown error'));
            }
        },
        error: function(xhr, status, error) {
            console.error('AJAX Error:', xhr.responseText);
            alert('Error updating contact status: ' + (xhr.responseJSON?.message || error));
        }
    });
}

// Mark as read
function markAsRead(contactId) {
    $.ajax({
        url: `/admin/contacts/${contactId}/mark-read`,
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            if (response.success) {
                location.reload();
            } else {
                alert('Error marking contact as read');
            }
        },
        error: function() {
            alert('Error marking contact as read');
        }
    });
}

// Mark as unread
function markAsUnread(contactId) {
    $.ajax({
        url: `/admin/contacts/${contactId}/mark-unread`,
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            if (response.success) {
                location.reload();
            } else {
                alert('Error marking contact as unread');
            }
        },
        error: function() {
            alert('Error marking contact as unread');
        }
    });
}

// Delete contact
function deleteContact(contactId) {
    $('#deleteForm').attr('action', `/admin/contacts/${contactId}`);
    $('#deleteModal').modal('show');
}

// Auto-submit form on filter change
$('#status, #read_status, #date_range, #sort').change(function() {
    $(this).closest('form').submit();
});

// Clear search on escape
$('#search').keyup(function(e) {
    if (e.keyCode === 27) { // Escape key
        $(this).val('');
    }
});
</script>
@endpush
