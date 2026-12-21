<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th width="50">
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input" id="selectAll">
                        <label class="custom-control-label" for="selectAll"></label>
                    </div>
                </th>
                <th>Subscriber</th>
                <th>Status</th>
                <th>Verification</th>
                <th>Subscribed</th>
                <th>Last Activity</th>
                <th width="120">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($newsletters as $newsletter)
                <tr>
                    <td>
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input subscriber-checkbox" 
                                   id="subscriber{{ $newsletter->id }}" value="{{ $newsletter->id }}">
                            <label class="custom-control-label" for="subscriber{{ $newsletter->id }}"></label>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="avatar-sm bg-primary rounded-circle d-flex align-items-center justify-content-center me-3">
                                <i class="fas fa-user text-white"></i>
                            </div>
                            <div>
                                <h6 class="mb-0">{{ $newsletter->name ?: 'N/A' }}</h6>
                                <small class="text-muted">{{ $newsletter->email }}</small>
                                @if($newsletter->phone)
                                    <br><small class="text-muted"><i class="fas fa-phone fa-xs"></i> {{ $newsletter->phone }}</small>
                                @endif
                                @if($newsletter->location)
                                    <br><small class="text-muted"><i class="fas fa-map-marker-alt fa-xs"></i> {{ $newsletter->location }}</small>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td>
                        @if($newsletter->status === 'active')
                            <span class="badge bg-success">Active</span>
                        @elseif($newsletter->status === 'inactive')
                            <span class="badge bg-secondary">Inactive</span>
                        @else
                            <span class="badge bg-warning">Unsubscribed</span>
                        @endif
                        
                        <div class="mt-1">
                            <div class="custom-control custom-switch custom-switch-sm">
                                <input type="checkbox" class="custom-control-input" 
                                       id="statusSwitch{{ $newsletter->id }}" 
                                       {{ $newsletter->status === 'active' ? 'checked' : '' }}
                                       onchange="toggleStatus({{ $newsletter->id }})">
                                <label class="custom-control-label" for="statusSwitch{{ $newsletter->id }}"></label>
                            </div>
                        </div>
                    </td>
                    <td>
                        @if($newsletter->is_verified)
                            <span class="badge bg-success"><i class="fas fa-check"></i> Verified</span>
                        @else
                            <span class="badge bg-warning"><i class="fas fa-clock"></i> Unverified</span>
                            <br>
                            <button type="button" class="btn btn-sm btn-primary mt-1" 
                                    onclick="verifySubscriber({{ $newsletter->id }})">
                                <i class="fas fa-check"></i> Verify
                            </button>
                        @endif
                    </td>
                    <td>
                        <small>{{ $newsletter->created_at->format('M d, Y') }}</small>
                        <br>
                        <small class="text-muted">{{ $newsletter->created_at->format('h:i A') }}</small>
                    </td>
                    <td>
                        @if($newsletter->last_activity_at)
                            <small>{{ $newsletter->last_activity_at->format('M d, Y') }}</small>
                            <br>
                            <small class="text-muted">{{ $newsletter->last_activity_at->diffForHumans() }}</small>
                        @else
                            <small class="text-muted">Never</small>
                        @endif
                    </td>
                    <td>
                        <div class="btn-group" role="group">
                            <a href="{{ route('admin.newsletters.show', $newsletter) }}" 
                               class="btn btn-sm btn-info" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.newsletters.edit', $newsletter) }}" 
                               class="btn btn-sm btn-primary" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button type="button" class="btn btn-sm btn-danger" 
                                    onclick="deleteNewsletter({{ $newsletter->id }})" title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center py-4">
                        <div class="empty-state">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No subscribers found</h5>
                            <p class="text-muted">No newsletter subscribers match your current filters.</p>
                            <a href="{{ route('admin.newsletters.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Add First Subscriber
                            </a>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($newsletters->hasPages())
    <div class="d-flex justify-content-between align-items-center mt-3">
        <div class="text-muted">
            Showing {{ $newsletters->firstItem() }} to {{ $newsletters->lastItem() }} of {{ $newsletters->total() }} results
        </div>
        <nav aria-label="Pagination Navigation">
            <ul class="pagination mb-0">
                {{-- Previous Page Link --}}
                @if ($newsletters->onFirstPage())
                    <li class="page-item disabled"><span class="page-link">Previous</span></li>
                @else
                    <li class="page-item"><a class="page-link" href="{{ $newsletters->previousPageUrl() }}" rel="prev">Previous</a></li>
                @endif

                {{-- Pagination Elements --}}
                @php
                    $start = max($newsletters->currentPage() - 2, 1);
                    $end = min($start + 4, $newsletters->lastPage());
                    $start = max($end - 4, 1);
                @endphp

                @if($start > 1)
                    <li class="page-item"><a class="page-link" href="{{ $newsletters->url(1) }}">1</a></li>
                    @if($start > 2)
                        <li class="page-item disabled"><span class="page-link">...</span></li>
                    @endif
                @endif

                @for ($i = $start; $i <= $end; $i++)
                    @if ($i == $newsletters->currentPage())
                        <li class="page-item active"><span class="page-link">{{ $i }}</span></li>
                    @else
                        <li class="page-item"><a class="page-link" href="{{ $newsletters->url($i) }}">{{ $i }}</a></li>
                    @endif
                @endfor

                @if($end < $newsletters->lastPage())
                    @if($end < $newsletters->lastPage() - 1)
                        <li class="page-item disabled"><span class="page-link">...</span></li>
                    @endif
                    <li class="page-item"><a class="page-link" href="{{ $newsletters->url($newsletters->lastPage()) }}">{{ $newsletters->lastPage() }}</a></li>
                @endif

                {{-- Next Page Link --}}
                @if ($newsletters->hasMorePages())
                    <li class="page-item"><a class="page-link" href="{{ $newsletters->nextPageUrl() }}" rel="next">Next</a></li>
                @else
                    <li class="page-item disabled"><span class="page-link">Next</span></li>
                @endif
            </ul>
        </nav>
    </div>
@endif