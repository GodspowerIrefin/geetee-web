@extends('admin.layouts.app')

@section('title', 'Registration Details')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Registration Details</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.registrations.index') }}">Registrations</a></li>
                        <li class="breadcrumb-item active">Details</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Registration Information -->
            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <h5 class="card-title mb-0">Registration Information</h5>
                        </div>
                        <div class="flex-shrink-0">
                            <a href="{{ route('admin.registrations.index') }}" class="btn btn-secondary btn-sm">
                                <i class="ri-arrow-left-line align-middle me-1"></i> Back to List
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Registration ID:</label>
                                <p class="text-muted mb-0">#{{ str_pad($registration->id, 6, '0', STR_PAD_LEFT) }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Registration Date:</label>
                                <p class="text-muted mb-0">{{ $registration->created_at->format('F d, Y \\a\\t g:i A') }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">First Name:</label>
                                <p class="text-muted mb-0">{{ $registration->first_name }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Last Name:</label>
                                <p class="text-muted mb-0">{{ $registration->last_name }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Email Address:</label>
                                <p class="text-muted mb-0">
                                    <a href="mailto:{{ $registration->email }}" class="text-decoration-none">
                                        {{ $registration->email }}
                                    </a>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Phone Number:</label>
                                <p class="text-muted mb-0">
                                    @if($registration->phone)
                                        <a href="tel:{{ $registration->phone }}" class="text-decoration-none">
                                            {{ $registration->phone }}
                                        </a>
                                    @else
                                        <span class="text-muted">Not provided</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Organization/Company:</label>
                        <p class="text-muted mb-0">{{ $registration->organization ?: 'Not provided' }}</p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Program:</label>
                        <p class="text-muted mb-0">
                            <span class="badge bg-primary-subtle text-primary fs-6">
                                {{ $registration->event_type_label }}
                            </span>
                        </p>
                    </div>
                    
                    @if($registration->special_requirements)
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Special Requirements:</label>
                        <div class="bg-light p-3 rounded">
                            <p class="text-muted mb-0">{{ $registration->special_requirements }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <!-- Status Card -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Status & Payment</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Registration Status:</label>
                        <p class="mb-0">
                            <span class="badge bg-{{ $registration->status === 'confirmed' ? 'success' : ($registration->status === 'cancelled' ? 'danger' : 'warning') }}-subtle text-{{ $registration->status === 'confirmed' ? 'success' : ($registration->status === 'cancelled' ? 'danger' : 'warning') }} fs-6">
                                {{ ucfirst($registration->status) }}
                            </span>
                        </p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Registration Type:</label>
                        <p class="mb-0">
                            <span class="badge bg-{{ $registration->registration_type === 'free' ? 'success' : 'warning' }}-subtle text-{{ $registration->registration_type === 'free' ? 'success' : 'warning' }} fs-6">
                                {{ ucfirst($registration->registration_type) }}
                            </span>
                        </p>
                    </div>
                    
                    @if($registration->registration_type === 'paid')
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Payment Method:</label>
                        <p class="text-muted mb-0">
                            @if($registration->payment_method === 'card')
                                <i class="ri-bank-card-line me-1"></i> Credit/Debit Card
                            @elseif($registration->payment_method === 'bank_transfer')
                                <i class="ri-bank-line me-1"></i> Bank Transfer
                            @else
                                Not specified
                            @endif
                        </p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Payment Status:</label>
                        <p class="mb-0">
                            <span class="badge bg-{{ $registration->payment_status === 'completed' ? 'success' : ($registration->payment_status === 'failed' ? 'danger' : 'warning') }}-subtle text-{{ $registration->payment_status === 'completed' ? 'success' : ($registration->payment_status === 'failed' ? 'danger' : 'warning') }} fs-6">
                                {{ ucfirst($registration->payment_status) }}
                            </span>
                        </p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Amount:</label>
                        <p class="text-muted mb-0 fs-5 fw-semibold">
                            @if($registration->amount)
                                ${{ number_format($registration->amount, 2) }}
                            @else
                                <span class="text-success">Free</span>
                            @endif
                        </p>
                    </div>
                    
                    @if($registration->payment_reference)
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Payment Reference:</label>
                        <p class="text-muted mb-0">
                            <code>{{ $registration->payment_reference }}</code>
                        </p>
                    </div>
                    @endif
                    @endif
                    
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-primary" onclick="editStatus({{ $registration->id }}, '{{ $registration->status }}', '{{ $registration->payment_status }}')">
                            <i class="ri-edit-line me-1"></i> Update Status
                        </button>
                        <button type="button" class="btn btn-outline-danger" onclick="deleteRegistration({{ $registration->id }})">
                            <i class="ri-delete-bin-line me-1"></i> Delete Registration
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Activity Timeline -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Activity Timeline</h5>
                </div>
                <div class="card-body">
                    <div class="timeline-sm">
                        <div class="timeline-sm-item">
                            <div class="timeline-sm-marker">
                                <i class="ri-user-add-line text-primary"></i>
                            </div>
                            <div class="timeline-sm-content">
                                <h6 class="mb-1">Registration Created</h6>
                                <p class="text-muted mb-0">{{ $registration->created_at->format('M d, Y \\a\\t g:i A') }}</p>
                            </div>
                        </div>
                        
                        @if($registration->updated_at != $registration->created_at)
                        <div class="timeline-sm-item">
                            <div class="timeline-sm-marker">
                                <i class="ri-edit-line text-warning"></i>
                            </div>
                            <div class="timeline-sm-content">
                                <h6 class="mb-1">Last Updated</h6>
                                <p class="text-muted mb-0">{{ $registration->updated_at->format('M d, Y \\a\\t g:i A') }}</p>
                            </div>
                        </div>
                        @endif
                        
                        @if($registration->payment_status === 'completed')
                        <div class="timeline-sm-item">
                            <div class="timeline-sm-marker">
                                <i class="ri-check-line text-success"></i>
                            </div>
                            <div class="timeline-sm-content">
                                <h6 class="mb-1">Payment Completed</h6>
                                <p class="text-muted mb-0">Payment successfully processed</p>
                            </div>
                        </div>
                        @endif
                    </div>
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
                    <div class="alert alert-warning">
                        <strong>Registration:</strong> {{ $registration->full_name }} - {{ $registration->event_type_label }}
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.timeline-sm {
    position: relative;
    padding-left: 1.5rem;
}

.timeline-sm::before {
    content: '';
    position: absolute;
    left: 0.75rem;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #e9ecef;
}

.timeline-sm-item {
    position: relative;
    padding-bottom: 1.5rem;
}

.timeline-sm-item:last-child {
    padding-bottom: 0;
}

.timeline-sm-marker {
    position: absolute;
    left: -1.5rem;
    top: 0;
    width: 1.5rem;
    height: 1.5rem;
    background: #fff;
    border: 2px solid #e9ecef;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.75rem;
}

.timeline-sm-content h6 {
    font-size: 0.875rem;
    margin-bottom: 0.25rem;
}

.timeline-sm-content p {
    font-size: 0.75rem;
}
</style>

<script>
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
</script>
@endsection