@extends('layouts.admin')

@section('title', 'Team Member Details')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Team Member: {{ $team->name }}</h3>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.teams.edit', $team) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="{{ route('admin.teams.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to List
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <!-- Profile Photo -->
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Profile Photo</h5>
                                </div>
                                <div class="card-body text-center">
                                    @if($team->photo)
                                        <img src="{{ asset('storage/' . $team->photo) }}" alt="{{ $team->name }}" 
                                             class="img-fluid rounded-circle mb-3" style="max-width: 250px; max-height: 250px; object-fit: cover;">
                                    @else
                                        <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                                             style="width: 250px; height: 250px;">
                                            <i class="fas fa-user fa-5x text-muted"></i>
                                        </div>
                                    @endif
                                    <h4 class="mb-1">{{ $team->name }}</h4>
                                    <p class="text-muted mb-2">{{ $team->position }}</p>
                                    @if($team->department)
                                        <span class="badge bg-primary">{{ $team->department }}</span>
                                    @endif
                                </div>
                            </div>
                            
                            <!-- Status & Settings -->
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Status & Settings</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <strong>Status:</strong>
                                        </div>
                                        <div class="col-6">
                                            @if($team->is_active)
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-danger">Inactive</span>
                                            @endif
                                        </div>
                                    </div>
                                    
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <strong>Featured:</strong>
                                        </div>
                                        <div class="col-6">
                                            @if($team->is_featured)
                                                <span class="badge bg-warning">Yes</span>
                                            @else
                                                <span class="badge bg-secondary">No</span>
                                            @endif
                                        </div>
                                    </div>
                                    
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <strong>Sort Order:</strong>
                                        </div>
                                        <div class="col-6">
                                            {{ $team->sort_order ?? 0 }}
                                        </div>
                                    </div>
                                    
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <strong>Created:</strong>
                                        </div>
                                        <div class="col-6">
                                            {{ $team->created_at->format('M d, Y') }}
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-6">
                                            <strong>Updated:</strong>
                                        </div>
                                        <div class="col-6">
                                            {{ $team->updated_at->format('M d, Y') }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Social Links -->
                            @if($team->social_links && count(array_filter($team->social_links)))
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Social Links</h5>
                                </div>
                                <div class="card-body">
                                    @if(!empty($team->social_links['linkedin']))
                                        <a href="{{ $team->social_links['linkedin'] }}" target="_blank" class="btn btn-outline-primary btn-sm mb-2 w-100">
                                            <i class="fab fa-linkedin"></i> LinkedIn
                                        </a>
                                    @endif
                                    
                                    @if(!empty($team->social_links['twitter']))
                                        <a href="{{ $team->social_links['twitter'] }}" target="_blank" class="btn btn-outline-info btn-sm mb-2 w-100">
                                            <i class="fab fa-twitter"></i> Twitter
                                        </a>
                                    @endif
                                    
                                    @if(!empty($team->social_links['github']))
                                        <a href="{{ $team->social_links['github'] }}" target="_blank" class="btn btn-outline-dark btn-sm mb-2 w-100">
                                            <i class="fab fa-github"></i> GitHub
                                        </a>
                                    @endif
                                    
                                    @if(!empty($team->social_links['website']))
                                        <a href="{{ $team->social_links['website'] }}" target="_blank" class="btn btn-outline-success btn-sm mb-2 w-100">
                                            <i class="fas fa-globe"></i> Website
                                        </a>
                                    @endif
                                </div>
                            </div>
                            @endif
                        </div>
                        
                        <div class="col-md-8">
                            <!-- Basic Information -->
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Basic Information</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row mb-3">
                                        <div class="col-md-3">
                                            <strong>Full Name:</strong>
                                        </div>
                                        <div class="col-md-9">
                                            {{ $team->name }}
                                        </div>
                                    </div>
                                    
                                    <div class="row mb-3">
                                        <div class="col-md-3">
                                            <strong>Position:</strong>
                                        </div>
                                        <div class="col-md-9">
                                            {{ $team->position }}
                                        </div>
                                    </div>
                                    
                                    @if($team->department)
                                    <div class="row mb-3">
                                        <div class="col-md-3">
                                            <strong>Department:</strong>
                                        </div>
                                        <div class="col-md-9">
                                            {{ $team->department }}
                                        </div>
                                    </div>
                                    @endif
                                    
                                    @if($team->email)
                                    <div class="row mb-3">
                                        <div class="col-md-3">
                                            <strong>Email:</strong>
                                        </div>
                                        <div class="col-md-9">
                                            <a href="mailto:{{ $team->email }}">{{ $team->email }}</a>
                                        </div>
                                    </div>
                                    @endif
                                    
                                    @if($team->phone)
                                    <div class="row mb-3">
                                        <div class="col-md-3">
                                            <strong>Phone:</strong>
                                        </div>
                                        <div class="col-md-9">
                                            <a href="tel:{{ $team->phone }}">{{ $team->phone }}</a>
                                        </div>
                                    </div>
                                    @endif
                                    
                                    @if($team->joined_date)
                                    <div class="row mb-3">
                                        <div class="col-md-3">
                                            <strong>Joined Date:</strong>
                                        </div>
                                        <div class="col-md-9">
                                            {{ $team->joined_date->format('F d, Y') }}
                                        </div>
                                    </div>
                                    @endif
                                    
                                    @if($team->slug)
                                    <div class="row">
                                        <div class="col-md-3">
                                            <strong>Slug:</strong>
                                        </div>
                                        <div class="col-md-9">
                                            <code>{{ $team->slug }}</code>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            
                            <!-- Biography -->
                            @if($team->short_bio || $team->bio)
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Biography</h5>
                                </div>
                                <div class="card-body">
                                    @if($team->short_bio)
                                        <div class="mb-3">
                                            <strong>Short Bio:</strong>
                                            <p class="mt-2">{{ $team->short_bio }}</p>
                                        </div>
                                    @endif
                                    
                                    @if($team->bio)
                                        <div>
                                            <strong>Full Bio:</strong>
                                            <div class="mt-2">
                                                {!! nl2br(e($team->bio)) !!}
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            @endif
                            
                            <!-- Skills -->
                            @if($team->skills)
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Skills</h5>
                                </div>
                                <div class="card-body">
                                    @if(is_array($team->skills))
                                        @foreach($team->skills as $skill)
                                            <span class="badge bg-secondary me-1 mb-1">{{ $skill }}</span>
                                        @endforeach
                                    @else
                                        @foreach(explode(',', $team->skills) as $skill)
                                            <span class="badge bg-secondary me-1 mb-1">{{ trim($skill) }}</span>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                            @endif
                            
                            <!-- Education & Experience -->
                            @if($team->education || $team->experience)
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Education & Experience</h5>
                                </div>
                                <div class="card-body">
                                    @if($team->education)
                                        <div class="mb-3">
                                            <strong>Education:</strong>
                                            <div class="mt-2">
                                                {!! nl2br(e($team->education)) !!}
                                            </div>
                                        </div>
                                    @endif
                                    
                                    @if($team->experience)
                                        <div>
                                            <strong>Experience:</strong>
                                            <div class="mt-2">
                                                {!! nl2br(e($team->experience)) !!}
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            @endif
                            
                            <!-- Actions -->
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex gap-2 flex-wrap">
                                        <a href="{{ route('admin.teams.edit', $team) }}" class="btn btn-warning">
                                            <i class="fas fa-edit"></i> Edit Member
                                        </a>
                                        
                                        <form action="{{ route('admin.teams.destroy', $team) }}" method="POST" class="d-inline" 
                                              onsubmit="return confirm('Are you sure you want to delete this team member?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </form>
                                        
                                        @if($team->is_active)
                                            <form action="{{ route('admin.teams.toggle-status', $team) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-secondary">
                                                    <i class="fas fa-eye-slash"></i> Deactivate
                                                </button>
                                            </form>
                                        @else
                                            <form action="{{ route('admin.teams.toggle-status', $team) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-success">
                                                    <i class="fas fa-eye"></i> Activate
                                                </button>
                                            </form>
                                        @endif
                                        
                                        <a href="{{ route('admin.teams.duplicate', $team) }}" class="btn btn-info">
                                            <i class="fas fa-copy"></i> Duplicate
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