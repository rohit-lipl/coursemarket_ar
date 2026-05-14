@extends('frontend.layouts.app')
@section('content')
 
    <section class="hero-banner">
        <div class="container">
            <div class="row align-items-center g-md-0">
                <div class="col-md-6">
                    <div class="hero-banner-inner">
                        <h1>{!! __('website.about_page.about_us') !!}</h1>
                        <p>
                             {!! getSetting('about') !!}
                         </p>
                    </div>                   
                </div>
                <div class="col-md-6 mt-4 mt-md-0 ">
                    @php $about_logo = getSetting('about_logo'); @endphp
                      @if(isset($about_logo) && $about_logo!=''  && \Storage::exists(config('constants.SETTING_IMAGE_URL').$about_logo)) 
                      <img src="{{asset(config('constants.SETTING_IMAGE_URL_GET')).'/'.$about_logo }}" alt="" class="img-fluid">
                    @endif
                </div>    
            </div>
        </div>
    </section>

    <section class="membership-main">
        <div class="container">
            <div class="section-title mb-lg-5 mb-3">
                <h2 class="text-blue">@lang('website.common.membership')</h2>
            </div>
            <div class=" py-md-5 slider membership-slider">

                @foreach($plans as $plan)
                 <div>
                    <div class="pricing-box">
                        <div class="pricing-box-content">
                            <h3>{{$plan->name}}</h3>
                            <h2>${{$plan->price}}<small>/{{$plan->type}}</small></h2>

                            <ul> 
                                 @foreach($plan->features as $feature) 
                                <li>{{$feature->title??''}}</li>
                                 @endforeach
                            </ul>
                        </div>
                        <a href="{{route('stripe.subcription.subcribe',$plan->id)}}" class="btn blue-btn d-block mt-auto">@lang('website.actions.purchase_now')</a>
                    </div>
                </div>
                @endforeach

            </div>

            <div class="text-center mt-4">
                <p>@lang('website.about_page.billing_note')</p>
            </div>
        </div>
    </section>

    <section class="join-community">
        <div class="container">
            <div class="row g-md-5 align-items-center justify-content-center">
                <div class="col-md-6">
                    @php $community_logo = getSetting('community_logo'); @endphp
                      @if(isset($community_logo) && $community_logo!=''  && \Storage::exists(config('constants.SETTING_IMAGE_URL').$community_logo)) 
                      <img src="{{asset(config('constants.SETTING_IMAGE_URL_GET')).'/'.$community_logo }}" alt="" class="img-fluid">
                    @endif
                </div>    
                <div class="col-lg-6">
                    <div class="join-community-content px-md-5">
                        {!! getSetting('community') !!}
                        <!-- <h2 class="h1"><span>Join the community</span> and begin to sell your courses.</h2>
                        <p class="p1 mt-4 mb-5">Engage in forums and discussions, blog and become an engaged member
                            within the eLearning industry. With a Standard member ship you will be give x
                            access to uploading up to 10 courses. With the premium member ship you will
                            be able to upload So plus courses.</p>
                        <div class="community-count-row">
                            <h3>01</h3>
                            <p class="p1">Engage in forums and discussions, blog and become an engaged member within the eLearning industry.</p>
                        </div>

                        <div class="community-count-row">
                            <h3>02</h3>
                            <p class="p1">With a Standard member ship you will be give x access to uploading up to 10 courses. </p>
                        </div>

                        <div class="community-count-row">
                            <h3>03</h3>
                            <p class="p1">With the premium member ship you will be able to upload So plus courses.</p>
                        </div> -->
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="ab-contact">
        <div class="container">
            <div class="ab-contact-inner" style="background-color: #fff!important;">
                <div class="row g-5 align-items-center justify-content-center">
                    <div class="col-lg-6 bgcolor">
                        <div class="ab-contact-content px-md-3">
                            <h2 class="h1">@lang('website.about_page.contact_us')</h2>
                                <div class="contact-form-inner">
                                {!! Form::open(['method' => 'POST', 'route' =>['contact-save'],'class' => 'form-horizontal','id' => 'frmContactSave', 'files' => true]) !!}
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>@lang('website.common.first_name')</label>
                                                {!! Form::text('first_name', old('first_name',''), ['class' => 'form-control','placeholder'=>__('website.common.enter_first_name')]) !!}
                                                 @if($errors->has('first_name'))
                                                 <strong for="first_name" class="help-block error">{{ $errors->first('first_name') }}</strong>
                                                 @endif 
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>@lang('website.common.last_name')</label>
                                                 {!! Form::text('last_name', old('last_name',''), ['class' => 'form-control','placeholder'=>__('website.common.enter_last_name')]) !!}
                                                 @if($errors->has('last_name'))
                                                 <strong for="last_name" class="help-block error">{{ $errors->first('last_name') }}</strong>
                                                 @endif 
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>@lang('website.common.email')</label>
                                                {!! Form::text('email', old('email',''), ['class' => 'form-control','placeholder'=>__('website.common.enter_email')]) !!}
                                                 @if($errors->has('email'))
                                                 <strong for="email" class="help-block error">{{ $errors->first('email') }}</strong>
                                                 @endif 
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>@lang('website.common.phone')</label>
                                                {!! Form::text('phone', old('phone',''), ['class' => 'form-control','placeholder'=>__('website.common.enter_phone_number')]) !!}
                                                 @if($errors->has('phone'))
                                                 <strong for="phone" class="help-block error">{{ $errors->first('phone') }}</strong>
                                                 @endif 
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label>@lang('website.common.message')</label>
                                               {!! Form::textarea('comment', old('comment',''), ['class' => 'form-control','rows'=>5,'placeholder'=>__('website.common.enter_description')]) !!}
                                               @if($errors->has('comment'))
                                               <strong for="comment" class="help-block error">{{ $errors->first('comment') }}</strong>
                                               @endif 
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <button type="submit" class="btn blue-btn border-0">@lang('buttons.save')</button>
                                        </div>
                                    </div>
                                {!! Form::close() !!}
                            </div>

                            <!-- </div> -->
                            <!-- <h4>What can we help you with?</h4>

                            <p class="p1">With 20 plus years in the eLearning industry I am in expert in all
                                things considering training. I own a company that specializes in
                                custom training called custom learning technologies. We have
                                created eLearning for many different vendors. </p> -->
                        </div>
                    </div>

                    <div class="col-lg-6 cnlist">
                        <div class="ab-contact-content col-md-12">
                            <h2 class="h1" >@lang('website.common.contact_information')</h2>
                                <div class="contact-form-inner">
                                    <p>@lang('website.common.phone') : {{ $contact_number->option_value ?? '' }}</p>
                                </div>
                                <div class="contact-form-inner">
                                    <p>@lang('website.common.email') : {{ $email->option_value ?? '' }}</p>
                                </div>
                                <h2 class="h3" >@lang('website.common.follow_us')</h2>
                                    <div class="contact-form-inner">
                                        @if(getSetting('facebook_url')) 
                                        <a href="{{ getSetting('facebook_url') ?? '#' }}" title="Facebook"><i class="fa fa-facebook" aria-hidden="true"></i> Facebook</a>
                                        @endif
                                        @if(getSetting('instagram_url'))
                                        <a href="{{ getSetting('instagram_url') ?? '#' }}" title="Instagram"><i class="fa fa-instagram" aria-hidden="true"></i> Instagram</a>
                                        @endif
                                        @if(getSetting('youtube_url'))
                                        <a href="{{ getSetting('youtube_url') ?? '#' }}" title="Youtube"><i class="fa fa-youtube" aria-hidden="true"></i> Youtube</a>
                                        @endif
                                        @if(getSetting('linkedin_url'))
                                        <a href="{{ getSetting('linkedin_url') ?? '#' }}" title="Linkedin"><i class="fa fa-linkedin" aria-hidden="true"></i> Linkedin</a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
   
