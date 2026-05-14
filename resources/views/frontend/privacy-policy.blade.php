@extends('frontend.layouts.app')
@section('content')

    <section class="hero-banner">
        <div class="container">
            <div class="row align-items-center g-md-0">
                <div class="col-md-6">
                    <div class="hero-banner-inner">
                        <h1>@lang('website.nav.privacy_policy')</h1>
                        <!-- <p>This Privacy Policy was last updated on March 08-03-2024.</p> -->
                    </div>
                </div>
                <div class="col-md-6 mt-4 mt-md-0">
                    <img src="{{ asset('web_assets/frontend')}}/images/privacy-hero-banner.png" alt="" class="img-fluid">
                </div>
            </div>
        </div>
    </section>

    <section class="custom-content">
        <div class="container">
            {!! getSetting('privacy_policy') !!}
        </div>
    </section>

   @endsection
