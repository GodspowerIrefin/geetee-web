@extends('layouts.app')

@section('title', 'Events - CKLS')

@section('content')

<div class="rts-service-banner-area gradient-bg-pricing position-relative">
        <div class="container">
            <div class="row d-flex align-items-center">
                <div class="col-lg-7 mb_md--30 mb_sm--30">
                    <div class="service-banner-content-wrapper">
                        <div class="bread-plug wow fadeInUp" data-wow-offset="120" data-wow-delay=".2s">
                            <a href="#">Home</a>
                            <i class="fa-regular fa-chevron-right"></i>
                            <a class="current" href="#">Events & Summits</a>
                        </div>
                        <h1 class="title wow fadeInUp" data-wow-offset="120" data-wow-delay=".4s">Events & Summits</h1>
                        <p class="disc wow fadeInUp" data-wow-offset="120" data-wow-delay=".6s">
                            Stay update with our upcoming and past events.
                        </p>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="thumbnail-bannr-service-right jarallax">
                        <img class="jarallax-img" src="{{ asset('assets/images/service/01.webp') }}" alt="serivce-area">
                    </div>
                </div>
            </div>
        </div>
        <div class="shape-area-start">
            <img src="{{ asset('assets/images/banner/07.png') }}" alt="service-banner-shape" class="two wow move-left">
        </div>
    </div>
</div>
    <div class="rts-blog-area rts-section-gapTop position-relative">
        <div class="container">
            <div class="row g-0">
                <div class="col-lg-6">
                    <div class="single-blog-list-area-lef-timage">
                        <a href="blog-details.html" class="thumbnail">
                            <img src="{{ asset('assets/images/blog/04.webp') }}" alt="">
                        </a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="single-blog-list-area-right-content">
                        <span class="tag">Cloud Migration</span>
                        <div class="title-area">
                            <a href="blog-details.html">
                                <h3 class="title">Future of cloud computing</h3>
                                <img src="{{ asset('assets/images/blog/07.webp') }}" alt="">
                            </a>
                        </div>

                        <p class="disc">
                            How do you create compelling presentations that wow your colleagues and impress your
                            managers?
                        </p>
                        <div class="bottom-author-area">
                            <img src="{{ asset('assets/images/testimonials/01.png') }}" alt="author">
                            <div class="author-area-info">
                                <h6 class="title">Marcus Freeman</h6>
                                <span>24 Sept 2024</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row g-5 mt--0">
                <div class="col-lg-6">
                    <div class="single-blog-style-three">
                        <a href="blog-details.html" class="thumbnail">
                            <img src="{{ asset('assets/images/blog/05.webp') }}" alt="blog">
                        </a>
                        <div class="inner">
                            <span class="tag">UX Design</span>
                            <div class="title-wrapper">
                                <a href="blog-details.html">
                                    <h3 class="title">UX review presentations</h3>
                                </a>
                                <img src="{{ asset('assets/images/blog/07.webp') }}" alt="blog">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="single-blog-style-three">
                        <a href="blog-details.html" class="thumbnail">
                            <img src="{{ asset('assets/images/blog/06.webp') }}" alt="blog">
                        </a>
                        <div class="inner">
                            <span class="tag">Cyber Security</span>
                            <div class="title-wrapper">
                                <a href="blog-details.html">
                                    <h3 class="title">Protecting your business</h3>
                                </a>
                                <img src="{{ asset('assets/images/blog/07.webp') }}" alt="blog">
                            </div>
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
                            <li><button>04</button></li>
                            <li><button class="next-page"><i class="fa-solid fa-chevron-right"></i></button></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
