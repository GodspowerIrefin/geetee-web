@extends('layouts.admin')

@section('title', 'Partner Details')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Partner: {{ $partner->organization_name ?? $partner->name }}</h3>
                    <div>
                        <a href="{{ route('admin.partners.edit', $partner) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <button type="button" class="btn btn-{{ $partner->status === 'active' ? 'secondary' : 'success' }} toggle-status" 
                                data-id="{{ $partner->id }}" 
                                title="{{ $partner->status === 'active' ? 'Deactivate' : 'Activate' }}">
                            <i class="fas fa-{{ $partner->status === 'active' ? 'eye-slash' : 'eye' }}"></i>
                            {{ $partner->status === 'active' ? 'Deactivate' : 'Activate' }}
                        </button>
                        <a href="{{ route('admin.partners.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Partners
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <!-- Partner Logo -->
                            @if($partner->logo)
                            <div class="mb-4 text-center">
                                @php
                                    $logoUrl = str_starts_with($partner->logo, 'http') 
                                        ? $partner->logo 
                                        : Storage::url($partner->logo);
                                @endphp
                                <img src="{{ $logoUrl }}" class="img-fluid rounded" style="max-height: 200px; max-width: 300px; object-fit: contain; background: #f8f9fa; padding: 20px;">
                            </div>
                            @endif

                            <!-- Partner Information -->
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Organization Information</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <strong>Organization Name:</strong><br>
                                                <span class="text-muted">{{ $partner->organization_name ?? 'Not provided' }}</span>
                                            </div>
                                            @if($partner->name && $partner->name !== $partner->organization_name)
                                            <div class="mb-3">
                                                <strong>Display Name:</strong><br>
                                                <span class="text-muted">{{ $partner->name }}</span>
                                            </div>
                                            @endif
                                            @if($partner->partnership_type)
                                            <div class="mb-3">
                                                <strong>Partnership Type:</strong><br>
                                                @php
                                                    $typeColors = [
                                                        'sponsor' => 'primary',
                                                        'vendor' => 'success', 
                                                        'affiliate' => 'info',
                                                        'strategic' => 'warning',
                                                        'technology' => 'danger',
                                                        'other' => 'secondary'
                                                    ];
                                                    $badgeColor = $typeColors[$partner->partnership_type] ?? 'secondary';
                                                @endphp
                                                <span class="badge bg-{{ $badgeColor }}">{{ $partner->partnership_type_display }}</span>
                                            </div>
                                            @endif
                                        </div>
                                        <div class="col-md-6">
                                            @if($partner->website)
                                            <div class="mb-3">
                                                <strong>Website:</strong><br>
                                                <a href="{{ $partner->website }}" target="_blank" class="text-primary">
                                                    {{ $partner->website }} <i class="fas fa-external-link-alt fa-sm"></i>
                                                </a>
                                            </div>
                                            @endif
                                            <div class="mb-3">
                                                <strong>Status:</strong><br>
                                                <span class="badge bg-{{ $partner->status === 'active' ? 'success' : 'secondary' }}">
                                                    {{ ucfirst($partner->status) }}
                                                </span>
                                            </div>
                                            <div class="mb-3">
                                                <strong>Approval Status:</strong><br>
                                                <span class="badge bg-{{ $partner->is_approved ? 'success' : 'warning' }}">
                                                    {{ $partner->is_approved ? 'Approved' : 'Pending' }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    @if($partner->description)
                                    <div class="mt-3">
                                        <strong>Description:</strong><br>
                                        <div class="text-muted mt-2">
                                            {!! nl2br(e($partner->description)) !!}
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Contact Information -->
                            @if($partner->contact_person || $partner->email || $partner->phone)
                            <div class="card mt-3">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Contact Information</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        @if($partner->contact_person)
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <strong>Contact Person:</strong><br>
                                                <span class="text-muted">{{ $partner->contact_person }}</span>
                                            </div>
                                        </div>
                                        @endif
                                        @if($partner->email)
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <strong>Email:</strong><br>
                                                <a href="mailto:{{ $partner->email }}" class="text-primary">{{ $partner->email }}</a>
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                    @if($partner->phone)
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <strong>Phone:</strong><br>
                                                <a href="tel:{{ $partner->phone }}" class="text-primary">{{ $partner->phone }}</a>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            @endif

                            <!-- Partnership Details -->
                            @if($partner->message)
                            <div class="card mt-3">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Partnership Message</h5>
                                </div>
                                <div class="card-body">
                                    <div class="text-muted">
                                        {!! nl2br(e($partner->message)) !!}
                                    </div>
                                </div>
                            </div>
                            @endif

                            <!-- Admin Notes -->
                            @if($partner->admin_notes)
                            <div class="card mt-3">
                                <div class="card-header bg-warning">
                                    <h5 class="card-title mb-0"><i class="fas fa-lock"></i> Admin Notes</h5>
                                </div>
                                <div class="card-body">
                                    <div class="text-muted">
                                        {!! nl2br(e($partner->admin_notes)) !!}
                                    </div>
                                    <small class="text-warning">These notes are only visible to administrators.</small>
                                </div>
                            </div>
                            @endif
                        </div>

                        <div class="col-md-4">
                            <!-- Quick Actions -->
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Quick Actions</h5>
                                </div>
                                <div class="card-body">
                                    <div class="d-grid gap-2">
                                        <button type="button" class="btn btn-{{ $partner->featured ? 'warning' : 'outline-secondary' }} toggle-featured" 
                                                data-id="{{ $partner->id }}">
                                            <i class="fas fa-star"></i> {{ $partner->featured ? 'Remove Featured' : 'Mark Featured' }}
                                        </button>
                                        
                                        <button type="button" class="btn btn-{{ $partner->is_approved ? 'warning' : 'success' }} toggle-approval" 
                                                data-id="{{ $partner->id }}">
                                            <i class="fas fa-{{ $partner->is_approved ? 'clock' : 'check' }}"></i> 
                                            {{ $partner->is_approved ? 'Mark Pending' : 'Approve' }}
                                        </button>
                                        
                                        <a href="{{ route('admin.partners.edit', $partner) }}" class="btn btn-primary">
                                            <i class="fas fa-edit"></i> Edit Partner
                                        </a>
                                        
                                        <button type="button" class="btn btn-danger delete-partner" data-id="{{ $partner->id }}">
                                            <i class="fas fa-trash"></i> Delete Partner
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Partner Statistics -->
                            <div class="card mt-3">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Partner Details</h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <strong>Created:</strong><br>
                                        <small class="text-muted">{{ $partner->created_at->format('M d, Y H:i') }}</small>
                                    </div>
                                    <div class="mb-3">
                                        <strong>Last Updated:</strong><br>
                                        <small class="text-muted">{{ $partner->updated_at->format('M d, Y H:i') }}</small>
                                    </div>
                                    @if($partner->sort_order !== null)
                                    <div class="mb-3">
                                        <strong>Sort Order:</strong><br>
                                        <small class="text-muted">{{ $partner->sort_order }}</small>
                                    </div>
                                    @endif
                                    <div class="mb-3">
                                        <strong>Featured:</strong><br>
                                        <span class="badge bg-{{ $partner->featured ? 'warning' : 'secondary' }}">
                                            {{ $partner->featured ? 'Yes' : 'No' }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Legacy Data -->
                            @if($partner->name && !$partner->organization_name)
                            <div class="card mt-3">
                                <div class="card-header bg-info">
                                    <h5 class="card-title mb-0"><i class="fas fa-info-circle"></i> Legacy Data</h5>
                                </div>
                                <div class="card-body">
                                    <small class="text-info">
                                        This partner was created before the unified partner system. 
                                        Consider updating the organization name field.
                                    </small>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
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
                <div class="alert alert-warning">
                    <strong>Partner:</strong> <span id="partnerName"></span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDelete">Delete Partner</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    let partnerToDelete = null;

    // Toggle Status
    $('.toggle-status').on('click', function() {
        const partnerId = $(this).data('id');
        const button = $(this);
        
        $.ajax({
            url: `/admin/partners/${partnerId}/toggle-status`,
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    location.reload();
                } else {
                    alert('Error updating status');
                }
            },
            error: function() {
                alert('Error updating status');
            }
        });
    });

    // Toggle Featured
    $('.toggle-featured').on('click', function() {
        const partnerId = $(this).data('id');
        const button = $(this);
        
        $.ajax({
            url: `/admin/partners/${partnerId}/toggle-featured`,
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    location.reload();
                } else {
                    alert('Error updating featured status');
                }
            },
            error: function() {
                alert('Error updating featured status');
            }
        });
    });

    // Toggle Approval
    $('.toggle-approval').on('click', function() {
        const partnerId = $(this).data('id');
        const button = $(this);
        
        $.ajax({
            url: `/admin/partners/${partnerId}/toggle-approval`,
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    location.reload();
                } else {
                    alert('Error updating approval status');
                }
            },
            error: function() {
                alert('Error updating approval status');
            }
        });
    });

    // Delete Partner
    $('.delete-partner').on('click', function() {
        partnerToDelete = $(this).data('id');
        $('#partnerName').text('{{ $partner->organization_name ?? $partner->name }}');
        $('#deleteModal').modal('show');
    });

    $('#confirmDelete').on('click', function() {
        if (partnerToDelete) {
            $.ajax({
                url: `/admin/partners/${partnerToDelete}`,
                method: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        window.location.href = '{{ route("admin.partners.index") }}';
                    } else {
                        alert('Error deleting partner');
                    }
                },
                error: function() {
                    alert('Error deleting partner');
                }
            });
        }
        $('#deleteModal').modal('hide');
    });
});
</script>
@endpush