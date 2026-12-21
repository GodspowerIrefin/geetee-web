<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EventRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RegistrationController extends Controller
{
    /**
     * Display a listing of event registrations.
     */
    public function index(Request $request)
    {
        $query = EventRegistration::query();
        
        // Filter by event type
        if ($request->filled('event_type')) {
            $query->where('event_type', $request->event_type);
        }
        
        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // Filter by payment status
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }
        
        // Filter by date range
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
        
        // Search by name, email, or phone
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('organization', 'like', "%{$search}%");
            });
        }
        
        $registrations = $query->orderBy('created_at', 'desc')->paginate(20);
        
        // Get statistics
        $stats = $this->getRegistrationStats();
        
        return view('admin.registrations.index', compact('registrations', 'stats'));
    }
    
    /**
     * Display the specified registration.
     */
    public function show(EventRegistration $registration)
    {
        return view('admin.registrations.show', compact('registration'));
    }
    
    /**
     * Update the registration status.
     */
    public function updateStatus(Request $request, EventRegistration $registration)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled',
            'payment_status' => 'required|in:pending,completed,failed,refunded'
        ]);
        
        $registration->update([
            'status' => $request->status,
            'payment_status' => $request->payment_status
        ]);
        
        return redirect()->back()->with('success', 'Registration status updated successfully.');
    }
    
    /**
     * Update the attendance status.
     */
    public function updateAttendance(Request $request, EventRegistration $registration)
    {
        $request->validate([
            'attended' => 'required|boolean'
        ]);
        
        $registration->update([
            'attended' => $request->attended
        ]);
        
        $message = $request->attended ? 'Marked as attended' : 'Marked as not attended';
        
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'attended' => $registration->attended
            ]);
        }
        
        return redirect()->back()->with('success', $message);
    }
    
    /**
     * Delete a registration.
     */
    public function destroy(EventRegistration $registration)
    {
        $registration->delete();
        
        return redirect()->route('admin.registrations.index')
                        ->with('success', 'Registration deleted successfully.');
    }
    
    /**
     * Export registrations to CSV.
     */
    public function export(Request $request)
    {
        $query = EventRegistration::query();
        
        // Apply same filters as index
        if ($request->filled('event_type')) {
            $query->where('event_type', $request->event_type);
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        
        $registrations = $query->orderBy('created_at', 'desc')->get();
        
        $filename = 'registrations_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        $callback = function() use ($registrations) {
            $file = fopen('php://output', 'w');
            
            // CSV headers
            fputcsv($file, [
                'ID',
                'Name',
                'Email',
                'Phone',
                'Organization',
                'Event Type',
                'Registration Type',
                'Payment Method',
                'Amount',
                'Status',
                'Payment Status',
                'Payment Reference',
                'Special Requirements',
                'Registered At'
            ]);
            
            // CSV data
            foreach ($registrations as $registration) {
                fputcsv($file, [
                    $registration->id,
                    $registration->full_name,
                    $registration->email,
                    $registration->phone,
                    $registration->organization,
                    $registration->event_type_label,
                    ucfirst($registration->registration_type),
                    $registration->payment_method ? ucfirst(str_replace('_', ' ', $registration->payment_method)) : 'N/A',
                    $registration->amount ? '$' . number_format($registration->amount, 2) : 'Free',
                    ucfirst($registration->status),
                    ucfirst($registration->payment_status),
                    $registration->payment_reference,
                    $registration->special_requirements,
                    $registration->created_at->format('Y-m-d H:i:s')
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
    
    /**
     * Get registration statistics.
     */
    private function getRegistrationStats()
    {
        return [
            'total' => EventRegistration::count(),
            'pending' => EventRegistration::where('status', 'pending')->count(),
            'confirmed' => EventRegistration::where('status', 'confirmed')->count(),
            'cancelled' => EventRegistration::where('status', 'cancelled')->count(),
            'payment_pending' => EventRegistration::where('payment_status', 'pending')->count(),
            'payment_completed' => EventRegistration::where('payment_status', 'completed')->count(),
            'total_revenue' => EventRegistration::where('payment_status', 'completed')->sum('amount'),
            'free_registrations' => EventRegistration::where('registration_type', 'free')->count(),
            'paid_registrations' => EventRegistration::where('registration_type', 'paid')->count(),
        ];
    }
}