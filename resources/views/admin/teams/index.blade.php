@extends('layouts.admin')

@section('title', 'Team Management')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Team Management</h3>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.teams.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add Team Member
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
                                        <label for="search-input" class="form-label text-muted small mb-1">Search Team Members</label>
                                        <input type="text" name="search" id="search-input" class="form-control" 
                                               placeholder="Search by name, position..." value="{{ request('search') }}">
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <label for="department-filter" class="form-label text-muted small mb-1">Department</label>
                                        <select name="department" id="department-filter" class="form-control">
                                            <option value="">All Departments</option>
                                            <option value="management" {{ request('department') == 'management' ? 'selected' : '' }}>Management</option>
                                            <option value="development" {{ request('department') == 'development' ? 'selected' : '' }}>Development</option>
                                            <option value="design" {{ request('department') == 'design' ? 'selected' : '' }}>Design</option>
                                            <option value="marketing" {{ request('department') == 'marketing' ? 'selected' : '' }}>Marketing</option>
                                            <option value="sales" {{ request('department') == 'sales' ? 'selected' : '' }}>Sales</option>
                                            <option value="support" {{ request('department') == 'support' ? 'selected' : '' }}>Support</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <label for="status-filter" class="form-label text-muted small mb-1">Status</label>
                                        <select name="is_active" id="status-filter" class="form-control">
                                            <option value="">All Status</option>
                                            <option value="1" {{ request('is_active') == '1' ? 'selected' : '' }}>Active</option>
                                            <option value="0" {{ request('is_active') == '0' ? 'selected' : '' }}>Inactive</option>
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

                    <!-- Team Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th width="5%">
                                        <input type="checkbox" id="select-all" class="form-check-input">
                                    </th>
                                    <th width="10%">Photo</th>
                                    <th width="20%">Name</th>
                                    <th width="15%">Position</th>
                                    <th width="15%">Department</th>
                                    <th width="15%">Email</th>
                                    <th width="10%">Status</th>
                                    <th width="10%">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($teams as $team)
                                    <tr>
                                        <td>
                                            <input type="checkbox" name="selected_teams[]" value="{{ $team->id }}" class="form-check-input team-checkbox">
                                        </td>
                                        <td>
                                            @if($team->photo)
                                                <img src="{{ asset('storage/' . $team->photo) }}" alt="{{ $team->name }}" class="img-thumbnail rounded-circle" style="width: 50px; height: 50px; object-fit: cover;">
                                            @else
                                                <div class="bg-light d-flex align-items-center justify-content-center rounded-circle" style="width: 50px; height: 50px;">
                                                    <i class="fas fa-user text-muted"></i>
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            <div>
                                                <strong>{{ $team->name }}</strong>
                                                @if($team->is_featured)
                                                    <span class="badge bg-warning text-dark ms-1">Featured</span>
                                                @endif
                                            </div>
                                            <small class="text-muted">{{ Str::limit($team->short_bio, 50) }}</small>
                                        </td>
                                        <td>{{ $team->position }}</td>
                                        <td>
                                            @if($team->department)
                                                <span class="badge bg-info">{{ ucfirst($team->department) }}</span>
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($team->email)
                                                <a href="mailto:{{ $team->email }}" class="text-decoration-none">{{ $team->email }}</a>
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($team->is_active)
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-secondary">Inactive</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('admin.teams.show', $team) }}" class="btn btn-sm btn-outline-info" title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.teams.edit', $team) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('admin.teams.destroy', $team) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this team member?')">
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
                                        <td colspan="8" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="fas fa-users fa-3x mb-3"></i>
                                                <h5>No team members found</h5>
                                                <p>Start by adding your first team member.</p>
                                                <a href="{{ route('admin.teams.create') }}" class="btn btn-primary">
                                                    <i class="fas fa-plus"></i> Add Team Member
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($teams->hasPages())
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <div class="text-muted">
                                Showing {{ $teams->firstItem() }} to {{ $teams->lastItem() }} of {{ $teams->total() }} results
                            </div>
                            <nav aria-label="Team pagination">
                                <ul class="pagination pagination-sm mb-0">
                                    {{-- Previous Page Link --}}
                                    @if ($teams->onFirstPage())
                                        <li class="page-item disabled"><span class="page-link">Previous</span></li>
                                    @else
                                        <li class="page-item"><a class="page-link" href="{{ $teams->previousPageUrl() }}">Previous</a></li>
                                    @endif

                                    {{-- Pagination Elements --}}
                                    @php
                                        $start = max(1, $teams->currentPage() - 2);
                                        $end = min($teams->lastPage(), $teams->currentPage() + 2);
                                    @endphp

                                    @if($start > 1)
                                        <li class="page-item"><a class="page-link" href="{{ $teams->url(1) }}">1</a></li>
                                        @if($start > 2)
                                            <li class="page-item disabled"><span class="page-link">...</span></li>
                                        @endif
                                    @endif

                                    @for($page = $start; $page <= $end; $page++)
                                        @if ($page == $teams->currentPage())
                                            <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                                        @else
                                            <li class="page-item"><a class="page-link" href="{{ $teams->url($page) }}">{{ $page }}</a></li>
                                        @endif
                                    @endfor

                                    @if($end < $teams->lastPage())
                                        @if($end < $teams->lastPage() - 1)
                                            <li class="page-item disabled"><span class="page-link">...</span></li>
                                        @endif
                                        <li class="page-item"><a class="page-link" href="{{ $teams->url($teams->lastPage()) }}">{{ $teams->lastPage() }}</a></li>
                                    @endif

                                    {{-- Next Page Link --}}
                                    @if ($teams->hasMorePages())
                                        <li class="page-item"><a class="page-link" href="{{ $teams->nextPageUrl() }}">Next</a></li>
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
        const checkboxes = document.querySelectorAll('.team-checkbox');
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