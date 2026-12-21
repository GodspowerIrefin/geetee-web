<?php

namespace App\Http\Controllers;

use App\Mail\ProjectQuoteRequest;
use App\Models\Project;
use App\Models\QuoteRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class QuoteController extends Controller
{
    /**
     * Show the project quotation page.
     */
    public function projectQuote()
    {
        $projects = Project::published()
            ->where('quotable', true)
            ->ordered()
            ->get();

        return view('projects.quote', compact('projects'));
    }

    /**
     * Handle submission of project quotation request.
     */
    public function submitProjectQuote(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'organization' => 'nullable|string|max:255',
            'address' => 'required|string|max:500',
            'phone' => 'required|string|max:50',
            'email' => 'required|email|max:255',
            'notes' => 'nullable|string',
            'projects' => 'required|array|min:1',
            'projects.*' => 'exists:projects,id',
        ]);

        $selectedProjects = Project::whereIn('id', $validated['projects'])->get();

        // Persist quote request
        $quoteRequest = QuoteRequest::create([
            'full_name'   => $validated['full_name'],
            'organization'=> $validated['organization'] ?? null,
            'address'     => $validated['address'],
            'phone'       => $validated['phone'],
            'email'       => $validated['email'],
            'notes'       => $validated['notes'] ?? null,
            'project_ids' => $validated['projects'],
            'status'      => 'new',
        ]);

        // Send email to requester with quote details
        Mail::to($validated['email'])
            ->send(new ProjectQuoteRequest(
                $validated,
                $selectedProjects
            ));

        // Optionally notify admin (bcc)
        $adminEmail = config('mail.from.address');
        if ($adminEmail) {
            Mail::to($adminEmail)
                ->send(new ProjectQuoteRequest(
                    $validated,
                    $selectedProjects,
                    true // admin copy
                ));
        }

        return redirect()->route('project.quote')
            ->with('success', 'Your quote request has been sent. Please check your email for details.');
    }
}
