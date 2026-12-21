@extends('layouts.app')

@section('title', 'Past Events - CKLS')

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
                        <a class="current" href="#">Past Events</a>
                    </div>
                    <h1 class="title wow fadeInUp" data-wow-offset="120" data-wow-delay=".4s">Past Events</h1>
                    <p class="disc wow fadeInUp" data-wow-offset="120" data-wow-delay=".6s">
                        Explore our successful past events, conferences, and workshops that have impacted lives and communities.
                    </p>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="thumbnail-bannr-service-right jarallax">
                    <img class="jarallax-img" src="{{ asset('assets/images/service/01.webp') }}" alt="past-events">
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
                        <img src="{{ asset('assets/images/blog/05.webp') }}" alt="leadership-summit-2023">
                    </a>
                    <div class="inner">
                        <span class="tag">Leadership Summit</span>
                        <div class="title-wrapper">
                            <a href="#">
                                <h3 class="title">Leadership Excellence Summit 2023</h3>
                            </a>
                            <div class="event-meta mt-3">
                                <p><i class="fa-regular fa-calendar me-2"></i>December 10-12, 2023</p>
                                <p><i class="fa-regular fa-users me-2"></i>250+ Participants</p>
                                <p><i class="fa-regular fa-location-dot me-2"></i>CKLS Conference Center</p>
                            </div>
                        </div>
                        <p class="disc mt-3">
                            A transformative three-day summit that equipped leaders with kingdom principles and practical leadership tools. Featured keynote speakers and interactive workshops.
                        </p>
                        <a href="#" class="rts-btn btn-outline-primary mt-3">View Highlights</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="single-blog-style-three">
                    <a href="#" class="thumbnail">
                        <img src="{{ asset('assets/images/blog/06.webp') }}" alt="marriage-conference-2023">
                    </a>
                    <div class="inner">
                        <span class="tag">Marriage Conference</span>
                        <div class="title-wrapper">
                            <a href="#">
                                <h3 class="title">Strengthening Marriages Conference 2023</h3>
                            </a>
                            <div class="event-meta mt-3">
                                <p><i class="fa-regular fa-calendar me-2"></i>September 15-16, 2023</p>
                                <p><i class="fa-regular fa-users me-2"></i>180+ Couples</p>
                                <p><i class="fa-regular fa-location-dot me-2"></i>Grand Ballroom</p>
                            </div>
                        </div>
                        <p class="disc mt-3">
                            A powerful weekend conference that strengthened marriages through biblical principles, practical tools, and couple's workshops.
                        </p>
                        <a href="#" class="rts-btn btn-outline-primary mt-3">View Highlights</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="single-blog-style-three">
                    <a href="#" class="thumbnail">
                        <img src="{{ asset('assets/images/blog/04.webp') }}" alt="youth-leadership-2023">
                    </a>
                    <div class="inner">
                        <span class="tag">Youth Leadership</span>
                        <div class="title-wrapper">
                            <a href="#">
                                <h3 class="title">Youth Leadership Bootcamp 2023</h3>
                            </a>
                            <div class="event-meta mt-3">
                                <p><i class="fa-regular fa-calendar me-2"></i>July 20-22, 2023</p>
                                <p><i class="fa-regular fa-users me-2"></i>120+ Young Leaders</p>
                                <p><i class="fa-regular fa-location-dot me-2"></i>Youth Leadership Center</p>
                            </div>
                        </div>
                        <p class="disc mt-3">
                            An intensive three-day bootcamp that developed leadership skills in young people aged 16-25, focusing on character and purpose.
                        </p>
                        <a href="#" class="rts-btn btn-outline-primary mt-3">View Highlights</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="single-blog-style-three">
                    <a href="#" class="thumbnail">
                        <img src="{{ asset('assets/images/blog/05.webp') }}" alt="community-impact-2023">
                    </a>
                    <div class="inner">
                        <span class="tag">Community Impact</span>
                        <div class="title-wrapper">
                            <a href="#">
                                <h3 class="title">Community Transformation Summit 2023</h3>
                            </a>
                            <div class="event-meta mt-3">
                                <p><i class="fa-regular fa-calendar me-2"></i>May 10, 2023</p>
                                <p><i class="fa-regular fa-users me-2"></i>300+ Community Leaders</p>
                                <p><i class="fa-regular fa-location-dot me-2"></i>City Convention Center</p>
                            </div>
                        </div>
                        <p class="disc mt-3">
                            A one-day summit bringing together community leaders to discuss strategies for positive community transformation and development.
                        </p>
                        <a href="#" class="rts-btn btn-outline-primary mt-3">View Highlights</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="single-blog-style-three">
                    <a href="#" class="thumbnail">
                        <img src="{{ asset('assets/images/blog/06.webp') }}" alt="fatherhood-workshop-2023">
                    </a>
                    <div class="inner">
                        <span class="tag">Fatherhood Workshop</span>
                        <div class="title-wrapper">
                            <a href="#">
                                <h3 class="title">Effective Fatherhood Workshop 2023</h3>
                            </a>
                            <div class="event-meta mt-3">
                                <p><i class="fa-regular fa-calendar me-2"></i>March 18, 2023</p>
                                <p><i class="fa-regular fa-users me-2"></i>85+ Fathers</p>
                                <p><i class="fa-regular fa-location-dot me-2"></i>Family Resource Center</p>
                            </div>
                        </div>
                        <p class="disc mt-3">
                            A comprehensive workshop equipping fathers with tools and strategies for effective parenting and family leadership.
                        </p>
                        <a href="#" class="rts-btn btn-outline-primary mt-3">View Highlights</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="single-blog-style-three">
                    <a href="#" class="thumbnail">
                        <img src="{{ asset('assets/images/blog/04.webp') }}" alt="women-leadership-2023">
                    </a>
                    <div class="inner">
                        <span class="tag">Women's Leadership</span>
                        <div class="title-wrapper">
                            <a href="#">
                                <h3 class="title">Women in Leadership Conference 2023</h3>
                            </a>
                            <div class="event-meta mt-3">
                                <p><i class="fa-regular fa-calendar me-2"></i>February 14, 2023</p>
                                <p><i class="fa-regular fa-users me-2"></i>200+ Women Leaders</p>
                                <p><i class="fa-regular fa-location-dot me-2"></i>Leadership Institute</p>
                            </div>
                        </div>
                        <p class="disc mt-3">
                            An empowering conference celebrating and developing women in leadership roles across various sectors and communities.
                        </p>
                        <a href="#" class="rts-btn btn-outline-primary mt-3">View Highlights</a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt--50">
            <div class="col-lg-12">
                <div class="pagination-one">
                    <ul class="justify-content-center">
                        <li><button class="prev-page" disabled><i class="fa-solid fa-chevron-left"></i></button></li>
                        <li><button class="active">01</button></li>
                        <li><button>02</button></li>
                        <li><button>03</button></li>
                        <li><button class="next-page"><i class="fa-solid fa-chevron-right"></i></button></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection