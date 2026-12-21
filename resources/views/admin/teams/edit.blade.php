@extends('layouts.admin')

@section('title', 'Edit Team Member')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Edit Team Member: {{ $team->name }}</h3>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.teams.show', $team) }}" class="btn btn-info">
                            <i class="fas fa-eye"></i> View
                        </a>
                        <a href="{{ route('admin.teams.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to List
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    <form action="{{ route('admin.teams.update', $team) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-8">
                                <!-- Basic Information -->
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Basic Information</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                                           id="name" name="name" value="{{ old('name', $team->name) }}" required>
                                                    @error('name')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="position" class="form-label">Position <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control @error('position') is-invalid @enderror" 
                                                           id="position" name="position" value="{{ old('position', $team->position) }}" required>
                                                    @error('position')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="department" class="form-label">Department</label>
                                                    <select class="form-select @error('department') is-invalid @enderror" id="department" name="department">
                                                        <option value="">Select Department</option>
                                                        <option value="Development" {{ old('department', $team->department) === 'Development' ? 'selected' : '' }}>Development</option>
                                                        <option value="Design" {{ old('department', $team->department) === 'Design' ? 'selected' : '' }}>Design</option>
                                                        <option value="Marketing" {{ old('department', $team->department) === 'Marketing' ? 'selected' : '' }}>Marketing</option>
                                                        <option value="Sales" {{ old('department', $team->department) === 'Sales' ? 'selected' : '' }}>Sales</option>
                                                        <option value="Management" {{ old('department', $team->department) === 'Management' ? 'selected' : '' }}>Management</option>
                                                        <option value="HR" {{ old('department', $team->department) === 'HR' ? 'selected' : '' }}>HR</option>
                                                        <option value="Finance" {{ old('department', $team->department) === 'Finance' ? 'selected' : '' }}>Finance</option>
                                                        <option value="Operations" {{ old('department', $team->department) === 'Operations' ? 'selected' : '' }}>Operations</option>
                                                        <option value="Leadership" {{ old('department', $team->department) === 'Leadership' ? 'selected' : '' }}>Leadership</option>
                                                    </select>
                                                    @error('department')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="email" class="form-label">Email Address</label>
                                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                                           id="email" name="email" value="{{ old('email', $team->email) }}">
                                                    @error('email')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="phone" class="form-label">Phone Number</label>
                                                    <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                                                           id="phone" name="phone" value="{{ old('phone', $team->phone) }}">
                                                    @error('phone')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="joined_date" class="form-label">Joined Date</label>
                                                    <input type="date" class="form-control @error('joined_date') is-invalid @enderror" 
                                                           id="joined_date" name="joined_date" value="{{ old('joined_date', $team->joined_date?->format('Y-m-d')) }}">
                                                    @error('joined_date')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="short_bio" class="form-label">Short Bio</label>
                                            <textarea class="form-control @error('short_bio') is-invalid @enderror" 
                                                      id="short_bio" name="short_bio" rows="3" 
                                                      placeholder="Brief description (150 characters max)">{{ old('short_bio', $team->short_bio) }}</textarea>
                                            @error('short_bio')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="bio" class="form-label">Full Bio</label>
                                            <textarea class="form-control @error('bio') is-invalid @enderror" 
                                                      id="bio" name="bio" rows="6" 
                                                      placeholder="Detailed biography">{{ old('bio', $team->bio) }}</textarea>
                                            @error('bio')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Skills & Experience -->
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Skills & Experience</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label for="skills" class="form-label">Skills</label>
                                            <input type="text" class="form-control @error('skills') is-invalid @enderror" 
                                                   id="skills" name="skills" value="{{ old('skills', is_array($team->skills) ? implode(', ', $team->skills) : $team->skills) }}" 
                                                   placeholder="Enter skills separated by commas (e.g., PHP, Laravel, JavaScript)">
                                            @error('skills')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div class="form-text">Separate multiple skills with commas</div>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="education" class="form-label">Education</label>
                                            <textarea class="form-control @error('education') is-invalid @enderror" 
                                                      id="education" name="education" rows="3" 
                                                      placeholder="Educational background">{{ old('education', $team->education) }}</textarea>
                                            @error('education')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="experience" class="form-label">Experience</label>
                                            <textarea class="form-control @error('experience') is-invalid @enderror" 
                                                      id="experience" name="experience" rows="4" 
                                                      placeholder="Work experience and achievements">{{ old('experience', $team->experience) }}</textarea>
                                            @error('experience')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Social Links -->
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Social Links</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="linkedin" class="form-label">LinkedIn</label>
                                                    <input type="url" class="form-control" 
                                                           id="linkedin" name="social_links[linkedin]" 
                                                           value="{{ old('social_links.linkedin', $team->social_links['linkedin'] ?? '') }}" 
                                                           placeholder="https://linkedin.com/in/username">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="twitter" class="form-label">Twitter</label>
                                                    <input type="url" class="form-control" 
                                                           id="twitter" name="social_links[twitter]" 
                                                           value="{{ old('social_links.twitter', $team->social_links['twitter'] ?? '') }}" 
                                                           placeholder="https://twitter.com/username">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="github" class="form-label">GitHub</label>
                                                    <input type="url" class="form-control" 
                                                           id="github" name="social_links[github]" 
                                                           value="{{ old('social_links.github', $team->social_links['github'] ?? '') }}" 
                                                           placeholder="https://github.com/username">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="website" class="form-label">Personal Website</label>
                                                    <input type="url" class="form-control" 
                                                           id="website" name="social_links[website]" 
                                                           value="{{ old('social_links.website', $team->social_links['website'] ?? '') }}" 
                                                           placeholder="https://yourwebsite.com">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <!-- Current Photo -->
                                @if($team->photo)
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Current Photo</h5>
                                    </div>
                                    <div class="card-body text-center">
                                        <img src="{{ asset('storage/' . $team->photo) }}" alt="{{ $team->name }}" 
                                             class="img-thumbnail" style="max-width: 200px; max-height: 200px;">
                                    </div>
                                </div>
                                @endif
                                
                                <!-- Photo Upload -->
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">{{ $team->photo ? 'Update Photo' : 'Upload Photo' }}</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label for="photo" class="form-label">{{ $team->photo ? 'Replace Photo' : 'Upload Photo' }}</label>
                                            <input type="file" class="form-control @error('photo') is-invalid @enderror" 
                                                   id="photo" name="photo" accept="image/*">
                                            @error('photo')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div class="form-text">Recommended size: 400x400px. Max size: 2MB</div>
                                        </div>
                                        
                                        <div id="photo-preview" class="text-center" style="display: none;">
                                            <img id="preview-image" src="" alt="Preview" class="img-thumbnail" style="max-width: 200px; max-height: 200px;">
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Settings -->
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Settings</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" 
                                                       {{ old('is_active', $team->is_active) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="is_active">
                                                    Active Status
                                                </label>
                                            </div>
                                            <div class="form-text">Inactive members won't be displayed on the website</div>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" value="1" 
                                                       {{ old('is_featured', $team->is_featured) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="is_featured">
                                                    Featured Member
                                                </label>
                                            </div>
                                            <div class="form-text">Featured members appear prominently on the team page</div>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="sort_order" class="form-label">Sort Order</label>
                                            <input type="number" class="form-control @error('sort_order') is-invalid @enderror" 
                                                   id="sort_order" name="sort_order" value="{{ old('sort_order', $team->sort_order ?? 0) }}" min="0">
                                            @error('sort_order')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div class="form-text">Lower numbers appear first</div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Actions -->
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-grid gap-2">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-save"></i> Update Team Member
                                            </button>
                                            <a href="{{ route('admin.teams.show', $team) }}" class="btn btn-info">
                                                <i class="fas fa-eye"></i> View Details
                                            </a>
                                            <a href="{{ route('admin.teams.index') }}" class="btn btn-secondary">
                                                <i class="fas fa-times"></i> Cancel
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Photo preview
    const photoInput = document.getElementById('photo');
    const photoPreview = document.getElementById('photo-preview');
    const previewImage = document.getElementById('preview-image');
    
    photoInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImage.src = e.target.result;
                photoPreview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        } else {
            photoPreview.style.display = 'none';
        }
    });
});
</script>
@endsection