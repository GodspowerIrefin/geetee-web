<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th width="60">
                    <input type="checkbox" id="select-all" class="form-check-input">
                </th>
                <th width="80">Logo</th>
                <th>
                    <a href="#" class="sortable text-decoration-none text-dark" data-sort="organization_name">
                        Organization
                        @if(request('sort') === 'organization_name')
                            <i class="fas fa-sort-{{ request('direction', 'desc') === 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fas fa-sort text-muted"></i>
                        @endif
                    </a>
                </th>
                <th width="120">
                    <a href="#" class="sortable text-decoration-none text-dark" data-sort="partnership_type">
                        Type
                        @if(request('sort') === 'partnership_type')
                            <i class="fas fa-sort-{{ request('direction', 'desc') === 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fas fa-sort text-muted"></i>
                        @endif
                    </a>
                </th>
                <th width="120">Contact</th>
                <th width="100">
                    <a href="#" class="sortable text-decoration-none text-dark" data-sort="status">
                        Status
                        @if(request('sort') === 'status')
                            <i class="fas fa-sort-{{ request('direction', 'desc') === 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fas fa-sort text-muted"></i>
                        @endif
                    </a>
                </th>
                <th width="100">
                    <a href="#" class="sortable text-decoration-none text-dark" data-sort="is_approved">
                        Approval
                        @if(request('sort') === 'is_approved')
                            <i class="fas fa-sort-{{ request('direction', 'desc') === 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fas fa-sort text-muted"></i>
                        @endif
                    </a>
                </th>
                <th width="80">
                    <a href="#" class="sortable text-decoration-none text-dark" data-sort="featured">
                        Featured
                        @if(request('sort') === 'featured')
                            <i class="fas fa-sort-{{ request('direction', 'desc') === 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fas fa-sort text-muted"></i>
                        @endif
                    </a>
                </th>
                <th width="120">
                    <a href="#" class="sortable text-decoration-none text-dark" data-sort="created_at">
                        Created
                        @if(request('sort') === 'created_at')
                            <i class="fas fa-sort-{{ request('direction', 'desc') === 'asc' ? 'up' : 'down' }}"></i>
                        @else
                            <i class="fas fa-sort text-muted"></i>
                        @endif
                    </a>
                </th>
                <th width="150">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($partners as $partner)
                <tr data-id="{{ $partner->id }}">
                    <td>
                        <input type="checkbox" name="selected_partners[]" value="{{ $partner->id }}" class="form-check-input partner-checkbox">
                    </td>
                    <td>
                        @if($partner->logo)
                            @php
                                // Check if it's a placeholder URL (starts with http)
                                $logoUrl = str_starts_with($partner->logo, 'http') 
                                    ? $partner->logo 
                                    : Storage::url($partner->logo);
                            @endphp
                            <img src="{{ $logoUrl }}" 
                                 alt="{{ $partner->organization_name ?? $partner->name }}" 
                                 class="img-thumbnail" 
                                 style="width: 60px; height: 60px; object-fit: cover;">
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center" 
                                 style="width: 60px; height: 60px; border-radius: 4px;">
                                <i class="fas fa-building text-muted"></i>
                            </div>
                        @endif
                    </td>
                    <td>
                        <div>
                            <a href="{{ route('admin.partners.show', $partner) }}" class="text-decoration-none font-weight-bold">
                                {{ Str::limit($partner->organization_name ?? $partner->name, 50) }}
                            </a>
                            @if($partner->contact_person)
                                <br><small class="text-muted">Contact: {{ $partner->contact_person }}</small>
                            @endif
                        </div>
                    </td>
                    <td>
                        @if($partner->partnership_type)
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
                        @else
                            <span class="badge bg-secondary">Not Set</span>
                        @endif
                    </td>
                    <td>
                        @if($partner->email)
                            <small class="text-muted d-block">{{ $partner->email }}</small>
                        @endif
                        @if($partner->phone)
                            <small class="text-muted d-block">{{ $partner->phone }}</small>
                        @endif
                    </td>
                    <td>
                        <div class="dropdown">
                            <button class="btn btn-sm dropdown-toggle status-btn 
                                @if($partner->status == 'active') btn-success
                                @else btn-secondary @endif" 
                                type="button" data-toggle="dropdown">
                                {{ ucfirst($partner->status) }}
                            </button>
                            <div class="dropdown-menu">
                                @if($partner->status != 'active')
                                    <a class="dropdown-item status-change" href="#" data-id="{{ $partner->id }}" data-status="active">
                                        <i class="fas fa-check text-success"></i> Activate
                                    </a>
                                @endif
                                @if($partner->status != 'inactive')
                                    <a class="dropdown-item status-change" href="#" data-id="{{ $partner->id }}" data-status="inactive">
                                        <i class="fas fa-times text-secondary"></i> Deactivate
                                    </a>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="dropdown">
                            <button class="btn btn-sm dropdown-toggle approval-btn 
                                @if($partner->is_approved) btn-success
                                @else btn-warning @endif" 
                                type="button" data-toggle="dropdown">
                                {{ $partner->is_approved ? 'Approved' : 'Pending' }}
                            </button>
                            <div class="dropdown-menu">
                                @if(!$partner->is_approved)
                                    <a class="dropdown-item approval-change" href="#" data-id="{{ $partner->id }}" data-approved="1">
                                        <i class="fas fa-check text-success"></i> Approve
                                    </a>
                                @endif
                                @if($partner->is_approved)
                                    <a class="dropdown-item approval-change" href="#" data-id="{{ $partner->id }}" data-approved="0">
                                        <i class="fas fa-clock text-warning"></i> Mark Pending
                                    </a>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td>
                        <button type="button" class="btn btn-sm btn-{{ $partner->featured ? 'warning' : 'outline-secondary' }} toggle-featured" 
                                data-id="{{ $partner->id }}" title="{{ $partner->featured ? 'Remove from Featured' : 'Mark as Featured' }}">
                            <i class="fas fa-star"></i>
                        </button>
                    </td>
                    <td>
                        <small class="text-muted">
                            {{ $partner->created_at->format('M d, Y') }}<br>
                            {{ $partner->created_at->format('H:i') }}
                        </small>
                    </td>
                    <td>
                        <div class="btn-group" role="group">
                            <a href="{{ route('admin.partners.show', $partner) }}" 
                               class="btn btn-sm btn-info" 
                               title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.partners.edit', $partner) }}" 
                               class="btn btn-sm btn-warning" 
                               title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button type="button" class="btn btn-sm btn-{{ $partner->status === 'active' ? 'secondary' : 'success' }} toggle-status" 
                                    data-id="{{ $partner->id }}" 
                                    title="{{ $partner->status === 'active' ? 'Deactivate' : 'Activate' }}">
                                <i class="fas fa-{{ $partner->status === 'active' ? 'eye-slash' : 'eye' }}"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-danger delete-partner" data-id="{{ $partner->id }}" title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center py-4">
                        <div class="empty-state">
                            <i class="fas fa-handshake fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No partners found</h5>
                            <p class="text-muted">Create your first partner to get started.</p>
                            <a href="{{ route('admin.partners.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Create Partner
                            </a>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($partners->hasPages())
    <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
        <div>
            <small class="text-muted fw-medium">
                Showing <span class="text-dark">{{ $partners->firstItem() }}</span> to <span class="text-dark">{{ $partners->lastItem() }}</span> 
                of <span class="text-dark">{{ $partners->total() }}</span> results
            </small>
        </div>
        <div class="pagination-wrapper">
            <nav aria-label="Partners pagination">
                <ul class="pagination pagination-sm mb-0">
                    {{-- Previous Page Link --}}
                    @if ($partners->onFirstPage())
                        <li class="page-item disabled">
                            <span class="page-link">
                                <i class="fas fa-chevron-left"></i>
                                <span class="sr-only">Previous</span>
                            </span>
                        </li>
                    @else
                        <li class="page-item">
                            <a class="page-link" href="{{ $partners->previousPageUrl() }}" rel="prev">
                                <i class="fas fa-chevron-left"></i>
                                <span class="sr-only">Previous</span>
                            </a>
                        </li>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach ($partners->getUrlRange(1, $partners->lastPage()) as $page => $url)
                        @if ($page == $partners->currentPage())
                            <li class="page-item active">
                                <span class="page-link">{{ $page }}</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($partners->hasMorePages())
                        <li class="page-item">
                            <a class="page-link" href="{{ $partners->nextPageUrl() }}" rel="next">
                                <i class="fas fa-chevron-right"></i>
                                <span class="sr-only">Next</span>
                            </a>
                        </li>
                    @else
                        <li class="page-item disabled">
                            <span class="page-link">
                                <i class="fas fa-chevron-right"></i>
                                <span class="sr-only">Next</span>
                            </span>
                        </li>
                    @endif
                </ul>
            </nav>
        </div>
    </div>
@endif