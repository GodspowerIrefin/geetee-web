@extends('layouts.admin')

@section('title', 'Certification Details')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Certification Details</h3>
                    <div>
                        <a href="{{ route('admin.certifications.edit', $certification) }}" class="btn btn-warning me-2">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="{{ route('admin.certifications.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to List
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <!-- Basic Information -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <h5 class="text-muted">Title</h5>
                                    <p class="h4">{{ $certification->title }}</p>
                                </div>
                                <div class="col-md-6">
                                    <h5 class="text-muted">Issuing Organization</h5>
                                    <p class="h5">{{ $certification->issuer }}</p>
                                </div>
                            </div>

                            @if($certification->description)
                                <div class="mb-4">
                                    <h5 class="text-muted">Description</h5>
                                    <p>{{ $certification->description }}</p>
                                </div>
                            @endif

                            <!-- Dates Information -->
                            <div class="row mb-4">
                                @if($certification->issue_date)
                                    <div class="col-md-6">
                                        <h5 class="text-muted">Issue Date</h5>
                                        <p>{{ $certification->issue_date->format('F j, Y') }}</p>
                                    </div>
                                @endif
                                @if($certification->expiry_date)
                                    <div class="col-md-6">
                                        <h5 class="text-muted">Expiry Date</h5>
                                        <p class="{{ $certification->expiry_date->isPast() ? 'text-danger' : 'text-success' }}">
                                            {{ $certification->expiry_date->format('F j, Y') }}
                                            @if($certification->expiry_date->isPast())
                                                <span class="badge bg-danger ms-2">Expired</span>
                                            @elseif($certification->expiry_date->diffInDays() <= 30)
                                                <span class="badge bg-warning ms-2">Expires Soon</span>
                                            @endif
                                        </p>
                                    </div>
                                @else
                                    <div class="col-md-6">
                                        <h5 class="text-muted">Expiry Date</h5>
                                        <p class="text-success">
                                            No Expiry
                                            <span class="badge bg-success ms-2">Permanent</span>
                                        </p>
                                    </div>
                                @endif
                            </div>

                            <!-- Additional Information -->
                            <div class="row mb-4">
                                @if($certification->certificate_number)
                                    <div class="col-md-6">
                                        <h5 class="text-muted">Certificate Number</h5>
                                        <p class="font-monospace">{{ $certification->certificate_number }}</p>
                                    </div>
                                @endif
                                <div class="col-md-6">
                                    <h5 class="text-muted">Sort Order</h5>
                                    <p>{{ $certification->sort_order }}</p>
                                </div>
                            </div>

                            @if($certification->verification_url)
                                <div class="mb-4">
                                    <h5 class="text-muted">Verification</h5>
                                    <a href="{{ $certification->verification_url }}" target="_blank" class="btn btn-outline-primary">
                                        <i class="fas fa-external-link-alt"></i> Verify Certificate
                                    </a>
                                </div>
                            @endif

                            <!-- Status and Timestamps -->
                            <div class="row mb-4">
                                <div class="col-md-4">
                                    <h5 class="text-muted">Status</h5>
                                    <span class="badge {{ $certification->status ? 'bg-success' : 'bg-secondary' }} fs-6">
                                        {{ $certification->status ? 'Active' : 'Inactive' }}
                                    </span>
                                </div>
                                <div class="col-md-4">
                                    <h5 class="text-muted">Created</h5>
                                    <p class="small">{{ $certification->created_at->format('M j, Y g:i A') }}</p>
                                </div>
                                <div class="col-md-4">
                                    <h5 class="text-muted">Last Updated</h5>
                                    <p class="small">{{ $certification->updated_at->format('M j, Y g:i A') }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <!-- Certificate Image -->
                            @if($certification->image_path)
                                <div class="mb-4">
                                    <h5 class="text-muted">Certificate Image</h5>
                                    <div class="text-center">
                                        <img src="{{ Storage::url($certification->image_path) }}" 
                                             alt="{{ $certification->title }}" 
                                             class="img-fluid rounded border shadow-sm" 
                                             style="max-height: 400px;">
                                    </div>
                                    <div class="mt-2 text-center">
                                        <a href="{{ Storage::url($certification->image_path) }}" 
                                           target="_blank" class="btn btn-sm btn-outline-secondary">
                                            <i class="fas fa-expand"></i> View Full Size
                                        </a>
                                    </div>
                                </div>
                            @else
                                <div class="mb-4">
                                    <h5 class="text-muted">Certificate Image</h5>
                                    <div class="text-center p-4 border rounded bg-light">
                                        <i class="fas fa-image fa-3x text-muted mb-2"></i>
                                        <p class="text-muted">No image uploaded</p>
                                    </div>
                                </div>
                            @endif

                            <!-- Quick Actions -->
                            <div class="mb-4">
                                <h5 class="text-muted">Quick Actions</h5>
                                <div class="d-grid gap-2">
                                    <a href="{{ route('admin.certifications.edit', $certification) }}" 
                                       class="btn btn-warning">
                                        <i class="fas fa-edit"></i> Edit Certification
                                    </a>
                                    
                                    <form action="{{ route('admin.certifications.toggle-status', $certification) }}" 
                                          method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" 
                                                class="btn {{ $certification->status ? 'btn-outline-secondary' : 'btn-outline-success' }} w-100">
                                            <i class="fas fa-toggle-{{ $certification->status ? 'off' : 'on' }}"></i>
                                            {{ $certification->status ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>
                                    
                                    <button type="button" class="btn btn-outline-danger" 
                                            data-bs-toggle="modal" data-bs-target="#deleteModal">
                                        <i class="fas fa-trash"></i> Delete Certification
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Confirm Deletion</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this certification?</p>
                <div class="alert alert-warning">
                    <strong>{{ $certification->title }}</strong><br>
                    <small>Issued by: {{ $certification->issuer }}</small>
                </div>
                <p class="text-danger"><strong>This action cannot be undone.</strong></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form action="{{ route('admin.certifications.destroy', $certification) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Delete Certification
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection