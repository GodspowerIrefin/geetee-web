@extends('layouts.admin')

@section('title', 'Admin User Details')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Admin User Details</h3>
                    <div class="btn-group">
                        <a href="{{ route('admin.admins.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to List
                        </a>
                        <a href="{{ route('admin.admins.edit', $admin) }}" class="btn btn-primary">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <!-- Profile Card -->
                            <div class="card">
                                <div class="card-body text-center">
                                    <div class="mb-3">
                                        @if($admin->avatar)
                                            <img src="{{ asset('storage/' . $admin->avatar) }}" alt="Avatar" 
                                                 class="rounded-circle" width="150" height="150" 
                                                 style="object-fit: cover; border: 4px solid #dee2e6;">
                                        @else
                                            <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center mx-auto" 
                                                 style="width: 150px; height: 150px; border: 4px solid #dee2e6;">
                                                <i class="fas fa-user fa-4x text-white"></i>
                                            </div>
                                        @endif
                                    </div>
                                    
                                    <h4 class="mb-1">{{ $admin->name }}</h4>
                                    <p class="text-muted mb-3">{{ $admin->email }}</p>
                                    
                                    <div class="mb-3">
                                        @if($admin->role === 'super_admin')
                                            <span class="badge bg-danger fs-6">
                                                <i class="fas fa-crown me-1"></i>Super Admin
                                            </span>
                                        @else
                                            <span class="badge bg-primary fs-6">
                                                <i class="fas fa-user-shield me-1"></i>Admin
                                            </span>
                                        @endif
                                    </div>
                                    
                                    <div class="mb-3">
                                        @if($admin->status === 'active')
                                            <span class="badge bg-success fs-6">
                                                <i class="fas fa-check-circle me-1"></i>Active
                                            </span>
                                        @else
                                            <span class="badge bg-secondary fs-6">
                                                <i class="fas fa-pause-circle me-1"></i>Inactive
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-8">
                            <!-- Details Card -->
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Account Information</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-sm-3">
                                            <h6 class="mb-0">Full Name</h6>
                                        </div>
                                        <div class="col-sm-9 text-secondary">
                                            {{ $admin->name }}
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <div class="col-sm-3">
                                            <h6 class="mb-0">Email</h6>
                                        </div>
                                        <div class="col-sm-9 text-secondary">
                                            {{ $admin->email }}
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <div class="col-sm-3">
                                            <h6 class="mb-0">Role</h6>
                                        </div>
                                        <div class="col-sm-9 text-secondary">
                                            @if($admin->role === 'super_admin')
                                                <span class="badge bg-danger">
                                                    <i class="fas fa-crown me-1"></i>Super Admin
                                                </span>
                                                <small class="text-muted d-block mt-1">Full system access including user management</small>
                                            @else
                                                <span class="badge bg-primary">
                                                    <i class="fas fa-user-shield me-1"></i>Admin
                                                </span>
                                                <small class="text-muted d-block mt-1">Can manage content and basic settings</small>
                                            @endif
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <div class="col-sm-3">
                                            <h6 class="mb-0">Status</h6>
                                        </div>
                                        <div class="col-sm-9 text-secondary">
                                            @if($admin->status === 'active')
                                                <span class="badge bg-success">
                                                    <i class="fas fa-check-circle me-1"></i>Active
                                                </span>
                                                <small class="text-muted d-block mt-1">User can access the admin panel</small>
                                            @else
                                                <span class="badge bg-secondary">
                                                    <i class="fas fa-pause-circle me-1"></i>Inactive
                                                </span>
                                                <small class="text-muted d-block mt-1">User cannot access the admin panel</small>
                                            @endif
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <div class="col-sm-3">
                                            <h6 class="mb-0">Created</h6>
                                        </div>
                                        <div class="col-sm-9 text-secondary">
                                            {{ $admin->created_at->format('F d, Y \\a\\t g:i A') }}
                                            <small class="text-muted d-block mt-1">{{ $admin->created_at->diffForHumans() }}</small>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <div class="col-sm-3">
                                            <h6 class="mb-0">Last Updated</h6>
                                        </div>
                                        <div class="col-sm-9 text-secondary">
                                            {{ $admin->updated_at->format('F d, Y \\a\\t g:i A') }}
                                            <small class="text-muted d-block mt-1">{{ $admin->updated_at->diffForHumans() }}</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Actions Card -->
                            <div class="card mt-4">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Actions</h5>
                                </div>
                                <div class="card-body">
                                    <div class="d-flex gap-2 flex-wrap">
                                        <a href="{{ route('admin.admins.edit', $admin) }}" class="btn btn-primary">
                                            <i class="fas fa-edit"></i> Edit Admin
                                        </a>
                                        
                                        @if($admin->id !== auth('admin')->id())
                                            <form action="{{ route('admin.admins.destroy', $admin) }}" method="POST" class="d-inline" 
                                                  onsubmit="return confirm('Are you sure you want to delete this admin user? This action cannot be undone.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger">
                                                    <i class="fas fa-trash"></i> Delete Admin
                                                </button>
                                            </form>
                                        @else
                                            <button type="button" class="btn btn-danger" disabled title="You cannot delete your own account">
                                                <i class="fas fa-trash"></i> Delete Admin
                                            </button>
                                        @endif
                                        
                                        <a href="{{ route('admin.admins.index') }}" class="btn btn-secondary">
                                            <i class="fas fa-list"></i> View All Admins
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection