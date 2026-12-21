<div class="card-body p-0">
    @if($galleries->count() > 0)
        <!-- Gallery Grid -->
        <div class="row p-3">
            @foreach($galleries as $gallery)
                <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                    <div class="card h-100 shadow-sm">
                        <!-- Image -->
                        <div class="position-relative">
                            @if($gallery->image)
                                <img src="{{ Storage::url($gallery->image) }}" 
                                     alt="{{ $gallery->title }}" 
                                     class="card-img-top" 
                                     style="height: 200px; object-fit: cover;">
                            @else
                                <div class="card-img-top d-flex align-items-center justify-content-center bg-light" 
                                     style="height: 200px;">
                                    <i class="fas fa-image fa-3x text-muted"></i>
                                </div>
                            @endif
                            
                            <!-- Status Badge -->
                            <span class="badge bg-{{ $gallery->status == 'active' ? 'success' : 'secondary' }} position-absolute" 
                                  style="top: 10px; right: 10px;">
                                {{ ucfirst($gallery->status) }}
                            </span>
                            
                            <!-- Sort Order Badge -->
                            @if($gallery->sort_order)
                                <span class="badge bg-info position-absolute" 
                                      style="top: 10px; left: 10px;">
                                    #{{ $gallery->sort_order }}
                                </span>
                            @endif
                        </div>
                        
                        <!-- Card Body -->
                        <div class="card-body d-flex flex-column">
                            <h6 class="card-title mb-2">{{ $gallery->title ?: 'Untitled' }}</h6>
                            
                            @if($gallery->description)
                                <p class="card-text text-muted small mb-2" style="flex-grow: 1;">
                                    {{ Str::limit($gallery->description, 80) }}
                                </p>
                            @endif
                            
                            @if($gallery->category)
                                <div class="mb-2">
                                    <span class="badge bg-primary">{{ $gallery->category }}</span>
                                </div>
                            @endif
                            
                            @if($gallery->event)
                                <div class="mb-2">
                                    <small class="text-muted">
                                        <i class="fas fa-calendar-alt"></i> {{ $gallery->event->title }}
                                        <br>
                                        <span class="text-info">{{ $gallery->event->formatted_date }}</span>
                                    </small>
                                </div>
                            @endif
                            
                            <div class="text-muted small mb-3">
                                <i class="fas fa-calendar"></i> {{ $gallery->created_at->format('M d, Y') }}
                            </div>
                            
                            <!-- Action Buttons -->
                            <div class="btn-group btn-group-sm w-100" role="group">
                                <a href="{{ route('admin.galleries.show', $gallery) }}" 
                                   class="btn btn-info" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.galleries.edit', $gallery) }}" 
                                   class="btn btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" 
                                        class="btn btn-{{ $gallery->status == 'active' ? 'secondary' : 'success' }} toggle-status" 
                                        data-url="{{ route('admin.galleries.update', $gallery) }}" 
                                        data-status="{{ $gallery->status }}" 
                                        title="{{ $gallery->status == 'active' ? 'Deactivate' : 'Activate' }}">
                                    <i class="fas fa-{{ $gallery->status == 'active' ? 'eye-slash' : 'eye' }}"></i>
                                </button>
                                <button type="button" 
                                        class="btn btn-danger delete-gallery" 
                                        data-url="{{ route('admin.galleries.destroy', $gallery) }}" 
                                        title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <!-- Pagination -->
        @if($galleries->hasPages())
            <div class="card-footer">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="text-muted">
                        Showing {{ $galleries->firstItem() }} to {{ $galleries->lastItem() }} of {{ $galleries->total() }} results
                    </div>
                    <nav aria-label="Pagination Navigation">
                        <ul class="pagination mb-0">
                            {{-- Previous Page Link --}}
                            @if ($galleries->onFirstPage())
                                <li class="page-item disabled"><span class="page-link">Previous</span></li>
                            @else
                                <li class="page-item"><a class="page-link" href="{{ $galleries->previousPageUrl() }}" rel="prev">Previous</a></li>
                            @endif

                            {{-- Pagination Elements --}}
                            @php
                                $start = max($galleries->currentPage() - 2, 1);
                                $end = min($start + 4, $galleries->lastPage());
                                $start = max($end - 4, 1);
                            @endphp

                            @if($start > 1)
                                <li class="page-item"><a class="page-link" href="{{ $galleries->url(1) }}">1</a></li>
                                @if($start > 2)
                                    <li class="page-item disabled"><span class="page-link">...</span></li>
                                @endif
                            @endif

                            @for ($i = $start; $i <= $end; $i++)
                                @if ($i == $galleries->currentPage())
                                    <li class="page-item active"><span class="page-link">{{ $i }}</span></li>
                                @else
                                    <li class="page-item"><a class="page-link" href="{{ $galleries->url($i) }}">{{ $i }}</a></li>
                                @endif
                            @endfor

                            @if($end < $galleries->lastPage())
                                @if($end < $galleries->lastPage() - 1)
                                    <li class="page-item disabled"><span class="page-link">...</span></li>
                                @endif
                                <li class="page-item"><a class="page-link" href="{{ $galleries->url($galleries->lastPage()) }}">{{ $galleries->lastPage() }}</a></li>
                            @endif

                            {{-- Next Page Link --}}
                            @if ($galleries->hasMorePages())
                                <li class="page-item"><a class="page-link" href="{{ $galleries->nextPageUrl() }}" rel="next">Next</a></li>
                            @else
                                <li class="page-item disabled"><span class="page-link">Next</span></li>
                            @endif
                        </ul>
                    </nav>
                </div>
            </div>
        @endif
    @else
        <!-- Empty State -->
        <div class="text-center py-5">
            <div class="mb-4">
                <i class="fas fa-images fa-4x text-muted"></i>
            </div>
            <h4 class="text-muted">No Gallery Images Found</h4>
            <p class="text-muted mb-4">
                @if(request()->filled(['search', 'status', 'category']))
                    No images match your current filters. Try adjusting your search criteria.
                @else
                    Start building your gallery by adding your first image.
                @endif
            </p>
            <div>
                @if(request()->filled(['search', 'status', 'category']))
                    <a href="{{ route('admin.galleries.index') }}" class="btn btn-secondary mr-2">
                        <i class="fas fa-times"></i> Clear Filters
                    </a>
                @endif
                <a href="{{ route('admin.galleries.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add First Image
                </a>
            </div>
        </div>
    @endif
</div>

<style>
.bgprimary {
    color: #007bff;
    border: 1px solid #007bff;
    background-color: transparent;
}

.card {
    transition: transform 0.2s ease-in-out;
}

.card:hover {
    transform: translateY(-2px);
}

.btn-group-sm > .btn, .btn-sm {
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
}

.position-relative {
    position: relative;
}

.position-absolute {
    position: absolute;
}
</style>