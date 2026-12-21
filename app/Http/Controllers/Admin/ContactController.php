<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\ContactInteraction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactReply;

class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Contact::query();

        // Search functionality
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhere('subject', 'like', '%' . $request->search . '%')
                  ->orWhere('message', 'like', '%' . $request->search . '%');
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->byStatus($request->status);
        }

        // Filter by read status
        if ($request->filled('read_status')) {
            if ($request->read_status === 'read') {
                $query->read();
            } elseif ($request->read_status === 'unread') {
                $query->unread();
            }
        }

        $contacts = $query->orderBy('created_at', 'desc')->paginate(15);

        // Get statistics for dashboard
        $stats = [
            'total' => Contact::count(),
            'unread' => Contact::unread()->count(),
            'in_progress' => Contact::byStatus('in_progress')->count(),
            'resolved' => Contact::byStatus('resolved')->count(),
            'new' => Contact::byStatus('new')->count(),
            'closed' => Contact::byStatus('closed')->count()
        ];

        return view('admin.contacts.index', compact('contacts', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.contacts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'status' => 'required|in:new,in_progress,resolved,closed',
            'admin_notes' => 'nullable|string',
            'ip_address' => 'nullable|ip',
            'user_agent' => 'nullable|string'
        ]);

        // Set IP and User Agent if not provided
        if (empty($validated['ip_address'])) {
            $validated['ip_address'] = $request->ip();
        }
        if (empty($validated['user_agent'])) {
            $validated['user_agent'] = $request->userAgent();
        }

        Contact::create($validated);

        return redirect()->route('admin.contacts.index')
                        ->with('success', 'Contact inquiry created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Contact $contact)
    {
        // Mark as read when viewing
        if (!$contact->is_read) {
            $contact->markAsRead();
        }

        return view('admin.contacts.show', compact('contact'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Contact $contact)
    {
        return view('admin.contacts.edit', compact('contact'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Contact $contact)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'status' => 'required|in:new,in_progress,resolved,closed',
            'admin_notes' => 'nullable|string'
        ]);

        $contact->update($validated);

        return redirect()->route('admin.contacts.index')
                        ->with('success', 'Contact inquiry updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Contact $contact)
    {
        $contact->delete();

        return redirect()->route('admin.contacts.index')
                        ->with('success', 'Contact inquiry deleted successfully.');
    }

    /**
     * Mark contact as read
     */
    public function markAsRead(Contact $contact)
    {
        $contact->markAsRead();
        
        return response()->json([
            'success' => true,
            'message' => 'Contact marked as read.',
            'is_read' => true
        ]);
    }

    /**
     * Mark contact as unread
     */
    public function markAsUnread(Contact $contact)
    {
        $contact->markAsUnread();
        
        return response()->json([
            'success' => true,
            'message' => 'Contact marked as unread.',
            'is_read' => false
        ]);
    }

    /**
     * Update contact status
     */
    public function updateStatus(Request $request, Contact $contact)
    {
        $validated = $request->validate([
            'status' => 'required|in:new,in_progress,resolved,closed'
        ]);

        $contact->update($validated);
        
        return response()->json([
            'success' => true,
            'message' => 'Contact status updated successfully.',
            'status' => $contact->status
        ]);
    }



    /**
     * Handle bulk actions
     */
    public function bulkAction(Request $request)
    {
        $validated = $request->validate([
            'action' => 'required|string',
            'selected_ids' => 'required|array',
            'selected_ids.*' => 'exists:contacts,id'
        ]);

        $contacts = Contact::whereIn('id', $validated['selected_ids']);
        $count = count($validated['selected_ids']);
        
        switch ($validated['action']) {
            case 'mark_read':
                $contacts->update(['read_at' => now()]);
                $message = "$count contact(s) marked as read successfully.";
                break;
                
            case 'mark_unread':
                $contacts->update(['read_at' => null]);
                $message = "$count contact(s) marked as unread successfully.";
                break;
                
            case 'status_new':
                $contacts->update(['status' => 'new']);
                $message = "$count contact(s) status updated to New successfully.";
                break;
                
            case 'status_in_progress':
                $contacts->update(['status' => 'in_progress']);
                $message = "$count contact(s) status updated to In Progress successfully.";
                break;
                
            case 'status_resolved':
                $contacts->update(['status' => 'resolved']);
                $message = "$count contact(s) status updated to Resolved successfully.";
                break;
                
            case 'status_closed':
                $contacts->update(['status' => 'closed']);
                $message = "$count contact(s) status updated to Closed successfully.";
                break;
                
            case 'delete':
                $contacts->delete();
                $message = "$count contact(s) deleted successfully.";
                break;
                
            default:
                return back()->with('error', 'Invalid bulk action selected.');
        }
        
        return back()->with('success', $message);
    }

    /**
     * Export contacts to CSV
     */
    public function export(Request $request)
    {
        $query = Contact::query();

        // Apply same filters as index
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhere('subject', 'like', '%' . $request->search . '%')
                  ->orWhere('message', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->byStatus($request->status);
        }

        if ($request->filled('read_status')) {
            if ($request->read_status === 'read') {
                $query->read();
            } elseif ($request->read_status === 'unread') {
                $query->unread();
            }
        }

        $contacts = $query->orderBy('created_at', 'desc')->get();

        $filename = 'contacts_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($contacts) {
            $file = fopen('php://output', 'w');
            
            // CSV headers
            fputcsv($file, [
                'ID', 'Name', 'Email', 'Phone', 'Subject', 'Message', 
                'Status', 'Read Status', 'Admin Notes', 'IP Address', 
                'User Agent', 'Created At', 'Updated At'
            ]);
            
            // CSV data
            foreach ($contacts as $contact) {
                fputcsv($file, [
                    $contact->id,
                    $contact->name,
                    $contact->email,
                    $contact->phone,
                    $contact->subject,
                    $contact->message,
                    $contact->status,
                    $contact->is_read ? 'Read' : 'Unread',
                    $contact->admin_notes,
                    $contact->ip_address,
                    $contact->user_agent,
                    $contact->created_at,
                    $contact->updated_at
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }


    /**
     * Send a reply email to the contact
     */
    public function reply(Request $request, Contact $contact)
    {
        $validated = $request->validate([
            'reply_subject' => 'required|string|max:255',
            'reply_message' => 'required|string',
        ]);

        try {
            Mail::to($contact->email)->send(new ContactReply(
                $contact,
                $validated['reply_subject'],
                $validated['reply_message']
            ));

            // Update admin notes and status to reflect reply activity
            $notesPrefix = "Replied on " . now()->format('Y-m-d H:i') . ":\n";
            $newNotes = trim(($contact->admin_notes ? ($contact->admin_notes . "\n\n") : '') . $notesPrefix . $validated['reply_message']);

            $contact->update([
                'admin_notes' => $newNotes,
                'status' => $request->boolean('mark_resolved')
                    ? 'resolved'
                    : (in_array($contact->status, ['resolved', 'closed']) ? $contact->status : 'in_progress'),
            ]);

            // Log interaction record
            ContactInteraction::create([
                'contact_id' => $contact->id,
                'admin_id' => Auth::id(),
                'type' => 'reply',
                'message' => $validated['reply_message'],
                'meta' => [
                    'subject' => $validated['reply_subject'],
                ],
            ]);

            return back()->with('success', 'Reply sent successfully.');
        } catch (\Exception $e) {
            \Log::error('Failed to send contact reply: ' . $e->getMessage());
            return back()->with('error', 'Failed to send reply. Please try again.');
        }
    }


}
