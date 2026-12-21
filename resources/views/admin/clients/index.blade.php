@extends('layouts.admin')

@section('title', 'Clients Management')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Clients Management</h3>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.clients.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add Client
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
                                        <label for="search-input" class="form-label text-muted small mb-1">Search Clients</label>
                                        <input type="text" name="search" id="search-input" class="form-control" 
                                               placeholder="Search by name, company..." value="{{ request('search') }}">
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <label for="industry-filter" class="form-label text-muted small mb-1">Industry</label>
                                        <select name="industry" id="industry-filter" class="form-control">
                                            <option value="">All Industries</option>
                                            <option value="technology" {{ request('industry') == 'technology' ? 'selected' : '' }}>Technology</option>
                                            <option value="healthcare" {{ request('industry') == 'healthcare' ? 'selected' : '' }}>Healthcare</option>
                                            <option value="finance" {{ request('industry') == 'finance' ? 'selected' : '' }}>Finance</option>
                                            <option value="education" {{ request('industry') == 'education' ? 'selected' : '' }}>Education</option>
                                            <option value="retail" {{ request('industry') == 'retail' ? 'selected' : '' }}>Retail</option>
                                            <option value="manufacturing" {{ request('industry') == 'manufacturing' ? 'selected' : '' }}>Manufacturing</option>
                                            <option value="other" {{ request('industry') == 'other' ? 'selected' : '' }}>Other</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <label for="status-filter" class="form-label text-muted small mb-1">Status</label>
                                        <select name="status" id="status-filter" class="form-control">
                                            <option value="">All Status</option>
                                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                            <option value="prospect" {{ request('status') == 'prospect' ? 'selected' : '' }}>Prospect</option>
                                            <option value="former" {{ request('status') == 'former' ? 'selected' : '' }}>Former</option>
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

                    <!-- Clients Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th width="5%">
                                        <input type="checkbox" id="select-all" class="form-check-input">
                                    </th>
                                    <th width="10%">Logo</th>
                                    <th width="20%">Client</th>
                                    <th width="15%">Company</th>
                                    <th width="10%">Industry</th>
                                    <th width="10%">Status</th>
                                    <th width="15%">Contact</th>
                                    <th width="10%">Partnership</th>
                                    <th width="5%">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($clients as $client)
                                    <tr>
                                        <td>
                                            <input type="checkbox" name="selected_clients[]" value="{{ $client->id }}" class="form-check-input client-checkbox">
                                        </td>
                                        <td>
                                            @if($client->logo)
                                                <img src="{{ asset('storage/' . $client->logo) }}" alt="{{ $client->name }}" class="img-thumbnail" style="width: 50px; height: 50px; object-fit: cover;">
                                            @else
                                                <div class="bg-light d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                                    <i class="fas fa-building text-muted"></i>
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            <div>
                                                <strong>{{ $client->name }}</strong>
                                                @if($client->is_featured)
                                                    <span class="badge bg-warning text-dark ms-1">Featured</span>
                                                @endif
                                            </div>
                                            <small class="text-muted">{{ Str::limit($client->description, 50) }}</small>
                                        </td>
                                        <td>
                                            @if($client->company_name)
                                                {{ $client->company_name }}
                                                @if($client->website)
                                                    <br><a href="{{ $client->website }}" target="_blank" class="text-decoration-none small">
                                                        <i class="fas fa-external-link-alt"></i> Website
                                                    </a>
                                                @endif
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($client->industry)
                                                <span class="badge bg-info">{{ ucfirst($client->industry) }}</span>
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td>
                                            @php
                                                $statusColors = [
                                                    'active' => 'success',
                                                    'inactive' => 'secondary',
                                                    'prospect' => 'warning',
                                                    'former' => 'danger'
                                                ];
                                                $color = $statusColors[$client->status] ?? 'secondary';
                                            @endphp
                                            <span class="badge bg-{{ $color }}">{{ ucfirst($client->status) }}</span>
                                        </td>
                                        <td>
                                            @if($client->contact_person)
                                                <div>{{ $client->contact_person }}</div>
                                                @if($client->contact_position)
                                                    <small class="text-muted">{{ $client->contact_position }}</small>
                                                @endif
                                                @if($client->contact_email)
                                                    <br><a href="mailto:{{ $client->contact_email }}" class="text-decoration-none small">{{ $client->contact_email }}</a>
                                                @endif
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($client->partnership_start_date)
                                                <small>{{ $client->partnership_start_date->format('M Y') }}</small>
                                                @if($client->partnership_end_date)
                                                    <br><small class="text-muted">to {{ $client->partnership_end_date->format('M Y') }}</small>
                                                @endif
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('admin.clients.show', $client) }}" class="btn btn-sm btn-outline-info" title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.clients.edit', $client) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('admin.clients.destroy', $client) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this client?')">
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
                                        <td colspan="9" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="fas fa-building fa-3x mb-3"></i>
                                                <h5>No clients found</h5>
                                                <p>Start by adding your first client.</p>
                                                <a href="{{ route('admin.clients.create') }}" class="btn btn-primary">
                                                    <i class="fas fa-plus"></i> Add Client
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($clients->hasPages())
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <div class="text-muted">
                                Showing {{ $clients->firstItem() }} to {{ $clients->lastItem() }} of {{ $clients->total() }} results
                            </div>
                            <nav aria-label="Pagination Navigation">
                                <ul class="pagination mb-0">
                                    {{-- Previous Page Link --}}
                                    @if ($clients->onFirstPage())
                                        <li class="page-item disabled"><span class="page-link">Previous</span></li>
                                    @else
                                        <li class="page-item"><a class="page-link" href="{{ $clients->previousPageUrl() }}" rel="prev">Previous</a></li>
                                    @endif

                                    {{-- Pagination Elements --}}
                                    @php
                                        $start = max($clients->currentPage() - 2, 1);
                                        $end = min($start + 4, $clients->lastPage());
                                        $start = max($end - 4, 1);
                                    @endphp

                                    @if($start > 1)
                                        <li class="page-item"><a class="page-link" href="{{ $clients->url(1) }}">1</a></li>
                                        @if($start > 2)
                                            <li class="page-item disabled"><span class="page-link">...</span></li>
                                        @endif
                                    @endif

                                    @for ($i = $start; $i <= $end; $i++)
                                        @if ($i == $clients->currentPage())
                                            <li class="page-item active"><span class="page-link">{{ $i }}</span></li>
                                        @else
                                            <li class="page-item"><a class="page-link" href="{{ $clients->url($i) }}">{{ $i }}</a></li>
                                        @endif
                                    @endfor

                                    @if($end < $clients->lastPage())
                                        @if($end < $clients->lastPage() - 1)
                                            <li class="page-item disabled"><span class="page-link">...</span></li>
                                        @endif
                                        <li class="page-item"><a class="page-link" href="{{ $clients->url($clients->lastPage()) }}">{{ $clients->lastPage() }}</a></li>
                                    @endif

                                    {{-- Next Page Link --}}
                                    @if ($clients->hasMorePages())
                                        <li class="page-item"><a class="page-link" href="{{ $clients->nextPageUrl() }}" rel="next">Next</a></li>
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
        const checkboxes = document.querySelectorAll('.client-checkbox');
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