<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Partner;
use Illuminate\Support\Facades\Validator;

class PartnerInterestController extends Controller
{
    /**
     * Store a new partner interest form submission
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'organization_name' => 'required|string|max:255',
            'contact_person' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'website' => 'nullable|url|max:255',
            'partnership_type' => 'required|in:strategic,sponsorship,resource_sharing,program_collaboration,other',
            'message' => 'required|string|min:10|max:2000',
            'terms' => 'required|accepted',
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please correct the errors below.',
                    'errors' => $validator->errors()
                ], 422);
            }
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Map partnership types from form to partners table format
            $partnershipTypeMapping = [
                'program_collaboration' => 'community',
                'sponsorship' => 'sponsor',
                'resource_sharing' => 'vendor',
                'strategic' => 'community',
                'other' => 'other'
            ];
            
            $mappedPartnershipType = $partnershipTypeMapping[$request->partnership_type] ?? 'other';

            Partner::create([
                'source' => 'interest',
                'name' => $request->organization_name,
                'organization_name' => $request->organization_name,
                'contact_person' => $request->contact_person,
                'email' => $request->email,
                'phone' => $request->phone,
                'website' => $request->website,
                'logo' => '',
                'partnership_type' => $mappedPartnershipType,
                'message' => $request->message,
                'interest_status' => 'pending',
                'admin_notes' => '',
                'status' => false, // Set as inactive by default
                'is_approved' => false,
                'featured' => false,
                'sort_order' => 0,
            ]);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Thank you for your interest in partnering with us! We will review your submission and get back to you soon.'
                ]);
            }

            return redirect()->back()->with('success', 'Thank you for your interest in partnering with us! We will review your submission and get back to you soon.');
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'There was an error submitting your form. Please try again.'
                ], 500);
            }
            return redirect()->back()
                ->with('error', 'There was an error submitting your form. Please try again.')
                ->withInput();
        }
    }
}
