<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuoteRequest;
use App\Models\Project;
use App\Mail\QuoteProcessedMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class QuoteRequestController extends Controller
{
    /**
     * Display a listing of the quote requests.
     */
    public function index(Request $request)
    {
        $status = $request->query('status');
        $query = QuoteRequest::query()->latest();
        if ($status) {
            $query->where('status', $status);
        }
        $quotes = $query->paginate(20);

        return view('admin.quotes.index', compact('quotes', 'status'));
    }

    /**
     * Display the specified quote request.
     */
    public function show(QuoteRequest $quoteRequest)
    {
        $projects = Project::whereIn('id', $quoteRequest->project_ids ?? [])->get();
        return view('admin.quotes.show', compact('quoteRequest', 'projects'));
    }

    /**
     * Update the specified quote request (e.g., status).
     */
    public function update(Request $request, QuoteRequest $quoteRequest)
    {
        $validated = $request->validate([
            'status' => 'required|in:new,in_review,processed',
        ]);

        $quoteRequest->update(['status' => $validated['status']]);

        // If processed, generate PDF and email to requester
        if ($validated['status'] === 'processed') {
            $projects = Project::whereIn('id', $quoteRequest->project_ids ?? [])->get();

            // Render PDF from view
            $pdf = Pdf::loadView('admin.quotes.pdf', [
                'quoteRequest' => $quoteRequest,
                'projects' => $projects,
            ]);

            // Save PDF to storage for admin download
            $path = "quotes/quote-{$quoteRequest->id}.pdf";
            Storage::disk('local')->put($path, $pdf->output());

            // Email PDF to requester
            if ($quoteRequest->email) {
                try {
                    Mail::to($quoteRequest->email)
                        ->send(new QuoteProcessedMail($quoteRequest, $projects, Storage::path($path)));
                } catch (\Throwable $e) {
                    \Log::error('Quote processed mail failed: ' . $e->getMessage());
                }
            }
        }

        return redirect()
            ->route('admin.quotes.show', $quoteRequest)
            ->with('success', 'Quote request status updated.');
    }

    /**
     * Remove the specified quote request from storage.
     */
    public function destroy(QuoteRequest $quoteRequest)
    {
        $quoteRequest->delete();
        return redirect()
            ->route('admin.quotes.index')
            ->with('success', 'Quote request deleted successfully.');
    }

    /**
     * Download the generated quote PDF.
     */
    public function download(QuoteRequest $quoteRequest)
    {
        $path = "quotes/quote-{$quoteRequest->id}.pdf";
        if (!Storage::disk('local')->exists($path)) {
            return redirect()
                ->route('admin.quotes.show', $quoteRequest)
                ->with('error', 'Quote PDF not found. Please mark as processed to generate.');
        }

        return response()->download(Storage::path($path), "quote-{$quoteRequest->id}.pdf");
    }
}
