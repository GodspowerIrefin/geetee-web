<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactFormSubmission;

class ContactController extends Controller
{
    /**
     * Store a new contact form submission
     */
    public function store(Request $request)
    {
        // Validate new contact form fields
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'service_required' => 'required|string|max:255',
            'service_other' => 'nullable|string|max:255',
            'preferred_datetime' => 'nullable|date',
            'notes' => 'nullable|string|max:5000',
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Resolve selected service (handle "Other")
            $service = $request->service_required === 'Other'
                ? ($request->service_other ?: 'Other')
                : $request->service_required;

            $contact = Contact::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                // Keep legacy subject/message populated for admin/email views
                'subject' => 'Contact Inquiry: ' . $service,
                'message' => $request->notes ?? '',
                // New fields
                'service_required' => $service,
                'preferred_datetime' => $request->preferred_datetime ? \Carbon\Carbon::parse($request->preferred_datetime) : null,
                'notes' => $request->notes,
                // Status alignment with enum migration
                'status' => 'pending',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            // Send notification email to admin (optional)
            try {
                $adminEmail = env('ADMIN_EMAIL', 'admin@cklstudies.com');
                if ($adminEmail) {
                    Mail::to($adminEmail)->send(new ContactFormSubmission($contact));
                }
            } catch (\Exception $e) {
                // Log email error but don't fail the submission
                \Log::error('Failed to send contact form notification email: ' . $e->getMessage());
            }

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Thank you for your message! We will get back to you soon.'
                ]);
            }

            return redirect()->back()->with('success', 'Thank you for your message! We will get back to you soon.');
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'There was an error submitting your message. Please try again.'
                ], 500);
            }
            
            return redirect()->back()
                ->with('error', 'There was an error submitting your message. Please try again.')
                ->withInput();
        }
    }
}
