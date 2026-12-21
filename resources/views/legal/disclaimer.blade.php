@extends('layouts.app')

@section('title', 'Disclaimer')

@section('content')
<div class="tp-breadcrumb-area tp-breadcrumb-spacing bg-position" data-background="{{ asset('assets/images/banner/breadcrumb-bg.jpg') }}">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="tp-breadcrumb-content text-center">
                    <h1 class="tp-breadcrumb-title">Disclaimer</h1>
                    <div class="tp-breadcrumb-list">
                        <span><a href="{{ route('home') }}">Home</a></span>
                        <span class="dvdr"><i class="fa-sharp fa-solid fa-slash-forward"></i></span>
                        <span>Disclaimer</span>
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
                    <h2 class="mb-30">Disclaimer</h2>
                    
                    <div class="tp-about-text">
                        <p class="mb-25">
                            The information contained in this website is for general information purposes only. The information is provided by {{ config('app.name') }} and while we endeavor to keep the information up to date and correct, we make no representations or warranties of any kind, express or implied, about the completeness, accuracy, reliability, suitability or availability with respect to the website or the information, products, services, or related graphics contained on the website for any purpose.
                        </p>
                        
                        <h4 class="mb-20">No Professional Advice</h4>
                        <p class="mb-25">
                            The content on this website is not intended to be a substitute for professional advice. Always seek the advice of qualified professionals regarding any questions you may have about tax preparation, immigration matters, or other services we provide.
                        </p>
                        
                        <h4 class="mb-20">Limitation of Liability</h4>
                        <p class="mb-25">
                            Any reliance you place on such information is therefore strictly at your own risk. In no event will we be liable for any loss or damage including without limitation, indirect or consequential loss or damage, or any loss or damage whatsoever arising from loss of data or profits arising out of, or in connection with, the use of this website.
                        </p>
                        
                        <h4 class="mb-20">External Links</h4>
                        <p class="mb-25">
                            Through this website you are able to link to other websites which are not under the control of {{ config('app.name') }}. We have no control over the nature, content and availability of those sites. The inclusion of any links does not necessarily imply a recommendation or endorse the views expressed within them.
                        </p>
                        
                        <h4 class="mb-20">Website Availability</h4>
                        <p class="mb-25">
                            Every effort is made to keep the website up and running smoothly. However, {{ config('app.name') }} takes no responsibility for, and will not be liable for, the website being temporarily unavailable due to technical issues beyond our control.
                        </p>
                        
                        <h4 class="mb-20">Tax and Legal Services</h4>
                        <p class="mb-25">
                            Our tax preparation services are provided by qualified professionals. However, tax laws are complex and subject to change. We recommend consulting with a tax professional for complex situations. Our immigration services are non-attorney document preparation services and do not constitute legal advice.
                        </p>
                        
                        <h4 class="mb-20">Contact Us</h4>
                        <p class="mb-25">
                            If you have any questions about this disclaimer, please contact us at {{ setting('contact_email', 'info@example.com') }}.
                        </p>
                        
                        <p class="mb-0">
                            <strong>Last updated:</strong> {{ date('F j, Y') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection