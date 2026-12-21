@extends('layouts.app')

@section('content')
    <!-- Breadcrumb -->
    <section class="tp-breadcrumb-area pt-120 pb-40 tp-bg-common-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-12">
                    <h1 class="fs-40 fw-700 mb-5">{{ $service->title }} Pricing & Quote</h1>
                    <p class="tp-text-grey-2">Choose a plan and get started — or contact us for a custom quote.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section class="tp-pricing-area tp-bg-common-white pt-80 pb-80">
        <div class="container">
            <div class="row">
                @foreach ($plans as $i => $plan)
                    <div class="col-xl-4 col-lg-6 col-md-6">
                        <div class="tp-pricing-5-item tp-round-4 mb-30 {{ $i === 1 ? 'tp-bg-theme-primary tp-text-common-white' : '' }} wow fadeInUp" data-wow-duration="1.2s" data-wow-delay="{{ 0.1 + ($i * 0.1) }}s">
                            <div class="tp-pricing-5-head mb-25">
                                <span class="fw-500 fs-18 ls-m-2 {{ $i === 1 ? 'tp-text-common-white' : 'tp-text-theme-primary' }} mb-10 d-inline-block">{{ $plan['name'] }} plan</span>
                                <div class="d-flex align-items-center">
                                    @if ($plan['price'])
                                        <h3 class="fs-50 ls-m-2 mb-0 mr-20">${{ $plan['price'] }}</h3>
                                    @else
                                        <h3 class="fs-30 ls-m-2 mb-0 mr-20">Contact for pricing</h3>
                                    @endif
                                    @if ($plan['duration'])
                                        <p class="ls-m-2 fs-16 {{ $i === 1 ? 'tp-text-common-white' : 'tp-text-grey-1' }} mb-0">Per {{ $plan['duration'] }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="tp-pricing-5-btn-wrap mb-40">
                                <a class="tp-pricing-5-btn mb-10 {{ $i === 1 ? 'tp-text-common-white tp-bg-theme-primary hover-bg-white hover-text-primary' : 'tp-text-theme-primary tp-bg-common-white hover-bg-secondary hover-text-primary' }} fw-500 fs-16 d-block text-center tp-round-4" href="{{ url('/contact') }}?service={{ $service->slug }}">Choose your plan</a>
                                <a class="tp-pricing-5-btn btn-transparent {{ $i === 1 ? 'tp-text-common-white hover-bg-secondary' : 'tp-text-theme-primary hover-bg-secondary' }} fw-500 fs-16 d-block text-center tp-round-4" href="{{ url('/contact') }}?service={{ $service->slug }}">Chat to sales</a>
                            </div>
                            <div class="tp-pricing-5-list mb-30">
                                <ul class="tp-service-content">
                                    @php($features = is_array($service->features) ? $service->features : (json_decode($service->features, true) ?? []))
                                    @forelse ($plan['features'] as $feat)
                                        <li><i class="fa-regular fa-check"></i> {{ $feat }}</li>
                                    @empty
                                        @foreach (array_slice($features, 0, 6) as $feat)
                                            <li><i class="fa-regular fa-check"></i> {{ $feat }}</li>
                                        @endforeach
                                    @endforelse
                                </ul>
                            </div>
                            <div class="tp-pricing-5-btn-bottom">
                                <a href="{{ url('/contact') }}?service={{ $service->slug }}" class="d-flex justify-content-between align-items-center fw-500 fs-16 {{ $i === 1 ? 'tp-text-common-white' : 'tp-text-theme-primary' }}">
                                    Request full details
                                    <i class="fa-sharp fa-regular fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="tp-cta-area bg-position pt-100 pb-100" data-background="{{ asset('assets/img/cta/bg-6.jpg') }}">
        <div class="container">
            <div class="row">
                <div class="col-xl-7 col-lg-9">
                    <div class="tp-cta-3-title-wrap mr-60">
                        <h2 class="tp-title-xl tp-text-common-white">Get a tailored {{ $service->title }} quote</h2>
                        <p class="tp-text-common-white">Tell us your needs and we’ll recommend the best plan.</p>
                        <div class="d-flex gap-3 mt-20">
                            <a href="{{ url('/contact') }}?service={{ $service->slug }}" class="tp-btn tp-btn-circle tp-btn-white">Contact us</a>
                            <a href="{{ url('/services') }}" class="tp-btn tp-btn-circle tp-btn-transparent tp-text-common-white">Explore all services</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

