<!-- tp-footer area start -->
<footer>
 <div class="tp-footer-area bg-position pt-100 pb-40 tp-bg-theme-primary" >
            <div class="tp-footer-3-top pb-15">
               <div class="container">
                  <div class="row">
                     <div class="col-lg-7 mb-30">
                        <div class="tp-footer-3-top-content">
                           <div class="tp-benifits-form-content d-flex align-items-center">
                              <span class="tp-icon d-inline-block tp-bg-common-white tp-round-24 mr-15">
                                 <svg width="22" height="24" viewBox="0 0 22 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M10.5474 24C11.9861 24 13.225 23.131 13.7686 21.8906H7.32617C7.86978 23.131 9.10873 24 10.5474 24Z" fill="#ffffff" />
                                    <path d="M17.8126 11.6185V10.0781C17.8126 6.80522 15.637 4.0312 12.6563 3.12516V2.10938C12.6563 0.946266 11.71 0 10.5469 0C9.38382 0 8.43755 0.946266 8.43755 2.10938V3.12516C5.45677 4.0312 3.2813 6.80517 3.2813 10.0781V11.6185C3.2813 14.4935 2.18546 17.2195 0.195664 19.2946C0.00066416 19.4979 -0.0541328 19.798 0.0563985 20.0571C0.16693 20.3162 0.421461 20.4844 0.70318 20.4844H20.3907C20.6724 20.4844 20.9269 20.3162 21.0374 20.0571C21.1479 19.798 21.0931 19.4979 20.8982 19.2946C18.9084 17.2195 17.8126 14.4934 17.8126 11.6185ZM11.2501 2.84663C11.0186 2.82431 10.7841 2.8125 10.5469 2.8125C10.3097 2.8125 10.0752 2.82431 9.8438 2.84663V2.10938C9.8438 1.72167 10.1592 1.40625 10.5469 1.40625C10.9346 1.40625 11.2501 1.72167 11.2501 2.10938V2.84663Z" fill="#ffffff" />
                                 </svg>
                              </span>   
                              <div class="tp-footer-3-title">
                                 <h3 class="fw-500 fs-30 fs-xs-22 tp-text-common-white mb-5">Sign up to our newsletter</h3>
                                 <p class="mb-0 tp-text-grey-3">Subscribe to our newsletter for more consulting update!</p>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="col-lg-5">
                        <div class="tp-footer-3-form ml-80 mb-30">
                           <!-- Newsletter Success/Error Messages -->
                           <div id="newsletter-messages" class="mb-3" style="display: none;">
                              <div id="newsletter-success" class="alert alert-success" style="display: none;">
                                 <i class="fas fa-check-circle me-2"></i>
                                 <span>Thank you! You've been successfully subscribed to our newsletter.</span>
                              </div>
                              <div id="newsletter-error" class="alert alert-danger" style="display: none;">
                                 <i class="fas fa-exclamation-triangle me-2"></i>
                                 <span id="newsletter-error-text">Something went wrong. Please try again.</span>
                              </div>
                           </div>
                           
                           <form id="newsletter-form" action="{{ route('newsletter.subscribe') }}" method="POST" class="p-relative">
                              @csrf
                              <input id="newsletter-email" class="tp-footer-input" type="email" name="email" placeholder="Your email address" required>
                              <button type="submit" id="newsletter-btn" class="footer-3-btn tp-round-2 tp-text-common-white tp-bg-theme-primary d-inline-block">
                                 <span id="newsletter-btn-text">
                                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                       <path d="M1 7H13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                       <path d="M7 1L13 7L7 13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                 </span>
                                 <span id="newsletter-loading" style="display: none;">
                                    <i class="fas fa-spinner fa-spin"></i>
                                 </span>
                              </button>
                           </form>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="pt-80">
               <div class="container">
                  <div class="row">
                     <div class="col-lg-4 col-md-6 col-sm-6">
                        <div class="tp-footer-widget tp-footer-3-widget mb-40 mr-10">
                           <p class="tp-text-grey-3 mb-30">Thank you for checking Geetee Management Services, your trusted partner in tax and essential administrative solutions. Located in the heart of Windsor Mill, Maryland, we are dedicated to providing comprehensive, reliable, and personalized services to individuals, families, and businesses</p>
                           <div class="tp-footer-bottom-social mb-20">
                               <ul class="d-flex align-items-center">
                                    @if(setting('facebook_url'))
                                    <li>
                                        <a href="{{ setting('facebook_url') }}" target="_blank" rel="noopener">
                                            <svg width="9" height="16" viewBox="0 0 9 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M2.403 9.03129C2.34293 9.03129 1.02128 9.03129 0.420526 9.03129C0.100125 9.03129 0 8.91114 0 8.61076C0 7.80976 0 6.98874 0 6.18773C0 5.86733 0.12015 5.76721 0.420526 5.76721H2.403C2.403 5.70713 2.403 4.54568 2.403 4.00501C2.403 3.20401 2.54318 2.44305 2.94368 1.74218C3.3642 1.02128 3.96496 0.540676 4.72591 0.260325C5.22653 0.0801 5.72716 0 6.26783 0H8.23029C8.51064 0 8.63079 0.12015 8.63079 0.400501V2.68335C8.63079 2.9637 8.51064 3.08385 8.23029 3.08385C7.68961 3.08385 7.14894 3.08385 6.60826 3.10388C6.06758 3.10388 5.78723 3.36421 5.78723 3.92491C5.76721 4.52566 5.78723 5.10638 5.78723 5.72716H8.11014C8.43054 5.72716 8.55069 5.84731 8.55069 6.16771V8.59074C8.55069 8.91114 8.45056 9.01126 8.11014 9.01126C7.38924 9.01126 5.84731 9.01126 5.78723 9.01126V15.5394C5.78723 15.8798 5.68711 16 5.32666 16C4.48561 16 3.66458 16 2.82353 16C2.52315 16 2.403 15.8799 2.403 15.5795C2.403 13.4768 2.403 9.09136 2.403 9.03129Z" fill="currentColor" />
                                            </svg>
                                        </a>
                                    </li>
                                    @endif
                                    @if(setting('twitter_url'))
                                    <li>
                                        <a href="{{ setting('twitter_url') }}" target="_blank" rel="noopener">
                                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M9.60319 6.77491L15.4315 0H14.0504L8.98966 5.88256L4.94769 0H0.285767L6.39801 8.89547L0.285767 16H1.66696L7.01119 9.78782L11.2798 16H15.9417L9.60285 6.77491H9.60319ZM7.71145 8.97384L7.09216 8.08805L2.16463 1.03974H4.28606L8.26263 6.72795L8.88193 7.61374L14.051 15.0075H11.9296L7.71145 8.97418V8.97384Z" fill="currentColor" />
                                            </svg>
                                        </a>
                                    </li>
                                    @endif
                                    @if(setting('linkedin_url'))
                                    <li>
                                        <a href="{{ setting('linkedin_url') }}" target="_blank" rel="noopener">
                                            <svg width="19" height="16" viewBox="0 0 19 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M0.743794 5.331C0.743794 5.331 2.28009 4.12018 2.79238 4.72531C3.3041 5.331 5.25871 12.64 5.91139 13.9878C6.48098 15.1705 8.05166 16.7332 9.77419 15.6169C11.4956 14.5006 17.2213 9.61269 18.2459 3.84055C19.2699 -1.92988 11.3563 -0.721354 10.518 4.30642C12.613 3.04862 13.7315 4.81699 12.6594 6.82031C11.589 8.82133 10.6108 10.1261 10.0997 10.1261C9.58853 10.1261 9.19543 8.78695 8.60979 6.44669C8.00524 4.02735 8.00811 -0.330546 5.49193 0.163406C3.11843 0.62928 0 4.35341 0 4.35341L0.743794 5.331Z" fill="currentColor" />
                                            </svg>
                                        </a>
                                    </li>
                                    @endif
                                    @if(setting('instagram_url'))
                                    <li>
                                        <a href="{{ setting('instagram_url') }}" target="_blank" rel="noopener">
                                            <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M13.1428 1H5.14282C2.93368 1 1.14282 2.79086 1.14282 5V13C1.14282 15.2091 2.93368 17 5.14282 17H13.1428C15.352 17 17.1428 15.2091 17.1428 13V5C17.1428 2.79086 15.352 1 13.1428 1Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="M12.3431 8.49624C12.4418 9.16204 12.3281 9.84201 12.0181 10.4395C11.7081 11.0369 11.2176 11.5214 10.6164 11.824C10.0151 12.1266 9.33381 12.2319 8.66928 12.125C8.00475 12.0181 7.39086 11.7043 6.91492 11.2284C6.43899 10.7524 6.12524 10.1385 6.01831 9.47401C5.91137 8.80948 6.0167 8.12816 6.31931 7.52694C6.62192 6.92572 7.1064 6.43523 7.70384 6.12523C8.30128 5.81523 8.98126 5.70151 9.64705 5.80024C10.3262 5.90095 10.9549 6.21741 11.4404 6.70289C11.9259 7.18836 12.2423 7.8171 12.3431 8.49624Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="M13.5424 4.60059H13.5504" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </a>
                                    </li>
                                    @endif
                                </ul>
                           </div>
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="tp-footer-widget ml-70 mb-40">
                           <h5 class="fw-500 fs-24 tp-text-common-white mb-25">Useful links</h5>
                           <div class="tp-footer-menu">
                              <ul>
                                 <li><a href="about.html">About Us</a></li>
                                 <li><a href="#">Services</a></li>
                                 <li><a href="service.html">Portfolio</a></li>
                                 <li><a href="#">Resources</a></li>
                                 <li><a href="contact.html">Contact</a></li>
                              </ul>
                           </div>
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="tp-footer-widget mb-40">
                           <h5 class="fw-500 fs-24 tp-text-common-white mb-25">Our Services</h5>
                           <div class="tp-footer-menu">
                              <ul>

             
                                    
                                 @php
                                     $footerServices = \App\Models\Service::active()->ordered()->limit(5)->get();
                                 @endphp
                                 @if($footerServices->count() > 0)
                                     @foreach($footerServices as $service)
                                         <li><a href="{{ route('services.show', $service->slug) }}" class="tp-text-grey-3">{{ $service->title }}</a></li>
                                     @endforeach
                                 @else
                                     <li><a href="{{ route('services.index') }}" class="tp-text-grey-3">Tax Preparation</a></li>
                                     <li><a href="{{ route('services.index') }}" class="tp-text-grey-3">Notary Services</a></li>
                                     <li><a href="{{ route('services.index') }}" class="tp-text-grey-3">Document Translation</a></li>
                                     <li><a href="{{ route('services.index') }}" class="tp-text-grey-3">Business Consulting</a></li>
                                 @endif
                              </ul>
                           </div>
                        </div>
                     </div>
                     <div class="col-lg-2 col-md-6 col-sm-6">
                        <div class="tp-footer-widget tp-footer-meinus mb-40">
                           <h5 class="fw-500 fs-24 tp-text-common-white mb-25">Legality</h5>
                           <div class="tp-footer-menu">
                              <ul>
                                 <li><a href="{{ route('privacy') }}">Privacy policy</a></li>
                                 <li><a href="{{ route('terms') }}">Terms and condition</a></li>
                                 <li><a href="{{ route('cookies') }}">Cookie policy</a></li>
                              </ul>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="tp-footer-bottom pt-35">
               <div class="container">
                  <div class="tp-footer-3-bottom">
                     <div class="row">
                        <div class="col-12">
                           <div class="tp-footer-bottom-copyright text-center">
                              <p class="tp-text-border-3 mb-0 lh-22">© <span id="year"></span><a href="{{ route('home') }}" class="tp-text-common-white"> {{ setting('company_name', 'Geetee Management Services') }}. All Rights Reserved</a></p>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
