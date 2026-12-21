<header class="">
   <div class="tp-header-area tp-header-2-wrap">
      <div class="tp-header-3-top tp-header-4-top tp-bg-theme-primary d-none d-lg-block">
         <div class="container-fluid container-1690">
            <div class="row">
               <div class="col-lg-7">
                  <div class="tp-header-top-info">
                     <ul class="d-flex flex-wrap">
                        @if(setting('contact_address'))
                        <li class="mb-2 mb-lg-0">
                           <a href="https://www.google.com/maps/search/{{ urlencode(setting('contact_address')) }}" target="_blank" class="d-flex align-items-center">
                              <svg width="15" height="17" viewBox="0 0 15 17" fill="none" xmlns="http://www.w3.org/2000/svg" class="me-2 flex-shrink-0">
                                 <path d="M13.2727 7.13636C13.2727 11.9091 7.13636 16 7.13636 16C7.13636 16 1 11.9091 1 7.13636C1 5.5089 1.64651 3.94809 2.7973 2.7973C3.94809 1.64651 5.5089 1 7.13636 1C8.76383 1 10.3246 1.64651 11.4754 2.7973C12.6262 3.94809 13.2727 5.5089 13.2727 7.13636Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                 <path d="M7.13629 9.18243C8.26596 9.18243 9.18174 8.26665 9.18174 7.13698C9.18174 6.00731 8.26596 5.09152 7.13629 5.09152C6.00662 5.09152 5.09084 6.00731 5.09084 7.13698C5.09084 8.26665 6.00662 9.18243 7.13629 9.18243Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                              </svg>
                              <span class="text-truncate">{{ setting('contact_address', '8310 Liberty Road, Windsor Mill, MD 21244') }}</span>
                           </a>
                        </li>
                        <li class="d-none d-xl-block">
                           <span class="tp-border"></span>
                        </li>
                        @endif
                        @if(setting('contact_email'))
                        <li class="mb-2 mb-lg-0">
                           <a href="mailto:{{ setting('contact_email') }}" target="_blank" class="d-flex align-items-center">
                              <svg width="17" height="14" viewBox="0 0 17 14" fill="none" xmlns="http://www.w3.org/2000/svg" class="me-2 flex-shrink-0">
                                 <path d="M2.5 1H14.5C15.325 1 16 1.675 16 2.5V11.5C16 12.325 15.325 13 14.5 13H2.5C1.675 13 1 12.325 1 11.5V2.5C1 1.675 1.675 1 2.5 1Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                 <path d="M16 2.5L8.5 7.75L1 2.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                              </svg>
                              <span class="text-truncate">{{ setting('contact_email', 'geeteemanagement@gmail.com') }}</span>
                           </a>
                        </li>
                        @endif
                     </ul>
                  </div>
               </div>
               <div class="col-lg-5">
                  <div class="tp-header-top-right d-flex align-items-center justify-content-end">
                     @if(setting('contact_phone'))
                     <div class="tp-header-top-call">
                        <a href="tel:{{ setting('contact_phone') }}" class="tp-text-common-white hover-text-secondary d-flex gap-2 align-items-center">
                           <svg class="tp-text-theme-secondary flex-shrink-0" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M2.24434 7.95965C1.58072 6.80251 1.26029 5.85764 1.06709 4.89985C0.781336 3.4833 1.43527 2.09956 2.51857 1.21663C2.97641 0.843468 3.50126 0.970963 3.772 1.45668L4.38323 2.55324C4.8677 3.4224 5.10994 3.85698 5.06189 4.31771C5.01385 4.77845 4.68716 5.1537 4.03378 5.9042L2.24434 7.95965ZM2.24434 7.95965C3.58755 10.3018 5.69549 12.4109 8.04035 13.7557M8.04035 13.7557C9.19749 14.4193 10.1424 14.7397 11.1002 14.9329C12.5167 15.2187 13.9004 14.5647 14.7834 13.4814C15.1565 13.0236 15.029 12.4987 14.5433 12.228L13.4468 11.6168C12.5776 11.1323 12.143 10.8901 11.6823 10.9381C11.2215 10.9862 10.8463 11.3128 10.0958 11.9662L8.04035 13.7557Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                              <path d="M9.40002 4.3823C10.3963 4.80537 11.1947 5.60374 11.6178 6.6M9.85784 1C12.3339 1.71453 14.2854 3.66597 15 6.14194" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                           </svg>
                           <span class="text-nowrap">{{ setting('contact_phone', '410-929-9388') }}</span>
                        </a>
                     </div>
                     @endif
                  </div>
               </div>
            </div>
         </div>
      </div>
      <div id="header-sticky" class="tp-header-2-main tp-header-lg-space p-relative">
         <div class="container-1690">
            <div class="row align-items-center">
               <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 col-8">
                  <div class="tp-header-logo">
                     <a href="{{ route('home') }}">
                        @if(setting('site_logo'))
                           <img data-width="" src="{{ setting('site_logo') }}" alt="{{ setting('site_name', 'Geetee Management Services') }}" class="img-fluid">
                        @else
                           <img data-width="" src="{{ asset('assets/img/logo/logo-black.png') }}" alt="{{ setting('site_name', 'Geetee Management Services') }}" class="img-fluid">
                        @endif
                     </a>
                  </div>
               </div>
               <div class="col-xl-10 col-lg-9 col-md-8 col-sm-6 col-4">
                  <div class="tp-header-2-right d-flex align-items-center justify-content-end justify-content-xxl-between">
                     <div class="tp-main-menu d-none d-xl-block">
                        <nav class="tp-mobile-menu-active">
                           <ul>
                              <li><a href="{{ route('home') }}">Home</a></li>
                              <li class="has-dropdown">
                                 <a href="{{ route('about') }}">About Us</a>
                                 <ul class="tp-submenu submenu">
                                    <li><a href="{{ route('about') }}#brief">Brief About Us</a></li>
                                    <li><a href="{{ route('about') }}#team">Meet The Team</a></li>
                                    <li><a href="{{ route('home') }}#reviews">Reviews</a></li>
                                    <li><a href="{{ route('about.certifications') }}">Certifications</a></li>
                                 </ul>
                              </li>
                              <li class="has-dropdown">
                                 <a href="{{ route('services.index') }}">Services</a>
                                 <ul class="tp-submenu submenu">
                                    <li><a href="{{ route('services.index') }}">All Services</a></li>
                                     @php
                                        $headerServiceCategories = \App\Models\ServiceCategory::active()->ordered()->with('activeServices')->get();
                                     @endphp
                                     @if($headerServiceCategories->count() > 0)
                                        @foreach($headerServiceCategories as $category)
                                           @if($category->activeServices->count() > 0)
                                              <li class="has-dropdown">
                                                 <a href="{{ route('services.index') }}?category={{ $category->slug }}">
                                                    @if($category->icon)
                                                       <i class="{{ $category->icon }}"></i>
                                                    @endif
                                                    {{ $category->name }}
                                                 </a>
                                                 <ul class="tp-submenu submenu">
                                                    @foreach($category->activeServices()->ordered()->get() as $service)
                                                       <li><a href="{{ route('services.show', $service->slug) }}">{{ $service->title }}</a></li>
                                                    @endforeach
                                                 </ul>
                                              </li>
                                           @else
                                              <li><a href="{{ route('services.index') }}?category={{ $category->slug }}">
                                                 @if($category->icon)
                                                    <i class="{{ $category->icon }}"></i>
                                                 @endif
                                                 {{ $category->name }}
                                              </a></li>
                                           @endif
                                        @endforeach
                                     @else
                                        @php
                                           $headerServices = \App\Models\Service::active()->ordered()->get();
                                        @endphp
                                        @foreach($headerServices as $service)
                                           <li><a href="{{ route('services.show', $service->slug) }}">{{ $service->title }}</a></li>
                                        @endforeach
                                     @endif
                                     <li><a href="{{ route('project.quote') }}">Get a Quote</a></li>
                                 </ul>
                              </li>
                              <li><a href="{{ route('portfolio.index') }}">Portfolio</a></li>
                              <li class="has-dropdown">
                                 <a href="{{ route('resources.blog') }}">Resources</a>
                                 <ul class="tp-submenu submenu">
                                    <li><a href="{{ route('resources.blog') }}">Blog</a></li>
                                     <li><a href="{{ route('faqs.index') }}">FAQs</a></li>
                                    <!-- <li><a href="{{ route('resources.knowledgebase') }}">Knowledgebase</a></li> -->
                                 </ul>
                              </li>
                             
                              <!-- <li><a href="{{ route('testimonials.index') }}">Testimonials</a></li> -->
                              <li><a href="{{ route('contact') }}">Contact</a></li>
                           </ul>
                        </nav>
                     </div>
                     <div class="tp-header-contact d-flex align-items-center justify-content-end">
                        <div class="tp-header-search d-none d-sm-block">
                           <button class="tp-search-click">
                              <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <path d="M8.11118 15.2224C12.0386 15.2224 15.2224 12.0386 15.2224 8.11118C15.2224 4.18378 12.0386 1 8.11118 1C4.18378 1 1 4.18378 1 8.11118C1 12.0386 4.18378 15.2224 8.11118 15.2224Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                 <path d="M17.0005 17L13.1338 13.1333" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                              </svg>
                           </button>
                        </div>
                        <div class="tp-header-btn ml-30 d-none d-lg-block">
                           <a href="https://calendly.com/geeteemanagement/30min" class="tp-btn-lg d-inline-block lh-0 tp-round-15 fs-16 tp-bg-theme-secondary ls-0 tp-btn-switch-animation tp-text-common-white fw-500 me-2">
                              <span class="d-flex align-items-center justify-content-center">
                                 <span class="btn-text">{{ setting('header_cta_text', "Book Consultation") }}</span>
                                 <span class="btn-icon"><i class="fa-sharp fa-regular fa-arrow-right"></i></span>
                                 <span class="btn-icon"><i class="fa-sharp fa-regular fa-arrow-right"></i></span>
                              </span> 
                           </a>
                        </div>
                        <div class="tp-header-sidebar-menu ml-10 d-xl-none">
                           <button class="tp-menu-bar tp-header-sidebar-btn border-full-1 rounded-circle lh-1" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu" aria-controls="mobileMenu">
                              <svg width="20" height="16" viewBox="0 0 20 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <rect width="20" height="2" fill="currentColor"/>
                                 <rect y="7" width="20" height="2" fill="currentColor"/>
                                 <rect y="14" width="20" height="2" fill="currentColor"/>
                              </svg>
                           </button>
                        </div>
                        
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>

   <!-- Mobile Menu Offcanvas -->
   <div class="offcanvas offcanvas-end" tabindex="-1" id="mobileMenu" aria-labelledby="mobileMenuLabel">
      <div class="offcanvas-header">
         <h5 class="offcanvas-title" id="mobileMenuLabel">
            @if(setting('site_logo'))
               <img src="{{ setting('site_logo') }}" alt="{{ setting('site_name', 'Geetee Management Services') }}" style="max-height: 40px;">
            @else
               {{ setting('site_name', 'Geetee Management Services') }}
            @endif
         </h5>
         <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div>
      <div class="offcanvas-body">
         <!-- Mobile Contact Info -->
         <div class="mobile-contact-info mb-4 pb-4 border-bottom">
            @if(setting('contact_phone'))
            <div class="mb-3">
               <a href="tel:{{ setting('contact_phone') }}" class="d-flex align-items-center text-decoration-none">
                  <svg class="me-2" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                     <path d="M2.24434 7.95965C1.58072 6.80251 1.26029 5.85764 1.06709 4.89985C0.781336 3.4833 1.43527 2.09956 2.51857 1.21663C2.97641 0.843468 3.50126 0.970963 3.772 1.45668L4.38323 2.55324C4.8677 3.4224 5.10994 3.85698 5.06189 4.31771C5.01385 4.77845 4.68716 5.1537 4.03378 5.9042L2.24434 7.95965ZM2.24434 7.95965C3.58755 10.3018 5.69549 12.4109 8.04035 13.7557M8.04035 13.7557C9.19749 14.4193 10.1424 14.7397 11.1002 14.9329C12.5167 15.2187 13.9004 14.5647 14.7834 13.4814C15.1565 13.0236 15.029 12.4987 14.5433 12.228L13.4468 11.6168C12.5776 11.1323 12.143 10.8901 11.6823 10.9381C11.2215 10.9862 10.8463 11.3128 10.0958 11.9662L8.04035 13.7557Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                     <path d="M9.40002 4.3823C10.3963 4.80537 11.1947 5.60374 11.6178 6.6M9.85784 1C12.3339 1.71453 14.2854 3.66597 15 6.14194" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                  </svg>
                  {{ setting('contact_phone', '410-929-9388') }}
               </a>
            </div>
            @endif
            @if(setting('contact_email'))
            <div class="mb-3">
               <a href="mailto:{{ setting('contact_email') }}" class="d-flex align-items-center text-decoration-none">
                  <svg class="me-2" width="17" height="14" viewBox="0 0 17 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                     <path d="M2.5 1H14.5C15.325 1 16 1.675 16 2.5V11.5C16 12.325 15.325 13 14.5 13H2.5C1.675 13 1 12.325 1 11.5V2.5C1 1.675 1.675 1 2.5 1Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                     <path d="M16 2.5L8.5 7.75L1 2.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                  </svg>
                  {{ setting('contact_email', 'geeteemanagement@gmail.com') }}
               </a>
            </div>
            @endif
         </div>

         <!-- Mobile Navigation -->
         <nav class="mobile-nav">
            <ul class="list-unstyled">
               <li class="mb-3"><a href="{{ route('home') }}" class="text-decoration-none fs-5">Home</a></li>
               <li class="mb-3">
                  <a href="{{ route('about') }}" class="text-decoration-none fs-5 d-flex justify-content-between align-items-center" data-bs-toggle="collapse" data-bs-target="#aboutSubmenu" aria-expanded="false">
                     About Us
                     <i class="fa fa-chevron-down"></i>
                  </a>
                  <div class="collapse" id="aboutSubmenu">
                     <ul class="list-unstyled ps-3 mt-2">
                        <li class="mb-2"><a href="{{ route('about') }}#brief" class="text-decoration-none">Brief About Us</a></li>
                        <li class="mb-2"><a href="{{ route('about') }}#team" class="text-decoration-none">Meet The Team</a></li>
                        <li class="mb-2"><a href="{{ route('home') }}#reviews" class="text-decoration-none">Reviews</a></li>
                        <li class="mb-2"><a href="{{ route('about.certifications') }}" class="text-decoration-none">Certifications</a></li>
                     </ul>
                  </div>
               </li>
               <li class="mb-3">
                  <a href="{{ route('services.index') }}" class="text-decoration-none fs-5 d-flex justify-content-between align-items-center" data-bs-toggle="collapse" data-bs-target="#servicesSubmenu" aria-expanded="false">
                     Services
                     <i class="fa fa-chevron-down"></i>
                  </a>
                  <div class="collapse" id="servicesSubmenu">
                     <ul class="list-unstyled ps-3 mt-2">
                        <li class="mb-2"><a href="{{ route('services.index') }}" class="text-decoration-none">All Services</a></li>
                        @php
                           $headerServiceCategories = \App\Models\ServiceCategory::active()->ordered()->with('activeServices')->get();
                        @endphp
                        @if($headerServiceCategories->count() > 0)
                           @foreach($headerServiceCategories as $category)
                              @if($category->activeServices->count() > 0)
                                 <li class="mb-2">
                                    <a href="{{ route('services.index') }}?category={{ $category->slug }}" class="text-decoration-none d-flex justify-content-between align-items-center" data-bs-toggle="collapse" data-bs-target="#category{{ $category->id }}" aria-expanded="false">
                                       @if($category->icon)
                                          <i class="{{ $category->icon }} me-2"></i>
                                       @endif
                                       {{ $category->name }}
                                       <i class="fa fa-chevron-down"></i>
                                    </a>
                                    <div class="collapse" id="category{{ $category->id }}">
                                       <ul class="list-unstyled ps-3 mt-2">
                                          @foreach($category->activeServices()->ordered()->get() as $service)
                                             <li class="mb-1"><a href="{{ route('services.show', $service->slug) }}" class="text-decoration-none">{{ $service->title }}</a></li>
                                          @endforeach
                                       </ul>
                                    </div>
                                 </li>
                              @else
                                 <li class="mb-2">
                                    <a href="{{ route('services.index') }}?category={{ $category->slug }}" class="text-decoration-none">
                                       @if($category->icon)
                                          <i class="{{ $category->icon }} me-2"></i>
                                       @endif
                                       {{ $category->name }}
                                    </a>
                                 </li>
                              @endif
                           @endforeach
                        @else
                           @php
                              $headerServices = \App\Models\Service::active()->ordered()->get();
                           @endphp
                           @foreach($headerServices as $service)
                              <li class="mb-2"><a href="{{ route('services.show', $service->slug) }}" class="text-decoration-none">{{ $service->title }}</a></li>
                           @endforeach
                        @endif
                        <li class="mb-2"><a href="{{ route('project.quote') }}" class="text-decoration-none">Get a Quote</a></li>
                     </ul>
                  </div>
               </li>
               <li class="mb-3"><a href="{{ route('portfolio.index') }}" class="text-decoration-none fs-5">Portfolio</a></li>
               <li class="mb-3">
                  <a href="{{ route('resources.blog') }}" class="text-decoration-none fs-5 d-flex justify-content-between align-items-center" data-bs-toggle="collapse" data-bs-target="#resourcesSubmenu" aria-expanded="false">
                     Resources
                     <i class="fa fa-chevron-down"></i>
                  </a>
                  <div class="collapse" id="resourcesSubmenu">
                     <ul class="list-unstyled ps-3 mt-2">
                        <li class="mb-2"><a href="{{ route('resources.blog') }}" class="text-decoration-none">Blog</a></li>
                        <li class="mb-2"><a href="{{ route('faqs.index') }}" class="text-decoration-none">FAQs</a></li>
                     </ul>
                  </div>
               </li>
               <li class="mb-3"><a href="{{ route('contact') }}" class="text-decoration-none fs-5">Contact</a></li>
            </ul>
         </nav>

         <!-- Mobile CTA Button -->
         <div class="mt-4 pt-4 border-top">
            <a href="https://calendly.com/geeteemanagement/30min" class="btn btn-primary w-100 py-3">
               {{ setting('header_cta_text', "Book Consultation") }}
            </a>
         </div>
      </div>
   </div>
</header>
