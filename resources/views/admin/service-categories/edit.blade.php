@extends('layouts.admin')

@section('title', 'Edit Service Category')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Edit Service Category: {{ $serviceCategory->name }}</h3>
                    <div>
                        <a href="{{ route('admin.service-categories.show', $serviceCategory) }}" class="btn btn-info mr-2">
                            <i class="fas fa-eye"></i> View
                        </a>
                        <a href="{{ route('admin.service-categories.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Categories
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    <form action="{{ route('admin.service-categories.update', $serviceCategory) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="name" class="required">Category Name</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name', $serviceCategory->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="slug">Slug</label>
                                    <input type="text" class="form-control @error('slug') is-invalid @enderror" 
                                           id="slug" name="slug" value="{{ old('slug', $serviceCategory->slug) }}" 
                                           placeholder="Leave empty to auto-generate from name">
                                    @error('slug')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">URL-friendly version of the name. Leave empty to auto-generate.</small>
                                </div>

                                <div class="form-group">
                                    <label for="description">Description</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                              id="description" name="description" rows="4" 
                                              placeholder="Enter category description...">{{ old('description', $serviceCategory->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="icon">Icon Class</label>
                                    <input type="text" class="form-control @error('icon') is-invalid @enderror" 
                                           id="icon" name="icon" value="{{ old('icon', $serviceCategory->icon) }}" 
                                           placeholder="e.g., fas fa-cog">
                                    @error('icon')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">FontAwesome icon class (e.g., fas fa-cog)</small>
                                    @if($serviceCategory->icon)
                                        <div class="mt-2">
                                            <strong>Current Icon:</strong> <i class="{{ $serviceCategory->icon }}"></i> {{ $serviceCategory->icon }}
                                        </div>
                                    @endif
                                </div>

                                <div class="form-group">
                                    <label for="sort_order">Sort Order</label>
                                    <input type="number" class="form-control @error('sort_order') is-invalid @enderror" 
                                           id="sort_order" name="sort_order" value="{{ old('sort_order', $serviceCategory->sort_order) }}" min="0">
                                    @error('sort_order')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Lower numbers appear first</small>
                                </div>

                                <div class="form-group">
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input" id="status" name="status" 
                                               {{ old('status', $serviceCategory->status) ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="status">Active Status</label>
                                    </div>
                                    <small class="form-text text-muted">Enable to make this category visible</small>
                                </div>

                                <div class="card mt-3">
                                    <div class="card-header">
                                        <h6 class="card-title mb-0">Category Info</h6>
                                    </div>
                                    <div class="card-body">
                                        <p><strong>Services Count:</strong> {{ $serviceCategory->services()->count() }}</p>
                                        <p><strong>Created:</strong> {{ $serviceCategory->created_at->format('M d, Y H:i') }}</p>
                                        <p><strong>Updated:</strong> {{ $serviceCategory->updated_at->format('M d, Y H:i') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Category
                            </button>
                            <a href="{{ route('admin.service-categories.show', $serviceCategory) }}" class="btn btn-info ml-2">
                                <i class="fas fa-eye"></i> View Category
                            </a>
                            <a href="{{ route('admin.service-categories.index') }}" class="btn btn-secondary ml-2">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-generate slug from name only if slug is empty
    const nameInput = document.getElementById('name');
    const slugInput = document.getElementById('slug');
    const originalSlug = slugInput.value;
    
    nameInput.addEventListener('input', function() {
        if (!slugInput.value || (originalSlug && slugInput.value === originalSlug && slugInput.dataset.autoGenerated)) {
            const slug = this.value
                .toLowerCase()
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-+|-+$/g, '');
            slugInput.value = slug;
            slugInput.dataset.autoGenerated = 'true';
        }
    });
    
    slugInput.addEventListener('input', function() {
        if (this.value !== originalSlug) {
            delete this.dataset.autoGenerated;
        }
    });
});
</script>
@endsection