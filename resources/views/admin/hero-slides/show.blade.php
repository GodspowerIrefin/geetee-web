@extends('layouts.admin')

@section('title', 'Hero Slide Details')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Hero Slide Details</h3>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.hero-slides.edit', $heroSlide) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="{{ route('admin.hero-slides.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to List
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <!-- Basic Information -->
                            <div class="mb-4">
                                <h5 class="border-bottom pb-2">Basic Information</h5>
                                
                                <div class="row mb-3">
                                    <div class="col-sm-3"><strong>Title:</strong></div>
                                    <div class="col-sm-9">{{ $heroSlide->title }}</div>
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-sm-3"><strong>Subtitle:</strong></div>
                                    <div class="col-sm-9">{{ $heroSlide->subtitle }}</div>
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-sm-3"><strong>Description:</strong></div>
                                    <div class="col-sm-9">{{ $heroSlide->description }}</div>
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-sm-3"><strong>Contact Text:</strong></div>
                                    <div class="col-sm-9">{{ $heroSlide->contact_text }}</div>
                                </div>
                            </div>

                            <!-- Button Information -->
                            <div class="mb-4">
                                <h5 class="border-bottom pb-2">Button Information</h5>
                                
                                <div class="row mb-3">
                                    <div class="col-sm-3"><strong>Button Text:</strong></div>
                                    <div class="col-sm-9">{{ $heroSlide->button_text }}</div>
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-sm-3"><strong>Button URL:</strong></div>
                                    <div class="col-sm-9">
                                        <a href="{{ $heroSlide->button_url }}" target="_blank" class="text-primary">
                                            {{ $heroSlide->button_url }}
                                            <i class="fas fa-external-link-alt ms-1"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- Settings -->
                            <div class="mb-4">
                                <h5 class="border-bottom pb-2">Settings</h5>
                                
                                <div class="row mb-3">
                                    <div class="col-sm-3"><strong>Sort Order:</strong></div>
                                    <div class="col-sm-9">
                                        <span class="badge bg-info">{{ $heroSlide->sort_order }}</span>
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-sm-3"><strong>Status:</strong></div>
                                    <div class="col-sm-9">
                                        @if($heroSlide->is_active)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-sm-3"><strong>Created:</strong></div>
                                    <div class="col-sm-9">{{ $heroSlide->created_at->format('M d, Y \a\t g:i A') }}</div>
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-sm-3"><strong>Last Updated:</strong></div>
                                    <div class="col-sm-9">{{ $heroSlide->updated_at->format('M d, Y \a\t g:i A') }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <!-- Background Image -->
                            <div class="mb-4">
                                <h5 class="border-bottom pb-2">Background Image</h5>
                                @if($heroSlide->background_image)
                                    <div class="text-center">
                                        <img src="{{ asset('storage/' . $heroSlide->background_image) }}" 
                                             alt="{{ $heroSlide->title }}" 
                                             class="img-fluid rounded shadow-sm"
                                             style="max-height: 300px;">
                                        <div class="mt-2">
                                            <a href="{{ asset('storage/' . $heroSlide->background_image) }}" 
                                               target="_blank" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-external-link-alt"></i> View Full Size
                                            </a>
                                        </div>
                                    </div>
                                @else
                                    <div class="text-center text-muted">
                                        <i class="fas fa-image fa-3x mb-2"></i>
                                        <p>No background image uploaded</p>
                                    </div>
                                @endif
                            </div>

                            <!-- Actions -->
                            <div class="mb-4">
                                <h5 class="border-bottom pb-2">Actions</h5>
                                <div class="d-grid gap-2">
                                    <a href="{{ route('admin.hero-slides.edit', $heroSlide) }}" class="btn btn-warning">
                                        <i class="fas fa-edit"></i> Edit Hero Slide
                                    </a>
                                    
                                    <form action="{{ route('admin.hero-slides.destroy', $heroSlide) }}" 
                                          method="POST" 
                                          onsubmit="return confirm('Are you sure you want to delete this hero slide?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger w-100">
                                            <i class="fas fa-trash"></i> Delete Hero Slide
                                        </button>
                                    </form>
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