@extends('layouts.app')

@section('title', 'Registration Successful - CKLS')

@section('content')

<!-- Success Content -->
<div class="rts-contact-form-area rts-section-gap">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="success-wrapper text-center">
                    <!-- Success Icon -->
                    <div class="success-icon mb-4">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    
                    <!-- Success Message -->
                    <div class="success-content mb-5">
                        <h2 class="title mb-3">Thank You for Registering!</h2>
                        <p class="lead mb-4">Your registration has been successfully submitted.</p>
                        
                        @if(session('registration'))
                            @php $registration = session('registration'); @endphp
                            
                            <!-- Registration Details -->
                            <div class="registration-details card mb-4">
                                <div class="card-header bg-primary text-white">
                                    <h5 class="mb-0">Registration Details</h5>
                                </div>
                                <div class="card-body text-start">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p><strong>Name:</strong> {{ $registration->full_name }}</p>
                                            <p><strong>Email:</strong> {{ $registration->email }}</p>
                                            @if($registration->phone)
                                                <p><strong>Phone:</strong> {{ $registration->phone }}</p>
                                            @endif
                                        </div>
                                        <div class="col-md-6">
                                            <p><strong>Program:</strong> {{ $registration->event_type_label }}</p>
                                            <p><strong>Registration ID:</strong> #{{ str_pad($registration->id, 6, '0', STR_PAD_LEFT) }}</p>
                                            <p><strong>Status:</strong> 
                                                <span class="badge {{ $registration->status === 'confirmed' ? 'bg-success' : 'bg-warning' }}">
                                                    {{ ucfirst($registration->status) }}
                                                </span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            @if($registration->payment_status === 'pending')
                                <!-- Payment Instructions -->
                                <div class="payment-instructions card mb-4">
                                    <div class="card-header bg-warning text-dark">
                                        <h5 class="mb-0">Payment Required</h5>
                                    </div>
                                    <div class="card-body text-start">
                                        @if($registration->payment_method === 'card')
                                            <p class="mb-3">Your card payment is being processed. You should receive a confirmation email shortly.</p>
                                            <div class="alert alert-info">
                                                <i class="fa-solid fa-info-circle me-2"></i>
                                                <strong>Payment Reference:</strong> {{ $registration->payment_reference }}
                                            </div>
                                        @elseif($registration->payment_method === 'bank_transfer')
                                            <p class="mb-3">Please complete your payment using the bank transfer details below:</p>
                                            <div class="bank-details bg-light p-3 rounded">
                                                <h6>Bank Transfer Details:</h6>
                                                <p><strong>Bank Name:</strong> CKLS Foundation Bank</p>
                                                <p><strong>Account Name:</strong> Center for Knowledge and Leadership Studies</p>
                                                <p><strong>Account Number:</strong> 1234567890</p>
                                                <p><strong>Sort Code:</strong> 12-34-56</p>
                                                <p><strong>Reference:</strong> {{ $registration->payment_reference }}</p>
                                                <p><strong>Amount:</strong> ${{ number_format($registration->amount, 2) }}</p>
                                            </div>
                                            <div class="alert alert-warning mt-3">
                                                <i class="fa-solid fa-exclamation-triangle me-2"></i>
                                                <strong>Important:</strong> Please include the reference number in your transfer to ensure proper processing.
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @elseif($registration->payment_status === 'completed')
                                <!-- Payment Confirmed -->
                                <div class="payment-confirmed card mb-4">
                                    <div class="card-header bg-success text-white">
                                        <h5 class="mb-0">Payment Confirmed</h5>
                                    </div>
                                    <div class="card-body text-start">
                                        <p class="mb-0">Your payment has been successfully processed. You now have full access to all program materials.</p>
                                    </div>
                                </div>
                            @endif
                        @endif
                    </div>
                    
                    <!-- Next Steps -->
                    <div class="next-steps mb-5">
                        <h4 class="mb-3">What's Next?</h4>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <div class="step-item">
                                    <div class="step-icon mb-2">
                                        <i class="fa-solid fa-envelope"></i>
                                    </div>
                                    <h6>Check Your Email</h6>
                                    <p class="small">You'll receive a confirmation email with program details and next steps.</p>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="step-item">
                                    <div class="step-icon mb-2">
                                        <i class="fa-solid fa-calendar"></i>
                                    </div>
                                    <h6>Mark Your Calendar</h6>
                                    <p class="small">Program dates and schedules will be sent to your registered email address.</p>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="step-item">
                                    <div class="step-icon mb-2">
                                        <i class="fa-solid fa-users"></i>
                                    </div>
                                    <h6>Join Our Community</h6>
                                    <p class="small">Connect with fellow participants and access exclusive resources.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="action-buttons d-flex justify-content-center align-items-center">
                        <a href="{{ route('home') }}" class="rts-btn btn-primary me-3">
                            <i class="fa-solid fa-home me-2"></i>
                            Return to Home
                        </a>
                        <a href="{{ route('contact') }}" class="rts-btn btn-outline-primary">
                            <i class="fa-solid fa-phone me-2"></i>
                            Contact Us
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.success-wrapper {
    padding: 40px;
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.success-icon i {
    font-size: 80px;
    color: #28a745;
    animation: successPulse 2s ease-in-out infinite;
}

@keyframes successPulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.1); }
}

.registration-details .card-header {
    background-color: var(--primary-color, #02134F) !important;
}

.step-item {
    padding: 20px;
    border-radius: 10px;
    background: #f8f9fa;
    height: 100%;
    transition: transform 0.3s ease;
}

.step-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.step-icon i {
    font-size: 30px;
    color: var(--primary-color, #02134F);
}

.bank-details {
    font-family: 'Courier New', monospace;
}

.badge {
    font-size: 0.8em;
    padding: 0.5em 0.75em;
}

.alert {
    border-radius: 8px;
    border: none;
}

.btn-outline-primary {
    border: 2px solid var(--primary-color, #02134F);
    color: var(--primary-color, #02134F);
    background: transparent;
}

.btn-outline-primary:hover {
    background: var(--primary-color, #02134F);
    color: white;
}
</style>
@endsection