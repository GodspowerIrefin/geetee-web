@extends('layouts.app')

@section('title', 'Frequently Asked Questions - Geetee Management Services')
@section('meta_description', 'Find answers to common questions about our tax, immigration, and administrative services in Windsor Mill, MD.')

@section('content')
     <!-- tp-breadcrumb-area-start -->
         <div class="tp-breadcrumb-area tp-breadcrumb-spacing bg-position pt-100" data-background="assets/img/breadcrumb/bg-8.jpg">
            <div class="container">
               <div class="row">
                  <div class="col-xl-6 col-lg-7 col-md-10">
                     <div class="tp-breadcrumb-content mr-80">
                        <h2 class="tp-breadcrumb-title fw-600 fs-60 fs-xs-40 ls-m-3 tp-text-common-white lh-1">Faq’s</h2>
                        <div class="tp-breadcrumb-dvdr">
                           <ul>
                               <li><a href="{{ route('home') }}">Home</a></li>
                               <li class="dvdr">/</li>
                               <li>Our Faq's</li>
                            </ul>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <!-- tp-breadcrumb-area-end -->

         <!-- tp-faq-area-start -->
         <div class="tp-faq-area pt-135 pb-110">
            <div class="container">
               <div class="row">
                  <div class="col-xl-4 col-lg-5 mb-30">
                     <div class="tp-faq-details-thumb bg-position tp-round-4" data-background="assets/img/faq/details/bg.jpg">
                        <div class="tp-faq-details-item mb-35">
                           <span class="tp-faq-details-icon mr-15">
                              <svg width="12" height="16" viewBox="0 0 12 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <path d="M5.99999 0C4.40934 0.00211003 2.88445 0.634928 1.75969 1.75969C0.634928 2.88445 0.00211003 4.40934 0 5.99999C0 10.3075 5.58999 15.7025 5.82749 15.93C5.87369 15.9749 5.93557 16 5.99999 16C6.06441 16 6.1263 15.9749 6.17249 15.93C6.40999 15.7025 12 10.3075 12 5.99999C11.9979 4.40934 11.3651 2.88445 10.2403 1.75969C9.11554 0.634928 7.59064 0.00211003 5.99999 0ZM5.99999 8.74999C5.4561 8.74999 4.92441 8.58871 4.47218 8.28653C4.01994 7.98436 3.66747 7.55487 3.45933 7.05237C3.25119 6.54988 3.19673 5.99694 3.30284 5.4635C3.40895 4.93005 3.67086 4.44005 4.05545 4.05545C4.44005 3.67086 4.93005 3.40895 5.4635 3.30284C5.99694 3.19673 6.54988 3.25119 7.05237 3.45933C7.55487 3.66747 7.98436 4.01994 8.28653 4.47218C8.58871 4.92441 8.74999 5.4561 8.74999 5.99999C8.74955 6.7292 8.45968 7.42842 7.94405 7.94405C7.42842 8.45968 6.7292 8.74955 5.99999 8.74999Z" fill="white" />
                              </svg>
                           </span>
                           <a href="#" class="tp-text-grey-3 d-block hover-text-white">8310 Liberty Road<br> Windsor Mill, MD 21244</a>
                        </div>
                        <div class="tp-faq-details-item mb-25">
                           <span class="tp-faq-details-icon mr-15">
                              <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <path d="M15.3543 4.45714L14.2857 5.36V3.76571L15.1829 4.33714C15.2421 4.37412 15.2993 4.41418 15.3543 4.45714ZM15.9543 5.44571L14.2857 6.85714L9.10286 11.2457C8.90773 11.4042 8.68211 11.5209 8.44 11.5886C8.34391 11.6112 8.24661 11.6284 8.14857 11.64H7.85143C7.75339 11.6284 7.65609 11.6112 7.56 11.5886C7.32 11.5228 7.09625 11.408 6.90286 11.2514L1.71429 6.85714L0.0457142 5.44571C0.0189095 5.55622 0.0035902 5.6692 0 5.78286V14.2857C0 14.7404 0.180612 15.1764 0.502103 15.4979C0.823594 15.8194 1.25963 16 1.71429 16H14.2857C14.7404 16 15.1764 15.8194 15.4979 15.4979C15.8194 15.1764 16 14.7404 16 14.2857V5.78286C15.9964 5.6692 15.9811 5.55622 15.9543 5.44571ZM7.63429 10.3714L2.85714 6.32571V1.71429C2.85714 1.25963 3.03775 0.823594 3.35925 0.502103C3.68074 0.180612 4.11677 0 4.57143 0H11.4286C11.8832 0 12.3193 0.180612 12.6408 0.502103C12.9622 0.823594 13.1429 1.25963 13.1429 1.71429V6.32571L8.36571 10.3714C8.26304 10.457 8.13363 10.5038 8 10.5038C7.86637 10.5038 7.73696 10.457 7.63429 10.3714ZM5.14286 3.42857C5.14286 3.58012 5.20306 3.72547 5.31023 3.83263C5.41739 3.9398 5.56273 4 5.71429 4H10.2857C10.4373 4 10.5826 3.9398 10.6898 3.83263C10.7969 3.72547 10.8571 3.58012 10.8571 3.42857C10.8571 3.27702 10.7969 3.13167 10.6898 3.02451C10.5826 2.91735 10.4373 2.85714 10.2857 2.85714H5.71429C5.56273 2.85714 5.41739 2.91735 5.31023 3.02451C5.20306 3.13167 5.14286 3.27702 5.14286 3.42857ZM5.71429 6.28571H10.2857C10.4373 6.28571 10.5826 6.22551 10.6898 6.11835C10.7969 6.01118 10.8571 5.86584 10.8571 5.71429C10.8571 5.56273 10.7969 5.41739 10.6898 5.31023C10.5826 5.20306 10.4373 5.14286 10.2857 5.14286H5.71429C5.56273 5.14286 5.41739 5.20306 5.31023 5.31023C5.20306 5.41739 5.14286 5.56273 5.14286 5.71429C5.14286 5.86584 5.20306 6.01118 5.31023 6.11835C5.41739 6.22551 5.56273 6.28571 5.71429 6.28571ZM1.71429 3.76571L0.811429 4.33714C0.753671 4.37972 0.698346 4.42551 0.645714 4.47429L1.71429 5.36V3.76571Z" fill="white" />
                              </svg>
                           </span>
                           <div>
                              <span class="tp-text-grey-3 d-block">Direct email:</span>
                              <a href="mailto:geeteemanagement@gmail.com" class="tp-text-grey-3 d-block hover-text-white">geeteemanagement@gmail.com</a>
                           </div>
                        </div>
                        <div class="tp-faq-details-item mb-45">
                           <span class="tp-faq-details-icon mr-15">
                              <svg width="17" height="18" viewBox="0 0 17 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <path d="M15.6997 9.46639C15.6984 7.56647 14.9873 5.7356 13.7059 4.33287C12.4244 2.93014 10.6652 2.05676 8.77312 1.88404V1.38533H9.00401C9.18771 1.38533 9.3639 1.31235 9.49379 1.18245C9.62369 1.05255 9.69667 0.876368 9.69667 0.692663C9.69667 0.508957 9.62369 0.332776 9.49379 0.202876C9.3639 0.0729767 9.18771 3.87131e-09 9.00401 0H7.15691C6.9732 3.87131e-09 6.79702 0.0729767 6.66712 0.202876C6.53722 0.332776 6.46424 0.508957 6.46424 0.692663C6.46424 0.876368 6.53722 1.05255 6.66712 1.18245C6.79702 1.31235 6.9732 1.38533 7.15691 1.38533H7.38779V1.88404C5.84926 2.01983 4.3886 2.6211 3.20034 3.60779C2.01208 4.59447 1.15261 5.91975 0.736384 7.40712C0.32016 8.8945 0.366938 10.4734 0.87049 11.9335C1.37404 13.3936 2.31047 14.6657 3.55506 15.5803L2.84393 17.0026C2.80272 17.0831 2.77791 17.171 2.77095 17.2612C2.76398 17.3514 2.77499 17.4421 2.80334 17.528C2.8317 17.6139 2.87682 17.6934 2.9361 17.7617C2.99539 17.83 3.06765 17.8859 3.1487 17.9261C3.24703 17.9725 3.35402 17.9976 3.46271 18C3.59077 18.0003 3.7164 17.965 3.82563 17.8982C3.93486 17.8313 4.02343 17.7355 4.08148 17.6213L4.74644 16.2914C5.78199 16.8078 6.92332 17.0765 8.08046 17.0765C9.2376 17.0765 10.3789 16.8078 11.4145 16.2914L12.0794 17.6213C12.1375 17.7355 12.2261 17.8313 12.3353 17.8982C12.4445 17.965 12.5701 18.0003 12.6982 18C12.8069 17.9976 12.9139 17.9725 13.0122 17.9261C13.0933 17.8859 13.1655 17.83 13.2248 17.7617C13.2841 17.6934 13.3292 17.6139 13.3576 17.528C13.3859 17.4421 13.3969 17.3514 13.39 17.2612C13.383 17.171 13.3582 17.0831 13.317 17.0026L12.6059 15.5803C13.5648 14.8751 14.3444 13.9543 14.8818 12.8923C15.4193 11.8302 15.6995 10.6567 15.6997 9.46639ZM11.6269 11.8307C11.5633 11.9263 11.4767 12.0043 11.375 12.0575C11.2733 12.1108 11.1598 12.1376 11.0451 12.1355C10.911 12.1345 10.7798 12.0961 10.6664 12.0246L7.69257 10.039C7.59945 9.97511 7.52313 9.8897 7.47007 9.79001C7.41701 9.69033 7.38879 9.57931 7.38779 9.46639V5.50436C7.38779 5.32066 7.46077 5.14447 7.59067 5.01457C7.72057 4.88467 7.89675 4.8117 8.08046 4.8117C8.26416 4.8117 8.44034 4.88467 8.57024 5.01457C8.70014 5.14447 8.77312 5.32066 8.77312 5.50436V9.09697L11.4329 10.8517C11.5124 10.9012 11.5808 10.9664 11.634 11.0433C11.6872 11.1203 11.7241 11.2074 11.7422 11.2991C11.7604 11.3909 11.7596 11.4854 11.7397 11.5769C11.7199 11.6683 11.6815 11.7547 11.6269 11.8307ZM15.9583 3.9528C15.8285 4.08251 15.6524 4.15537 15.4689 4.15537C15.2853 4.15537 15.1093 4.08251 14.9794 3.9528L13.1323 2.1057C13.0099 1.97439 12.9433 1.80072 12.9465 1.62127C12.9497 1.44183 13.0223 1.27061 13.1493 1.1437C13.2762 1.0168 13.4474 0.944103 13.6268 0.940936C13.8063 0.93777 13.9799 1.00438 14.1112 1.12673L15.9583 2.97383C16.0881 3.10371 16.1609 3.27976 16.1609 3.46331C16.1609 3.64687 16.0881 3.82292 15.9583 3.9528ZM0.692053 4.15598C0.601046 4.15641 0.51087 4.13866 0.426816 4.10377C0.342761 4.06887 0.266522 4.01755 0.202572 3.9528C0.0728586 3.82292 0 3.64687 0 3.46331C0 3.27976 0.0728586 3.10371 0.202572 2.97383L2.04967 1.12673C2.11309 1.05868 2.18956 1.00409 2.27452 0.966236C2.35949 0.928378 2.45121 0.908021 2.54421 0.90638C2.63722 0.904739 2.7296 0.921848 2.81585 0.956685C2.9021 0.991522 2.98045 1.04337 3.04622 1.10915C3.11199 1.17492 3.16385 1.25327 3.19868 1.33952C3.23352 1.42577 3.25063 1.51815 3.24899 1.61115C3.24735 1.70416 3.22699 1.79588 3.18913 1.88085C3.15127 1.96581 3.09669 2.04228 3.02864 2.1057L1.18154 3.9528C1.11758 4.01755 1.04135 4.06887 0.957291 4.10377C0.873237 4.13866 0.78306 4.15641 0.692053 4.15598Z" fill="white" />
                              </svg>
                           </span>
                           <div>
                              <span class="tp-text-grey-3 d-block">Monday-Friday</span>
                              <a href="#" class="tp-text-grey-3 d-block hover-text-white">9:00 AM to 6:00 PM</a>
                           </div>
                        </div>
                        <div>
                           <a href="{{ route('contact') }}" class="tp-btn-lg d-inline-block lh-0 tp-round-24 fs-16 tp-bg-common-white ls-0 tp-btn-switch-animation tp-text-theme-primary hover-text-primary fw-500 mb-10">
                              <span class="d-flex align-items-center justify-content-center">
                                 <span class="btn-text"> Contact Us</span>
                                 <span class="btn-icon"><i class="fa-sharp fa-regular fa-arrow-right"></i></span>
                                 <span class="btn-icon"><i class="fa-sharp fa-regular fa-arrow-right"></i></span>
                              </span> 
                           </a>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-8 col-lg-7">
                     <div class="tp-faq-2-wrap tp-faq-3-wrap mb-70">
                        <div class="tp-faq-wrapper tp-faq-6-wrap tp-faq-3-wrapper tp-faq-details-wrapper ">
                           <h2 class="fw-600 fs-50 fs-lg-40 ls-m-2 mb-50 wow img-custom-anim-left" data-wow-duration="1.5s" data-wow-delay="0.2s">Frequently asked question.</h2>
                           <div class="accordion" id="general_faqaccordion">
                              @forelse($faqs->take(6) as $index => $faq)
                              <div class="accordion-item {{ $loop->last ? '' : 'mb-40' }}">
                                 <h2 class="accordion-header p-relative" id="order_{{ $index + 1 }}">
                                    <button class="accordion-button {{ $loop->first ? '' : 'collapsed' }} tp-faq-btn-2" type="button" data-bs-toggle="collapse" data-bs-target="#order__collapse_{{ $index + 1 }}" aria-expanded="{{ $loop->first ? 'true' : 'false' }}" aria-controls="order__collapse_{{ $index + 1 }}">
                                       <span class="tp-faq-3-subtitle fs-14 tp-text-grey-1 ls-m-2 d-none">Answer</span>
                                       <span class="tp-faq-3-subtitle-2 fs-14 tp-text-grey-1 ls-m-2">Question</span>
                                       {{ $faq->question }}
                                    </button>
                                 </h2>
                                 <div id="order__collapse_{{ $index + 1 }}" class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}" aria-labelledby="order_{{ $index + 1 }}" data-bs-parent="#general_faqaccordion">
                                    <div class="accordion-body tp-faq-details-para">
                                       <p>{{ $faq->answer }}</p>
                                    </div>
                                 </div>
                              </div>
                              @empty
                              <div class="accordion-item">
                                 <div class="accordion-body tp-faq-details-para">
                                    <p>No FAQs available at the moment. Please check back later.</p>
                                 </div>
                              </div>
                              @endforelse
                           </div>
                        </div>
                     </div>
                     <div class="tp-faq-check">
                        <h2 class="fw-600 fs-50 fs-lg-40 ls-m-2 mb-50 wow img-custom-anim-left" data-wow-duration="1.5s" data-wow-delay="0.2s">Check others question.</h2>
                        <div class="tp-faq-2-wrap tp-faq-5-wrapper tp-round-4 mb-30">
                           <div class="tp-faq-wrapper">
                              <div class="accordion" id="general_faqaccordions">
                                 @forelse($faqs->skip(6)->take(5) as $index => $faq)
                                 <div class="accordion-item">
                                    <h2 class="accordion-header" id="order_{{ $index + 7 }}">
                                       <button class="accordion-button {{ $loop->first ? '' : 'collapsed' }} tp-faq-btn-2" type="button" data-bs-toggle="collapse" data-bs-target="#order__collapse_{{ $index + 7 }}" aria-expanded="{{ $loop->first ? 'true' : 'false' }}" aria-controls="order__collapse_{{ $index + 7 }}">
                                          {{ $faq->question }}
                                          <span class="accordion-btn"></span>
                                       </button>
                                    </h2>
                                    <div id="order__collapse_{{ $index + 7 }}" class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}" aria-labelledby="order_{{ $index + 7 }}" data-bs-parent="#general_faqaccordions">
                                       <div class="accordion-body tp-faq-details-para">
                                          <p>{{ $faq->answer }}</p>
                                       </div>
                                    </div>
                                 </div>
                                 @empty
                                 <div class="accordion-item">
                                    <div class="accordion-body tp-faq-details-para">
                                       <p>No additional FAQs available at the moment.</p>
                                    </div>
                                 </div>
                                 @endforelse
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <!-- tp-faq-area-end --> 

         <!-- tp-cta-area-start -->
               @include('partials.cta')

         <!-- tp-cta-area-end -->

@endsection
