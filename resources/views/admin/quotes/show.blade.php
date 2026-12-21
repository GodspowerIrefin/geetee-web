@extends('layouts.admin')

@section('title', 'Quote Request Details')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Quote Request #{{ $quoteRequest->id }}</h3>
                    <div class="btn-group">
                        <a href="{{ route('admin.quotes.index') }}" class="btn btn-outline-secondary">Back</a>
                        @if($quoteRequest->status === 'processed')
                            <a href="{{ route('admin.quotes.download', $quoteRequest) }}" class="btn btn-outline-primary">
                                <i class="fas fa-download me-1"></i> Download PDF
                            </a>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Requester Details</h5>
                            <ul class="list-unstyled">
                                <li><strong>Name:</strong> {{ $quoteRequest->full_name }}</li>
                                <li><strong>Email:</strong> {{ $quoteRequest->email }}</li>
                                <li><strong>Phone:</strong> {{ $quoteRequest->phone }}</li>
                                <li><strong>Organization:</strong> {{ $quoteRequest->organization ?? '—' }}</li>
                                <li><strong>Address:</strong> {{ $quoteRequest->address }}</li>
                                <li><strong>Notes:</strong> {{ $quoteRequest->notes ?? '—' }}</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h5>Status</h5>
                            <form method="POST" action="{{ route('admin.quotes.update', $quoteRequest) }}" class="d-flex gap-2 align-items-center">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="form-control w-auto">
                                    <option value="new" {{ $quoteRequest->status === 'new' ? 'selected' : '' }}>New</option>
                                    <option value="in_review" {{ $quoteRequest->status === 'in_review' ? 'selected' : '' }}>In Review</option>
                                    <option value="processed" {{ $quoteRequest->status === 'processed' ? 'selected' : '' }}>Processed</option>
                                </select>
                                <button class="btn btn-primary">Update</button>
                            </form>
                        </div>
                    </div>

                    <hr>
                    <h5>Selected Projects ({{ $projects->count() }})</h5>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Type</th>
                                    <th>Service</th>
                                    <th>Budget</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($projects as $project)
                                    <tr>
                                        <td>{{ $project->title }}</td>
                                        <td>{{ $project->project_type_display }}</td>
                                        <td>{{ optional($project->service)->title ?? '—' }}</td>
                                        <td>
                                            @if($project->budget)
                                                ${{ number_format($project->budget, 2) }}
                                            @else
                                                —
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4">No projects found for this request.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
