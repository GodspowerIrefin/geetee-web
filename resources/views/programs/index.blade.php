@extends('layouts.app')

@section('title', 'Programs - CKLS')

@section('content')
<!-- Service Banner Area -->
<div class="rts-service-banner-area gradient-bg-pricing position-relative">
    <div class="container">
        <div class="row d-flex align-items-center">
            <div class="col-lg-7 mb_md--30 mb_sm--30">
                <div class="service-banner-content-wrapper">
                    <div class="bread-plug wow fadeInUp" data-wow-offset="120" data-wow-delay=".2s">
                        <a href="{{ route('home') }}">Home</a>
                        <i class="fa-regular fa-chevron-right"></i>
                        <a class="current" href="#">Programs</a>
                    </div>
                    <h1 class="title wow fadeInUp" data-wow-offset="120" data-wow-delay=".4s">Our Programs</h1>
                    <p class="disc wow fadeInUp" data-wow-offset="120" data-wow-delay=".6s">
                        Our comprehensive programs are designed to develop character, leadership, and life skills 
                        that empower individuals to make positive impacts in their communities.
                    </p>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="thumbnail-bannr-service-right jarallax">
                    <img class="jarallax-img" src="{{ asset('assets/images/service/01.webp') }}" alt="programs-banner">
                </div>
            </div>
        </div>
    </div>
    <div class="shape-area-start">
        
        <img src="{{ asset('assets/images/banner/07.png') }}" alt="service-banner-shape" class="two wow move-left">
    </div>
</div>

<!-- Programs Overview Section -->
<div class="rts-section-gap">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="text-center-title-bg-white">
                    <h2 class="title">Transforming Lives Through Education</h2>
                    <p>
                        Discover our range of leadership development and character-building programs designed to create lasting impact.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Programs Grid -->
<div class="rts-service-area rts-section-gap bg-dark-1">
    <div class="container">
        @if($programs->count() > 0)
            <div class="row g-0 mt--80">
                @php
                    $colors = ['bg-light-3', '', 'bg-light-3', '', 'bg-light-3', '', 'bg-light-3', '', 'bg-light-3'];
                    $delays = ['.2s', '.4s', '.6s', '.8s', '1s', '1.2s', '1.4s', '1.6s', '1.8s'];
                @endphp
                
                @foreach($programs as $index => $program)
                    <div class="col-lg-4 col-md-6 col-sm-12 wow fadeInUp" data-wow-offset="120" data-wow-delay="{{ $delays[$index % count($delays)] }}">
                        <div class="single-service-three {{ $colors[$index % count($colors)] }}">
                            <div class="icon">
                                <img src="{{ asset('assets/images/service/icons/14.svg') }}" alt="program-icon">
                            </div>
                            <h5 class="title">{{ $program->title }}</h5>
                            <p class="disc">
                                {{ Str::limit($program->short_description ?? $program->description, 120) }}
                            </p>
                            
                            <div class="program-meta mb--20">
                                @if($program->price)
                                    <span class="rts-badge primary">
                                        ${{ number_format($program->price, 2) }}
                                    </span>
                                @else
                                    <span class="rts-badge success">
                                        Free
                                    </span>
                                @endif
                                
                                @if($program->duration)
                                    <span class="rts-badge secondary">
                                        {{ $program->duration }}
                                    </span>
                                @endif
                                
                                <span class="rts-badge {{ $program->status === 'upcoming' ? 'warning' : ($program->status === 'ongoing' ? 'success' : 'secondary') }}">
                                    {{ ucfirst($program->status) }}
                                </span>
                            </div>
                            
                            <a href="{{ route('programs.show', $program->slug) }}" class="rts-btn btn-primary">
                                Learn More
                                <img class="injectable" src="{{ asset('assets/images/service/icons/13.svg') }}" alt="arrow">
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <!-- Pagination -->
            @if($programs->hasPages())
                <div class="row mt--60">
                    <div class="col-lg-12">
                        <div class="pagination-wrapper text-center">
                            {{ $programs->links() }}
                        </div>
                    </div>
                </div>
            @endif
        @else
            <div class="row">
                <div class="col-lg-12">
                    <div class="text-center-title-bg-white mt--60">
                        <h3 class="title">No Programs Available</h3>
                        <p>We're currently updating our programs. Please check back soon!</p>
                        <a href="{{ route('contact') }}" class="rts-btn btn-primary">
                            Contact Us for Information
                            <img class="injectable" src="{{ asset('assets/images/service/icons/13.svg') }}" alt="arrow">
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Call to Action -->
<div class="rts-cta-area-start gradient-bg-pricing ptb--80">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="cta-content text-center">
                    <h2 class="title wow fadeInUp" data-wow-offset="120" data-wow-delay=".2s">Ready to Transform Your Life?</h2>
                    <p class="disc wow fadeInUp" data-wow-offset="120" data-wow-delay=".4s">Join our programs and become part of a community dedicated to positive change.</p>
                    <div class="button-group wow fadeInUp" data-wow-offset="120" data-wow-delay=".6s">
                        <a href="{{ route('enrollment') }}" class="rts-btn btn-primary">
                            Enroll Now
                            <img class="injectable" src="{{ asset('assets/images/service/icons/13.svg') }}" alt="arrow">
                        </a>
                        <a href="{{ route('contact') }}" class="rts-btn btn-secondary">
                            Contact Us
                            <img class="injectable" src="{{ asset('assets/images/service/icons/13.svg') }}" alt="arrow">
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.program-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-bottom: 20px;
}

.rts-badge {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.rts-badge.primary {
    background-color: var(--color-primary);
    color: white;
}

.rts-badge.success {
    background-color: #28a745;
    color: white;
}

.rts-badge.secondary {
    background-color: #6c757d;
    color: white;
}

.rts-badge.warning {
    background-color: #ffc107;
    color: #212529;
}

.single-service-three {
    padding: 40px 30px;
    text-align: center;
    transition: all 0.3s ease;
    min-height: 400px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.single-service-three:hover {
    transform: translateY(-5px);
}

.single-service-three .icon {
    margin-bottom: 20px;
}

.single-service-three .icon img {
    width: 60px;
    height: 60px;
}

.single-service-three .title {
    margin-bottom: 15px;
    font-size: 18px;
    line-height: 1.4;
}

.single-service-three .disc {
    margin-bottom: 20px;
    flex-grow: 1;
}

.button-group {
    display: flex;
    gap: 20px;
    justify-content: center;
    flex-wrap: wrap;
}

@media (max-width: 768px) {
    .button-group {
        flex-direction: column;
        align-items: center;
    }
    
    .single-service-three {
        min-height: auto;
        margin-bottom: 30px;
    }
}
</style>
@endsection