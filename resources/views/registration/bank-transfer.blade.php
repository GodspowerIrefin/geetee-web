@extends('layouts.app')

@section('title', 'Bank Transfer Instructions - CKLS')

@section('content')
<!-- Bank Transfer Banner -->
<div class="rts-breadcrumb-area bg-breadcrumb bg_image">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb-main-wrapper">
                    <h1 class="title">Bank Transfer Instructions</h1>
                    <div class="pagination-wrapper">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('registration.index') }}">Registration</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Bank Transfer</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bank Transfer Content -->
<div class="rts-contact-form-area rts-section-gap">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="bank-transfer-wrapper">
                    <!-- Header -->
                    <div class="text-center mb-5">
                        <div class="bank-icon mb-3">
                            <i class="fa-solid fa-university"></i>
                        </div>
                        <h2 class="title mb-3">Complete Your Payment</h2>
                        <p class="lead">Please follow the instructions below to complete your registration payment via bank transfer.</p>
                    </div>
                    
                    @if(session('registration'))
                        @php $registration = session('registration'); @endphp
                        
                        <!-- Registration Summary -->
                        <div class="registration-summary card mb-4">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">Registration Summary</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <p><strong>Name:</strong> {{ $registration->full_name }}</p>
                                        <p><strong>Program:</strong> {{ $registration->event_type_label }}</p>
                                        <p><strong>Registration ID:</strong> #{{ str_pad($registration->id, 6, '0', STR_PAD_LEFT) }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong>Amount:</strong> <span class="h5 text-primary">${{ number_format($registration->amount, 2) }}</span></p>
                                        <p><strong>Payment Reference:</strong> <code>{{ $registration->payment_reference }}</code></p>
                                        <p><strong>Status:</strong> 
                                            <span class="badge bg-warning">Payment Pending</span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Bank Transfer Details -->
                        <div class="bank-details-card card mb-4">
                            <div class="card-header bg-success text-white">
                                <h5 class="mb-0">
                                    <i class="fa-solid fa-bank me-2"></i>
                                    Bank Transfer Details
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="bank-info">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="info-item mb-3">
                                                <label class="info-label">Bank Name:</label>
                                                <div class="info-value">{{ setting('payment_bank_name', 'CKLS Foundation Bank') }}</div>
                                            </div>
                                            <div class="info-item mb-3">
                                                <label class="info-label">Account Name:</label>
                                                <div class="info-value">{{ setting('payment_account_name', 'Center for Knowledge and Leadership Studies') }}</div>
                                            </div>
                                            <div class="info-item mb-3">
                                                <label class="info-label">Account Number:</label>
                                                <div class="info-value copy-text" data-copy="{{ setting('payment_account_number', '1234567890') }}">
                                                    {{ setting('payment_account_number', '1234567890') }}
                                                    <button class="copy-btn" onclick="copyToClipboard('{{ setting('payment_account_number', '1234567890') }}')">
                                                        <i class="fa-solid fa-copy"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="info-item mb-3">
                                                <label class="info-label">Sort Code:</label>
                                                <div class="info-value copy-text" data-copy="{{ setting('payment_sort_code', '12-34-56') }}">
                                                    {{ setting('payment_sort_code', '12-34-56') }}
                                                    <button class="copy-btn" onclick="copyToClipboard('{{ setting('payment_sort_code', '12-34-56') }}')">
                                                        <i class="fa-solid fa-copy"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="info-item mb-3">
                                                <label class="info-label">Payment Reference:</label>
                                                <div class="info-value copy-text reference-highlight" data-copy="{{ $registration->payment_reference }}">
                                                    {{ $registration->payment_reference }}
                                                    <button class="copy-btn" onclick="copyToClipboard('{{ $registration->payment_reference }}')">
                                                        <i class="fa-solid fa-copy"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="info-item mb-3">
                                                <label class="info-label">Amount:</label>
                                                <div class="info-value amount-highlight">${{ number_format($registration->amount, 2) }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                    
                    <!-- Important Instructions -->
                    <div class="instructions-card card mb-4">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="mb-0">
                                <i class="fa-solid fa-exclamation-triangle me-2"></i>
                                Important Instructions
                            </h5>
                        </div>
                        <div class="card-body">
                            <ol class="instruction-list">
                                <li><strong>Include the Payment Reference:</strong> Always include the payment reference in your bank transfer to ensure proper processing of your payment.</li>
                                <li><strong>Transfer the Exact Amount:</strong> Please transfer the exact amount shown above to avoid delays in processing.</li>
                                <li><strong>Processing Time:</strong> Bank transfers typically take 1-3 business days to process. Your registration will be confirmed once payment is received.</li>
                                <li><strong>Keep Your Receipt:</strong> Save your bank transfer receipt as proof of payment.</li>
                                <li><strong>Contact Us:</strong> If you have any issues with the transfer, please contact us immediately with your registration ID and payment reference.</li>
                            </ol>
                        </div>
                    </div>
                    
                    <!-- Contact Information -->
                    <div class="contact-info card mb-4">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0">
                                <i class="fa-solid fa-headset me-2"></i>
                                Need Help?
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Email:</strong> payments@ckls.org</p>
                                    <p><strong>Phone:</strong> +1 (555) 123-4567</p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>Business Hours:</strong> Mon-Fri, 9:00 AM - 5:00 PM</p>
                                    <p><strong>Response Time:</strong> Within 24 hours</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="text-center">
                        <a href="{{ route('registration.success') }}" class="rts-btn btn-primary me-3">
                            <i class="fa-solid fa-check me-2"></i>
                            I've Made the Transfer
                        </a>
                        <a href="{{ route('contact') }}" class="rts-btn btn-outline-primary">
                            <i class="fa-solid fa-phone me-2"></i>
                            Contact Support
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.bank-transfer-wrapper {
    padding: 40px;
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.bank-icon i {
    font-size: 60px;
    color: var(--primary-color, #02134F);
}

.registration-summary .card-header {
    background-color: var(--primary-color, #02134F) !important;
}

.info-item {
    position: relative;
}

.info-label {
    font-weight: 600;
    color: #666;
    font-size: 0.9em;
    display: block;
    margin-bottom: 5px;
}

.info-value {
    font-size: 1.1em;
    font-weight: 500;
    color: #333;
    padding: 8px 12px;
    background: #f8f9fa;
    border-radius: 5px;
    position: relative;
}

.copy-text {
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.copy-text:hover {
    background: #e9ecef;
}

.copy-btn {
    position: absolute;
    right: 8px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: var(--primary-color, #02134F);
    cursor: pointer;
    padding: 4px;
    border-radius: 3px;
    transition: background-color 0.3s ease;
}

.copy-btn:hover {
    background: rgba(38, 120, 161, 0.1);
}

.reference-highlight {
    background: #fff3cd !important;
    border: 2px solid #ffc107;
    font-family: 'Courier New', monospace;
    font-weight: 700;
}

.amount-highlight {
    background: #d1ecf1 !important;
    border: 2px solid #17a2b8;
    font-size: 1.3em !important;
    font-weight: 700;
    color: #0c5460;
}

.instruction-list {
    margin: 0;
    padding-left: 20px;
}

.instruction-list li {
    margin-bottom: 15px;
    line-height: 1.6;
}

.badge {
    font-size: 0.8em;
    padding: 0.5em 0.75em;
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

.copy-success {
    background: #d4edda !important;
    border-color: #28a745 !important;
}
</style>

<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        // Show success feedback
        const copyBtn = event.target.closest('.copy-btn');
        const originalIcon = copyBtn.innerHTML;
        copyBtn.innerHTML = '<i class="fa-solid fa-check"></i>';
        copyBtn.style.color = '#28a745';
        
        // Add success styling to parent
        const infoValue = copyBtn.closest('.info-value');
        infoValue.classList.add('copy-success');
        
        // Reset after 2 seconds
        setTimeout(() => {
            copyBtn.innerHTML = originalIcon;
            copyBtn.style.color = '';
            infoValue.classList.remove('copy-success');
        }, 2000);
        
        // Show toast notification
        showToast('Copied to clipboard!');
    }).catch(function(err) {
        console.error('Could not copy text: ', err);
        showToast('Failed to copy. Please copy manually.', 'error');
    });
}

function showToast(message, type = 'success') {
    // Create toast element
    const toast = document.createElement('div');
    toast.className = `toast-notification toast-${type}`;
    toast.textContent = message;
    toast.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: ${type === 'success' ? '#28a745' : '#dc3545'};
        color: white;
        padding: 12px 20px;
        border-radius: 5px;
        z-index: 9999;
        font-weight: 500;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        transform: translateX(100%);
        transition: transform 0.3s ease;
    `;
    
    document.body.appendChild(toast);
    
    // Animate in
    setTimeout(() => {
        toast.style.transform = 'translateX(0)';
    }, 100);
    
    // Remove after 3 seconds
    setTimeout(() => {
        toast.style.transform = 'translateX(100%)';
        setTimeout(() => {
            document.body.removeChild(toast);
        }, 300);
    }, 3000);
}
</script>
@endsection