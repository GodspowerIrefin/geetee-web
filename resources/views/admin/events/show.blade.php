@extends('layouts.admin')

@section('title', 'Event Details - Admin Panel')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0 text-gray-800">Event Details</h1>
                <div>
                    <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-primary">
                        <i class="fas fa-edit"></i> Edit Event
                    </a>
                    <a href="{{ route('admin.events.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Events
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-white">Event Information</h6>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-sm-3">
                            <strong>Title:</strong>
                        </div>
                        <div class="col-sm-9">
                            {{ $event->title }}
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-3">
                            <strong>Description:</strong>
                        </div>
                        <div class="col-sm-9">
                            {!! nl2br(e($event->description)) !!}
                        </div>
                    </div>

                    @if($event->short_description)
                    <div class="row mb-3">
                        <div class="col-sm-3">
                            <strong>Short Description:</strong>
                        </div>
                        <div class="col-sm-9">
                            {{ $event->short_description }}
                        </div>
                    </div>
                    @endif

                    <div class="row mb-3">
                        <div class="col-sm-3">
                            <strong>Event Date:</strong>
                        </div>
                        <div class="col-sm-9">
                            {{ $event->event_date->format('F j, Y g:i A') }}
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-3">
                            <strong>Location:</strong>
                        </div>
                        <div class="col-sm-9">
                            {{ $event->location }}
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-3">
                            <strong>Status:</strong>
                        </div>
                        <div class="col-sm-9">
                            <span class="badge bg-{{ $event->status === 'upcoming' ? 'primary' : ($event->status === 'ongoing' ? 'success' : ($event->status === 'completed' ? 'info' : 'secondary')) }}">
                                {{ ucfirst($event->status) }}
                            </span>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-3">
                            <strong>Active Status:</strong>
                        </div>
                        <div class="col-sm-9">
                            <span class="badge bg-{{ $event->is_active ? 'success' : 'danger' }}">
                                {{ $event->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                    </div>

                    @if($event->price)
                    <div class="row mb-3">
                        <div class="col-sm-3">
                            <strong>Price:</strong>
                        </div>
                        <div class="col-sm-9">
                            ${{ number_format($event->price, 2) }}
                        </div>
                    </div>
                    @endif

                    @if($event->max_participants)
                    <div class="row mb-3">
                        <div class="col-sm-3">
                            <strong>Max Participants:</strong>
                        </div>
                        <div class="col-sm-9">
                            {{ $event->max_participants }}
                        </div>
                    </div>
                    @endif

                    @if($event->contact_info)
                    <div class="row mb-3">
                        <div class="col-sm-3">
                            <strong>Contact Info:</strong>
                        </div>
                        <div class="col-sm-9">
                            @if(is_array($event->contact_info))
                                @foreach($event->contact_info as $key => $value)
                                    <div><strong>{{ ucfirst($key) }}:</strong> {{ $value }}</div>
                                @endforeach
                            @else
                                {{ $event->contact_info }}
                            @endif
                        </div>
                    </div>
                    @endif

                    <div class="row mb-3">
                        <div class="col-sm-3">
                            <strong>Created:</strong>
                        </div>
                        <div class="col-sm-9">
                            {{ $event->created_at->format('F j, Y g:i A') }}
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-3">
                            <strong>Last Updated:</strong>
                        </div>
                        <div class="col-sm-9">
                            {{ $event->updated_at->format('F j, Y g:i A') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            @if($event->image)
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-white">Event Image</h6>
                </div>
                <div class="card-body text-center">
                    <img src="{{ asset('storage/' . $event->image) }}" alt="{{ $event->title }}" class="img-fluid rounded">
                </div>
            </div>
            @endif

            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-white">Actions</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-primary">
                            <i class="fas fa-edit"></i> Edit Event
                        </a>
                        <button type="button" class="btn btn-danger" onclick="confirmDelete({{ $event->id }})">
                            <i class="fas fa-trash"></i> Delete Event
                        </button>
                        <a href="{{ route('admin.events.index') }}" class="btn btn-secondary">
                            <i class="fas fa-list"></i> All Events
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Confirm Delete</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete this event? This action cannot be undone.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function confirmDelete(eventId) {
    $('#deleteForm').attr('action', `/admin/events/${eventId}`);
    $('#deleteModal').modal('show');
}
</script>
@endpush