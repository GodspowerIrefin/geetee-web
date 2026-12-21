<div class="table-responsive">
    <table class="table table-bordered" id="eventsTable">
        <thead>
            <tr>
                <th width="30">
                    <input type="checkbox" id="selectAll">
                </th>
                <th>
                    <a href="#" class="sortable" data-sort="id">
                        ID
                        <i class="fas fa-sort"></i>
                    </a>
                </th>
                <th>
                    <a href="#" class="sortable" data-sort="title">
                        Title
                        <i class="fas fa-sort"></i>
                    </a>
                </th>
                <th>
                    <a href="#" class="sortable" data-sort="event_date">
                        Date
                        <i class="fas fa-sort"></i>
                    </a>
                </th>
                <th>Location</th>
                <th>Status</th>
                <th>Active</th>
                <th width="150">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($events as $event)
                <tr>
                    <td>
                        <input type="checkbox" class="event-checkbox" value="{{ $event->id }}">
                    </td>
                    <td>{{ $event->id }}</td>
                    <td>
                        <strong>{{ $event->title }}</strong>
                        @if($event->short_description)
                            <br><small class="text-muted">{{ Str::limit($event->short_description, 50) }}</small>
                        @endif
                    </td>
                    <td>
                        {{ $event->event_date->format('M d, Y') }}<br>
                        <small class="text-muted">{{ $event->event_date->format('h:i A') }}</small>
                    </td>
                    <td>{{ $event->location }}</td>
                    <td>
                        <span class="badge bg-{{ $event->status === 'upcoming' ? 'primary' : ($event->status === 'ongoing' ? 'success' : ($event->status === 'completed' ? 'secondary' : 'danger')) }}">
                            {{ ucfirst($event->status) }}
                        </span>
                    </td>
                    <td>
                        <form action="{{ route('admin.events.toggle-status', $event) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-sm {{ $event->is_active ? 'btn-success' : 'btn-secondary' }}" title="Toggle Status">
                                <i class="fas {{ $event->is_active ? 'fa-check' : 'fa-times' }}"></i>
                                {{ $event->is_active ? 'Active' : 'Inactive' }}
                            </button>
                        </form>
                    </td>
                    <td>
                        <div class="btn-group" role="group">
                            <a href="{{ route('admin.events.show', $event) }}" class="btn btn-sm btn-info" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-sm btn-primary" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.events.duplicate', $event) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-secondary" title="Duplicate">
                                    <i class="fas fa-copy"></i>
                                </button>
                            </form>
                            <form action="{{ route('admin.events.destroy', $event) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this event?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center text-muted py-4">
                        <i class="fas fa-calendar-times fa-3x mb-3 text-muted"></i><br>
                        No events found. <a href="{{ route('admin.events.create') }}">Create your first event</a>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($events->hasPages())
    <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
        <div>
            <small class="text-muted fw-medium">
                Showing <span class="text-dark">{{ $events->firstItem() }}</span> to <span class="text-dark">{{ $events->lastItem() }}</span> 
                of <span class="text-dark">{{ $events->total() }}</span> results
            </small>
        </div>
        <div class="pagination-wrapper">
            <nav aria-label="Events pagination">
                <ul class="pagination pagination-sm mb-0">
                    {{-- Previous Page Link --}}
                    @if ($events->onFirstPage())
                        <li class="page-item disabled">
                            <span class="page-link">
                                <i class="fas fa-chevron-left"></i>
                                <span class="sr-only">Previous</span>
                            </span>
                        </li>
                    @else
                        <li class="page-item">
                            <a class="page-link" href="{{ $events->previousPageUrl() }}" rel="prev">
                                <i class="fas fa-chevron-left"></i>
                                <span class="sr-only">Previous</span>
                            </a>
                        </li>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach ($events->getUrlRange(1, $events->lastPage()) as $page => $url)
                        @if ($page == $events->currentPage())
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
                    @if ($events->hasMorePages())
                        <li class="page-item">
                            <a class="page-link" href="{{ $events->nextPageUrl() }}" rel="next">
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