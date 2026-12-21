<div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th width="60">Image</th>
                <th>Title</th>
                <th>Category</th>
                <th>Description</th>
                <th width="100">Status</th>
                <th width="80">Order</th>
                <th width="120">Created</th>
                <th width="150">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($services as $service)
            <tr>
                <td>
                    @if($service->image)
                        <img src="{{ Storage::url($service->image) }}" 
                             alt="{{ $service->title }}" 
                             class="img-thumbnail" 
                             style="width: 50px; height: 50px; object-fit: cover;">
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center" 
                             style="width: 50px; height: 50px; border-radius: 4px;">
                            <i class="fas fa-image text-muted"></i>
                        </div>
                    @endif
                </td>
                <td>
                    <strong>{{ $service->title }}</strong>
                    @if($service->icon)
                        <i class="{{ $service->icon }} ml-2 text-primary"></i>
                    @endif
                </td>
                <td>
                    @if($service->categories && $service->categories->count() > 0)
                        @foreach($service->categories as $category)
                            <span class="badge bg-primary mr-1">{{ $category->name }}</span>
                        @endforeach
                    @else
                        <span class="badge bg-secondary">Uncategorized</span>
                    @endif
                </td>
                <td>
                    <div class="text-truncate" style="max-width: 300px;">
                        {{ $service->short_description ?: Str::limit(strip_tags($service->description), 100) }}
                    </div>
                </td>
                <td>
                    @if($service->status)
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-secondary">Inactive</span>
                    @endif
                </td>
                <td>
                    <span class="badge bg-info">{{ $service->sort_order ?? 0 }}</span>
                </td>
                <td>
                    <small class="text-muted">
                        {{ $service->created_at->format('M d, Y') }}
                    </small>
                </td>
                <td>
                    <div class="btn-group" role="group">
                        <a href="{{ route('admin.services.show', $service) }}" 
                           class="btn btn-sm btn-info" 
                           title="View">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('admin.services.edit', $service) }}" 
                           class="btn btn-sm btn-warning" 
                           title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.services.duplicate', $service) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-secondary" title="Duplicate">
                                <i class="fas fa-copy"></i>
                            </button>
                        </form>
                        <button type="button" 
                                class="btn btn-sm btn-danger delete-service" 
                                data-url="{{ route('admin.services.destroy', $service) }}"
                                title="Delete">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center py-4">
                    <div class="text-muted">
                        <i class="fas fa-inbox fa-3x mb-3"></i>
                        <p class="mb-0">No services found.</p>
                        <a href="{{ route('admin.services.create') }}" class="btn btn-primary btn-sm mt-2">
                            <i class="fas fa-plus"></i> Add First Service
                        </a>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($services->hasPages())
<div class="d-flex justify-content-between align-items-center mt-3">
    <div class="text-muted">
        Showing {{ $services->firstItem() }} to {{ $services->lastItem() }} of {{ $services->total() }} results
    </div>
    <div>
        {{ $services->links() }}
    </div>
</div>
@endif
