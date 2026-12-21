<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Newsletter;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class NewsletterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Newsletter::query();

        // Search functionality
        if ($request->filled('search')) {
            $query->where('email', 'like', '%' . $request->search . '%')
                  ->orWhere('name', 'like', '%' . $request->search . '%');
        }

        // Filter by status
        if ($request->filled('status')) {
            switch ($request->status) {
                case 'active':
                    $query->where('status', 'active');
                    break;
                case 'inactive':
                    $query->where('status', 'inactive');
                    break;
                case 'verified':
                    $query->whereNotNull('verified_at');
                    break;
                case 'unverified':
                    $query->whereNull('verified_at');
                    break;
                case 'unsubscribed':
                    $query->whereNotNull('unsubscribed_at');
                    break;
            }
        }

        // Filter by source
        if ($request->filled('source')) {
            $query->where('source', $request->source);
        }

        // Filter by date range
        if ($request->filled('date_range')) {
            switch ($request->date_range) {
                case 'today':
                    $query->whereDate('created_at', today());
                    break;
                case 'week':
                    $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
                    break;
                case 'month':
                    $query->whereMonth('created_at', now()->month)
                          ->whereYear('created_at', now()->year);
                    break;
            }
        }

        // Sorting
        $sortBy = $request->get('sort', 'created_at');
        $sortOrder = $request->get('order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $newsletters = $query->paginate(15);
        
        // Calculate stats
        $stats = [
            'total' => Newsletter::count(),
            'active' => Newsletter::where('status', 'active')->count(),
            'unverified' => Newsletter::whereNull('verified_at')->count(),
            'unsubscribed' => Newsletter::whereNotNull('unsubscribed_at')->count(),
        ];

        // AJAX response for table content
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'html' => view('admin.newsletters.partials.table', compact('newsletters'))->render(),
                'pagination' => $newsletters->appends(request()->query())->links()->render(),
                'stats' => $stats
            ]);
        }

        return view('admin.newsletters.index', compact('newsletters', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.newsletters.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|unique:newsletters,email',
            'name' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive',
            'source' => 'nullable|string|max:255',
            'ip_address' => 'nullable|ip'
        ]);

        // Set IP if not provided
        if (empty($validated['ip_address'])) {
            $validated['ip_address'] = $request->ip();
        }

        // Auto-verify if created by admin
        $validated['verified_at'] = now();
        $validated['verification_token'] = Str::random(60);

        $newsletter = Newsletter::create($validated);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Newsletter subscription created successfully.',
                'newsletter' => $newsletter
            ]);
        }

        return redirect()->route('admin.newsletters.index')
                        ->with('success', 'Newsletter subscription created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Newsletter $newsletter)
    {
        return view('admin.newsletters.show', compact('newsletter'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Newsletter $newsletter)
    {
        return view('admin.newsletters.edit', compact('newsletter'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Newsletter $newsletter)
    {
        $validated = $request->validate([
            'email' => 'required|email|unique:newsletters,email,' . $newsletter->id,
            'name' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive',
            'source' => 'nullable|string|max:255'
        ]);

        $newsletter->update($validated);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Newsletter subscription updated successfully.',
                'newsletter' => $newsletter->fresh()
            ]);
        }

        return redirect()->route('admin.newsletters.index')
                        ->with('success', 'Newsletter subscription updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Newsletter $newsletter)
    {
        $newsletter->delete();

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Newsletter subscription deleted successfully.'
            ]);
        }

        return redirect()->route('admin.newsletters.index')
                        ->with('success', 'Newsletter subscription deleted successfully.');
    }

    /**
     * Verify newsletter subscription
     */
    public function verify(Newsletter $newsletter)
    {
        $newsletter->verify();
        
        return response()->json([
            'success' => true,
            'message' => 'Newsletter subscription verified successfully.',
            'is_verified' => true
        ]);
    }

    /**
     * Unsubscribe newsletter
     */
    public function unsubscribe(Newsletter $newsletter)
    {
        $newsletter->unsubscribe();
        
        return response()->json([
            'success' => true,
            'message' => 'Newsletter subscription cancelled successfully.',
            'is_unsubscribed' => true
        ]);
    }

    /**
     * Resubscribe newsletter
     */
    public function resubscribe(Newsletter $newsletter)
    {
        $newsletter->update([
            'status' => 'active',
            'unsubscribed_at' => null
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Newsletter subscription reactivated successfully.',
            'is_unsubscribed' => false
        ]);
    }

    /**
     * Toggle newsletter status
     */
    public function toggleStatus(Newsletter $newsletter)
    {
        $newsletter->update([
            'status' => $newsletter->status === 'active' ? 'inactive' : 'active'
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Newsletter status updated successfully.',
            'status' => $newsletter->status
        ]);
    }

    /**
     * Bulk action for newsletters
     */
    public function bulkAction(Request $request)
    {
        $validated = $request->validate([
            'action' => 'required|in:verify,unsubscribe,resubscribe,activate,deactivate,delete',
            'newsletter_ids' => 'required|array',
            'newsletter_ids.*' => 'exists:newsletters,id'
        ]);

        $newsletters = Newsletter::whereIn('id', $validated['newsletter_ids']);
        $count = $newsletters->count();
        
        switch ($validated['action']) {
            case 'verify':
                $newsletters->update([
                    'verified_at' => now(),
                    'verification_token' => null
                ]);
                $message = "Newsletter subscriptions verified successfully. ({$count} items)";
                break;
            case 'unsubscribe':
                $newsletters->update([
                    'status' => 'inactive',
                    'unsubscribed_at' => now()
                ]);
                $message = "Newsletter subscriptions cancelled successfully. ({$count} items)";
                break;
            case 'resubscribe':
                $newsletters->update([
                    'status' => 'active',
                    'unsubscribed_at' => null
                ]);
                $message = "Newsletter subscriptions reactivated successfully. ({$count} items)";
                break;
            case 'activate':
                $newsletters->update(['status' => 'active']);
                $message = "Newsletter subscriptions activated successfully. ({$count} items)";
                break;
            case 'deactivate':
                $newsletters->update(['status' => 'inactive']);
                $message = "Newsletter subscriptions deactivated successfully. ({$count} items)";
                break;
            case 'delete':
                $newsletters->delete();
                $message = "Newsletter subscriptions deleted successfully. ({$count} items)";
                break;
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message
            ]);
        }

        return redirect()->route('admin.newsletters.index')
                        ->with('success', $message);
    }

    /**
     * Export newsletter subscribers
     */
    public function export(Request $request)
    {
        $query = Newsletter::query();

        // Apply same filters as index
        if ($request->filled('status')) {
            switch ($request->status) {
                case 'active':
                    $query->active();
                    break;
                case 'verified':
                    $query->verified();
                    break;
                case 'unverified':
                    $query->unverified();
                    break;
                case 'unsubscribed':
                    $query->unsubscribed();
                    break;
            }
        }

        $newsletters = $query->get();

        $filename = 'newsletter_subscribers_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($newsletters) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Email', 'Name', 'Status', 'Verified', 'Source', 'Subscribed At']);

            foreach ($newsletters as $newsletter) {
                fputcsv($file, [
                    $newsletter->email,
                    $newsletter->name,
                    $newsletter->status,
                    $newsletter->is_verified ? 'Yes' : 'No',
                    $newsletter->source,
                    $newsletter->created_at->format('Y-m-d H:i:s')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }



    /**
     * Verify newsletter subscriber
     */
    public function verifySubscriber(Newsletter $newsletter)
    {
        $newsletter->verify();

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Subscriber verified successfully.'
            ]);
        }

        return redirect()->back()->with('success', 'Subscriber verified successfully.');
    }
}
