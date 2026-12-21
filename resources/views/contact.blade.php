@extends('layouts.app')

@section('title', 'Contact Us - Geetee Management Services')

@section('content')



         <!-- tp-breadcrumb-area-start -->
         <div class="tp-breadcrumb-area tp-breadcrumb-spacing bg-position pt-100" data-background="{{ asset('assets/img/breadcrumb/bg-14.jpg') }}">
            <div class="container">
               <div class="row">
                  <div class="col-xl-6 col-lg-7 col-md-10">
                     <div class="tp-breadcrumb-content mr-80">
                        <h2 class="tp-breadcrumb-title fw-600 fs-60 fs-xs-40 ls-m-3 tp-text-common-white lh-1">Contact us</h2>
                        <div class="tp-breadcrumb-dvdr">
                           <ul>
                              <li><a href="index.html">Main Home</a></li>
                              <li class="dvdr">/</li>
                              <li>Contact us</li>
                           </ul>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <!-- tp-breadcrumb-area-end -->

         <!-- tp-contact-area-start -->
         <div class="tp-contact-area pt-135 tp-bg-grey-3 pb-135">
            <div class="container">
               <div class="row">
                  <div class="col-lg-9 col-md-6">
                     <div class="tp-contact-title-wrap mb-30">
                        <span class="fw-500 fs-16 tp-text-grey-1 mb-5 d-inline-block">Thank you for stopping by...</span>
                        <h3 class="mb-20 fs-xl-40 fs-sm-36 wow img-custom-anim-left" data-wow-duration="1.5s" data-wow-delay="0.2s">Ready to Book?</h3>
                        <div class="tp-contact-tag pt-90">
                           @foreach(App\Models\Service::all() as $service)
                              <a href="#contact-form" class="contact-service-tag" data-service="{{ $service->title }}">{{ $service->title }}</a>
                           @endforeach
                        </div>
                     </div>
                  </div>
                  <div class="col-lg-3 col-md-6">
                     <div class="tp-contact-main-info mb-30">
                        <div class="d-flex align-items-center mb-20">
                           <span class="tp-contact-main-icon mr-15">
                              <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <path d="M15.62 8.75027C15.19 8.75027 14.85 8.40027 14.85 7.98027C14.85 7.61027 14.48 6.84027 13.86 6.17028C13.25 5.52028 12.58 5.14028 12.02 5.14028C11.59 5.14028 11.25 4.79028 11.25 4.37028C11.25 3.95028 11.6 3.60028 12.02 3.60028C13.02 3.60028 14.07 4.14028 14.99 5.11028C15.85 6.02028 16.4 7.15027 16.4 7.97027C16.4 8.40027 16.05 8.75027 15.62 8.75027Z" fill="#1F3130" />
                                 <path d="M19.2278 8.74998C18.7978 8.74998 18.4578 8.39998 18.4578 7.97998C18.4578 4.42999 15.5678 1.55 12.0278 1.55C11.5978 1.55 11.2578 1.2 11.2578 0.779998C11.2578 0.359999 11.5978 0 12.0178 0C16.4178 0 19.9978 3.57999 19.9978 7.97998C19.9978 8.39998 19.6478 8.74998 19.2278 8.74998Z" fill="#1F3130" />
                                 <path opacity="0.4" d="M9.78998 12.21L6.51999 15.48C6.15999 15.16 5.80999 14.83 5.46999 14.49C4.43999 13.45 3.50999 12.36 2.67999 11.22C1.86 10.08 1.2 8.93998 0.719999 7.80999C0.24 6.66999 0 5.57999 0 4.53999C0 3.85999 0.12 3.20999 0.359999 2.60999C0.599999 2 0.979998 1.44 1.51 0.939998C2.15 0.309999 2.84999 0 3.58999 0C3.86999 0 4.14999 0.06 4.39999 0.18C4.65999 0.299999 4.88999 0.479999 5.06999 0.739999L7.38999 4.00999C7.56998 4.25999 7.69998 4.48999 7.78998 4.70999C7.87998 4.91999 7.92998 5.12999 7.92998 5.31999C7.92998 5.55999 7.85998 5.79999 7.71998 6.02999C7.58998 6.25999 7.39998 6.49999 7.15999 6.73999L6.39999 7.52998C6.28999 7.63998 6.23999 7.76999 6.23999 7.92998C6.23999 8.00998 6.24999 8.07998 6.26999 8.15998C6.29999 8.23998 6.32999 8.29998 6.34999 8.35998C6.52999 8.68998 6.83999 9.11998 7.27998 9.63998C7.72998 10.16 8.20998 10.69 8.72998 11.22C9.08998 11.57 9.43998 11.91 9.78998 12.21Z" fill="#1F3130" />
                                 <path d="M19.9715 16.33C19.9715 16.61 19.9215 16.9 19.8215 17.18C19.7915 17.26 19.7615 17.34 19.7215 17.42C19.5515 17.78 19.3315 18.12 19.0415 18.44C18.5515 18.98 18.0115 19.37 17.4015 19.62C17.3915 19.62 17.3815 19.63 17.3715 19.63C16.7815 19.87 16.1415 20 15.4515 20C14.4315 20 13.3415 19.76 12.1916 19.27C11.0416 18.78 9.89156 18.12 8.75156 17.29C8.36156 17 7.97156 16.71 7.60156 16.4L10.8716 13.13C11.1516 13.34 11.4016 13.5 11.6116 13.61C11.6616 13.63 11.7216 13.66 11.7916 13.69C11.8716 13.72 11.9516 13.73 12.0416 13.73C12.2116 13.73 12.3416 13.67 12.4516 13.56L13.2116 12.81C13.4615 12.56 13.7015 12.37 13.9315 12.25C14.1615 12.11 14.3915 12.04 14.6415 12.04C14.8315 12.04 15.0315 12.08 15.2515 12.17C15.4715 12.26 15.7015 12.39 15.9515 12.56L19.2615 14.91C19.5215 15.09 19.7015 15.3 19.8115 15.55C19.9115 15.8 19.9715 16.05 19.9715 16.33Z" fill="#1F3130" />
                              </svg>
                           </span>
                           <div>
                              <span class="tp-text-grey-1 fw-600 fs-12 text-uppercase d-block lh-1 mb-5">Call Us Directly</span>
                              <a href="tel:{{ setting('contact_phone', '+1-410-358-8585') }}" class="fw-600 fs-16 ls-m-2 tp-text-theme-primary underline-black">{{ setting('contact_phone', '+1-410-358-8585') }}</a>
                          </div>
                        </div>
                        <div class="d-flex align-items-center mb-20">
                           <span class="tp-contact-main-icon mr-15">
                              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5S13.38 11.5 12 11.5z" fill="#1F3130"/>
                              </svg>
                           </span>
                           <div>
                              <span class="tp-text-grey-1 fw-600 fs-12 text-uppercase d-block lh-1 mb-5">Address</span>
                              <span class="fw-600 fs-16 ls-m-2 tp-text-theme-primary">{{ setting('contact_address', 'Baltimore, MD') }}</span>
                           </div>
                        </div>
                        <div class="d-flex align-items-center mb-20">
                           <span class="tp-contact-main-icon mr-15">
                              <svg width="20" height="18" viewBox="0 0 20 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <path d="M17.5 5C18.8807 5 20 3.88071 20 2.5C20 1.11929 18.8807 0 17.5 0C16.1193 0 15 1.11929 15 2.5C15 3.88071 16.1193 5 17.5 5Z" fill="#1F3130" />
                                 <path d="M17.5 5C18.8807 5 20 3.88071 20 2.5C20 1.11929 18.8807 0 17.5 0C16.1193 0 15 1.11929 15 2.5C15 3.88071 16.1193 5 17.5 5Z" fill="#1F3130" />
                                 <path d="M18.72 6.31001C19.35 6.11001 20 6.60002 20 7.27002V12.51C20 16.01 18 17.51 15 17.51H5C2 17.51 0 16.01 0 12.51V5.51001C0 2.01001 2 0.51001 5 0.51001H12.61C13.26 0.51001 13.7 1.11002 13.58 1.74002C13.46 2.33002 13.48 2.96002 13.66 3.61002C14.03 4.95002 15.12 6.02001 16.46 6.37001C17.25 6.57001 18.02 6.53001 18.72 6.31001Z" fill="#1F3130" />
                                 <path d="M10.0027 9.86977C9.16271 9.86977 8.31271 9.60978 7.66271 9.07978L4.53271 6.57978C4.21271 6.31978 4.15271 5.84978 4.41271 5.52978C4.67271 5.20978 5.1427 5.14978 5.4627 5.40978L8.5927 7.90978C9.3527 8.51978 10.6427 8.51978 11.4027 7.90978L12.5827 6.96978C12.9027 6.70978 13.3827 6.75977 13.6327 7.08977C13.8927 7.40977 13.8427 7.88978 13.5127 8.13978L12.3327 9.07978C11.6927 9.60978 10.8427 9.86977 10.0027 9.86977Z" fill="white" />
                              </svg>
                           </span>
                           <div>
                              <span class="tp-text-grey-1 fw-600 fs-12 text-uppercase d-block lh-1 mb-5">Need Support?</span>
                              <a href="mailto:{{ setting('contact_email', 'info@geeteems.com') }}" class="fw-600 fs-16 ls-m-2 tp-text-theme-primary underline-black">{{ setting('contact_email', 'info@geeteems.com') }}</a>
                           </div>
                        </div>
                        <div class="d-flex align-items-center mb-20">
                           <span class="tp-contact-main-icon mr-15">
                              <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <path d="M10 0C4.48 0 0 4.48 0 10s4.48 10 10 10 10-4.48 10-10S15.52 0 10 0zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z" fill="#1F3130"/>
                                 <path d="M10.5 5h-1v6l5.25 3.15.75-1.23-4.5-2.67V5z" fill="#1F3130"/>
                              </svg>
                           </span>
                           <div>
                              <span class="tp-text-grey-1 fw-600 fs-12 text-uppercase d-block lh-1 mb-5">Business Hours</span>
                              <span class="fw-600 fs-16 ls-m-2 tp-text-theme-primary">Mon-Fri: 9 AM - 6 PM</span>
                           </div>
                        </div>
                        <div class="d-flex align-items-center mb-20">
                           <span class="tp-contact-main-icon mr-15">
                              <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <path opacity="0.4" d="M16.4738 14.83L16.8638 17.99C16.9638 18.82 16.0738 19.4 15.3638 18.97L11.1738 16.48C10.7138 16.48 10.2638 16.45 9.82376 16.39C10.5638 15.52 11.0038 14.42 11.0038 13.23C11.0038 10.39 8.54375 8.09003 5.50375 8.09003C4.34375 8.09003 3.27376 8.42 2.38376 9C2.35376 8.75 2.34375 8.49999 2.34375 8.23999C2.34375 3.68999 6.29375 0 11.1738 0C16.0538 0 20.0038 3.68999 20.0038 8.23999C20.0038 10.94 18.6138 13.33 16.4738 14.83Z" fill="#1F3130" />
                                 <path d="M11 13.23C11 14.42 10.56 15.52 9.82001 16.39C8.83001 17.59 7.26 18.36 5.5 18.36L2.89 19.91C2.45 20.18 1.89 19.81 1.95 19.3L2.2 17.33C0.859997 16.4 0 14.91 0 13.23C0 11.47 0.940005 9.92 2.38 9C3.27 8.42 4.34 8.09003 5.5 8.09003C8.54 8.09003 11 10.39 11 13.23Z" fill="#1F3130" />
                              </svg>
                           </span>
                           <div>
                              <span class="tp-text-grey-1 fw-600 fs-12 text-uppercase d-block lh-1 mb-5">Live Chat</span>
                              <a href="#" class="fw-600 fs-16 ls-m-2 tp-text-theme-primary underline-black">Start Chat</a>
                           </div>
                        </div>
                     </div>
                  </div>
                  
               </div>
            </div>
         </div>
         <!-- tp-contact-area-end -->

         <!-- tp-contact-form-area-start -->
         <div class="tp-contact-form-area pt-130 pb-110">
            <div class="container">
               <div class="row">
                  <div class="col-lg-4">
                     <div class="mb-30">
                        <h2 class="mb-20 fs-40 fs-xl-35 fs-sm-30 pb-60 wow img-custom-anim-left" data-wow-duration="1.5s" data-wow-delay="0.2s">We love to hear<br> from <span class="text-italic fw-400 tp-ff-heading">you</span></h2>
                        <div class="tp-contact-bottom-social">
                           <ul class="d-flex align-items-center">
                              <li>
                                 @if(setting('facebook_link'))
                                 <a href="{{ setting('facebook_link') }}" target="_blank" rel="noopener">
                                    <i class="fa-brands fa-facebook-f"></i>
                                 </a>
                                 @endif
                              </li>
                              <li>
                                 @if(setting('instagram_link'))
                                 <a href="{{ setting('instagram_link') }}" target="_blank" rel="noopener">
                                    <i class="fa-brands fa-instagram"></i>
                                 </a>
                                 @endif
                              </li>
                              <li>
                                 @if(setting('linkedin_link'))
                                 <a href="{{ setting('linkedin_link') }}" target="_blank" rel="noopener">
                                    <i class="fa-brands fa-linkedin-in"></i>
                                 </a>
                                 @endif
                              </li>
                              <li>
                                 @if(setting('twitter_link'))
                                 <a href="{{ setting('twitter_link') }}" target="_blank" rel="noopener">
                                    <i class="fa-brands fa-twitter"></i>
                                 </a>
                                 @endif
                              </li>
                           </ul>
                        </div>
                     </div>
                  </div>
                  <div class="col-lg-8">
                     <div class="tp-join-form-wra tp-contact-inner-wrap mb-30">
                        <div class="contact-card">
                           <div class="contact-card-header">
                              <h5 class="mb-0 text-white">Contact Us or Book For A Service By Fillig Your Details Below</h5>
                           </div>
                           <div class="contact-card-body">
                              <form id="contact-form" action="{{ route('contact.store') }}" method="POST">
                                 @csrf
                           <!-- Full name -->
                           <label for="contact-name" class="fw-500 fs-14 tp-text-grey-1 mb-5 d-block">Full name*</label>
                           <input class="tp-input mb-15" id="contact-name" name="name" type="text" placeholder="Enter your full name" required>
                           
                           <!-- Email -->
                           <label for="contact-email" class="fw-500 fs-14 tp-text-grey-1 mb-5 d-block">Email address*</label>
                           <input class="tp-input mb-15" id="contact-email" name="email" type="email" placeholder="Enter your email address" required>
                           
                           <!-- Phone -->
                           <label for="contact-phone" class="fw-500 fs-14 tp-text-grey-1 mb-5 d-block">Phone number</label>
                           <input class="tp-input mb-15" id="contact-phone" name="phone" type="text" placeholder="Enter your phone number">

                           <!-- Service required -->
                           @php($selectedService = request('service'))
                           <label for="contact-service" class="fw-500 fs-14 tp-text-grey-1 mb-5 d-block">Service required*</label>
                           <select class="tp-input mb-15" id="contact-service" name="service_required" required>
                              <option value="">Select a service</option>
                              @foreach(App\Models\Service::all() as $service)
                                 <option value="{{ $service->title }}" {{ (isset($selectedService) && $selectedService === $service->title) ? 'selected' : '' }}>{{ $service->title }}</option>
                              @endforeach
                              <option value="Other">Other</option>
                           </select>
                           
                           <!-- If Other, specify -->
                           <label for="service-other-input" class="fw-500 fs-14 tp-text-grey-1 mb-5 d-block" style="display:none;">Please specify the service</label>
                           <input class="tp-input mb-15" id="service-other-input" name="service_other" type="text" placeholder="Type the service you need" style="display:none;">

                           <!-- Preferred date/time -->
                           <label for="preferred-datetime" class="fw-500 fs-14 tp-text-grey-1 mb-5 d-block">Preferred date & time</label>
                           <input class="tp-input mb-15 tp-datetime" id="preferred-datetime" name="preferred_datetime" type="datetime-local" placeholder="Select preferred date & time">

                           <!-- Notes -->
                           <label for="contact-notes" class="fw-500 fs-14 tp-text-grey-1 mb-5 d-block">Notes</label>
                           <textarea id="contact-notes" name="notes" class="tp-textarea tp-input mb-10" placeholder="Add any extra details about your request"></textarea>
                           
                                 <div class="d-grid gap-2 mt-2">
                                    <button type="submit" class="tp-btn-xl tp-round-4 fs-16 tp-bg-theme-primary w-100 d-block tp-text-common-white hover-text-white fw-500">
                                       <span class="btn-label">Send your message</span>
                                       <span class="sending-indicator" aria-hidden="true">
                                          <span class="spinner"></span>
                                          <span class="sending-text">Sending…</span>
                                       </span>
                                    </button>
                                    <p class="ajax-response mt-10"></p>
                                 </div>
                              </form>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <!-- tp-contact-form-area-end -->

         <!-- map area start  -->
         <div class="tp-map-area fix lh-1">
            <div class="tp-contact-map-box">
               <iframe src="https://www.google.com/maps?q={{ urlencode(setting('contact_address', 'Baltimore, MD')) }}&output=embed" height="535" style="border:0; width:100%;" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Map to {{ setting('contact_address', 'Our office') }}"></iframe>
            </div>
         </div>
         <!-- map area end  -->

       @include('partials.cta')

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    let isSubmitting = false;
    const serviceSelect = document.getElementById('contact-service');
    const otherInput = document.getElementById('service-other-input');
    const otherLabel = document.querySelector('label[for="service-other-input"]');
    const form = document.getElementById('contact-form');
    const submitBtn = form ? form.querySelector('button[type="submit"]') : null;
    const btnLabel = submitBtn ? submitBtn.querySelector('.btn-label') : null;
    const sendingIndicator = submitBtn ? submitBtn.querySelector('.sending-indicator') : null;
    const sendingTextEl = sendingIndicator ? sendingIndicator.querySelector('.sending-text') : null;
    const ajaxResponse = form ? form.querySelector('.ajax-response') : null;

    function toggleOtherInput() {
        if (!serviceSelect) return;
        if (serviceSelect.value === 'Other') {
            if (otherLabel) otherLabel.style.display = 'block';
            otherInput.style.display = 'block';
        } else {
            if (otherLabel) otherLabel.style.display = 'none';
            otherInput.style.display = 'none';
            otherInput.value = '';
        }
    }

    // Preselect from URL param ?service=...
    const urlService = new URLSearchParams(window.location.search).get('service');
    if (serviceSelect && urlService) {
        // Try to match exact title; fallback leaves as-is
        for (const opt of serviceSelect.options) {
            if (opt.value === urlService) { opt.selected = true; break; }
        }
        toggleOtherInput();
    }

    if (serviceSelect) {
        serviceSelect.addEventListener('change', toggleOtherInput);
    }

    // Tag click -> populate service dropdown and scroll to form
    document.querySelectorAll('.contact-service-tag').forEach(function (el) {
        el.addEventListener('click', function (e) {
            e.preventDefault();
            const selected = this.getAttribute('data-service');
            if (serviceSelect) {
                for (const opt of serviceSelect.options) {
                    opt.selected = (opt.value === selected);
                }
                toggleOtherInput();
            }
            const form = document.getElementById('contact-form');
            if (form) {
                form.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    // AJAX submit with sending animation and inline feedback
    if (form) {
        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            if (!submitBtn || !ajaxResponse) return;
            // Shared guard across multiple potential listeners
            if (form.dataset.submitting === 'true') return;
            form.dataset.submitting = 'true';
            if (isSubmitting) return; // local fallback guard
            isSubmitting = true;

            // Reset feedback
            ajaxResponse.textContent = '';
            ajaxResponse.classList.remove('success', 'error');

            // Show sending state
            submitBtn.disabled = true;
            submitBtn.classList.add('disabled');
            if (btnLabel) btnLabel.textContent = 'Sending…';
            if (sendingIndicator) {
                sendingIndicator.style.display = 'inline-flex';
                if (sendingTextEl) sendingTextEl.style.display = 'none'; // show text only once via label
            }

            try {
                const res = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: new FormData(form)
                });

                let data = null;
                try { data = await res.json(); } catch (_) {}

                if (res.ok && data && data.success) {
                    ajaxResponse.textContent = String(data.message || 'Thank you! Your message has been sent.');
                    ajaxResponse.classList.add('success');
                    form.reset();
                    // Ensure the Other service field is hidden after reset
                    toggleOtherInput();
                } else {
                    let message = (data && data.message) ? data.message : 'Please correct the errors and try again.';
                    if (data && data.errors) {
                        const msgs = [];
                        Object.keys(data.errors).forEach(function (key) {
                            const arr = data.errors[key];
                            if (Array.isArray(arr)) { msgs.push(...arr); }
                        });
                        if (msgs.length) { message = msgs.join(' '); }
                    }
                    ajaxResponse.textContent = String(message);
                    ajaxResponse.classList.add('error');
                }
            } catch (err) {
                ajaxResponse.textContent = 'Network error. Please try again.';
                ajaxResponse.classList.add('error');
            } finally {
                // Restore button state
                if (sendingIndicator) sendingIndicator.style.display = 'none';
                submitBtn.disabled = false;
                submitBtn.classList.remove('disabled');
                if (btnLabel) btnLabel.textContent = 'Send your message';
                if (sendingTextEl) sendingTextEl.style.display = '';
                isSubmitting = false;
                form.dataset.submitting = 'false';
            }
        });
    }
});
</script>
@endpush

