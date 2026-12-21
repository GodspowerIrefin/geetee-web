@extends('layouts.app')

@section('title', 'Certifications - Geetee Management Services')
@section('meta_description', 'View our professional certifications and credentials that demonstrate our expertise in tax preparation, immigration services, financial protection, and business management.')
@section('meta_keywords', 'certifications, credentials, professional qualifications, tax preparation, immigration services, financial protection, business management, Geetee Management Services')

@push('meta')
<!-- Open Graph Meta Tags -->
<meta property="og:title" content="Certifications - Geetee Management Services">
<meta property="og:description" content="View our professional certifications and credentials that demonstrate our expertise in tax preparation, immigration services, financial protection, and business management.">
<meta property="og:type" content="website">
<meta property="og:url" content="{{ request()->url() }}">
<meta property="og:image" content="{{ asset('assets/images/certifications/certifications-og-image.jpg') }}">
<meta property="og:site_name" content="Geetee Management Services">

<!-- Twitter Card Meta Tags -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Certifications - Geetee Management Services">
<meta name="twitter:description" content="View our professional certifications and credentials that demonstrate our expertise in tax preparation, immigration services, financial protection, and business management.">
<meta name="twitter:image" content="{{ asset('assets/images/certifications/certifications-og-image.jpg') }}">

<!-- Canonical URL -->
<link rel="canonical" href="{{ request()->url() }}">
@endpush

@section('content')
<div class="tp-breadcrumb-area tp-breadcrumb-spacing bg-position pt-100" data-background="{{ asset('assets/img/breadcrumb/bg-14.jpg') }}">
   <div class="container">
      <div class="row">
         <div class="col-xl-6 col-lg-7 col-md-10">
            <div class="tp-breadcrumb-content mr-80">
               <h2 class="tp-breadcrumb-title fw-600 fs-60 fs-xs-40 ls-m-3 tp-text-common-white lh-1">Certifications</h2>
               <div class="tp-breadcrumb-dvdr">
                  <ul>
                     <li><a href="{{ route('home') }}">Home</a></li>
                     <li class="dvdr">/</li>
                     <li><a href="{{ route('about') }}">About</a></li>
                     <li class="dvdr">/</li>
                     <li>Certifications</li>
                  </ul>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>

<div class="tp-contact-area pt-120 tp-bg-grey-3 pb-120">
   <div class="container">
      <div class="row">
         <div class="col-12">
            <div class="tp-contact-title-wrap mb-60 text-center">
               <span class="tp-sub-title-1 mb-15">Professional Credentials</span>
               <h3 class="tp-section-title-1 mb-20">Our Certifications</h3>
               <p class="fs-18 lh-28 mb-0 text-muted col-lg-6 mx-auto">We maintain the highest standards of professional practice. Click any certificate to view the official document.</p>
            </div>
         </div>
      </div>

      <div class="row gx-4 gy-5">
         @forelse($certifications as $certification)
            <div class="col-lg-4 col-md-6 d-flex align-items-stretch">
               <div class="tp-certification-item bg-white tp-round-10 w-100">
                  <div class="tp-certification-thumb-wrapper p-4 pb-0">
                     <div class="tp-certification-thumb tp-round-8 p-relative">
                        @if($certification->image_path)
                           <a href="{{ Storage::url($certification->image_path) }}" class="d-block popup-image h-100">
                              <img class="tp-certification-img" src="{{ Storage::url($certification->image_path) }}" alt="{{ $certification->title }}">
                              <span class="tp-certification-zoom">
                                 <i class="fa-solid fa-up-right-and-down-left-from-center"></i>
                              </span>
                           </a>
                        @else
                           <div class="tp-certification-placeholder d-flex align-items-center justify-content-center tp-round-8 tp-certification-img">
                              <i class="fa-solid fa-certificate fs-48 text-white opacity-50"></i>
                           </div>
                        @endif
                     </div>
                  </div>

                  <div class="tp-certification-content p-4 text-center">
                     <div class="tp-certification-header mb-0">
                         <div class="tp-certification-org mb-2">
                            <span class="tp-org-badge">{{ $certification->issuer }}</span>
                         </div>
                         <h3 class="tp-certification-title">{{ $certification->title }}</h3>
                     </div>
                  </div>
               </div>
            </div>
         @empty
            <div class="col-12">
               <div class="bg-white tp-round-10 shadow-sm p-60 text-center">
                  <div class="mb-3">
                     <i class="fa-solid fa-award fs-60 tp-text-theme-primary opacity-25"></i>
                  </div>
                  <h3 class="fw-600 fs-24 mb-10">No certifications found</h3>
                  <p class="mb-0 text-muted">Please check back soon for updates.</p>
               </div>
            </div>
         @endforelse
      </div>
   </div>
</div>

@include('partials.cta')

@endsection

@push('styles')
<style>
/* Card Base */
.tp-certification-item {
    border: 1px solid rgba(0,0,0,0.06);
    box-shadow: 0 4px 24px rgba(0,0,0,0.03);
    transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    display: flex;
    flex-direction: column;
    overflow: hidden;
}

.tp-certification-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 32px rgba(0,0,0,0.08);
    border-color: rgba(0,0,0,0.0);
}

/* Image Area */
.tp-certification-thumb {
    height: 240px;
    background-color: #f8f9fa;
    border: 1px solid rgba(0,0,0,0.03);
    overflow: hidden;
    position: relative;
    border-radius: 6px;
}

.tp-certification-img {
    width: 100%;
    height: 100%;
    object-fit: contain; /* Crucial: ensures full certificate is seen */
    padding: 1rem;
    transition: transform 0.5s ease;
}

.tp-certification-item:hover .tp-certification-img {
    transform: scale(1.05);
}

.tp-certification-zoom {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%) scale(0.8);
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: rgba(255,255,255,0.95);
    color: #111;
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.tp-certification-thumb:hover .tp-certification-zoom {
    opacity: 1;
    transform: translate(-50%, -50%) scale(1);
}

.tp-certification-placeholder {
    height: 100%;
    width: 100%;
    background: linear-gradient(135deg, #e9ecef 0%, #dee2e6 100%);
}

/* Content Area */
.tp-certification-content {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: center; /* Vertically center content if needed, though usually top aligned is fine. text-center handles horizontal. */
}

/* Typography & Meta */
.tp-org-badge {
    display: inline-block;
    padding: 4px 10px;
    background-color: rgba(var(--tp-theme-primary-rgb, 3, 40, 97), 0.06); /* Fallback or theme var */
    color: var(--tp-theme-primary, #032861);
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border-radius: 4px;
}

.tp-certification-title {
    font-size: 18px;
    font-weight: 700;
    line-height: 1.4;
    color: #1a1a1a;
    margin-bottom: 0;
}

/* Utility / Overrides */
.tp-round-10 { border-radius: 10px; }
</style>
@endpush
