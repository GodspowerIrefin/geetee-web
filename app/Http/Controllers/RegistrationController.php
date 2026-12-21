<?php

namespace App\Http\Controllers;

use App\Models\EventRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class RegistrationController extends Controller
{
    /**
     * Display the registration form
     */
    public function index()
    {
        $eventTypes = EventRegistration::getEventTypes();
        return view('registration.index', compact('eventTypes'));
    }

    /**
     * Handle registration form submission
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:event_registrations,email',
            'phone' => 'nullable|string|max:20',
            'organization' => 'nullable|string|max:255',
            'event_type' => 'required|in:' . implode(',', array_keys(EventRegistration::getEventTypes())),
            'registration_type' => 'required|in:free,paid',
            'payment_method' => 'required_if:registration_type,paid|in:card,bank_transfer',
            'special_requirements' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $data = $validator->validated();
        
        // Set amount based on registration type
        $data['amount'] = $data['registration_type'] === 'paid' ? $this->getEventPrice($data['event_type']) : 0;
        
        // Generate payment reference for paid registrations
        if ($data['registration_type'] === 'paid') {
            $data['payment_reference'] = 'CKLS-' . strtoupper(Str::random(8));
        }

        $registration = EventRegistration::create($data);

        if ($registration->registration_type === 'paid') {
            return $this->handlePayment($registration, $request);
        }

        // For free registrations, mark as confirmed
        $registration->update([
            'status' => 'confirmed',
            'payment_status' => 'completed'
        ]);

        return redirect()->route('registration.success', $registration->id)
            ->with('success', 'Registration completed successfully!');
    }

    /**
     * Handle payment processing
     */
    private function handlePayment(EventRegistration $registration, Request $request)
    {
        if ($registration->payment_method === 'card') {
            // In a real application, integrate with payment gateway like Stripe, PayPal, etc.
            // For demo purposes, we'll simulate payment processing
            return $this->processCardPayment($registration, $request);
        } else {
            // Bank transfer - provide bank details
            return $this->processBankTransfer($registration);
        }
    }

    /**
     * Process card payment (simulation)
     */
    private function processCardPayment(EventRegistration $registration, Request $request)
    {
        // Simulate payment processing
        // In production, integrate with actual payment gateway
        
        $registration->update([
            'payment_status' => 'completed',
            'status' => 'confirmed'
        ]);

        return redirect()->route('registration.success', $registration->id)
            ->with('success', 'Payment processed successfully! Registration confirmed.');
    }

    /**
     * Process bank transfer
     */
    private function processBankTransfer(EventRegistration $registration)
    {
        return redirect()->route('registration.bank-transfer', $registration->id)
            ->with('info', 'Please complete your payment via bank transfer to confirm your registration.');
    }

    /**
     * Show success page
     */
    public function success($id = null)
    {
        if ($id) {
            $registration = EventRegistration::findOrFail($id);
            return view('registration.success', compact('registration'));
        }
        
        // If no ID provided, show general success page
        return view('registration.success');
    }

    /**
     * Show bank transfer details
     */
    public function bankTransfer($id)
    {
        $registration = EventRegistration::findOrFail($id);
        return view('registration.bank-transfer', compact('registration'));
    }

    /**
     * Get event pricing
     */
    private function getEventPrice($eventType)
    {
        $prices = [
            'leadership' => 299.00,
            'relationship' => 199.00,
            'manhood' => 249.00,
            'values' => 149.00,
            'character' => 179.00,
            'community' => 99.00,
        ];

        return $prices[$eventType] ?? 199.00;
    }
}