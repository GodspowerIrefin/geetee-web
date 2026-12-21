@extends('layouts.app')

@section('title', 'Event Registration - CKLS')

@section('content')
<!-- Registration Banner -->
<!-- <div class="rts-breadcrumb-area bg-breadcrumb bg_image">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb-main-wrapper">
                    <h1 class="title">Event Registration</h1>
                    <div class="pagination-wrapper">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Registration</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> -->

<!-- Registration Form Section -->
<div class="rts-contact-form-area rts-section-gap">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="contact-form-wrapper">
                    <div class="title-area text-center mb--40">
                        <span class="pre">Join Us</span>
                        <h2 class="title">Register for Our Programs</h2>
                        <p class="disc">Take the first step towards transformative leadership development and values-based education.</p>
                    </div>
                    
                    @if ($errors->any())
                        <div class="alert alert-danger mb-4">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('registration.store') }}" method="POST" class="registration-form">
                        @csrf
                        
                        <!-- Personal Information -->
                        <div class="form-section mb-5">
                            <h4 class="section-title mb-3">Personal Information</h4>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="first_name" class="form-label">First Name *</label>
                                        <input type="text" id="first_name" name="first_name" class="form-control" value="{{ old('first_name') }}" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="last_name" class="form-label">Last Name *</label>
                                        <input type="text" id="last_name" name="last_name" class="form-control" value="{{ old('last_name') }}" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="email" class="form-label">Email Address *</label>
                                        <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="phone" class="form-label">Phone Number</label>
                                        <input type="tel" id="phone" name="phone" class="form-control" value="{{ old('phone') }}">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group mb-3">
                                <label for="organization" class="form-label">Organization/Company</label>
                                <input type="text" id="organization" name="organization" class="form-control" value="{{ old('organization') }}">
                            </div>
                        </div>

                        <!-- Event Selection -->
                        <div class="form-section mb-5">
                            <h4 class="section-title mb-3">Event Selection</h4>
                            <div class="form-group mb-3">
                                <label for="event_type" class="form-label">Select Program *</label>
                                <select id="event_type" name="event_type" class="form-control" required>
                                    <option value="">Choose a program...</option>
                                    @foreach($eventTypes as $key => $label)
                                        <option value="{{ $key }}" data-price="{{ $key == 'leadership' ? '299.00' : ($key == 'relationship' ? '199.00' : ($key == 'manhood' ? '249.00' : ($key == 'values' ? '149.00' : ($key == 'character' ? '179.00' : ($key == 'community' ? '99.00' : '199.00'))))) }}" {{ old('event_type') == $key ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div id="pricing-info" class="alert alert-info" style="display: none;">
                                <strong>Program Fee:</strong> $<span id="program-price">0.00</span>
                            </div>
                        </div>

                        <!-- Registration Type -->
                        <div class="form-section mb-5">
                            <h4 class="section-title mb-3">Registration Type</h4>
                            <div class="registration-options">
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="radio" name="registration_type" id="free_registration" value="free" {{ old('registration_type') == 'free' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="free_registration">
                                        <strong>Free Registration</strong>
                                        <span class="d-block text-muted">Access to basic program materials and community events</span>
                                    </label>
                                </div>
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="radio" name="registration_type" id="paid_registration" value="paid" {{ old('registration_type') == 'paid' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="paid_registration">
                                        <strong>Premium Registration</strong>
                                        <span class="d-block text-muted">Full access to all program materials, mentorship, and certification</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Account Details (shown only for paid programs) -->
                        <div class="form-section mb-5" id="account-details-section" style="display: none;">
                            <h4 class="section-title mb-3">Payment Account Details</h4>
                            <div class="alert alert-success px-4 py-3">
                                <div class="row">
                                    <div class="col-md-6">
                                        <p><strong>Bank Name:</strong> {{ setting('payment_bank_name', 'CKLS Foundation Bank') }}</p>
                                        <p><strong>Account Name:</strong> {{ setting('payment_account_name', 'Center for Knowledge and Leadership Studies') }}</p>
                                        <p><strong>Account Number:</strong> {{ setting('payment_account_number', '1234567890') }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong>Sort Code:</strong> {{ setting('payment_sort_code', '12-34-56') }}</p>
                                        <p><strong>Swift Code:</strong> {{ setting('payment_swift_code', 'CKLSUS33') }}</p>
                                        <p><strong>Bank Address:</strong> {{ setting('payment_bank_address', '123 Education Street, Learning City') }}</p>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <p class="mb-0"><strong>Important:</strong> {!! setting('payment_instructions', 'Please use your registration reference as the payment reference when making the transfer.') !!}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Method (shown only for paid registration) -->
                        <div class="form-section mb-5" id="payment-section" style="display: none;">
                            <h4 class="section-title mb-3">Payment Method</h4>
                            <div class="payment-options">
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="radio" name="payment_method" id="card_payment" value="card" {{ old('payment_method') == 'card' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="card_payment">
                                        <i class="fa-solid fa-credit-card me-2"></i>
                                        <strong>Credit/Debit Card</strong>
                                        <span class="d-block text-muted">Secure online payment processing</span>
                                    </label>
                                </div>
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="radio" name="payment_method" id="bank_transfer" value="bank_transfer" {{ old('payment_method') == 'bank_transfer' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="bank_transfer">
                                        <i class="fa-solid fa-university me-2"></i>
                                        <strong>Bank Transfer</strong>
                                        <span class="d-block text-muted">Direct bank transfer with payment instructions</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Special Requirements -->
                        <div class="form-section mb-5">
                            <h4 class="section-title mb-3">Additional Information</h4>
                            <div class="form-group mb-3">
                                <label for="special_requirements" class="form-label">Special Requirements or Comments</label>
                                <textarea id="special_requirements" name="special_requirements" class="form-control" rows="4" placeholder="Any dietary restrictions, accessibility needs, or other special requirements...">{{ old('special_requirements') }}</textarea>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="text-center">
                            <button type="submit" class="rts-btn btn-primary btn-lg">
                                Complete Registration
                                <img class="injectable" src="{{ asset('assets/images/service/icons/13.svg') }}" alt="arrow">
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.registration-form .section-title {
    color: var(--primary-color, #02134F);
    font-weight: 600;
    border-bottom: 2px solid #e9ecef;
    padding-bottom: 10px;
}

.registration-form .form-label {
    font-weight: 500;
    color: #333;
    margin-bottom: 8px;
}

.registration-form .form-control {
    border: 2px solid #e9ecef;
    border-radius: 8px;
    padding: 12px 15px;
    font-size: 16px;
    transition: border-color 0.3s ease;
}

.registration-form .form-control:focus {
    border-color: var(--primary-color, #02134F);
    box-shadow: 0 0 0 0.2rem rgba(38, 120, 161, 0.25);
}

.registration-options .form-check,
.payment-options .form-check {
    border: 2px solid #e9ecef;
    border-radius: 8px;
    padding: 15px;
    transition: border-color 0.3s ease;
}

.registration-options .form-check:hover,
.payment-options .form-check:hover {
    border-color: var(--primary-color, #02134F);
}

.registration-options .form-check-input:checked + .form-check-label,
.payment-options .form-check-input:checked + .form-check-label {
    color: var(--primary-color, #02134F);
}

.alert {
    border-radius: 8px;
    border: none;
}

.alert-danger {
    background-color: #f8d7da;
    color: #721c24;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const eventTypeSelect = document.getElementById('event_type');
    const pricingInfo = document.getElementById('pricing-info');
    const programPrice = document.getElementById('program-price');
    const registrationTypeInputs = document.querySelectorAll('input[name="registration_type"]');
    const paymentSection = document.getElementById('payment-section');
    const accountDetailsSection = document.getElementById('account-details-section');
    const paymentMethodInputs = document.querySelectorAll('input[name="payment_method"]');
    
    let currentEventPrice = 0;
    
    function updatePricingInfo() {
        const selectedOption = eventTypeSelect.options[eventTypeSelect.selectedIndex];
        if (selectedOption && selectedOption.value) {
            currentEventPrice = parseFloat(selectedOption.dataset.price || 0);
            programPrice.textContent = currentEventPrice.toFixed(2);
            pricingInfo.style.display = 'block';
            
            // If event is free, hide paid registration option and show only free
            if (currentEventPrice === 0) {
                document.getElementById('paid_registration').closest('.form-check').style.display = 'none';
                document.getElementById('free_registration').checked = true;
                document.getElementById('free_registration').closest('.form-check').style.display = 'block';
            } else {
                // Show both options for paid events
                document.getElementById('paid_registration').closest('.form-check').style.display = 'block';
                document.getElementById('free_registration').closest('.form-check').style.display = 'block';
            }
            
            togglePaymentSection();
        } else {
            pricingInfo.style.display = 'none';
            currentEventPrice = 0;
        }
    }
    
    function togglePaymentSection() {
        const selectedType = document.querySelector('input[name="registration_type"]:checked');
        const isPaidRegistration = selectedType && selectedType.value === 'paid';
        const hasEventPrice = currentEventPrice > 0;
        
        // Show account details only for paid programs with cost > 0
        if (isPaidRegistration && hasEventPrice) {
            accountDetailsSection.style.display = 'block';
            paymentSection.style.display = 'block';
            // Make payment method required
            paymentMethodInputs.forEach(input => input.required = true);
        } else {
            accountDetailsSection.style.display = 'none';
            paymentSection.style.display = 'none';
            // Remove payment method requirement
            paymentMethodInputs.forEach(input => {
                input.required = false;
                input.checked = false;
            });
        }
    }
    
    eventTypeSelect.addEventListener('change', updatePricingInfo);
    registrationTypeInputs.forEach(input => {
        input.addEventListener('change', togglePaymentSection);
    });
    
    // Initialize on page load
    updatePricingInfo();
    togglePaymentSection();
});
</script>
@endsection