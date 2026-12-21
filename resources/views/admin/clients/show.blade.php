@extends('layouts.admin')

@section('title', 'Client Details - ' . $client->name)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Client Details</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.clients.index') }}">Clients</a></li>
                        <li class="breadcrumb-item active">{{ $client->name }}</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Client Profile -->
        <div class="col-xl-4">
            <div class="card">
                <div class="card-body">
                    <div class="text-center">
                        @if($client->logo)
                            <img src="{{ $client->logo_url }}" alt="{{ $client->name }}" class="img-fluid rounded-circle mb-3" style="width: 120px; height: 120px; object-fit: cover;">
                        @else
                            <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 120px; height: 120px;">
                                <i class="fas fa-building text-white" style="font-size: 3rem;"></i>
                            </div>
                        @endif
                        
                        <h4 class="mb-1">{{ $client->name }}</h4>
                        @if($client->company_name)
                            <p class="text-muted mb-2">{{ $client->company_name }}</p>
                        @endif
                        
                        <div class="d-flex justify-content-center gap-2 mb-3">
                            <span class="badge bg-{{ $client->status == 'active' ? 'success' : ($client->status == 'pending' ? 'warning' : 'danger') }}">
                                {{ $client->status_display }}
                            </span>
                            @if($client->is_featured)
                                <span class="badge bg-primary">Featured</span>
                            @endif
                        </div>

                        @if($client->testimonial_rating)
                            <div class="mb-3">
                                <div class="text-warning">
                                    {!! $client->testimonial_rating_stars !!}
                                </div>
                                <small class="text-muted">{{ $client->testimonial_rating }}/5 Rating</small>
                            </div>
                        @endif
                    </div>

                    <!-- Contact Information -->
                    <div class="mt-4">
                        <h6 class="text-primary mb-3">Contact Information</h6>
                        @if($client->email)
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-envelope text-muted me-2"></i>
                                <a href="mailto:{{ $client->email }}" class="text-decoration-none">{{ $client->email }}</a>
                            </div>
                        @endif
                        @if($client->phone)
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-phone text-muted me-2"></i>
                                <a href="tel:{{ $client->phone }}" class="text-decoration-none">{{ $client->phone }}</a>
                            </div>
                        @endif
                        @if($client->website)
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-globe text-muted me-2"></i>
                                <a href="{{ $client->website }}" target="_blank" class="text-decoration-none">{{ $client->website }}</a>
                            </div>
                        @endif
                        @if($client->address)
                            <div class="d-flex align-items-start mb-2">
                                <i class="fas fa-map-marker-alt text-muted me-2 mt-1"></i>
                                <span>{{ $client->address }}</span>
                            </div>
                        @endif
                    </div>

                    <!-- Social Links -->
                    @if($client->formatted_social_links)
                        <div class="mt-4">
                            <h6 class="text-primary mb-3">Social Links</h6>
                            <div class="d-flex gap-2">
                                @foreach($client->formatted_social_links as $social)
                                    <a href="{{ $social['url'] }}" target="_blank" class="btn btn-outline-primary btn-sm">
                                        <i class="{{ $social['icon'] }}"></i>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Client Details -->
        <div class="col-xl-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Client Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Basic Information -->
                        <div class="col-md-6">
                            <div class="mb-4">
                                <h6 class="text-primary mb-3">Basic Information</h6>
                                <table class="table table-borderless table-sm">
                                    <tr>
                                        <td class="text-muted" style="width: 40%;">Client Name:</td>
                                        <td><strong>{{ $client->name }}</strong></td>
                                    </tr>
                                    @if($client->company_name)
                                        <tr>
                                            <td class="text-muted">Company:</td>
                                            <td>{{ $client->company_name }}</td>
                                        </tr>
                                    @endif
                                    @if($client->industry)
                                        <tr>
                                            <td class="text-muted">Industry:</td>
                                            <td>{{ ucfirst(str_replace('_', ' ', $client->industry)) }}</td>
                                        </tr>
                                    @endif
                                    <tr>
                                        <td class="text-muted">Status:</td>
                                        <td>
                                            <span class="badge bg-{{ $client->status == 'active' ? 'success' : ($client->status == 'pending' ? 'warning' : 'danger') }}">
                                                {{ $client->status_display }}
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Sort Order:</td>
                                        <td>{{ $client->sort_order }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <!-- Contact Person -->
                        @if($client->contact_person)
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <h6 class="text-primary mb-3">Contact Person</h6>
                                    <table class="table table-borderless table-sm">
                                        <tr>
                                            <td class="text-muted" style="width: 40%;">Name:</td>
                                            <td><strong>{{ $client->contact_person }}</strong></td>
                                        </tr>
                                        @if($client->contact_position)
                                            <tr>
                                                <td class="text-muted">Position:</td>
                                                <td>{{ $client->contact_position }}</td>
                                            </tr>
                                        @endif
                                        @if($client->contact_email)
                                            <tr>
                                                <td class="text-muted">Email:</td>
                                                <td><a href="mailto:{{ $client->contact_email }}">{{ $client->contact_email }}</a></td>
                                            </tr>
                                        @endif
                                        @if($client->contact_phone)
                                            <tr>
                                                <td class="text-muted">Phone:</td>
                                                <td><a href="tel:{{ $client->contact_phone }}">{{ $client->contact_phone }}</a></td>
                                            </tr>
                                        @endif
                                    </table>
                                </div>
                            </div>
                        @endif

                        <!-- Partnership Details -->
                        @if($client->partnership_start_date)
                            <div class="col-12">
                                <div class="mb-4">
                                    <h6 class="text-primary mb-3">Partnership Details</h6>
                                    <table class="table table-borderless table-sm">
                                        <tr>
                                            <td class="text-muted" style="width: 20%;">Start Date:</td>
                                            <td>{{ $client->partnership_start_date->format('M d, Y') }}</td>
                                        </tr>
                                        @if($client->partnership_end_date)
                                            <tr>
                                                <td class="text-muted">End Date:</td>
                                                <td>{{ $client->partnership_end_date->format('M d, Y') }}</td>
                                            </tr>
                                        @else
                                            <tr>
                                                <td class="text-muted">Status:</td>
                                                <td><span class="badge bg-success">Ongoing</span></td>
                                            </tr>
                                        @endif
                                        @if($client->partnership_duration)
                                            <tr>
                                                <td class="text-muted">Duration:</td>
                                                <td>{{ $client->partnership_duration }}</td>
                                            </tr>
                                        @endif
                                    </table>
                                </div>
                            </div>
                        @endif

                        <!-- Description -->
                        @if($client->description)
                            <div class="col-12">
                                <div class="mb-4">
                                    <h6 class="text-primary mb-3">Description</h6>
                                    <p class="text-muted">{{ $client->description }}</p>
                                </div>
                            </div>
                        @endif

                        <!-- Testimonial -->
                        @if($client->testimonial)
                            <div class="col-12">
                                <div class="mb-4">
                                    <h6 class="text-primary mb-3">Testimonial</h6>
                                    <div class="bg-light p-3 rounded">
                                        <blockquote class="blockquote mb-0">
                                            <p class="mb-2">"{{ $client->testimonial }}"</p>
                                            <footer class="blockquote-footer">
                                                <strong>{{ $client->name }}</strong>
                                                @if($client->contact_person && $client->contact_position)
                                                    <br><small>{{ $client->contact_person }}, {{ $client->contact_position }}</small>
                                                @endif
                                                @if($client->testimonial_rating)
                                                    <div class="text-warning mt-1">
                                                        {!! $client->testimonial_rating_stars !!}
                                                    </div>
                                                @endif
                                            </footer>
                                        </blockquote>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Metadata -->
                        <div class="col-12">
                            <div class="mb-4">
                                <h6 class="text-primary mb-3">Metadata</h6>
                                <table class="table table-borderless table-sm">
                                    <tr>
                                        <td class="text-muted" style="width: 20%;">Created:</td>
                                        <td>{{ $client->created_at->format('M d, Y \a\t g:i A') }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Last Updated:</td>
                                        <td>{{ $client->updated_at->format('M d, Y \a\t g:i A') }}</td>
                                    </tr>
                                    @if($client->slug)
                                        <tr>
                                            <td class="text-muted">Slug:</td>
                                            <td><code>{{ $client->slug }}</code></td>
                                        </tr>
                                    @endif
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="{{ route('admin.clients.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Back to List
                        </a>
                        
                        <div class="btn-group">
                            <a href="{{ route('admin.clients.edit', $client) }}" class="btn btn-primary">
                                <i class="fas fa-edit me-1"></i> Edit
                            </a>
                            
                            <button type="button" class="btn btn-outline-secondary dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown">
                                <span class="visually-hidden">Toggle Dropdown</span>
                            </button>
                            
                            <ul class="dropdown-menu">
                                <li>
                                    <form action="{{ route('admin.clients.update', $client) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="{{ $client->status == 'active' ? 'inactive' : 'active' }}">
                                        <button type="submit" class="dropdown-item">
                                            <i class="fas fa-toggle-{{ $client->status == 'active' ? 'off' : 'on' }} me-2"></i>
                                            {{ $client->status == 'active' ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>
                                </li>
                                <li>
                                    <form action="{{ route('admin.clients.update', $client) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="is_featured" value="{{ $client->is_featured ? '0' : '1' }}">
                                        <button type="submit" class="dropdown-item">
                                            <i class="fas fa-star me-2"></i>
                                            {{ $client->is_featured ? 'Remove from Featured' : 'Mark as Featured' }}
                                        </button>
                                    </form>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <button type="button" class="dropdown-item" onclick="duplicateClient()">
                                        <i class="fas fa-copy me-2"></i> Duplicate
                                    </button>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <button type="button" class="dropdown-item text-danger" onclick="deleteClient()">
                                        <i class="fas fa-trash me-2"></i> Delete
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </div>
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
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this client?</p>
                <p class="text-danger"><strong>This action cannot be undone.</strong></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form action="{{ route('admin.clients.destroy', $client) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete Client</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function deleteClient() {
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}

function duplicateClient() {
    if (confirm('Are you sure you want to duplicate this client?')) {
        // Create a form to submit the duplication request
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("admin.clients.store") }}';
        
        // Add CSRF token
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        form.appendChild(csrfToken);
        
        // Add duplicate flag
        const duplicateFlag = document.createElement('input');
        duplicateFlag.type = 'hidden';
        duplicateFlag.name = 'duplicate_from';
        duplicateFlag.value = '{{ $client->id }}';
        form.appendChild(duplicateFlag);
        
        document.body.appendChild(form);
        form.submit();
    }
}

// Auto-hide alerts after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
});
</script>
@endpush

@push('styles')
<style>
.card {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    border: 1px solid rgba(0, 0, 0, 0.125);
}

.table-borderless td {
    border: none;
    padding: 0.5rem 0;
}

.blockquote {
    font-size: 1rem;
}

.text-warning {
    color: #ffc107 !important;
}

.badge {
    font-size: 0.75em;
}

.btn-group .dropdown-menu {
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
}

.text-primary {
    color: #0d6efd !important;
}
</style>
@endpush