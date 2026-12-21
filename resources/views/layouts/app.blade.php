<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', setting('site_name', 'Geetee Management Services') . ' - ' . setting('site_tagline', 'Tax Consulting'))</title>
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="@yield('description', setting('site_description', 'Professional tax and administrative services in Windsor Mill, MD. Expert consultations for individuals and businesses.'))" />
    <meta name="keywords" content="@yield('keywords', setting('site_keywords', 'tax preparation, consulting, notary services, tax services Maryland, document preparation'))" />
    <meta name="author" content="{{ setting('site_author', 'Geetee Management Services') }}" />
    <meta name="robots" content="index, follow" />
    <link rel="canonical" href="{{ request()->url() }}" />
    
    <!-- Open Graph Tags -->
    <meta property="og:title" content="@yield('title', setting('site_name', 'Geetee Management Services'))" />
    <meta property="og:description" content="@yield('description', setting('site_description', 'Professional tax and administrative services in Windsor Mill, MD.'))" />
    <meta property="og:image" content="@yield('image', asset('assets/img/logo/logo-black.png'))" />
    <meta property="og:url" content="{{ request()->url() }}" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="{{ setting('site_name', 'Geetee Management Services') }}" />
    
    <!-- Twitter Card Tags -->
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="@yield('title', setting('site_name', 'Geetee Management Services'))" />
    <meta name="twitter:description" content="@yield('description', setting('site_description', 'Professional tax and administrative services in Windsor Mill, MD.'))" />
    <meta name="twitter:image" content="@yield('image', asset('assets/img/logo/logo-black.png'))" />

    <!-- Favicon -->
    @if(setting('site_favicon'))
        <link rel="shortcut icon" type="image/x-icon" href="{{ asset('storage/' . setting('site_favicon')) }}">
    @else
        <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/logo/favicon.png') }}">
    @endif

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

    <!-- Styles -->
    <link href="{{ asset('assets/css/bootstrap.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/animate.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/swiper-bundle.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/slick.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/magnific-popup.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/font-awesome-pro.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/spacing.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/main.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/custom.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/nice-select.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/custom-animation.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/slider-container.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/responsive-behavior.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/blog-pagination.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/nested-submenu-fix.css') }}" rel="stylesheet">
   
    <!-- Third-party Chat Widget (Tawk.to) -->
    <!-- @if(setting('chat_widget_enabled', true))
    <script type="text/javascript">
    var Tawk_API = Tawk_API || {}, Tawk_LoadStart = new Date();
    (function(){
        var s1 = document.createElement("script"), s0 = document.getElementsByTagName("script")[0];
        s1.async = true;
        s1.src = 'https://embed.tawk.to/{{ setting('chat_widget_id', '6742b9552480f5b4f5956e77') }}/1idsc7qcb';
        s1.charset = 'UTF-8';
        s1.setAttribute('crossorigin', '*');
        s0.parentNode.insertBefore(s1, s0);
    })();
    </script>
    @endif -->
    
    <!-- Schema.org structured data -->
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "LocalBusiness",
        "name": "{{ setting('site_name', 'Geetee Management Services') }}",
        "description": "{{ setting('site_description', 'Professional tax and administrative services in Windsor Mill, MD. Expert consultations for individuals and businesses.') }}",
        "url": "{{ url('/') }}",
        "logo": "{{ asset('assets/img/logo/logo-black.png') }}",
        "image": "{{ asset('assets/img/logo/logo-black.png') }}",
        "telephone": "{{ setting('contact_phone', '+1-410-358-8585') }}",
        "email": "{{ setting('contact_email', 'info@geeteems.com') }}",
        "address": {
            "@@type": "PostalAddress",
            "streetAddress": "{{ setting('contact_address', '3651 Milford Mill Rd, Suite 109') }}",
            "addressLocality": "Windsor Mill",
            "addressRegion": "MD",
            "postalCode": "21244",
            "addressCountry": "US"
        },
        "openingHours": [
            "Mo-Fr 09:00-18:00",
            "Sa 10:00-16:00"
        ],
        "priceRange": "$$",
        "areaServed": {
            "@@type": "GeoCircle",
            "geoMidpoint": {
                "@@type": "GeoCoordinates",
                "latitude": "39.3374",
                "longitude": "-76.7469"
            },
            "geoRadius": "50000"
        }
    }
    </script>
    
    <!-- Theme Settings -->
    <style>
        :root {
            --primary-color: {{ setting('primary_color', '#007bff') }};
            --secondary-color: {{ setting('secondary_color', '#6c757d') }};
            --accent-color: {{ setting('accent_color', '#28a745') }};
            --text-color: {{ setting('text_color', '#000000') }};
            --background-color: {{ setting('background_color', '#ffffff') }};
            --font-family: {{ setting('font_family', 'Poppins, sans-serif') }};
        }
        
        body {
            font-family: var(--font-family);
            color: var(--text-color);
            background-color: var(--background-color);
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .btn-secondary {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
        }
        
        .text-primary {
            color: var(--primary-color) !important;
        }
        
        .bg-primary {
            background-color: var(--primary-color) !important;
        }
        /* Ensure button text is white on hover for legibility */
        .btn:hover,
        .btn:focus,
        .tp-btn:hover,
        .tp-btn:focus,
        .tp-btn-lg:hover,
        .tp-btn-lg:focus {
            color: #fff !important;
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <!-- Preloader -->
    <div class="preloader">
        <div class="loading">
            <div class="loading-dots">
                <div class="loading-dot"></div>
                <div class="loading-dot"></div>
                <div class="loading-dot"></div>
            </div>
        </div>
        <div class="loading-text" style="color:#fff; pading-left:10px"> Loading...</div>
    </div>

    <!-- Back to top start -->
    <div class="back-to-top-wrapper">
         <button id="back_to_top" type="button" class="back-to-top-btn">
            <svg width="12" height="7" viewBox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg">
               <path d="M11 6L6 1L1 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                  stroke-linejoin="round" />
            </svg>
         </button>
      </div>
    <!-- Back to top end -->

    <!-- tp-offcanvus-area-start -->
    <div class="tpoffcanvas-area">
        <div class="tpoffcanvas">
            <div class="tpoffcanvas__close-btn">
                <button class="close-btn"><i class="fal fa-times"></i></button>
            </div>
            <div class="tpoffcanvas__logo">
                <a href="{{ route('home') }}">
                    <img data-width="160" src="{{ setting('site_logo') ?: asset('assets/img/logo/logo-black.png') }}" alt="{{ setting('site_name', config('app.name')) }}">
                </a>
            </div>
            <div class="tpoffcanvas__title">
                <p>{{ setting('site_description', 'Professional consulting services for your business needs.') }}</p>
            </div>
            <div class="tp-main-menu-mobile d-xl-none"></div>
            <div class="tpoffcanvas-btn-1 mb-50">
                <a class="tpoffcanvas-btn" href="{{ route('contact') }}">Get Started</a>
            </div>
            <div class="tpoffcanvas__contact-info">
                <div class="tpoffcanvas__contact-title">
                    <h5>Contact us</h5>
                </div>
                <ul>
                    @if(setting('contact_address'))
                    <li>
                        <span>
                            <svg width="15" height="17" viewBox="0 0 15 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M13.2727 7.13636C13.2727 11.9091 7.13636 16 7.13636 16C7.13636 16 1 11.9091 1 7.13636C1 5.5089 1.64651 3.94809 2.7973 2.7973C3.94809 1.64651 5.5089 1 7.13636 1C8.76383 1 10.3246 1.64651 11.4754 2.7973C12.6262 3.94809 13.2727 5.5089 13.2727 7.13636Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M7.13629 9.18243C8.26596 9.18243 9.18174 8.26665 9.18174 7.13698C9.18174 6.00731 8.26596 5.09152 7.13629 5.09152C6.00662 5.09152 5.09084 6.00731 5.09084 7.13698C5.09084 8.26665 6.00662 9.18243 7.13629 9.18243Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                        <a href="#" target="_blank">{{ setting('contact_address') }}</a>
                    </li>
                    @endif
                    @if(setting('contact_email'))
                    <li>
                        <span>
                            <svg width="17" height="14" viewBox="0 0 17 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M2.5 1H14.5C15.325 1 16 1.675 16 2.5V11.5C16 12.325 15.325 13 14.5 13H2.5C1.675 13 1 12.325 1 11.5V2.5C1 1.675 1.675 1 2.5 1Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M16 2.5L8.5 7.75L1 2.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                        <a href="mailto:{{ setting('contact_email') }}"><span>{{ setting('contact_email') }}</span></a>
                    </li>
                    @endif
                    @if(setting('contact_phone'))
                    <li>
                        <span>
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M2.24434 7.95965C1.58072 6.80251 1.26029 5.85764 1.06709 4.89985C0.781336 3.4833 1.43527 2.09956 2.51857 1.21663C2.97641 0.843468 3.50126 0.970963 3.772 1.45668L4.38323 2.55324C4.8677 3.4224 5.10994 3.85698 5.06189 4.31771C5.01385 4.77845 4.68716 5.1537 4.03378 5.9042L2.24434 7.95965ZM2.24434 7.95965C3.58755 10.3018 5.69549 12.4109 8.04035 13.7557M8.04035 13.7557C9.19749 14.4193 10.1424 14.7397 11.1002 14.9329C12.5167 15.2187 13.9004 14.5647 14.7834 13.4814C15.1565 13.0236 15.029 12.4987 14.5433 12.228L13.4468 11.6168C12.5776 11.1323 12.143 10.8901 11.6823 10.9381C11.2215 10.9862 10.8463 11.3128 10.0958 11.9662L8.04035 13.7557Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                                <path d="M9.40002 4.3823C10.3963 4.80537 11.1947 5.60374 11.6178 6.6M9.85784 1C12.3339 1.71453 14.2854 3.66597 15 6.14194" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                            </svg>
                        </span>
                        <a href="tel:{{ setting('contact_phone') }}">{{ setting('contact_phone') }}</a>
                    </li>
                    @endif
                </ul>
            </div>
            <div class="tpoffcanvas__social">
                <div class="social-icon">
                    @if(setting('social_facebook'))
                    <a href="{{ setting('social_facebook') }}">
                        <svg width="9" height="16" viewBox="0 0 9 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M2.403 9.03129C2.34293 9.03129 1.02128 9.03129 0.420526 9.03129C0.100125 9.03129 0 8.91114 0 8.61076C0 7.80976 0 6.98874 0 6.18773C0 5.86733 0.12015 5.76721 0.420526 5.76721H2.403C2.403 5.70713 2.403 4.54568 2.403 4.00501C2.403 3.20401 2.54318 2.44305 2.94368 1.74218C3.3642 1.02128 3.96496 0.540676 4.72591 0.260325C5.22653 0.0801 5.72716 0 6.26783 0H8.23029C8.51064 0 8.63079 0.12015 8.63079 0.400501V2.68335C8.63079 2.9637 8.51064 3.08385 8.23029 3.08385C7.68961 3.08385 7.14894 3.08385 6.60826 3.10388C6.06758 3.10388 5.78723 3.36421 5.78723 3.92491C5.76721 4.52566 5.78723 5.10638 5.78723 5.72716H8.11014C8.43054 5.72716 8.55069 5.84731 8.55069 6.16771V8.59074C8.55069 8.91114 8.45056 9.01126 8.11014 9.01126C7.38924 9.01126 5.84731 9.01126 5.78723 9.01126V15.5394C5.78723 15.8798 5.68711 16 5.32666 16C4.48561 16 3.66458 16 2.82353 16C2.52315 16 2.403 15.8799 2.403 15.5795C2.403 13.4768 2.403 9.09136 2.403 9.03129Z" fill="currentColor" />
                        </svg>
                    </a>
                    @endif
                    @if(setting('social_twitter'))
                    <a href="{{ setting('social_twitter') }}">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M9.60319 6.77491L15.4315 0H14.0504L8.98966 5.88256L4.94769 0H0.285767L6.39801 8.89547L0.285767 16H1.66696L7.01119 9.78782L11.2798 16H15.9417L9.60285 6.77491H9.60319ZM7.71145 8.97384L7.09216 8.08805L2.16463 1.03974H4.28606L8.26263 6.72795L8.88193 7.61374L14.051 15.0075H11.9296L7.71145 8.97418V8.97384Z" fill="currentColor" />
                        </svg>
                    </a>
                    @endif
                    @if(setting('social_instagram'))
                    <a href="{{ setting('social_instagram') }}">
                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M13.1428 1H5.14282C2.93368 1 1.14282 2.79086 1.14282 5V13C1.14282 15.2091 2.93368 17 5.14282 17H13.1428C15.352 17 17.1428 15.2091 17.1428 13V5C17.1428 2.79086 15.352 1 13.1428 1Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M12.3431 8.49624C12.4418 9.16204 12.3281 9.84201 12.0181 10.4395C11.7081 11.0369 11.2176 11.5214 10.6164 11.824C10.0151 12.1266 9.33381 12.2319 8.66928 12.125C8.00475 12.0181 7.39086 11.7043 6.91492 11.2284C6.43899 10.7524 6.12524 10.1385 6.01831 9.47401C5.91137 8.80948 6.0167 8.12816 6.31931 7.52694C6.62192 6.92572 7.1064 6.43523 7.70384 6.12523C8.30128 5.81523 8.98126 5.70151 9.64705 5.80024C10.3262 5.90095 10.9549 6.21741 11.4404 6.70289C11.9259 7.18836 12.2423 7.8171 12.3431 8.49624Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M13.5424 4.60059H13.5504" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </a>
                    @endif
                    @if(setting('social_linkedin'))
                    <a href="{{ setting('social_linkedin') }}">
                        <svg width="19" height="16" viewBox="0 0 19 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M0.743794 5.331C0.743794 5.331 2.28009 4.12018 2.79238 4.72531C3.3041 5.331 5.25871 12.64 5.91139 13.9878C6.48098 15.1705 8.05166 16.7332 9.77419 15.6169C11.4956 14.5006 17.2213 9.61269 18.2459 3.84055C19.2699 -1.92988 11.3563 -0.721354 10.518 4.30642C12.613 3.04862 13.7315 4.81699 12.6594 6.82031C11.589 8.82133 10.6108 10.1261 10.0997 10.1261C9.58853 10.1261 9.19543 8.78695 8.60979 6.44669C8.00524 4.02735 8.00811 -0.330546 5.49193 0.163406C3.11843 0.62928 0 4.35341 0 4.35341L0.743794 5.331Z" fill="currentColor" />
                        </svg>
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <div class="body-overlay"></div>
    <!-- tp-offcanvus-area-end -->

    <!--search-form-start -->
    <div class="tp-search-body-overlay"></div>
    <div class="tp-search-form-toggle">
        <div class="container">
            <div class="row mb-70">
                <div class="col-lg-12">
                    <div class="tp-search-top d-flex justify-content-between align-items-center">
                        <div class="cm-search-logo">
                            <a href="{{ route('home') }}"><img data-width="160" src="{{ setting('site_logo') ? asset('storage/' . setting('site_logo')) : asset('assets/img/logo/logo-black.png') }}" alt="{{ setting('site_name', config('app.name')) }}"></a>
                        </div>
                        <button class="tp-search-close">
                            <i class="fa-light fa-xmark"></i>
                        </button>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="tp-search-form">
                        <form action="{{ route('blog.search') }}" method="GET">
                            <div class="tp-search-form-input position-relative">
                                <input type="text" name="q" placeholder="What are you looking for?" required aria-label="Search site">
                                <span class="tp-search-focus-border"></span>
                                <button class="tp-search-form-icon" type="submit" aria-label="Search">
                                    <i class="fa-sharp fa-regular fa-magnifying-glass"></i>
                                </button>
                                <div class="tp-search-suggestions" style="display:none;"></div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- search-form-end -->

    @include('partials.header')
    
    <main>
        @yield('content')
    </main>
    
    @include('partials.footer')


    <!-- Scripts -->
    <script src="{{ asset('assets/js/vendor/jquery.js') }}"></script>
    <script defer src="{{ asset('assets/js/bootstrap-bundle.js') }}"></script>
    <script defer src="{{ asset('assets/js/swiper-bundle.js') }}"></script>
    <script defer src="{{ asset('assets/js/magnific-popup.js') }}"></script>
    <script defer src="{{ asset('assets/js/nice-select.js') }}"></script>
    <script defer src="{{ asset('assets/js/purecounter.js') }}"></script>
    <script defer src="{{ asset('assets/js/wow.js') }}"></script>
    <script defer src="{{ asset('assets/js/isotope-pkgd.js') }}"></script>
    <script defer src="{{ asset('assets/js/imagesloaded-pkgd.js') }}"></script>
    <script defer src="{{ asset('assets/js/ajax-form.js') }}"></script>
    <script defer src="{{ asset('assets/js/jarallax.js') }}"></script>
    <script defer src="{{ asset('assets/js/parallax.js') }}"></script>
    <script defer src="{{ asset('assets/js/parallax-scrool.js') }}"></script>
    <script defer src="{{ asset('assets/js/slider-init.js') }}"></script>
    <script defer src="{{ asset('assets/js/main.js') }}"></script>

    <!-- Social sharing functions -->
    <script>
    function shareOnFacebook() {
        const url = encodeURIComponent(window.location.href);
        const shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${url}`;
        openShareWindow(shareUrl);
    }
    function shareOnTwitter() {
        const url = encodeURIComponent(window.location.href);
        const text = encodeURIComponent(document.title);
        const shareUrl = `https://twitter.com/intent/tweet?url=${url}&text=${text}`;
        openShareWindow(shareUrl);
    }
    function shareOnLinkedIn() {
        const url = encodeURIComponent(window.location.href);
        const shareUrl = `https://www.linkedin.com/sharing/share-offsite/?url=${url}`;
        openShareWindow(shareUrl);
    }
    function shareOnWhatsApp() {
        const url = encodeURIComponent(window.location.href);
        const text = encodeURIComponent(document.title);
        const shareUrl = `https://wa.me/?text=${text}%20${url}`;
        window.open(shareUrl, '_blank');
    }
    function shareViaEmail() {
        const subject = encodeURIComponent(`Check out: ${document.title}`);
        const body = encodeURIComponent(`I thought you might be interested in this: ${window.location.href}`);
        window.location.href = `mailto:?subject=${subject}&body=${body}`;
    }
    function openShareWindow(url) {
        const width = 600;
        const height = 400;
        const left = (screen.width / 2) - (width / 2);
        const top = (screen.height / 2) - (height / 2);
        window.open(
            url,
            'shareWindow',
            `width=${width},height=${height},left=${left},top=${top},scrollbars=yes,resizable=yes`
        );
    }
    </script>

    <!-- Settings JavaScript Object -->
    <script>
        // Global settings object for frontend use
        window.appSettings = @json(public_settings());

        // Helper functions for accessing settings
        window.setting = function(key, defaultValue = null) {
            return window.appSettings[key] || defaultValue;
        };

        window.siteInfo = {
            name: setting('site_name', 'CKLS'),
            tagline: setting('site_tagline', 'Center for Kingdom and Leadership Studies'),
            description: setting('site_description', ''),
            logo: setting('site_logo') ? '{{ asset("storage") }}/' + setting('site_logo') : null,
            favicon: setting('site_favicon') ? '{{ asset("storage") }}/' + setting('site_favicon') : null
        };

        window.themeSettings = {
            primaryColor: setting('theme_primary_color', '#02134F'),
            secondaryColor: setting('theme_secondary_color', '#6c757d'),
            accentColor: setting('theme_accent_color', '#28a745'),
            textColor: setting('theme_text_color', '#333333'),
            backgroundColor: setting('theme_background_color', '#ffffff'),
            fontFamily: setting('theme_font_family', 'Arial, sans-serif')
        };

        window.socialLinks = {
            facebook: setting('social_facebook'),
            twitter: setting('social_twitter'),
            instagram: setting('social_instagram'),
            linkedin: setting('social_linkedin'),
            youtube: setting('social_youtube')
        };

        // Apply theme settings to CSS variables
        if (window.themeSettings) {
            const root = document.documentElement;
            Object.keys(window.themeSettings).forEach(key => {
                const cssVar = '--' + key.replace(/([A-Z])/g, '-$1').toLowerCase();
                root.style.setProperty(cssVar, window.themeSettings[key]);
            });
        }
    </script>

    @stack('scripts')

    <script>
        // Lightweight typeahead suggestions for header search
        (function() {
            function debounce(fn, wait) {
                let t; return function() { clearTimeout(t); const args = arguments; t = setTimeout(() => fn.apply(this, args), wait); };
            }
            function initTypeahead() {
                const input = document.querySelector('.tp-search-form-input input[name="q"]');
                const box = document.querySelector('.tp-search-suggestions');
                if (!input || !box) return;

                function render(results) {
                    if (!results || results.length === 0) { box.style.display = 'none'; box.innerHTML = ''; return; }
                    const items = results.map(r => `
                        <a href="${r.url}" class="tp-search-suggestion-item d-flex align-items-start" data-type="${r.type}">
                            <span class="badge bg-light text-dark me-2">${r.type}</span>
                            <span>
                                <div class="fw-600">${r.title}</div>
                                ${r.snippet ? `<div class="small text-muted">${r.snippet}</div>` : ''}
                            </span>
                        </a>
                    `).join('');
                    box.innerHTML = `<div class="tp-search-suggestions-list">${items}</div>`;
                    box.style.display = 'block';
                }

                const fetchSuggestions = debounce(function() {
                    const q = input.value.trim();
                    if (q.length < 2) { box.style.display = 'none'; box.innerHTML=''; return; }
                    fetch(`{{ route('search.suggest') }}?q=` + encodeURIComponent(q), { headers: { 'Accept': 'application/json' }})
                        .then(r => r.json())
                        .then(data => render(data.results))
                        .catch(() => { box.style.display='none'; });
                }, 200);

                input.addEventListener('input', fetchSuggestions);
                input.addEventListener('focus', fetchSuggestions);
                document.addEventListener('click', function(e) {
                    if (!box.contains(e.target) && !input.contains(e.target)) {
                        box.style.display = 'none';
                    }
                });
            }
            document.addEventListener('DOMContentLoaded', initTypeahead);
        })();
    </script>
    <style>
        .tp-search-suggestions { position: absolute; top: 100%; left: 0; right: 0; background: #fff; border: 1px solid rgba(2,19,79,0.1); box-shadow: 0 8px 24px rgba(2,19,79,0.08); z-index: 50; border-radius: 6px; margin-top: 8px; max-height: 340px; overflow-y: auto; }
        .tp-search-suggestion-item { padding: 10px 12px; text-decoration: none; border-bottom: 1px solid rgba(2,19,79,0.06); }
        .tp-search-suggestion-item:hover { background: rgba(2,19,79,0.03); }
        .tp-search-suggestions-list .tp-search-suggestion-item:last-child { border-bottom: none; }
    </style>
    <script>
        // Setup CSRF token for all AJAX requests when jQuery is ready
        (function() {
            function setupCSRF() {
                if (typeof $ === 'undefined') {
                    setTimeout(setupCSRF, 100);
                    return;
                }
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
            }
            setupCSRF();
        })();
        
        // Ensure preloader is hidden on page load
        window.addEventListener('load', function() {
            document.body.classList.add('loaded');
        });
        // Fallback in case window load event doesn't fire
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                document.body.classList.add('loaded');
            }, 1000);
        });
    </script>
</body>

</html>