@endsection

@section('styles')

<style type="text/css">
.error{
  color:#000 !important;
}
</style>

@endsection

@section('scripts')

<script>

        jQuery(document).ready(function () {
            jQuery('.membership-slider').slick({
                infinite: true,
                speed: 1000,
                slidesToShow: 3,
                //autoplay: true,
                centerMode: true,
                centerPadding: '0px',
                autoplaySpeed: 1500,
                responsive: [{
                breakpoint: 1200,
                settings: {
                slidesToShow: 3,
                }
            },
            {
                breakpoint: 991,
                settings: {
                slidesToShow: 2,
                arrows: false,
                dots: true,
                }
            },
            {
                breakpoint: 767,
                settings: {
                slidesToShow: 2,
                arrows: false,
                dots: true,
                }
            }]
            });
        });




    jQuery(document).ready(function(){

    jQuery.validator.addMethod("noSpace", function(value, element) { 
      return value.indexOf(" ") < 0 && value != ""; 
    }, "Space are not allowed");

    jQuery.validator.addMethod("alphanumeric", function(value, element) {
        return this.optional(element) || /^[\w.]+$/i.test(value);
    }, "Please enter letters and numbers only");

    jQuery.validator.addMethod("alphates", function(value, element) {
        return this.optional(element) || /^[a-zA-Z\s]+$/.test(value);
    }, "Please enter Letters and white space only");


    jQuery('#frmContactSave').validate({
        rules: {
            first_name: {
                required: true,
                 maxlength:25
            },  
            last_name: {
                required: true,
                maxlength:25
            },  
            email: {
                required: true,
                email:true
            },
            phone:{
                required:true,
                number:true,
                minlength: 10,
                maxlength: 10
            },
            comment:{
                required:true,
                maxlength:500
            }

        }

    });
});

    </script>
@endsection
