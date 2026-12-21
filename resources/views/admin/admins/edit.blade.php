@extends('layouts.admin')

@section('title', 'Edit Admin User')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Edit Admin User</h3>
                    <div class="btn-group">
                        <a href="{{ route('admin.admins.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to List
                        </a>
                        <a href="{{ route('admin.admins.show', $admin) }}" class="btn btn-info">
                            <i class="fas fa-eye"></i> View
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    <form action="{{ route('admin.admins.update', $admin) }}" method="POST" enctype="multipart/form-data">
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
                                                           id="name" name="name" value="{{ old('name', $admin->name) }}" required>
                                                    @error('name')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                                           id="email" name="email" value="{{ old('email', $admin->email) }}" required>
                                                    @error('email')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="password" class="form-label">New Password</label>
                                                    <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                                           id="password" name="password">
                                                    @error('password')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                    <div class="form-text">Leave blank to keep current password. Must be at least 8 characters if changing.</div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="password_confirmation" class="form-label">Confirm New Password</label>
                                                    <input type="password" class="form-control" 
                                                           id="password_confirmation" name="password_confirmation">
                                                    <div class="form-text">Required only if changing password.</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Role & Status -->
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Role & Status</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="role" class="form-label">Role <span class="text-danger">*</span></label>
                                                    <select class="form-select @error('role') is-invalid @enderror" id="role" name="role" required
                                                            {{ $admin->id === auth('admin')->id() ? 'disabled' : '' }}>
                                                        <option value="">Select Role</option>
                                                        <option value="admin" {{ old('role', $admin->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                                                        <option value="super_admin" {{ old('role', $admin->role) === 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                                                    </select>
                                                    @if($admin->id === auth('admin')->id())
                                                        <input type="hidden" name="role" value="{{ $admin->role }}">
                                                        <div class="form-text text-warning">
                                                            <i class="fas fa-exclamation-triangle"></i> You cannot change your own role.
                                                        </div>
                                                    @endif
                                                    @error('role')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                    <div class="form-text">
                                                        <strong>Admin:</strong> Can manage content and basic settings.<br>
                                                        <strong>Super Admin:</strong> Full system access including user management.
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                                    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required
                                                            {{ $admin->id === auth('admin')->id() ? 'disabled' : '' }}>
                                                        <option value="">Select Status</option>
                                                        <option value="active" {{ old('status', $admin->status) === 'active' ? 'selected' : '' }}>Active</option>
                                                        <option value="inactive" {{ old('status', $admin->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                                    </select>
                                                    @if($admin->id === auth('admin')->id())
                                                        <input type="hidden" name="status" value="{{ $admin->status }}">
                                                        <div class="form-text text-warning">
                                                            <i class="fas fa-exclamation-triangle"></i> You cannot change your own status.
                                                        </div>
                                                    @endif
                                                    @error('status')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <!-- Avatar Upload -->
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Profile Avatar</h5>
                                    </div>
                                    <div class="card-body text-center">
                                        <div class="mb-3">
                                            <div class="avatar-preview mb-3">
                                                @if($admin->avatar)
                                                    <img id="avatar-preview" src="{{ asset('storage/' . $admin->avatar) }}" alt="Avatar Preview" 
                                                         class="rounded-circle" width="120" height="120" 
                                                         style="object-fit: cover; border: 3px solid #dee2e6;">
                                                    <div id="avatar-placeholder" class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto" 
                                                         style="width: 120px; height: 120px; border: 3px solid #dee2e6; display: none;">
                                                        <i class="fas fa-user fa-3x text-muted"></i>
                                                    </div>
                                                @else
                                                    <img id="avatar-preview" src="#" alt="Avatar Preview" 
                                                         class="rounded-circle" width="120" height="120" 
                                                         style="display: none; object-fit: cover; border: 3px solid #dee2e6;">
                                                    <div id="avatar-placeholder" class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto" 
                                                         style="width: 120px; height: 120px; border: 3px solid #dee2e6;">
                                                        <i class="fas fa-user fa-3x text-muted"></i>
                                                    </div>
                                                @endif
                                            </div>
                                            <input type="file" class="form-control @error('avatar') is-invalid @enderror" 
                                                   id="avatar" name="avatar" accept="image/*">
                                            @error('avatar')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div class="form-text">Upload JPG, PNG, or GIF. Max size: 2MB</div>
                                            @if($admin->avatar)
                                                <div class="form-text text-info mt-2">
                                                    <i class="fas fa-info-circle"></i> Current avatar will be replaced if you upload a new one.
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Account Info -->
                                <div class="card mt-3">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Account Info</h5>
                                    </div>
                                    <div class="card-body">
                                        <small class="text-muted">
                                            <strong>Created:</strong><br>
                                            {{ $admin->created_at->format('M d, Y g:i A') }}<br><br>
                                            <strong>Last Updated:</strong><br>
                                            {{ $admin->updated_at->format('M d, Y g:i A') }}
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Submit Buttons -->
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-end gap-2">
                                            <a href="{{ route('admin.admins.show', $admin) }}" class="btn btn-secondary">
                                                <i class="fas fa-times"></i> Cancel
                                            </a>
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-save"></i> Update Admin User
                                            </button>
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
@endsection

@push('scripts')
<script>
    // Avatar preview functionality
    document.getElementById('avatar').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const preview = document.getElementById('avatar-preview');
        const placeholder = document.getElementById('avatar-placeholder');
        
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
                placeholder.style.display = 'none';
            };
            reader.readAsDataURL(file);
        } else {
            // Reset to original state
            @if($admin->avatar)
                preview.src = '{{ asset('storage/' . $admin->avatar) }}';
                preview.style.display = 'block';
                placeholder.style.display = 'none';
            @else
                preview.style.display = 'none';
                placeholder.style.display = 'flex';
            @endif
        }
    });
</script>
@endpush