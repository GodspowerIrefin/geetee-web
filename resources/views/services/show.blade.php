@extends('layouts.app')

@section('title', $service->title . ' - ' . setting('site_name', 'Geetee Management Services'))
@section('meta_description', $service->meta_description ?: Str::limit($service->description, 160))

@section('content')


       <div class="tp-breadcrumb-area tp-breadcrumb-spacing bg-position pt-100" data-background="{{ asset('assets/img/breadcrumb/bg-14.jpg') }}">
            <div class="container">
               <div class="row">
                  <div class="col-xl-9 col-lg-9 col-md-9">
                     <div class="tp-breadcrumb-content mr-80">
                        <h2 class="tp-breadcrumb-title fw-600 fs-60 fs-xs-40 ls-m-3 tp-text-common-white lh-1">{{ $service->title }}</h2>
                        <div class="tp-breadcrumb-dvdr">
                           <ul>
                              <li><a href="{{ route('home') }}">Home</a></li>
                              <li class="dvdr">/</li>
                              <li><a href="{{ route('services.index') }}">Services</a></li>
                              <li class="dvdr">/</li>
                              <li class="breadcrumb-item active text-white" aria-current="page">{{ $service->title }}</li>
                           </ul>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>


         <!-- tp-about-area-start -->
         <div class="tp-about-area fix tp-bg-common-white pt-100">
            <div class="pb-35">
               <div class="container">
                  <div class="row gx-90">
                     <div class="col-lg-6 mb-30 tp-counter-3-border">
                        <div class="tp-about-3-title-wrap mr-60">
                           <span class="fw-500 fs-16 tp-text-grey-1 mb-10 d-inline-block">About {{ $service->title ?? 'Our Service' }}</span>
                           <h2 class="mb-25 fs-xl-40 fs-sm-36 wow img-custom-anim-left" data-wow-duration="1.5s" data-wow-delay="0.2s">{{ $service->title ?? 'Professional Service' }} <span class="text-italic fw-400 tp-ff-heading"></span> </h2>
                           <div class="mb-35">{!! $service->description ?? 'At Geetee Management Services, we are committed to providing exceptional service that meets your specific needs. Our experienced team combines professional expertise with personalized attention to deliver results that exceed expectations.' !!}</div>
                        </div>
                     </div>
                     <div class="col-lg-6 mb-30">
                        <div class="tp-about-3-content ml-35">
                           <img src="{{ $service->image ? asset('storage/' . $service->image) : asset('assets/img/services/default.jpg') }}" alt="{{ $service->title }}" class="img-fluid tp-round-4">
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <!-- tp-about-area-end -->

         <!-- tp-success-area-start -->
         <div class="tp-success-area pt-135 pb-140">
            <div class="container">
               <div class="row">
                  <div class="col-lg-12">
                     <div class="tp-success-section-title-wrap text-center mb-50">
                        <span class="tp-section-subtitle fw-500 tp-text-grey-1 mb-10"> See How {{$service->title}} Works</span>
                        <h2 class="mb-25 fs-sm-40 wow img-custom-anim-right" data-wow-duration="1.5s" data-wow-delay="0.2s">How It Works <span class="text-italic fw-400 tp-ff-heading">(Step By Step)</span> </h2>
                     </div>
                  </div>
                  <!-- New 5-step process -->
                  <div class="col-xl-4 col-lg-6 col-md-6">
                     <div class="tp-success-item tp-success-service-item tp-bg-grey-3 tp-round-4 mb-70">
                        <div class="d-flex align-items-center mb-30">
                           <h4 class="mb-0 fs-md-23">Book online or walk in.</h4>
                        </div>
                        <div class="tp-success-btn text-center">
                           <span class="fw-500 fs-26 tp-bg-grey-3 rounded-circle p-relative tp-text-theme-primary d-inline-block">01</span>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-4 col-lg-6 col-md-6">
                     <div class="tp-success-item tp-success-service-item tp-bg-grey-3 tp-round-4 mb-70">
                        <div class="d-flex align-items-center mb-30">
                           <h4 class="mb-0 fs-md-23">Bring valid government ID (passport, state ID, driver’s license).</h4>
                        </div>
                        <div class="tp-success-btn text-center">
                           <span class="fw-500 fs-26 tp-bg-grey-3 rounded-circle p-relative tp-text-theme-primary d-inline-block">02</span>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-4 col-lg-6 col-md-6">
                     <div class="tp-success-item tp-success-service-item tp-bg-grey-3 tp-round-4 mb-70">
                        <div class="d-flex align-items-center mb-30">
                           <h4 class="mb-0 fs-md-23">Technician captures livescan or ink fingerprints.</h4>
                        </div>
                        <div class="tp-success-btn text-center">
                           <span class="fw-500 fs-26 tp-bg-grey-3 rounded-circle p-relative tp-text-theme-primary d-inline-block">03</span>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-4 col-lg-6 col-md-6">
                     <div class="tp-success-item tp-success-service-item tp-bg-grey-3 tp-round-4 mb-70">
                        <div class="d-flex align-items-center mb-30">
                           <h4 class="mb-0 fs-md-23">We submit electronically or provide FD-258 cards.</h4>
                        </div>
                        <div class="tp-success-btn text-center">
                           <span class="fw-500 fs-26 tp-bg-grey-3 rounded-circle p-relative tp-text-theme-primary d-inline-block">04</span>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-4 col-lg-6 col-md-6">
                     <div class="tp-success-item tp-success-service-item tp-bg-grey-3 tp-round-4 mb-70">
                        <div class="d-flex align-items-center mb-30">
                           <h4 class="mb-0 fs-md-23">You receive a submission receipt and next-step instructions.</h4>
                        </div>
                        <div class="tp-success-btn text-center">
                           <span class="fw-500 fs-26 tp-bg-grey-3 rounded-circle p-relative tp-text-theme-primary d-inline-block">05</span>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <!-- tp-success-area-end -->

         <!-- Related Projects (Compact) -->
         @if(isset($relatedProjects) && $relatedProjects->count())
         <section class="tp-bg-common-white pt-60 pb-60">
            <div class="container">
               <div class="row">
                  <div class="col-lg-12">
                     <div class="tp-success-section-title-wrap text-center mb-40">
                        <span class="tp-section-subtitle fw-500 tp-text-grey-1 mb-10">Pricing For {{ $service->title }} Services</span>
                        <h2 class="mb-0 fs-sm-36">Pricing</h2>
                     </div>
                  </div>
               </div>

               <style>
                  .project-card { border: 1px solid #e5e7eb; border-radius: 8px; padding: 14px 12px; transition: transform .15s ease, box-shadow .15s ease, border-color .15s ease; }
                  .project-card:hover { transform: translateY(-2px); box-shadow: 0 6px 16px rgba(0,0,0,.08); border-color: #cfd8dc; }
                  .project-card .badge { margin-right: 6px; }
               </style>

               <div class="row g-4">
                  @foreach($relatedProjects as $project)
                     <div class="col-xl-4 col-lg-6 col-md-6">
                        <div class="project-card h-100 d-flex flex-column">
                           <div class="flex-grow-1">
                              <h5 class="fw-600 mb-1">{{ $project->title }}</h5>
                              <div class="small tp-text-grey-2 mb-2">
                                 <span class="badge bg-info">{{ $project->project_type_display }}</span>
                                 @if($project->budget)
                                    <span class="badge bg-secondary">Budget: ${{ number_format($project->budget, 2) }}</span>
                                 @endif
                              </div>
                              @php
                                  $fullDesc = $project->description ?? $project->short_description ?? '';
                                  $plainDesc = strip_tags($fullDesc);
                                  $truncated = \Illuminate\Support\Str::words($plainDesc, 50, '...');
                              @endphp
                              @if($plainDesc)
                                  <p class="mb-3">{{ $truncated }}</p>
                              @endif
                           </div>
                           <div class="d-flex gap-2 mt-auto">
                              <a href="{{ route('project.quote') }}?projects[]={{ $project->id }}" class="btn btn-sm btn-primary">Get Quote</a>
                              <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#serviceProjectModal" data-project-title="{{ e($project->title) }}" data-project-desc="{{ e($fullDesc) }}">See Detail</button>
                           </div>
                        </div>
                     </div>
                  @endforeach
               </div>
            </div>
         </section>
         @endif

         <!-- Project Detail Modal -->
         <div class="modal fade" id="serviceProjectModal" tabindex="-1" aria-labelledby="serviceProjectModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
               <div class="modal-content">
                  <div class="modal-header">
                     <h5 class="modal-title" id="serviceProjectModalLabel">Project Details</h5>
                     <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                     <h6 class="mb-2" id="serviceProjectTitle"></h6>
                     <div id="serviceProjectBody" class="tp-text-grey-2"></div>
                  </div>
                  <div class="modal-footer">
                     <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                  </div>
               </div>
            </div>
         </div>

         @push('scripts')
         <script>
         document.addEventListener('DOMContentLoaded', function() {
            const modalEl = document.getElementById('serviceProjectModal');
            if (!modalEl) return;
            modalEl.addEventListener('show.bs.modal', function (event) {
               const button = event.relatedTarget;
               if (!button) return;
               const title = button.getAttribute('data-project-title') || 'Project Details';
               const desc = button.getAttribute('data-project-desc') || '';
               document.getElementById('serviceProjectTitle').textContent = title;
               document.getElementById('serviceProjectBody').textContent = desc;
            });
         });
         </script>
         @endpush

         <!-- tp-faq-area-start -->
         <div class="tp-faq-area pb-90 tp-faq-2-wrap tp-bg-grey-3 fix">
            <div class="container-fluid p-0">
               <div class="row align-items-end">

                  <div class="col-xl-12">
                     <div class="row  gx-60 align-items-end pt-50">
                        <div class="col-lg-5 pb-50">
                           <div class="tp-faq-content tp-round-4 bg-position" data-background="assets/img/faq/faq-2/bg.jpg">
                              <span class="fw-500 fs-16 tp-text-common-primary mb-5 d-inline-block">FAQs</span>
                              <h2 class="mb-35 tp-text-common-primary fs-36">Frequently Asked Questions About <span class="tp-text-gr text-italic fw-400 tp-ff-heading">{{$service->title}}</span> </h2>
                              
                              <div class="tp-border pt-35 mb-40"></div>

                             
                           </div>
                        </div>
                        <div class="col-lg-7">
                           <div class="tp-faq-wrapper pb-50">
                              <div class="accordion" id="general_faqaccordion">
                                 @forelse($faqs as $index => $faq)
                                    @php
                                       $collapseId = 'service_faq_' . $faq->id;
                                       $headingId = 'heading_' . $faq->id;
                                       $isFirst = $index === 0;
                                    @endphp
                                    <div class="accordion-item mb-15">
                                       <h2 class="accordion-header" id="{{ $headingId }}">
                                          <button class="accordion-button {{ $isFirst ? '' : 'collapsed' }} tp-faq-btn-2" type="button" data-bs-toggle="collapse" data-bs-target="#{{ $collapseId }}" aria-expanded="{{ $isFirst ? 'true' : 'false' }}" aria-controls="{{ $collapseId }}">
                                             {{ $faq->question }}
                                             <span class="accordion-btn"></span>
                                          </button>
                                       </h2>
                                       <div id="{{ $collapseId }}" class="accordion-collapse collapse {{ $isFirst ? 'show' : '' }}" aria-labelledby="{{ $headingId }}" data-bs-parent="#general_faqaccordion">
                                          <div class="accordion-body tp-faq-details-para">
                                             <p>{{ $faq->answer }}</p>
                                          </div>
                                       </div>
                                    </div>
                                 @empty
                                    <p class="tp-text-grey-2">No FAQs available for this service yet.</p>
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

         <!-- tp-brands-area-start -->
         <div class="tp-brands-area">
            <div class="container">
               <div class="row">
                  <div class="col-lg-12">
                     <div class="tp-brands-wrap">
                        <ul>
                           <li><a href="#"><img src="assets/img/brand/brands.png" alt=""></a></li>
                           <li><a href="#"><img src="assets/img/brand/brands-2.png" alt=""></a></li>
                           <li><a href="#"><img src="assets/img/brand/brands-3.png" alt=""></a></li>
                           <li><a href="#"><img src="assets/img/brand/brands-4.png" alt=""></a></li>
                           <li><a href="#"><img src="assets/img/brand/brands-5.png" alt=""></a></li>
                        </ul>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <!-- tp-brands-area-end -->
         @include('partials.cta')


@endsection
