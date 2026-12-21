@extends('layouts.admin')

@section('title', 'Quote Requests')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Quote Requests</h3>
                    <form method="GET" class="d-flex gap-2">
                        <select name="status" class="form-control">
                            <option value="">All Status</option>
                            <option value="new" {{ request('status') === 'new' ? 'selected' : '' }}>New</option>
                            <option value="in_review" {{ request('status') === 'in_review' ? 'selected' : '' }}>In Review</option>
                            <option value="processed" {{ request('status') === 'processed' ? 'selected' : '' }}>Processed</option>
                        </select>
                        <button class="btn btn-outline-primary">Filter</button>
                    </form>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Projects</th>
                                    <th>Status</th>
                                    <th>Submitted</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($quotes as $qr)
                                    <tr>
                                        <td>{{ $qr->id }}</td>
                                        <td>{{ $qr->full_name }}</td>
                                        <td>{{ $qr->email }}</td>
                                        <td>{{ $qr->phone }}</td>
                                        <td>{{ is_array($qr->project_ids) ? count($qr->project_ids) : 0 }}</td>
                                        <td><span class="badge bg-secondary text-uppercase">{{ $qr->status }}</span></td>
                                        <td>{{ $qr->created_at->format('Y-m-d H:i') }}</td>
                                        <td class="d-flex gap-2">
                                            <a href="{{ route('admin.quotes.show', $qr) }}" class="btn btn-sm btn-outline-info">View</a>
                                            @if($qr->status === 'processed')
                                                <a href="{{ route('admin.quotes.download', $qr) }}" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-download me-1"></i> PDF
                                                </a>
                                            @endif
                                            <form method="POST" action="{{ route('admin.quotes.destroy', $qr) }}" onsubmit="return confirm('Delete this quote request?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">No quote requests found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{ $quotes->links() }}
                </div>
            </div>
        </div>
    </div>
 </div>
@endsection
