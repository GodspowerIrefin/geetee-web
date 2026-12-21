<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Event::query();

        // Search functionality
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%')
                  ->orWhere('location', 'like', '%' . $request->search . '%');
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by active status
        if ($request->filled('is_active')) {
            $query->where('is_active', $request->is_active);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('event_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('event_date', '<=', $request->date_to);
        }

        // Sorting
        $sortBy = $request->get('sort', 'event_date');
        $sortOrder = $request->get('order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $events = $query->paginate(15);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'html' => view('admin.events.partials.table', compact('events'))->render(),
                'pagination' => $events->appends($request->all())->links()->render()
            ]);
        }

        return view('admin.events.index', compact('events'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.events.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'short_description' => 'nullable|string|max:500',
            'event_date' => 'required|date|after:now',
            'location' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'price' => 'nullable|numeric|min:0',
            'max_participants' => 'nullable|integer|min:1',
            'is_active' => 'required|in:0,1',
            'status' => 'required|in:upcoming,ongoing,completed,cancelled',
            'contact_info' => 'nullable|array'
        ]);

        // Convert is_active to boolean
        $validated['is_active'] = (bool) $validated['is_active'];

        // Handle image upload
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('events', 'public');
        }

        $event = Event::create($validated);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Event created successfully!',
                'redirect' => $request->has('save_and_continue') 
                    ? route('admin.events.edit', $event) 
                    : route('admin.events.index')
            ]);
        }

        $redirectRoute = $request->has('save_and_continue') 
            ? route('admin.events.edit', $event) 
            : route('admin.events.index');

        return redirect($redirectRoute)->with('success', 'Event created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Event $event)
    {
        return view('admin.events.show', compact('event'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Event $event)
    {
        return view('admin.events.edit', compact('event'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'short_description' => 'nullable|string|max:500',
            'event_date' => 'required|date',
            'location' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'price' => 'nullable|numeric|min:0',
            'max_participants' => 'nullable|integer|min:1',
            'is_active' => 'required|in:0,1',
            'status' => 'required|in:upcoming,ongoing,completed,cancelled',
            'contact_info' => 'nullable|array'
        ]);

        // Convert is_active to boolean
        $validated['is_active'] = (bool) $validated['is_active'];

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image
            if ($event->image) {
                Storage::disk('public')->delete($event->image);
            }
            $validated['image'] = $request->file('image')->store('events', 'public');
        }

        $event->update($validated);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Event updated successfully!',
                'redirect' => $request->has('save_and_continue') 
                    ? route('admin.events.edit', $event) 
                    : route('admin.events.index')
            ]);
        }

        $redirectRoute = $request->has('save_and_continue') 
            ? route('admin.events.edit', $event) 
            : route('admin.events.index');

        return redirect($redirectRoute)->with('success', 'Event updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Event $event)
    {
        // Delete associated image
        if ($event->image) {
            Storage::disk('public')->delete($event->image);
        }

        $event->delete();

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Event deleted successfully!'
            ]);
        }

        return redirect()->route('admin.events.index')
                        ->with('success', 'Event deleted successfully!');
    }

    /**
     * Toggle event status
     */
    public function toggleStatus(Event $event)
    {
        $event->update([
            'is_active' => !$event->is_active
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Event status updated successfully!',
            'is_active' => $event->is_active
        ]);
    }

    /**
     * Duplicate an event
     */
    public function duplicate(Event $event)
    {
        $newEvent = $event->replicate();
        $newEvent->title = $event->title . ' (Copy)';
        $newEvent->status = 'upcoming';
        $newEvent->is_active = false;
        $newEvent->event_date = now()->addDays(7); // Set to a week from now
        $newEvent->save();

        return redirect()->route('admin.events.edit', $newEvent)
                        ->with('success', 'Event duplicated successfully. Please review and update the details.');
    }

    /**
     * Handle bulk actions
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:activate,deactivate,upcoming,ongoing,completed,cancelled,delete',
            'ids' => 'required|array|min:1',
            'ids.*' => 'exists:events,id'
        ]);

        $events = Event::whereIn('id', $request->ids);
        $count = $events->count();

        switch ($request->action) {
            case 'activate':
                $events->update(['is_active' => true]);
                $message = "$count events activated successfully!";
                break;
            case 'deactivate':
                $events->update(['is_active' => false]);
                $message = "$count events deactivated successfully!";
                break;
            case 'upcoming':
            case 'ongoing':
            case 'completed':
            case 'cancelled':
                $events->update(['status' => $request->action]);
                $message = "$count events marked as {$request->action} successfully!";
                break;
            case 'delete':
                // Delete associated images
                $eventsToDelete = $events->get();
                foreach ($eventsToDelete as $event) {
                    if ($event->image) {
                        Storage::disk('public')->delete($event->image);
                    }
                }
                $events->delete();
                $message = "$count events deleted successfully!";
                break;
        }

        return response()->json([
            'success' => true,
            'message' => $message
        ]);
    }
}