@extends('layouts.admin')

@section('title', 'Edit Certification')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Edit Certification</h3>
                    <div>
                        <a href="{{ route('admin.certifications.show', $certification) }}" class="btn btn-info me-2">
                            <i class="fas fa-eye"></i> View
                        </a>
                        <a href="{{ route('admin.certifications.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to List
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.certifications.update', $certification) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-8">
                                <!-- Title -->
                                <div class="mb-3">
                                    <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                           id="title" name="title" value="{{ old('title', $certification->title) }}" required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Description -->
                                <div class="mb-3">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                              id="description" name="description" rows="4">{{ old('description', $certification->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Issuer -->
                                <div class="mb-3">
                                    <label for="issuer" class="form-label">Issuing Organization <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('issuer') is-invalid @enderror" 
                                           id="issuer" name="issuer" value="{{ old('issuer', $certification->issuer) }}" required>
                                    @error('issuer')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Dates Row -->
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="issue_date" class="form-label">Issue Date</label>
                                            <input type="date" class="form-control @error('issue_date') is-invalid @enderror" 
                                                   id="issue_date" name="issue_date" 
                                                   value="{{ old('issue_date', $certification->issue_date?->format('Y-m-d')) }}">
                                            @error('issue_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="expiry_date" class="form-label">Expiry Date</label>
                                            <input type="date" class="form-control @error('expiry_date') is-invalid @enderror" 
                                                   id="expiry_date" name="expiry_date" 
                                                   value="{{ old('expiry_date', $certification->expiry_date?->format('Y-m-d')) }}">
                                            @error('expiry_date')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div class="form-text">Leave empty if certification doesn't expire</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Certificate Number -->
                                <div class="mb-3">
                                    <label for="certificate_number" class="form-label">Certificate Number</label>
                                    <input type="text" class="form-control @error('certificate_number') is-invalid @enderror" 
                                           id="certificate_number" name="certificate_number" 
                                           value="{{ old('certificate_number', $certification->certificate_number) }}">
                                    @error('certificate_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Verification URL -->
                                <div class="mb-3">
                                    <label for="verification_url" class="form-label">Verification URL</label>
                                    <input type="url" class="form-control @error('verification_url') is-invalid @enderror" 
                                           id="verification_url" name="verification_url" 
                                           value="{{ old('verification_url', $certification->verification_url) }}" 
                                           placeholder="https://example.com/verify">
                                    @error('verification_url')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">URL where this certification can be verified</div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <!-- Current Image -->
                                @if($certification->image_path)
                                    <div class="mb-3">
                                        <label class="form-label">Current Image</label>
                                        <div class="text-center">
                                            <img src="{{ Storage::url($certification->image_path) }}" 
                                                 alt="{{ $certification->title }}" 
                                                 class="img-fluid rounded border" 
                                                 style="max-height: 200px;">
                                        </div>
                                    </div>
                                @endif

                                <!-- Certificate Image -->
                                <div class="mb-3">
                                    <label for="image" class="form-label">
                                        {{ $certification->image_path ? 'Replace Image' : 'Certificate Image' }}
                                    </label>
                                    <input type="file" class="form-control @error('image') is-invalid @enderror" 
                                           id="image" name="image" accept="image/*">
                                    @error('image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Upload certificate image (JPG, PNG, GIF - Max: 2MB)</div>
                                </div>

                                <!-- Status -->
                                <div class="mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="status" name="status" 
                                               value="1" {{ old('status', $certification->status) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="status">
                                            Active Status
                                        </label>
                                    </div>
                                    <div class="form-text">Enable to display on frontend</div>
                                </div>

                                <!-- Sort Order -->
                                <div class="mb-3">
                                    <label for="sort_order" class="form-label">Sort Order</label>
                                    <input type="number" class="form-control @error('sort_order') is-invalid @enderror" 
                                           id="sort_order" name="sort_order" 
                                           value="{{ old('sort_order', $certification->sort_order) }}" min="0">
                                    @error('sort_order')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Lower numbers appear first</div>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="row">
                            <div class="col-12">
                                <hr>
                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('admin.certifications.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-times"></i> Cancel
                                    </a>
                                    <div>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save"></i> Update Certification
                                        </button>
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