@extends('layouts.admin')

@section('title', 'Project Details')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Project Details</h5>
        <div class="btn-group" role="group">
            <a href="{{ route('admin.projects.edit', $project) }}" class="btn btn-warning btn-sm">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
    </div>

    <div class="card-body">
        <div class="row">
            <!-- Left Column - Project Image and Quick Info -->
            <div class="col-md-4">
                <!-- Project Image -->
                <div class="text-center mb-4">
                    @if($project->image)
                        <img src="{{ asset('storage/' . $project->image) }}" 
                             alt="{{ $project->title }}" 
                             class="img-fluid rounded shadow-sm"
                             style="max-height: 300px; width: 100%; object-fit: cover;">
                    @else
                        <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                             style="height: 200px;">
                            <i class="fas fa-image fa-3x text-muted"></i>
                        </div>
                    @endif
                </div>

                <!-- Status and Quick Info -->
                <div class="info-section mb-4">
                    <h6 class="section-title mb-3">
                        <i class="fas fa-info-circle me-2 text-primary"></i>
                        Quick Information
                    </h6>
                    
                    <!-- Status Badge -->
                    <div class="mb-3">
                        <label class="fw-bold text-muted">Status:</label>
                        <div class="mt-1">
                            @php
                                $statusColors = [
                                    'planning' => 'secondary',
                                    'in_progress' => 'primary',
                                    'completed' => 'success',
                                    'on_hold' => 'warning',
                                    'cancelled' => 'danger'
                                ];
                                $statusColor = $statusColors[$project->status] ?? 'secondary';
                            @endphp
                            <span class="badge bg-{{ $statusColor }} fs-6">
                                <i class="fas fa-flag me-1"></i>
                                {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                            </span>
                        </div>
                    </div>

                    <!-- Featured Badge -->
                    @if($project->is_featured)
                        <div class="mb-3">
                            <span class="badge bg-warning text-dark fs-6">
                                <i class="fas fa-star me-1"></i>
                                Featured Project
                            </span>
                        </div>
                    @endif

                    <!-- Published Badge -->
                    <div class="mb-3">
                        <span class="badge bg-{{ $project->is_published ? 'success' : 'secondary' }} fs-6">
                            <i class="fas fa-{{ $project->is_published ? 'eye' : 'eye-slash' }} me-1"></i>
                            {{ $project->is_published ? 'Published' : 'Draft' }}
                        </span>
                    </div>

                    <!-- Project Type -->
                    @if($project->project_type)
                        <div class="mb-3">
                            <label class="fw-bold text-muted">Type:</label>
                            <div class="mt-1">
                                <span class="badge bg-info fs-6">
                                    <i class="fas fa-tags me-1"></i>
                                    {{ $project->project_type }}
                                </span>
                            </div>
                        </div>
                    @endif

                    <!-- Budget -->
                    @if($project->budget)
                        <div class="mb-3">
                            <label class="fw-bold text-muted">Budget:</label>
                            <div class="mt-1">
                                <span class="text-success fw-bold fs-5">
                                    <i class="fas fa-dollar-sign me-1"></i>
                                    ${{ number_format($project->budget, 2) }}
                                </span>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Project Links -->
                @if($project->project_url || $project->github_url)
                    <div class="info-section mb-4">
                        <h6 class="section-title mb-3">
                            <i class="fas fa-link me-2 text-primary"></i>
                            Project Links
                        </h6>
                        
                        @if($project->project_url)
                            <div class="mb-2">
                                <a href="{{ $project->project_url }}" target="_blank" class="btn btn-outline-primary btn-sm w-100">
                                    <i class="fas fa-external-link-alt me-2"></i>
                                    View Live Project
                                </a>
                            </div>
                        @endif
                        
                        @if($project->github_url)
                            <div class="mb-2">
                                <a href="{{ $project->github_url }}" target="_blank" class="btn btn-outline-dark btn-sm w-100">
                                    <i class="fab fa-github me-2"></i>
                                    View on GitHub
                                </a>
                            </div>
                        @endif
                    </div>
                @endif
            </div>

            <!-- Right Column - Project Details -->
            <div class="col-md-8">
                <!-- Project Title and Basic Info -->
                <div class="info-section mb-4">
                    <h2 class="text-primary mb-3">{{ $project->title }}</h2>
                    
                    @if($project->client_name)
                        <div class="mb-3">
                            <label class="fw-bold text-muted">Client:</label>
                            <span class="ms-2 fs-5">
                                <i class="fas fa-user-tie me-1 text-info"></i>
                                {{ $project->client_name }}
                            </span>
                        </div>
                    @endif

                    @if($project->short_description)
                        <div class="mb-3">
                            <label class="fw-bold text-muted">Summary:</label>
                            <p class="mt-2 text-muted fs-6">{{ $project->short_description }}</p>
                        </div>
                    @endif
                </div>

                <!-- Project Timeline -->
                @if($project->start_date || $project->end_date)
                    <div class="info-section mb-4">
                        <h6 class="section-title mb-3">
                            <i class="fas fa-calendar-alt me-2 text-info"></i>
                            Project Timeline
                        </h6>
                        
                        <div class="row">
                            @if($project->start_date)
                                <div class="col-md-6">
                                    <div class="timeline-item">
                                        <label class="fw-bold text-muted">Start Date:</label>
                                        <div class="mt-1">
                                            <i class="fas fa-play text-success me-2"></i>
                                            <span class="fw-bold">{{ $project->start_date->format('M d, Y') }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            
                            @if($project->end_date)
                                <div class="col-md-6">
                                    <div class="timeline-item">
                                        <label class="fw-bold text-muted">End Date:</label>
                                        <div class="mt-1">
                                            <i class="fas fa-stop text-danger me-2"></i>
                                            <span class="fw-bold">{{ $project->end_date->format('M d, Y') }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>

                        @if($project->start_date && $project->end_date)
                            <div class="mt-3">
                                <label class="fw-bold text-muted">Duration:</label>
                                <span class="ms-2">
                                    <i class="fas fa-clock text-warning me-1"></i>
                                    {{ $project->start_date->diffInDays($project->end_date) }} days
                                </span>
                            </div>
                        @endif
                    </div>
                @endif

                <!-- Technologies Used -->
                @if($project->technologies)
                    <div class="info-section mb-4">
                        <h6 class="section-title mb-3">
                            <i class="fas fa-code me-2 text-warning"></i>
                            Technologies Used
                        </h6>
                        
                        <div class="technologies-list">
                            @foreach(explode(',', $project->technologies) as $tech)
                                <span class="badge bg-light text-dark border me-2 mb-2 fs-6">
                                    <i class="fas fa-cog me-1"></i>
                                    {{ trim($tech) }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Project Description -->
                @if($project->description)
                    <div class="info-section mb-4">
                        <h6 class="section-title mb-3">
                            <i class="fas fa-file-alt me-2 text-primary"></i>
                            Project Description
                        </h6>
                        
                        <div class="description-content">
                            <p class="text-muted lh-lg">{{ $project->description }}</p>
                        </div>
                    </div>
                @endif

                <!-- Metadata -->
                <div class="info-section mb-4">
                    <h6 class="section-title mb-3">
                        <i class="fas fa-info me-2 text-secondary"></i>
                        Metadata
                    </h6>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="metadata-item mb-3">
                                <label class="fw-bold text-muted">Created:</label>
                                <div class="mt-1">
                                    <i class="fas fa-calendar-plus text-success me-2"></i>
                                    {{ $project->created_at->format('M d, Y \a\t g:i A') }}
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="metadata-item mb-3">
                                <label class="fw-bold text-muted">Last Updated:</label>
                                <div class="mt-1">
                                    <i class="fas fa-calendar-edit text-info me-2"></i>
                                    {{ $project->updated_at->format('M d, Y \a\t g:i A') }}
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="metadata-item mb-3">
                                <label class="fw-bold text-muted">Sort Order:</label>
                                <div class="mt-1">
                                    <i class="fas fa-sort-numeric-down text-secondary me-2"></i>
                                    {{ $project->sort_order }}
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="metadata-item mb-3">
                                <label class="fw-bold text-muted">Project ID:</label>
                                <div class="mt-1">
                                    <i class="fas fa-hashtag text-muted me-2"></i>
                                    {{ $project->id }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="btn-group" role="group">
                        <a href="{{ route('admin.projects.edit', $project) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit Project
                        </a>
                        <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">
                            <i class="fas fa-list"></i> Back to List
                        </a>
                    </div>
                    
                    <div class="btn-group" role="group">
                        <!-- Toggle Published Status -->
                        <form action="{{ route('admin.projects.update', $project) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="is_published" value="{{ $project->is_published ? 0 : 1 }}">
                            <button type="submit" class="btn btn-{{ $project->is_published ? 'outline-secondary' : 'outline-success' }}">
                                <i class="fas fa-{{ $project->is_published ? 'eye-slash' : 'eye' }}"></i>
                                {{ $project->is_published ? 'Unpublish' : 'Publish' }}
                            </button>
                        </form>
                        
                        <!-- Toggle Featured Status -->
                        <form action="{{ route('admin.projects.update', $project) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="is_featured" value="{{ $project->is_featured ? 0 : 1 }}">
                            <button type="submit" class="btn btn-{{ $project->is_featured ? 'outline-warning' : 'outline-warning' }}">
                                <i class="fas fa-star"></i>
                                {{ $project->is_featured ? 'Unfeature' : 'Feature' }}
                            </button>
                        </form>
                        
                        <!-- Duplicate Project -->
                        <button type="button" class="btn btn-outline-info" onclick="duplicateProject({{ $project->id }})">
                            <i class="fas fa-copy"></i> Duplicate
                        </button>
                        
                        <!-- Delete Project -->
                        <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" class="d-inline" 
                              onsubmit="return confirm('Are you sure you want to delete this project? This action cannot be undone.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.info-section {
    border-left: 4px solid #007bff;
    padding-left: 1rem;
    margin-bottom: 2rem;
}

.section-title {
    color: #2c3e50;
    font-weight: 600;
    border-bottom: 2px solid #e9ecef;
    padding-bottom: 0.5rem;
}

.timeline-item {
    padding: 1rem;
    background-color: #f8f9fa;
    border-radius: 0.375rem;
    border: 1px solid #dee2e6;
}

.metadata-item {
    padding: 0.75rem;
    background-color: #f8f9fa;
    border-radius: 0.375rem;
    border: 1px solid #dee2e6;
}

.technologies-list .badge {
    font-size: 0.875rem;
    padding: 0.5rem 0.75rem;
}

.description-content {
    background-color: #f8f9fa;
    padding: 1.5rem;
    border-radius: 0.375rem;
    border: 1px solid #dee2e6;
}

.btn-group .btn {
    margin-right: 0.25rem;
}

.btn-group .btn:last-child {
    margin-right: 0;
}
</style>
@endpush

@push('scripts')
<script>
function duplicateProject(projectId) {
    if (confirm('Are you sure you want to duplicate this project?')) {
        // Create a form to submit the duplication request
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/admin/projects/${projectId}/duplicate`;
        
        // Add CSRF token
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        form.appendChild(csrfToken);
        
        // Add to body and submit
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endpush