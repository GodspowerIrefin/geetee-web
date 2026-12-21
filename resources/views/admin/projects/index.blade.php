@extends('layouts.admin')

@section('title', 'Projects Management')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Projects Management</h3>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.projects.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Create Project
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
                                        <label for="search-input" class="form-label text-muted small mb-1">Search Projects</label>
                                        <input type="text" name="search" id="search-input" class="form-control" 
                                               placeholder="Search by title, description..." value="{{ request('search') }}">
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <label for="status-filter" class="form-label text-muted small mb-1">Status</label>
                                        <select name="status" id="status-filter" class="form-control">
                                            <option value="">All Status</option>
                                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                            <option value="on_hold" {{ request('status') == 'on_hold' ? 'selected' : '' }}>On Hold</option>
                                            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <label for="type-filter" class="form-label text-muted small mb-1">Project Type</label>
                                        <select name="project_type" id="type-filter" class="form-control">
                                            <option value="">All Types</option>
                                            <option value="web" {{ request('project_type') == 'web' ? 'selected' : '' }}>Web Development</option>
                                            <option value="mobile" {{ request('project_type') == 'mobile' ? 'selected' : '' }}>Mobile App</option>
                                            <option value="consulting" {{ request('project_type') == 'consulting' ? 'selected' : '' }}>Consulting</option>
                                            <option value="design" {{ request('project_type') == 'design' ? 'selected' : '' }}>Design</option>
                                            <option value="other" {{ request('project_type') == 'other' ? 'selected' : '' }}>Other</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2 mb-2">
                                        <label for="quotable-filter" class="form-label text-muted small mb-1">Quotable</label>
                                        <select name="quotable" id="quotable-filter" class="form-control">
                                            <option value="">All</option>
                                            <option value="1" {{ request('quotable') === '1' ? 'selected' : '' }}>Yes</option>
                                            <option value="0" {{ request('quotable') === '0' ? 'selected' : '' }}>No</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2 mb-2">
                                        <button type="submit" class="btn btn-outline-primary w-100">
                                            <i class="fas fa-search"></i> Filter
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Projects Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th width="5%">
                                        <input type="checkbox" id="select-all" class="form-check-input">
                                    </th>
                                    <th width="10%">Image</th>
                                    <th width="20%">Title</th>
                                    <th width="12%">Client</th>
                                    <th width="10%">Service</th>
                                    <th width="10%">Type</th>
                                    <th width="8%">Status</th>
                                    <th width="8%">Quotable</th>
                                    <th width="10%">Budget</th>
                                    <th width="10%">Start Date</th>
                                    <th width="5%">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($projects as $project)
                                    <tr>
                                        <td>
                                            <input type="checkbox" name="selected_projects[]" value="{{ $project->id }}" class="form-check-input project-checkbox">
                                        </td>
                                        <td>
                                            @if($project->image)
                                                <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}" class="img-thumbnail" style="width: 50px; height: 50px; object-fit: cover;">
                                            @else
                                                <div class="bg-light d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                                    <i class="fas fa-project-diagram text-muted"></i>
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            <div>
                                                <strong>{{ $project->title }}</strong>
                                                @if($project->is_featured)
                                                    <span class="badge bg-warning text-dark ms-1">Featured</span>
                                                @endif
                                                @if(!$project->is_published)
                                                    <span class="badge bg-secondary ms-1">Draft</span>
                                                @endif
                                            </div>
                                            <small class="text-muted">{{ Str::limit($project->short_description, 50) }}</small>
                                        </td>
                                        <td>{{ $project->client_name ?? 'N/A' }}</td>
                                        <td>
                                            @if($project->service)
                                                <span class="badge bg-primary">{{ $project->service->title }}</span>
                                            @else
                                                <span class="badge bg-secondary">No Service</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ $project->project_type_display }}</span>
                                        </td>
                                        <td>
                                            @php
                                                $statusColors = [
                                                    'active' => 'info',
                                                    'completed' => 'success',
                                                    'on_hold' => 'warning',
                                                    'cancelled' => 'secondary'
                                                ];
                                                $color = $statusColors[$project->status] ?? 'secondary';
                                            @endphp
                                            <span class="badge bg-{{ $color }}">{{ ucfirst(str_replace('_', ' ', $project->status)) }}</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $project->quotable ? 'success' : 'secondary' }}">{{ $project->quotable ? 'Yes' : 'No' }}</span>
                                        </td>
                                        <td>
                                            @if($project->budget)
                                                ${{ number_format($project->budget, 2) }}
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                        <td>{{ $project->start_date ? $project->start_date->format('M d, Y') : 'N/A' }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('admin.projects.show', $project) }}" class="btn btn-sm btn-outline-info" title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.projects.edit', $project) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this project?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="fas fa-project-diagram fa-3x mb-3"></i>
                                                <h5>No projects found</h5>
                                                <p>Start by creating your first project.</p>
                                                <a href="{{ route('admin.projects.create') }}" class="btn btn-primary">
                                                    <i class="fas fa-plus"></i> Create Project
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($projects->hasPages())
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <div class="text-muted">
                                Showing {{ $projects->firstItem() }} to {{ $projects->lastItem() }} of {{ $projects->total() }} results
                            </div>
                            <nav aria-label="Project pagination">
                                <ul class="pagination pagination-sm mb-0">
                                    {{-- Previous Page Link --}}
                                    @if ($projects->onFirstPage())
                                        <li class="page-item disabled"><span class="page-link">Previous</span></li>
                                    @else
                                        <li class="page-item"><a class="page-link" href="{{ $projects->previousPageUrl() }}">Previous</a></li>
                                    @endif

                                    {{-- Pagination Elements --}}
                                    @php
                                        $start = max(1, $projects->currentPage() - 2);
                                        $end = min($projects->lastPage(), $projects->currentPage() + 2);
                                    @endphp

                                    @if($start > 1)
                                        <li class="page-item"><a class="page-link" href="{{ $projects->url(1) }}">1</a></li>
                                        @if($start > 2)
                                            <li class="page-item disabled"><span class="page-link">...</span></li>
                                        @endif
                                    @endif

                                    @for($page = $start; $page <= $end; $page++)
                                        @if ($page == $projects->currentPage())
                                            <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                                        @else
                                            <li class="page-item"><a class="page-link" href="{{ $projects->url($page) }}">{{ $page }}</a></li>
                                        @endif
                                    @endfor

                                    @if($end < $projects->lastPage())
                                        @if($end < $projects->lastPage() - 1)
                                            <li class="page-item disabled"><span class="page-link">...</span></li>
                                        @endif
                                        <li class="page-item"><a class="page-link" href="{{ $projects->url($projects->lastPage()) }}">{{ $projects->lastPage() }}</a></li>
                                    @endif

                                    {{-- Next Page Link --}}
                                    @if ($projects->hasMorePages())
                                        <li class="page-item"><a class="page-link" href="{{ $projects->nextPageUrl() }}">Next</a></li>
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

@push('scripts')
<script>
    // Select all functionality
    document.getElementById('select-all').addEventListener('change', function() {
        const checkboxes = document.querySelectorAll('.project-checkbox');
        checkboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
    });

    // Auto-submit filter form on change
    document.querySelectorAll('#filter-form select').forEach(select => {
        select.addEventListener('change', function() {
            document.getElementById('filter-form').submit();
        });
    });

    // Search input with debounce
    let searchTimeout;
    document.getElementById('search-input').addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            document.getElementById('filter-form').submit();
        }, 500);
    });
</script>
@endpush
@endsection