@push('styles')
<style>
  /* Ensure datetime-local input matches other tp-input fields */
  .tp-input.tp-datetime {
    height: 58px;
    padding: 0 25px;
    border: 1px solid rgba(2,19,79,0.1);
    border-radius: 4px;
    background-color: #fff;
    color: #1F3130;
    width: 100%;
    appearance: none;
  }
  .tp-input.tp-datetime::-webkit-calendar-picker-indicator {
    filter: invert(12%);
    opacity: 0.7;
    cursor: pointer;
  }
  .tp-input.tp-datetime:focus {
    outline: none;
    border-color: var(--primaryColor, #02134F);
    box-shadow: 0 0 0 2px rgba(2, 19, 79, 0.1);
  }
  .tp-input-label { display:block; margin-bottom:5px; color:#6c757d; font-weight:500; font-size:14px; }

  /* Contact form card */
  .contact-card {
    background: #fff;
    border: 1px solid rgba(2,19,79,0.12);
    border-radius: 8px;
    box-shadow: 0 10px 30px rgba(2,19,79,0.08);
    overflow: hidden;
  }
  .contact-card-header {
    background: var(--primaryColor, #02134F);
    color: #fff;
    padding: 14px 18px;
  }
  .contact-card-body { padding: 18px; }

  /* Sending indicator inside submit button */
  .sending-indicator { display: none; align-items: center; gap: 8px; margin-left: 8px; }
  .sending-indicator .spinner {
    width: 16px; height: 16px;
    border: 2px solid rgba(255,255,255,0.6);
    border-top-color: #fff;
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
  }
  .sending-indicator .sending-text { color: #fff; font-weight: 600; }
  @keyframes spin { to { transform: rotate(360deg); } }

  /* Inline AJAX feedback */
  .ajax-response { font-weight: 500; }
  .ajax-response.success { color: #2e7d32; }
  .ajax-response.error { color: #c62828; }
</style>
@endpush
