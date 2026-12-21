@extends('layouts.app')

@section('title', 'Our Services - ' . setting('site_name', 'Geetee Management Services'))
@section('meta_description', setting('services_meta_description', 'Comprehensive business and personal services including tax preparation, consulting, notary services, and more.'))

@section('content')

         <div class="tp-breadcrumb-area tp-breadcrumb-spacing bg-position pt-100" data-background="assets/img/breadcrumb/bg-6.jpg">
            <div class="container">
               <div class="row">
                  <div class="col-xl-6 col-lg-7 col-md-10">
                     <div class="tp-breadcrumb-content mr-80">
                        <h2 class="tp-breadcrumb-title fw-600 fs-60 fs-xs-40 ls-m-3 tp-text-common-white lh-1">Our Services</h2>
                        <div class="tp-breadcrumb-dvdr">
                           <ul>
                              <li><a href="{{ route('home') }}">Home</a></li>
                              <li class="dvdr">/</li>
                              <li>Our Services</li>
                           </ul>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <!-- tp-breadcrumb-area-end -->

         <!-- tp-service-area-start -->
         <div class="tp-service-area fix pt-130 pb-110">
            <div class="container">
               <div class="row">
                  <div class="col-12">
                     <div class="tp-service-3-title-wrap text-center mb-40">
                        <span class="tp-section-5-subtitle p-relative pl-10 fw-500 fs-16 tp-text-grey-1 mb-10 d-inline-block">Professional Services for Your Needs</span>
                        <h2 class="mb-20 fs-xl-40 fs-sm-36 wow img-custom-anim-left" data-wow-duration="1.5s" data-wow-delay="0.2s">Our Comprehensive <span class="text-italic fw-400 tp-ff-heading">business solutions</span></h2>
                     </div>
                  </div>

                  @if(isset($selectedCategorySlug) && $selectedCategorySlug)
                     <div class="col-12 mb-40">
                        <div class="d-flex flex-wrap justify-content-center align-items-center">
                           <span class="mr-10 mb-10 fw-500">Filtering by category:</span>
                           @php
                              $selectedCategory = $categories->firstWhere('slug', $selectedCategorySlug);
                           @endphp
                           @if($selectedCategory)
                              <span class="badge bg-primary mr-10 mb-10">{{ $selectedCategory->name }}</span>
                           @else
                              <span class="badge bg-secondary mr-10 mb-10">{{ $selectedCategorySlug }}</span>
                           @endif
                           <a href="{{ route('services.index') }}" class="btn btn-sm btn-outline-secondary mb-10">Clear filter</a>
                        </div>
                     </div>
                  @endif
                  <div class="col-12 mb-30">
                     <div class="d-flex flex-wrap justify-content-center gap-2">
                        <a href="{{ route('services.index') }}"
                           class="btn btn-sm {{ empty($selectedCategorySlug) ? 'btn-primary' : 'btn-outline-secondary' }} mb-10 mr-10">
                           All
                        </a>
                        @foreach($categories as $category)
                           <a href="{{ route('services.index') }}?category={{ $category->slug }}"
                              class="btn btn-sm {{ ($selectedCategorySlug === $category->slug) ? 'btn-primary' : 'btn-outline-secondary' }} mb-10 mr-10">
                              {{ $category->name }}
                           </a>
                        @endforeach
                     </div>
                  </div>
                  @foreach($services as $service)
                     <div class="col-xl-4 col-lg-6 col-md-6">
                        <div class="tp-service-3-wrap tpshake-wrap tp-round-4 text-center p-relative z-index-1 mb-30">
                           <span class="tp-service-3-qube d-inline-block p-absolute tp-round-4 z-index-m-1 tp-bg-common-white"></span>
                           <span class="tp-service-3-icon tp-round-4 tp-bg-theme-secondary d-inline-block mb-35">
                              @if($service->image)
                                 <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->title }}" class="tpshake" style="width: 48px; height: 48px; object-fit: contain;">
                              @elseif($service->icon)
                                 {!! $service->icon !!}
                              @else
                                 <svg class="tpshake" width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M24 4C12.95 4 4 12.95 4 24s8.95 20 20 20 20-8.95 20-20S35.05 4 24 4zm0 36c-8.82 0-16-7.18-16-16S15.18 8 24 8s16 7.18 16 16-7.18 16-16 16z" fill="#ffffff"/>
                                    <path d="M24 14c-5.52 0-10 4.48-10 10s4.48 10 10 10 10-4.48 10-10-4.48-10-10-10zm0 16c-3.31 0-6-2.69-6-6s2.69-6 6-6 6 2.69 6 6-2.69 6-6 6z" fill="#ffffff"/>
                                 </svg>
                              @endif
                           </span>
                           <h3 class="fw-500 fs-24 ls-m-3 mb-15"><a href="{{ route('services.show', $service->slug) }}" class="underline-black d-inline-block">{{ $service->title }}</a></h3>
                           @php
                              $serviceCategories = $service->categories ?? collect();
                              $visibleCategories = $serviceCategories->take(3);
                              $extraCount = max($serviceCategories->count() - 3, 0);
                           @endphp
                           <div class="mb-15">
                              @if($serviceCategories->count() > 0)
                                 @foreach($visibleCategories as $serviceCategory)
                                    <span class="badge bg-primary mr-5 mb-5">{{ $serviceCategory->name }}</span>
                                 @endforeach
                                 @if($extraCount > 0)
                                    <span class="badge bg-secondary">+{{ $extraCount }} more</span>
                                 @endif
                              @else
                                 <span class="badge bg-light text-dark">Uncategorized</span>
                              @endif
                           </div>
                           <p class="tp-text-grey-2 mb-40">{{ Str::limit(strip_tags($service->description), 120) }}</p>
                           <a href="{{ route('services.show', $service->slug) }}" class="service-btn d-flex align-items-center justify-content-between tp-round-4 lh-0 fs-16 ls-0 tp-text-theme-primary hover-text-white fw-500">
                              <span>Read more</span>
                              <span><i class="fa-sharp fa-regular fa-arrow-right"></i></span>
                           </a>
                        </div>
                     </div>
                  @endforeach

                  @if($services->count() === 0)
                     <div class="col-12">
                        <div class="text-center py-5">
                           <h4>No services available at the moment.</h4>
                           <p class="tp-text-grey-2">Please check back later for our comprehensive service offerings.</p>
                        </div>
                     </div>
                  @endif

                  <!-- Additional Services Card -->
                  <div class="col-xl-4 col-lg-6 col-md-6 mb-30">
                     <div class="tp-service-3-wrap-2 tpshake-wrap tp-round-4 h-100 bg-position d-flex align-items-end" data-background="assets/img/service/three/thumb.png">
                        <div>
                           <span class="d-inline-block mb-25">
                              <svg class="tpshake" width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                                 <path d="M36 10.4999L25.5015 0V10.4999H36Z" fill="#F8D0B3" />
                                 <path d="M12.0006 10.4998C7.8579 10.4998 4.5 13.8572 4.5 17.9999C4.5 19.5277 4.9617 20.9452 5.7465 22.1309L0.4374 27.4396C-0.1458 28.0223 -0.1458 28.9777 0.4374 29.5604C1.0206 30.1468 1.97505 30.1468 2.5587 29.5604L7.86735 24.2518C9.0531 25.0366 10.4719 25.4996 12.001 25.4996C16.1429 25.4996 19.4999 22.1422 19.4999 17.9995C19.4994 13.8572 16.1429 10.4998 12.0006 10.4998ZM12.0006 22.4999C9.51435 22.4999 7.4997 20.4853 7.4997 17.9999C7.4997 15.5155 9.51435 13.5004 12.0006 13.5004C14.4855 13.5004 16.4997 15.5159 16.4997 17.9999C16.5002 20.4853 14.486 22.4999 12.0006 22.4999Z" fill="#F8D0B3" />
                                 <path d="M25.5015 13.5C23.8428 13.5 22.5009 12.1554 22.5009 10.4994V0H12.0006C10.3432 0 9 1.3419 9 2.997V8.7336C12.3727 7.6482 16.2216 8.433 18.8928 11.1064C20.9844 13.1971 21.9199 16.0096 21.7098 18.7497H31.5V20.9997H21.2661C20.9232 22.0658 20.3949 23.0809 19.6753 23.9994H31.5V26.2503H17.1823C14.7159 27.7996 11.7072 28.1381 9 27.2682V32.9994C9 34.6554 10.345 36 12.0006 36H32.9994C34.6554 36 36 34.6554 36 32.9994V13.5H25.5015ZM31.5 31.5H13.5V29.25H31.5V31.5Z" fill="#F8D0B3" />
                              </svg>
                           </span>
                           <h3 class="fw-500 fs-26 ls-m-3 mb-15 tp-text-common-white"><a href="{{ route('contact') }}" class="underline-white d-inline-block">Need More Services?</a></h3>
                           <p class="tp-text-grey-3 mb-30">We offer additional specialized services. Contact us to discuss your specific needs and requirements.</p>
                           <a href="{{ route('contact') }}" class="tp-btn-md d-inline-block lh-0 tp-round-24 fs-16 tp-bg-common-white ls-0 tp-btn-switch-animation tp-text-theme-primary hover-text-primary fw-500">
                              <span class="d-flex align-items-center justify-content-center">
                                 <span class="btn-text">Contact Us</span>
                                 <span class="btn-icon"><i class="fa-sharp fa-regular fa-arrow-right"></i></span>
                                 <span class="btn-icon"><i class="fa-sharp fa-regular fa-arrow-right"></i></span>
                              </span>
                           </a>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <!-- tp-service-area-end -->

         <!-- tp-testimonial-area-start -->
         <div class="tp-testimonial-area fix tp-testimonial-4-wrap">
            <div class="container-fluid p-0">
               <div class="tp-bg-theme-primary pt-80 pb-80 tp-round-4">
                  <div class="row align-items-center gx-0">
                     <div class="col-xl-6 tp-testimonial-4-border">
                        <div class="tp-testimonial-3-left  wow img-custom-anim-left" data-wow-duration="1.5s" data-wow-delay="0.2s">
                           <img class="w-100" src="assets/img/testimonial/four/bg.jpg" alt="">
                        </div>
                     </div>
                     <div class="col-xl-6">
                        <div class="tp-testimonial-2-slider tp-testimonial-3-slider p-relative ml-80">
                           <span class="fw-500 fs-16 tp-text-grey-3 mb-5 d-inline-block">Client testimonials</span>
                           <h2 class="tp-testimonial-4-title mb-20 fs-xl-45 fs-sm-36 tp-text-common-white mr-100  wow img-custom-anim-right" data-wow-duration="1.5s" data-wow-delay="0.2s">What our clients say?</h2>
                           <div class="tp-testimonial-2-ratings-wrap d-flex flex-wrap mb-20">
                              <div class="tp-testimonial-2-ratings mb-10 mr-20">
                                 <span><i class="fa-sharp fa-solid fa-star"></i></span>
                                 <span><i class="fa-sharp fa-solid fa-star"></i></span>
                                 <span><i class="fa-sharp fa-solid fa-star"></i></span>
                                 <span><i class="fa-sharp fa-solid fa-star"></i></span>
                                 <span><i class="fa-solid fa-star-sharp-half-stroke"></i></span>
                                 <span class="points fw-500 tp-text-common-white ml-5">4.9</span>
                              </div>
                              <p class="mb-10 tp-text-grey-3">Trusted by clients for professional service excellence</p>
                           </div>
                           <div class="swiper-container tp-testimonial-3-slide">
                              <div class="swiper-wrapper">
                                 <div class="swiper-slide">
                                    <div class="p-relative z-index-1">
                                       <div class="tp-testimonial-lwr-content mb-60">
                                          <p class="fs-20 tp-text-common-white lh-32">"Geetee Management Services made my tax preparation so easy. Their team is professional, knowledgeable, and helped me maximize my refund. I highly recommend their services!"</p>
                                       </div>
                                       <div class="tp-testimonial-2-author d-sm-flex justify-content-between">
                                          <div class="d-flex align-items-center mb-10">
                                             <div>
                                                <h6 class="fs-18 mb-0 tp-text-common-white">Maria Rodriguez</h6>
                                                <span class="tp-text-grey-3">Small Business Owner</span>
                                             </div>
                                          </div>
                                          <div class="mb-10">
                                             <a href="{{ route('contact') }}" class="tp-btn-xl d-inline-block lh-0 tp-round-26 fs-16 tp-bg-theme-secondary ls-0 tp-btn-switch-animation tp-text-theme-primary hover-text-black fw-500">
                                                <span class="d-flex align-items-center justify-content-center">
                                                   <span class="btn-text">Contact Us</span>
                                                   <span class="btn-icon"><i class="fa-sharp fa-regular fa-arrow-right"></i></span>
                                                   <span class="btn-icon"><i class="fa-sharp fa-regular fa-arrow-right"></i></span>
                                                </span>
                                             </a>
                                          </div>
                                       </div>
                                    </div>
                                 </div>

                                 <div class="swiper-slide">
                                    <div class="p-relative z-index-1">
                                       <div class="tp-testimonial-lwr-content mb-60">
                                          <p class="fs-20 tp-text-common-white lh-32">"Professional photography service exceeded my expectations. The quality was outstanding and they captured exactly what I needed for my business portfolio."</p>
                                       </div>
                                       <div class="tp-testimonial-2-author d-sm-flex justify-content-between">
                                          <div class="d-flex align-items-center mb-10">
                                             <div>
                                                <h6 class="fs-18 mb-0 tp-text-common-white">Hr Harun</h6>
                                                <span class="tp-text-grey-3">Developer</span>
                                             </div>
                                          </div>
                                          <div class="mb-10">
                                             <a href="testimonial.html" class="tp-btn-xl d-inline-block lh-0 tp-round-26 fs-16 tp-bg-theme-secondary ls-0 tp-btn-switch-animation tp-text-theme-primary hover-text-black fw-500">
                                                <span class="d-flex align-items-center justify-content-center">
                                                   <span class="btn-text">View all testimonials</span>
                                                   <span class="btn-icon"><i class="fa-sharp fa-regular fa-arrow-right"></i></span>
                                                   <span class="btn-icon"><i class="fa-sharp fa-regular fa-arrow-right"></i></span>
                                                </span>
                                             </a>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <div class="tp-testimonial-2-navigation">
                              <span class="tp-testimonial-2-prev mr-5">
                                 <svg width="22" height="18" viewBox="0 0 22 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M9.2666 1L1 9.00007L9.2666 17" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M21 8.99805H1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                 </svg>
                              </span>
                              <span class="tp-testimonial-2-next">
                                 <svg width="22" height="18" viewBox="0 0 22 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M12.7334 1L21 9.00007L12.7334 17" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M0.999999 8.99805H21" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                 </svg>
                              </span>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <!-- tp-testimonial-area-end -->



@endsection
