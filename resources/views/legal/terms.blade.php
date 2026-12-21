@extends('layouts.app')

@section('title', 'Terms & Conditions')

@section('content')
<div class="tp-breadcrumb-area tp-breadcrumb-spacing bg-position pt-100" data-background="{{ asset('assets/img/breadcrumb/bg-14.jpg') }}">
    <div class="container">
        <div class="row">
            <div class="col-xl-6 col-lg-7 col-md-10">
                <div class="tp-breadcrumb-content mr-80">
                    <h2 class="tp-breadcrumb-title fw-600 fs-60 fs-xs-40 ls-m-3 tp-text-common-white lh-1">Terms & Conditions</h2>
                    <div class="tp-breadcrumb-dvdr">
                        <ul>
                            <li><a href="{{ route('home') }}">Home</a></li>
                            <li class="dvdr">/</li>
                            <li>Terms & Conditions</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="tp-about-area pt-120 pb-120">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="tp-about-content">

                    <div class="tp-about-text">
                        {!! setting('terms_content') !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