</footer>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const newsletterForm = document.getElementById('newsletter-form');
        const emailInput = document.getElementById('newsletter-email');
        const submitBtn = document.getElementById('newsletter-btn');
        const btnText = document.getElementById('newsletter-btn-text');
        const loadingSpinner = document.getElementById('newsletter-loading');
        const messagesContainer = document.getElementById('newsletter-messages');
        const successMessage = document.getElementById('newsletter-success');
        const errorMessage = document.getElementById('newsletter-error');
        const errorText = document.getElementById('newsletter-error-text');

        if (newsletterForm) {
            newsletterForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Hide previous messages
                hideMessages();
                
                // Validate email
                const emailValue = emailInput.value.trim();
                if (!emailValue || !isValidEmail(emailValue)) {
                    showError('Please enter a valid email address.');
                    return;
                }
                
                // Show loading state
                setLoadingState(true);
                
                // Prepare form data
                const formData = new FormData(newsletterForm);
                
                // Send AJAX request
                fetch(newsletterForm.action, {
                    method: 'POST',
                    credentials: 'same-origin',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': newsletterForm.querySelector('input[name="_token"]').value
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    setLoadingState(false);
                    
                    if (data.success) {
                        showSuccess(data.message);
                        emailInput.value = ''; // Clear the form
                    } else {
                        showError(data.message || 'Something went wrong. Please try again.');
                    }
                })
                .catch(error => {
                    setLoadingState(false);
                    console.error('Newsletter subscription error:', error);
                    showError('Network error. Please check your connection and try again.');
                });
            });
        }
        
        function setLoadingState(loading) {
            if (loading) {
                submitBtn.disabled = true;
                btnText.style.display = 'none';
                loadingSpinner.style.display = 'inline-block';
                emailInput.disabled = true;
            } else {
                submitBtn.disabled = false;
                btnText.style.display = 'inline-block';
                loadingSpinner.style.display = 'none';
                emailInput.disabled = false;
            }
        }
        
        function showSuccess(message) {
            hideMessages();
            successMessage.querySelector('span').textContent = message;
            successMessage.style.display = 'block';
            messagesContainer.style.display = 'block';
            
            // Auto-hide after 5 seconds
            setTimeout(hideMessages, 5000);
        }
        
        function showError(message) {
            hideMessages();
            errorText.textContent = message;
            errorMessage.style.display = 'block';
            messagesContainer.style.display = 'block';
            
            // Auto-hide after 7 seconds
            setTimeout(hideMessages, 7000);
        }
        
        function hideMessages() {
            messagesContainer.style.display = 'none';
            successMessage.style.display = 'none';
            errorMessage.style.display = 'none';
        }
        
        function isValidEmail(email) {
            // More comprehensive email validation regex
            const emailRegex = /^[a-zA-Z0-9.!#$%&'*+/=?^_`{|}~-]+@[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?(?:\.[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?)*$/;
            return emailRegex.test(email.trim());
        }
    });
    </script>

    <!-- WhatsApp Chat Bubble Styles -->
    <style>
        .whatsapp-float {
            position: fixed;
            width: 60px;
            height: 60px;
            bottom: 20px;
            right: 80px;
            z-index: 1000;
            transition: all 0.3s ease;
        }

        .whatsapp-button {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #25d366 0%, #128c7e 100%);
            border-radius: 50%;
            box-shadow: 0 4px 20px rgba(37, 211, 102, 0.4);
            text-decoration: none;
            color: white;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .whatsapp-button:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 25px rgba(37, 211, 102, 0.6);
            color: white;
            text-decoration: none;
        }

        .whatsapp-button:focus {
            outline: 2px solid #25d366;
            outline-offset: 2px;
            color: white;
            text-decoration: none;
        }

        .whatsapp-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            transition: transform 0.3s ease;
        }

        .whatsapp-button:hover .whatsapp-icon {
            transform: rotate(10deg);
        }

        .whatsapp-text {
            position: absolute;
            right: 70px;
            top: 50%;
            transform: translateY(-50%);
            background: #25d366;
            color: white;
            padding: 8px 12px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
            white-space: nowrap;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }

        .whatsapp-text::after {
            content: '';
            position: absolute;
            top: 50%;
            right: -5px;
            transform: translateY(-50%);
            width: 0;
            height: 0;
            border-left: 5px solid #25d366;
            border-top: 5px solid transparent;
            border-bottom: 5px solid transparent;
        }

        .whatsapp-float:hover .whatsapp-text {
            opacity: 1;
            visibility: visible;
            right: 75px;
        }

        .whatsapp-tooltip {
            position: absolute;
            bottom: 70px;
            right: 0;
            background: rgba(0, 0, 0, 0.8);
            color: white;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 12px;
            white-space: nowrap;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            pointer-events: none;
        }

        .whatsapp-tooltip::after {
            content: '';
            position: absolute;
            top: 100%;
            right: 20px;
            width: 0;
            height: 0;
            border-left: 5px solid transparent;
            border-right: 5px solid transparent;
            border-top: 5px solid rgba(0, 0, 0, 0.8);
        }

        .whatsapp-float:hover .whatsapp-tooltip {
            opacity: 1;
            visibility: visible;
            bottom: 75px;
        }

        /* Pulse animation */
        @keyframes pulse {
            0% {
                box-shadow: 0 4px 20px rgba(37, 211, 102, 0.4);
            }
            50% {
                box-shadow: 0 4px 20px rgba(37, 211, 102, 0.7), 0 0 0 10px rgba(37, 211, 102, 0.1);
            }
            100% {
                box-shadow: 0 4px 20px rgba(37, 211, 102, 0.4);
            }
        }

        .whatsapp-button {
            animation: pulse 2s infinite;
        }

        /* Responsive design */
         @media (max-width: 768px) {
             .whatsapp-float {
                 width: 50px;
                 height: 50px;
                 bottom: 15px;
                 right: 70px;
             }

            .whatsapp-button {
                width: 50px;
                height: 50px;
            }

            .whatsapp-icon {
                width: 24px;
                height: 24px;
            }

            .whatsapp-text {
                font-size: 12px;
                padding: 6px 10px;
                right: 60px;
            }

            .whatsapp-float:hover .whatsapp-text {
                right: 65px;
            }

            .whatsapp-tooltip {
                font-size: 11px;
                padding: 6px 10px;
                bottom: 60px;
            }

            .whatsapp-float:hover .whatsapp-tooltip {
                bottom: 65px;
            }
        }

        @media (max-width: 480px) {
             .whatsapp-float {
                 width: 45px;
                 height: 45px;
                 bottom: 10px;
                 right: 60px;
             }

            .whatsapp-button {
                width: 45px;
                height: 45px;
            }

            .whatsapp-icon {
                width: 20px;
                height: 20px;
            }

            .whatsapp-text {
                display: none; /* Hide text on very small screens */
            }

            .whatsapp-tooltip {
                font-size: 10px;
                padding: 5px 8px;
                bottom: 55px;
            }

            .whatsapp-float:hover .whatsapp-tooltip {
                bottom: 60px;
            }
        }

        /* Accessibility improvements */
        @media (prefers-reduced-motion: reduce) {
            .whatsapp-button {
                animation: none;
            }
            
            .whatsapp-float,
            .whatsapp-button,
            .whatsapp-icon,
            .whatsapp-text,
            .whatsapp-tooltip {
                transition: none;
            }
        }

        /* High contrast mode support */
        @media (prefers-contrast: high) {
            .whatsapp-button {
                border: 2px solid white;
            }
        }
    </style>

    <!-- Floating WhatsApp Chat Bubble -->
    <div id="whatsapp-chat-bubble" class="whatsapp-float">
        <a href="https://wa.me/{{ setting('contact_whatsapp') }}?text=Hello%20Geetee%20Management%20Services!%20I%20would%20like%20to%20inquire%20about%20your%20services." 
           target="_blank" 
           rel="noopener noreferrer"
           class="whatsapp-button"
           aria-label="Chat with us on WhatsApp">
            <div class="whatsapp-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.465 3.516" fill="currentColor"/>
                </svg>
            </div>
            <span class="whatsapp-text">Chat with us</span>
        </a>
        <div class="whatsapp-tooltip">
            Need help? Chat with us on WhatsApp!
        </div>
    </div>
