@extends('layouts.admin')    

@section('title', 'Event Registrations')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Event Registrations</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Registrations</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row">
        <div class="col-xl-3 col-md-6">
            <div class="card card-animate">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1 overflow-hidden">
                            <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Total Registrations</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-end justify-content-between mt-4">
                        <div>
                            <h4 class="fs-22 fw-semibold ff-secondary mb-4">{{ number_format($stats['total']) }}</h4>
                        </div>
                        <div class="avatar-sm flex-shrink-0">
                            <span class="avatar-title bg-success-subtle rounded fs-3">
                                <i class="bx bx-user-plus text-success"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="card card-animate">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1 overflow-hidden">
                            <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Confirmed</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-end justify-content-between mt-4">
                        <div>
                            <h4 class="fs-22 fw-semibold ff-secondary mb-4">{{ number_format($stats['confirmed']) }}</h4>
                        </div>
                        <div class="avatar-sm flex-shrink-0">
                            <span class="avatar-title bg-info-subtle rounded fs-3">
                                <i class="bx bx-check-circle text-info"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="card card-animate">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1 overflow-hidden">
                            <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Payment Completed</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-end justify-content-between mt-4">
                        <div>
                            <h4 class="fs-22 fw-semibold ff-secondary mb-4">{{ number_format($stats['payment_completed']) }}</h4>
                        </div>
                        <div class="avatar-sm flex-shrink-0">
                            <span class="avatar-title bg-warning-subtle rounded fs-3">
                                <i class="bx bx-dollar-circle text-warning"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="card card-animate">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1 overflow-hidden">
                            <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Total Revenue</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-end justify-content-between mt-4">
                        <div>
                            <h4 class="fs-22 fw-semibold ff-secondary mb-4">${{ number_format($stats['total_revenue'], 2) }}</h4>
                        </div>
                        <div class="avatar-sm flex-shrink-0">
                            <span class="avatar-title bg-primary-subtle rounded fs-3">
                                <i class="bx bx-trending-up text-primary"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters and Actions -->
    <div class="row mt-4">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <div class="row g-4 align-items-center">
                        <div class="col-sm">
                            <div>
                                <h5 class="card-title mb-0">Registration Management</h5>
                            </div>
                        </div>
                        <div class="col-sm-auto">
                            <div class="d-flex flex-wrap align-items-start gap-2">
                                <a href="{{ route('admin.registrations.export', request()->query()) }}" class="btn btn-success">
                                    <i class="ri-download-2-line align-middle me-1"></i> Export CSV
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Filters -->
                <div class="card-body border-bottom">
                    <form method="GET" action="{{ route('admin.registrations.index') }}">
                        <div class="row g-3">
                            <div class="col-xl-4 col-sm-6">
                                <div class="search-box">
                                    <input type="text" name="search" class="form-control" placeholder="Search by name, email, phone, or organization..." value="{{ request('search') }}">
                                    <i class="ri-search-line search-icon"></i>
                                </div>
                            </div>
                            <div class="col-xl-2 col-sm-6">
                                <select class="form-select" name="event_type">
                                    <option value="">All Programs</option>
                                    <option value="leadership" {{ request('event_type') == 'leadership' ? 'selected' : '' }}>Leadership Development Institute</option>
                                    <option value="relationship" {{ request('event_type') == 'relationship' ? 'selected' : '' }}>Relationship Education</option>
                                    <option value="manhood" {{ request('event_type') == 'manhood' ? 'selected' : '' }}>Manhood & Fatherhood Academy</option>
                                    <option value="values" {{ request('event_type') == 'values' ? 'selected' : '' }}>Values-Based Education</option>
                                    <option value="character" {{ request('event_type') == 'character' ? 'selected' : '' }}>Character Development</option>
                                    <option value="community" {{ request('event_type') == 'community' ? 'selected' : '' }}>Community Outreach</option>
                                </select>
                            </div>
                            <div class="col-xl-2 col-sm-6">
                                <select class="form-select" name="status">
                                    <option value="">All Status</option>
                                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                            </div>
                            <div class="col-xl-2 col-sm-6">
                                <select class="form-select" name="payment_status">
                                    <option value="">All Payment Status</option>
                                    <option value="pending" {{ request('payment_status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="completed" {{ request('payment_status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="failed" {{ request('payment_status') == 'failed' ? 'selected' : '' }}>Failed</option>
                                    <option value="refunded" {{ request('payment_status') == 'refunded' ? 'selected' : '' }}>Refunded</option>
                                </select>
                            </div>
                            <div class="col-xl-2 col-sm-6">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="ri-equalizer-fill me-1 align-bottom"></i> Filter
                                </button>
                            </div>
                        </div>
                        <div class="row g-3 mt-2">
                            <div class="col-xl-3 col-sm-6">
                                <label class="form-label">Start Date</label>
                                <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                            </div>
                            <div class="col-xl-3 col-sm-6">
                                <label class="form-label">End Date</label>
                                <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                            </div>
                            <div class="col-xl-3 col-sm-6">
                                <label class="form-label">&nbsp;</label>
                                <a href="{{ route('admin.registrations.index') }}" class="btn btn-light w-100">
                                    <i class="ri-refresh-line me-1 align-bottom"></i> Clear Filters
                                </a>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Registrations Table -->
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-nowrap table-striped-columns mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Phone</th>
                                    <th scope="col">Program</th>
                                    <th scope="col">Type</th>
                                    <th scope="col">Amount</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Payment</th>
                                    <th scope="col">Attendance</th>
                                    <th scope="col">Registered</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($registrations as $registration)
                                <tr>
                                    <td>#{{ str_pad($registration->id, 6, '0', STR_PAD_LEFT) }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-xs me-3">
                                                <span class="avatar-title rounded-circle bg-primary-subtle text-primary">
                                                    {{ strtoupper(substr($registration->first_name, 0, 1)) }}
                                                </span>
                                            </div>
                                            <div>
                                                <h6 class="mb-0">{{ $registration->full_name }}</h6>
                                                @if($registration->organization)
                                                    <small class="text-muted">{{ $registration->organization }}</small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $registration->email }}</td>
                                    <td>{{ $registration->phone ?: 'N/A' }}</td>
                                    <td>{{ $registration->event_type_label }}</td>
                                    <td>
                                        <span class="badge bg-{{ $registration->registration_type === 'free' ? 'success' : 'warning' }}-subtle text-{{ $registration->registration_type === 'free' ? 'success' : 'warning' }}">
                                            {{ ucfirst($registration->registration_type) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($registration->amount)
                                            ${{ number_format($registration->amount, 2) }}
                                        @else
                                            <span class="text-success">Free</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $registration->status === 'confirmed' ? 'success' : ($registration->status === 'cancelled' ? 'danger' : 'warning') }}-subtle text-{{ $registration->status === 'confirmed' ? 'success' : ($registration->status === 'cancelled' ? 'danger' : 'warning') }}">
                                            {{ ucfirst($registration->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $registration->payment_status === 'completed' ? 'success' : ($registration->payment_status === 'failed' ? 'danger' : 'warning') }}-subtle text-{{ $registration->payment_status === 'completed' ? 'success' : ($registration->payment_status === 'failed' ? 'danger' : 'warning') }}">
                                            {{ ucfirst($registration->payment_status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input attendance-toggle" type="checkbox" 
                                                   id="attendance_{{ $registration->id }}" 
                                                   data-registration-id="{{ $registration->id }}"
                                                   {{ $registration->attended ? 'checked' : '' }}>
                                            <label class="form-check-label" for="attendance_{{ $registration->id }}">
                                                {{ $registration->attended ? 'Present' : 'Absent' }}
                                            </label>
                                        </div>
                                    </td>
                                    <td>{{ $registration->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <div class="dropdown">
                                            <a href="#" class="btn btn-soft-secondary btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="ri-more-fill align-middle"></i>
                                            </a>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li><a class="dropdown-item" href="{{ route('admin.registrations.show', $registration) }}"><i class="ri-eye-fill align-bottom me-2 text-muted"></i> View</a></li>
                                                <li><a class="dropdown-item" href="#" onclick="editStatus({{ $registration->id }}, '{{ $registration->status }}', '{{ $registration->payment_status }}')"><i class="ri-pencil-fill align-bottom me-2 text-muted"></i> Edit Status</a></li>
                                                <li class="dropdown-divider"></li>
                                                <li><a class="dropdown-item text-danger" href="#" onclick="deleteRegistration({{ $registration->id }})"><i class="ri-delete-bin-fill align-bottom me-2 text-muted"></i> Delete</a></li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="10" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="ri-search-line fs-1 mb-3 d-block"></i>
                                            <h5>No registrations found</h5>
                                            <p>Try adjusting your search or filter criteria</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    @if($registrations->hasPages())
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <div class="text-muted">
                                Showing {{ $registrations->firstItem() }} to {{ $registrations->lastItem() }} of {{ $registrations->total() }} results
                            </div>
                            <nav aria-label="Pagination Navigation">
                                <ul class="pagination mb-0">
                                    {{-- Previous Page Link --}}
                                    @if ($registrations->onFirstPage())
                                        <li class="page-item disabled"><span class="page-link">Previous</span></li>
                                    @else
                                        <li class="page-item"><a class="page-link" href="{{ $registrations->previousPageUrl() }}" rel="prev">Previous</a></li>
                                    @endif

                                    {{-- Pagination Elements --}}
                                    @php
                                        $start = max($registrations->currentPage() - 2, 1);
                                        $end = min($start + 4, $registrations->lastPage());
                                        $start = max($end - 4, 1);
                                    @endphp

                                    @if($start > 1)
                                        <li class="page-item"><a class="page-link" href="{{ $registrations->url(1) }}">1</a></li>
                                        @if($start > 2)
                                            <li class="page-item disabled"><span class="page-link">...</span></li>
                                        @endif
                                    @endif

                                    @for ($i = $start; $i <= $end; $i++)
                                        @if ($i == $registrations->currentPage())
                                            <li class="page-item active"><span class="page-link">{{ $i }}</span></li>
                                        @else
                                            <li class="page-item"><a class="page-link" href="{{ $registrations->url($i) }}">{{ $i }}</a></li>
                                        @endif
                                    @endfor

                                    @if($end < $registrations->lastPage())
                                        @if($end < $registrations->lastPage() - 1)
                                            <li class="page-item disabled"><span class="page-link">...</span></li>
                                        @endif
                                        <li class="page-item"><a class="page-link" href="{{ $registrations->url($registrations->lastPage()) }}">{{ $registrations->lastPage() }}</a></li>
                                    @endif

                                    {{-- Next Page Link --}}
                                    @if ($registrations->hasMorePages())
                                        <li class="page-item"><a class="page-link" href="{{ $registrations->nextPageUrl() }}" rel="next">Next</a></li>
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

<!-- Edit Status Modal -->
<div class="modal fade" id="editStatusModal" tabindex="-1" aria-labelledby="editStatusModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editStatusForm" method="POST">
                @csrf
                @method('PATCH')
                <div class="modal-header">
                    <h5 class="modal-title" id="editStatusModalLabel">Edit Registration Status</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="status" class="form-label">Registration Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="pending">Pending</option>
                            <option value="confirmed">Confirmed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="payment_status" class="form-label">Payment Status</label>
                        <select class="form-select" id="payment_status" name="payment_status" required>
                            <option value="pending">Pending</option>
                            <option value="completed">Completed</option>
                            <option value="failed">Failed</option>
                            <option value="refunded">Refunded</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Status</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="deleteForm" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">Delete Registration</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete this registration? This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Toast Container -->
<div id="toast-container" style="position: fixed; top: 20px; right: 20px; z-index: 9999;"></div>

<style>
.toast {
    min-width: 300px;
    margin-bottom: 10px;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    animation: slideIn 0.3s ease-out;
}

.toast.success {
    background-color: #d4edda;
    border-left: 4px solid #28a745;
    color: #155724;
}

.toast.error {
    background-color: #f8d7da;
    border-left: 4px solid #dc3545;
    color: #721c24;
}

.toast-header {
    background-color: transparent;
    border-bottom: none;
    padding: 12px 16px 8px;
    font-weight: 600;
}

.toast-body {
    padding: 8px 16px 12px;
}

@keyframes slideIn {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}
</style>

<script>
function showToast(type, message) {
    const toastContainer = document.getElementById('toast-container');
    const toastId = 'toast-' + Date.now();
    
    const toastHtml = `
        <div id="${toastId}" class="toast ${type}" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header">
                <strong class="me-auto">${type === 'success' ? 'Success' : 'Error'}</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body">
                ${message}
            </div>
        </div>
    `;
    
    toastContainer.insertAdjacentHTML('beforeend', toastHtml);
    
    const toastElement = document.getElementById(toastId);
    const toast = new bootstrap.Toast(toastElement, {
        autohide: true,
        delay: 4000
    });
    
    toast.show();
    
    // Remove toast element after it's hidden
    toastElement.addEventListener('hidden.bs.toast', function() {
        toastElement.remove();
    });
}

function editStatus(id, currentStatus, currentPaymentStatus) {
    const form = document.getElementById('editStatusForm');
    form.action = `/admin/registrations/${id}/status`;
    
    document.getElementById('status').value = currentStatus;
    document.getElementById('payment_status').value = currentPaymentStatus;
    
    new bootstrap.Modal(document.getElementById('editStatusModal')).show();
}

function deleteRegistration(id) {
    const form = document.getElementById('deleteForm');
    form.action = `/admin/registrations/${id}`;
    
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}

// Handle attendance toggle
document.addEventListener('DOMContentLoaded', function() {
    const attendanceToggles = document.querySelectorAll('.attendance-toggle');
    
    attendanceToggles.forEach(toggle => {
        toggle.addEventListener('change', function() {
            const registrationId = this.dataset.registrationId;
            const attended = this.checked;
            const label = this.nextElementSibling;
            
            // Update label immediately for better UX
            label.textContent = attended ? 'Present' : 'Absent';
            
            // Send AJAX request
            fetch(`/admin/registrations/${registrationId}/attendance`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    attended: attended
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success toast notification
                    showToast('success', data.message || 'Attendance updated successfully');
                } else {
                    // Revert the toggle if update failed
                    this.checked = !attended;
                    label.textContent = !attended ? 'Present' : 'Absent';
                    showToast('error', 'Failed to update attendance. Please try again.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                // Revert the toggle if request failed
                this.checked = !attended;
                label.textContent = !attended ? 'Present' : 'Absent';
                showToast('error', 'An error occurred. Please try again.');
            });
        });
    });
});
</script>
@endsection