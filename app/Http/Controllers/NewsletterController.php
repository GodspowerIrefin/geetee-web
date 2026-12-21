<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\NewsletterSubscription;

class NewsletterController extends Controller
{
    public function subscribe(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'name' => ['nullable', 'string', 'max:255'],
        ]);

        $email = strtolower(trim($validated['email']));

        $subscription = NewsletterSubscription::firstOrNew(['email' => $email]);
        $subscription->fill([
            'name' => $validated['name'] ?? null,
            'source' => $request->input('source', 'footer_form'),
            'ip_address' => $request->ip(),
            'user_agent' => substr($request->userAgent() ?? '', 0, 255),
        ]);
        $subscription->status = 'subscribed';
        $subscription->save();

        return response()->json([
            'success' => true,
            'message' => 'Subscription confirmed. Welcome aboard!'
        ]);
    }

    public function unsubscribe(Request $request)
    {
        $request->validate(['email' => ['required', 'email']]);
        $email = strtolower(trim($request->input('email')));
        $subscription = NewsletterSubscription::where('email', $email)->first();
        if (!$subscription) {
            return response()->json(['success' => false, 'message' => 'Subscription not found'], 404);
        }
        $subscription->status = 'unsubscribed';
        $subscription->save();
        return response()->json(['success' => true, 'message' => 'You have been unsubscribed.']);
    }

    public function status(Request $request)
    {
        $request->validate(['email' => ['required', 'email']]);
        $email = strtolower(trim($request->input('email')));
        $subscription = NewsletterSubscription::where('email', $email)->first();
        return response()->json([
            'subscribed' => (bool) $subscription && $subscription->status === 'subscribed'
        ]);
    }
}