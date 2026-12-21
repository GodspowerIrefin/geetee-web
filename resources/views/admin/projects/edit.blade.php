@extends('layouts.admin')

@section('title', 'Edit Project')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Edit Project: {{ $project->title }}</h5>
        <div>
            <a href="{{ route('admin.projects.show', $project) }}" class="btn btn-info btn-sm me-2">
                <i class="fas fa-eye"></i> View
            </a>
            <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Back to Projects
            </a>
        </div>
    </div>

    <div class="card-body">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.projects.update', $project) }}" method="POST" enctype="multipart/form-data" id="projectForm">
            @csrf
            @method('PUT')
            
            <!-- Basic Information Section -->
            <div class="form-section mb-5">
                <h6 class="section-title mb-4">
                    <i class="fas fa-info-circle me-2 text-primary"></i>
                    Basic Information
                </h6>
                
                <div class="row">
                    <div class="col-md-6">
                        <!-- Title Field -->
                        <div class="mb-4">
                            <label for="title" class="form-label fw-bold">
                                <i class="fas fa-heading me-2 text-primary"></i>
                                Project Title <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="title" id="title" 
                                   class="form-control @error('title') is-invalid @enderror" 
                                   value="{{ old('title', $project->title) }}" placeholder="Enter project title..." required>
                            <div class="form-text">A clear and descriptive project title</div>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <!-- Client Name Field -->
                        <div class="mb-4">
                            <label for="client_name" class="form-label fw-bold">
                                <i class="fas fa-user-tie me-2 text-info"></i>
                                Client Name
                            </label>
                            <input type="text" name="client_name" id="client_name" 
                                   class="form-control @error('client_name') is-invalid @enderror" 
                                   value="{{ old('client_name', $project->client_name) }}" placeholder="Enter client name...">
                            <div class="form-text">Name of the client or organization</div>
                            @error('client_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <!-- Project Type Field -->
                        <div class="mb-4">
                            <label for="project_type" class="form-label fw-bold">
                                <i class="fas fa-tags me-2 text-warning"></i>
                                Project Type
                            </label>
                            <select name="project_type" id="project_type" class="form-select @error('project_type') is-invalid @enderror">
                                <option value="">Select Project Type</option>
                                <option value="web" {{ old('project_type', $project->project_type) === 'web' ? 'selected' : '' }}>Web Development</option>
                                <option value="mobile" {{ old('project_type', $project->project_type) === 'mobile' ? 'selected' : '' }}>Mobile App</option>
                                <option value="consulting" {{ old('project_type', $project->project_type) === 'consulting' ? 'selected' : '' }}>Consulting</option>
                                <option value="design" {{ old('project_type', $project->project_type) === 'design' ? 'selected' : '' }}>Design</option>
                                <option value="other" {{ old('project_type', $project->project_type) === 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                            <div class="form-text">Choose the project category</div>
                            @error('project_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <!-- Service Field -->
                        <div class="mb-4">
                            <label for="service_id" class="form-label fw-bold">
                                <i class="fas fa-briefcase me-2 text-primary"></i>
                                Service <span class="text-danger">*</span>
                            </label>
                            <select name="service_id" id="service_id" class="form-select @error('service_id') is-invalid @enderror" required>
                                <option value="">Select Service</option>
                                @foreach($services as $service)
                                    <option value="{{ $service->id }}" {{ old('service_id', $project->service_id) == $service->id ? 'selected' : '' }}>
                                        {{ $service->title }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="form-text">Choose the service this project belongs to</div>
                            @error('service_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <!-- Status Field -->
                        <div class="mb-4">
                            <label for="status" class="form-label fw-bold">
                                <i class="fas fa-flag me-2 text-success"></i>
                                Status
                            </label>
                            <select name="status" id="status" class="form-select @error('status') is-invalid @enderror">
                                <option value="active" {{ old('status', $project->status) === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="completed" {{ old('status', $project->status) === 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="on_hold" {{ old('status', $project->status) === 'on_hold' ? 'selected' : '' }}>On Hold</option>
                                <option value="cancelled" {{ old('status', $project->status) === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                            <div class="form-text">Current project status</div>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <!-- Empty column for layout balance -->
                    </div>
                </div>

                <!-- Short Description Field -->
                <div class="mb-4">
                    <label for="short_description" class="form-label fw-bold">
                        <i class="fas fa-align-left me-2 text-secondary"></i>
                        Short Description
                    </label>
                    <textarea name="short_description" id="short_description" class="form-control @error('short_description') is-invalid @enderror" 
                            rows="3" placeholder="Brief project summary...">{{ old('short_description', $project->short_description) }}</textarea>
                    <div class="form-text">A brief summary of the project (max 255 characters)</div>
                    @error('short_description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Description Field -->
                <div class="mb-4">
                    <label for="description" class="form-label fw-bold">
                        <i class="fas fa-file-alt me-2 text-primary"></i>
                        Full Description
                    </label>
                    <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" 
                            rows="6" placeholder="Detailed project description...">{{ old('description', $project->description) }}</textarea>
                    <div class="form-text">Detailed description of the project, goals, and requirements</div>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Project Timeline & Budget Section -->
            <div class="form-section mb-5">
                <h6 class="section-title mb-4">
                    <i class="fas fa-calendar-alt me-2 text-info"></i>
                    Timeline & Budget
                </h6>
                
                <div class="row">
                    <div class="col-md-4">
                        <!-- Start Date Field -->
                        <div class="mb-4">
                            <label for="start_date" class="form-label fw-bold">
                                <i class="fas fa-play me-2 text-success"></i>
                                Start Date
                            </label>
                            <input type="date" name="start_date" id="start_date" 
                                   class="form-control @error('start_date') is-invalid @enderror" 
                                   value="{{ old('start_date', $project->start_date ? $project->start_date->format('Y-m-d') : '') }}">
                            <div class="form-text">Project start date</div>
                            @error('start_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <!-- End Date Field -->
                        <div class="mb-4">
                            <label for="end_date" class="form-label fw-bold">
                                <i class="fas fa-stop me-2 text-danger"></i>
                                End Date
                            </label>
                            <input type="date" name="end_date" id="end_date" 
                                   class="form-control @error('end_date') is-invalid @enderror" 
                                   value="{{ old('end_date', $project->end_date ? $project->end_date->format('Y-m-d') : '') }}">
                            <div class="form-text">Project completion date</div>
                            @error('end_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <!-- Budget Field -->
                        <div class="mb-4">
                            <label for="budget" class="form-label fw-bold">
                                <i class="fas fa-dollar-sign me-2 text-warning"></i>
                                Budget
                            </label>
                            <input type="number" name="budget" id="budget" 
                                   class="form-control @error('budget') is-invalid @enderror" 
                                   value="{{ old('budget', $project->budget) }}" step="0.01" min="0" placeholder="0.00">
                            <div class="form-text">Project budget (optional)</div>
                            @error('budget')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Technical Details Section -->
            <div class="form-section mb-5">
                <h6 class="section-title mb-4">
                    <i class="fas fa-code me-2 text-warning"></i>
                    Technical Details
                </h6>
                
                <div class="row">
                    <div class="col-md-6">
                        <!-- Technologies Field -->
                        <div class="mb-4">
                            <label for="technologies" class="form-label fw-bold">
                                <i class="fas fa-cogs me-2 text-info"></i>
                                Technologies Used
                            </label>
                            <input type="text" name="technologies" id="technologies" 
                                   class="form-control @error('technologies') is-invalid @enderror" 
                                   value="{{ old('technologies', is_array($project->technologies) ? implode(', ', $project->technologies) : $project->technologies) }}" placeholder="e.g., Laravel, Vue.js, MySQL">
                            <div class="form-text">Comma-separated list of technologies</div>
                            @error('technologies')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <!-- Project URL Field -->
                        <div class="mb-4">
                            <label for="project_url" class="form-label fw-bold">
                                <i class="fas fa-link me-2 text-primary"></i>
                                Project URL
                            </label>
                            <input type="url" name="project_url" id="project_url" 
                                   class="form-control @error('project_url') is-invalid @enderror" 
                                   value="{{ old('project_url', $project->project_url) }}" placeholder="https://example.com">
                            <div class="form-text">Live project URL (if available)</div>
                            @error('project_url')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- GitHub URL Field -->
                <div class="mb-4">
                    <label for="github_url" class="form-label fw-bold">
                        <i class="fab fa-github me-2 text-dark"></i>
                        GitHub Repository
                    </label>
                    <input type="url" name="github_url" id="github_url" 
                           class="form-control @error('github_url') is-invalid @enderror" 
                           value="{{ old('github_url', $project->github_url) }}" placeholder="https://github.com/username/repository">
                    <div class="form-text">GitHub repository URL (if available)</div>
                    @error('github_url')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Media Section -->
            <div class="form-section mb-5">
                <h6 class="section-title mb-4">
                    <i class="fas fa-images me-2 text-success"></i>
                    Project Media
                </h6>
                
                <!-- Current Image Display -->
                @if($project->image)
                    <div class="mb-3">
                        <label class="form-label fw-bold">Current Image:</label>
                        <div class="current-image">
                            <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}" 
                                 class="img-thumbnail" style="max-width: 200px; max-height: 200px;">
                        </div>
                    </div>
                @endif
                
                <!-- Featured Image Field -->
                <div class="mb-4">
                    <label for="image" class="form-label fw-bold">
                        <i class="fas fa-image me-2 text-primary"></i>
                        {{ $project->image ? 'Replace Featured Image' : 'Featured Image' }}
                    </label>
                    <input type="file" name="image" id="image" 
                           class="form-control @error('image') is-invalid @enderror" 
                           accept="image/*">
                    <div class="form-text">Upload a featured image for the project (JPG, PNG, max 2MB)</div>
                    @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    
                    <!-- Image Preview -->
                    <div id="imagePreview" class="mt-3" style="display: none;">
                        <label class="form-label fw-bold">New Image Preview:</label>
                        <div>
                            <img id="previewImg" src="" alt="Preview" class="img-thumbnail" style="max-width: 200px; max-height: 200px;">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Settings Section -->
            <div class="form-section mb-5">
                <h6 class="section-title mb-4">
                    <i class="fas fa-cogs me-2 text-secondary"></i>
                    Settings
                </h6>
                
                <div class="row">
                    <div class="col-md-4">
                        <!-- Featured Field -->
                        <div class="mb-4">
                            <label for="is_featured" class="form-label fw-bold">
                                <i class="fas fa-star me-2 text-warning"></i>
                                Featured Project
                            </label>
                            <select name="is_featured" id="is_featured" class="form-select @error('is_featured') is-invalid @enderror">
                                <option value="0" {{ old('is_featured', $project->is_featured) == '0' ? 'selected' : '' }}>No</option>
                                <option value="1" {{ old('is_featured', $project->is_featured) == '1' ? 'selected' : '' }}>Yes</option>
                            </select>
                            <div class="form-text">Mark as featured project</div>
                            @error('is_featured')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <!-- Published Field -->
                        <div class="mb-4">
                            <label for="is_published" class="form-label fw-bold">
                                <i class="fas fa-eye me-2 text-info"></i>
                                Published
                            </label>
                            <select name="is_published" id="is_published" class="form-select @error('is_published') is-invalid @enderror">
                                <option value="1" {{ old('is_published', $project->is_published) == '1' ? 'selected' : '' }}>Yes</option>
                                <option value="0" {{ old('is_published', $project->is_published) == '0' ? 'selected' : '' }}>No</option>
                            </select>
                            <div class="form-text">Make project visible to public</div>
                            @error('is_published')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <!-- Quotable Field -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">
                                <i class="fas fa-file-invoice-dollar me-2 text-success"></i>
                                Quotable
                            </label>
                            <div class="form-check">
                                <input type="hidden" name="quotable" value="0">
                                <input type="checkbox" name="quotable" id="quotable" value="1" class="form-check-input" {{ old('quotable', $project->quotable ? '1' : '0') === '1' ? 'checked' : '' }}>
                                <label for="quotable" class="form-check-label">Allow this project to appear on the quotation page</label>
                            </div>
                            @error('quotable')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <!-- Sort Order Field -->
                        <div class="mb-4">
                            <label for="sort_order" class="form-label fw-bold">
                                <i class="fas fa-sort-numeric-down me-2 text-secondary"></i>
                                Sort Order
                            </label>
                            <input type="number" name="sort_order" id="sort_order" 
                                   class="form-control @error('sort_order') is-invalid @enderror" 
                                   value="{{ old('sort_order', $project->sort_order) }}" min="0" step="1">
                            <div class="form-text">Lower numbers appear first</div>
                            @error('sort_order')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="d-flex justify-content-between">
                <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
                <div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Project
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('styles')
<style>
.form-section {
    border-left: 4px solid #007bff;
    padding-left: 1rem;
}

.section-title {
    color: #2c3e50;
    font-weight: 600;
    border-bottom: 2px solid #e9ecef;
    padding-bottom: 0.5rem;
}

.form-label {
    color: #495057;
}

#imagePreview img,
.current-image img {
    border-radius: 0.375rem;
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
}

.current-image {
    padding: 1rem;
    background-color: #f8f9fa;
    border-radius: 0.375rem;
    border: 1px solid #dee2e6;
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('imagePreview');
    const previewImg = document.getElementById('previewImg');
    const form = document.getElementById('projectForm');

    // Image preview functionality
    imageInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                imagePreview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        } else {
            imagePreview.style.display = 'none';
        }
    });

    // Form validation
    form.addEventListener('submit', function(e) {
        const title = document.getElementById('title').value.trim();
        
        if (title.length === 0) {
            e.preventDefault();
            alert('Please enter a project title.');
            document.getElementById('title').focus();
            return;
        }

        // Validate dates
        const startDate = document.getElementById('start_date').value;
        const endDate = document.getElementById('end_date').value;
        
        if (startDate && endDate && new Date(startDate) > new Date(endDate)) {
            e.preventDefault();
            alert('End date must be after start date.');
            document.getElementById('end_date').focus();
            return;
        }

        // Validate budget
        const budget = document.getElementById('budget').value;
        if (budget && parseFloat(budget) < 0) {
            e.preventDefault();
            alert('Budget cannot be negative.');
            document.getElementById('budget').focus();
            return;
        }
    });
});
</script>
@endpush
