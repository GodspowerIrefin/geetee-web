@extends('layouts.app')

@section('title', 'Upcoming Events - CKLS')

@section('content')

<div class="rts-service-banner-area gradient-bg-pricing position-relative">
    <div class="container">
        <div class="row d-flex align-items-center">
            <div class="col-lg-7 mb_md--30 mb_sm--30">
                <div class="service-banner-content-wrapper">
                    <div class="bread-plug wow fadeInUp" data-wow-offset="120" data-wow-delay=".2s">
                        <a href="{{ route('home') }}">Home</a>
                        <i class="fa-regular fa-chevron-right"></i>
                        <a href="{{ route('events') }}">Events & Summits</a>
                        <i class="fa-regular fa-chevron-right"></i>
                        <a class="current" href="#">Upcoming Events</a>
                    </div>
                    <h1 class="title wow fadeInUp" data-wow-offset="120" data-wow-delay=".4s">Upcoming Events</h1>
                    <p class="disc wow fadeInUp" data-wow-offset="120" data-wow-delay=".6s">
                        Join us for our upcoming leadership development events, workshops, and community gatherings.
                    </p>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="thumbnail-bannr-service-right jarallax">
                    <img class="jarallax-img" src="{{ asset('assets/images/service/01.webp') }}" alt="upcoming-events">
                </div>
            </div>
        </div>
    </div>
    <div class="shape-area-start">
        
        <img src="{{ asset('assets/images/banner/07.png') }}" alt="service-banner-shape" class="two wow move-left">
    </div>
</div>

<div class="rts-blog-area rts-section-gapTop position-relative">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6">
                <div class="single-blog-style-three">
                    <a href="#" class="thumbnail">
                        <img src="{{ asset('assets/images/blog/04.webp') }}" alt="leadership-summit">
                    </a>
                    <div class="inner">
                        <span class="tag">Leadership Summit</span>
                        <div class="title-wrapper">
                            <a href="#">
                                <h3 class="title">Annual Leadership Excellence Summit 2024</h3>
                            </a>
                            <div class="event-meta mt-3">
                                <p><i class="fa-regular fa-calendar me-2"></i>December 15-17, 2024</p>
                                <p><i class="fa-regular fa-clock me-2"></i>9:00 AM - 5:00 PM</p>
                                <p><i class="fa-regular fa-location-dot me-2"></i>CKLS Conference Center</p>
                            </div>
                        </div>
                        <p class="disc mt-3">
                            Join leaders from across the nation for three days of intensive leadership development, networking, and kingdom principles application.
                        </p>
                        <a href="{{ route('registration.index') }}" class="rts-btn btn-primary mt-3">Register Now</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="single-blog-style-three">
                    <a href="#" class="thumbnail">
                        <img src="{{ asset('assets/images/blog/05.webp') }}" alt="marriage-workshop">
                    </a>
                    <div class="inner">
                        <span class="tag">Marriage Workshop</span>
                        <div class="title-wrapper">
                            <a href="#">
                                <h3 class="title">Building Strong Marriages Workshop</h3>
                            </a>
                            <div class="event-meta mt-3">
                                <p><i class="fa-regular fa-calendar me-2"></i>January 20, 2025</p>
                                <p><i class="fa-regular fa-clock me-2"></i>10:00 AM - 4:00 PM</p>
                                <p><i class="fa-regular fa-location-dot me-2"></i>Community Center Hall</p>
                            </div>
                        </div>
                        <p class="disc mt-3">
                            A comprehensive workshop for couples seeking to strengthen their relationships through biblical principles and practical tools.
                        </p>
                        <a href="{{ route('registration.index') }}" class="rts-btn btn-primary mt-3">Register Now</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="single-blog-style-three">
                    <a href="#" class="thumbnail">
                        <img src="{{ asset('assets/images/blog/06.webp') }}" alt="youth-conference">
                    </a>
                    <div class="inner">
                        <span class="tag">Youth Conference</span>
                        <div class="title-wrapper">
                            <a href="#">
                                <h3 class="title">Next Generation Leaders Conference</h3>
                            </a>
                            <div class="event-meta mt-3">
                                <p><i class="fa-regular fa-calendar me-2"></i>February 10-12, 2025</p>
                                <p><i class="fa-regular fa-clock me-2"></i>6:00 PM - 9:00 PM</p>
                                <p><i class="fa-regular fa-location-dot me-2"></i>Youth Center Auditorium</p>
                            </div>
                        </div>
                        <p class="disc mt-3">
                            Empowering young leaders aged 16-25 with leadership skills, character development, and purpose discovery.
                        </p>
                        <a href="{{ route('registration.index') }}" class="rts-btn btn-primary mt-3">Register Now</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="single-blog-style-three">
                    <a href="#" class="thumbnail">
                        <img src="{{ asset('assets/images/blog/04.webp') }}" alt="community-outreach">
                    </a>
                    <div class="inner">
                        <span class="tag">Community Outreach</span>
                        <div class="title-wrapper">
                            <a href="#">
                                <h3 class="title">Community Impact Day</h3>
                            </a>
                            <div class="event-meta mt-3">
                                <p><i class="fa-regular fa-calendar me-2"></i>March 5, 2025</p>
                                <p><i class="fa-regular fa-clock me-2"></i>8:00 AM - 2:00 PM</p>
                                <p><i class="fa-regular fa-location-dot me-2"></i>Various Community Locations</p>
                            </div>
                        </div>
                        <p class="disc mt-3">
                            Join us for a day of community service, outreach programs, and making a positive impact in our neighborhoods.
                        </p>
                        <a href="{{ route('registration.index') }}" class="rts-btn btn-primary mt-3">Register Now</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection