@extends('frontend.layouts.app')
@section('content')
    <section class="hero-banner">
        <div class="container">
            <div class="row align-items-center g-md-0">
                <div class="col-md-6">
                    <div class="hero-banner-inner">
                        
                        <h1><span>{{$user_details->first_name??''}}</span> {{$user_details->last_name??''}}</h1>
                        <h2 class="my-4 text-white">{{$user_details->designation??''}}</h2>
                        <p>{{$user_details->bio??''}}</p>

                        <!-- <h4 class="my-3 text-yellow">Unlocked with Membership</h4> -->
                        
                        <ul class="list-inline round-icons">
                           
                             @if($user_details && $user_details->website_link)
                              <li class="list-inline-item"><a target="_blank" href="{{$user_details->website_link}}"><i class="fa fa-globe"></i></a></li>
                             @endif

                             @if($user_details && $user_details->twitter_link)
                              <li class="list-inline-item"><a target="_blank" href="{{$user_details->twitter_link}}"><i class="fa fa-twitter"></i></a></li>
                             @endif

                             @if($user_details && $user_details->youtube_link)
                              <li class="list-inline-item"><a target="_blank" href="{{$user_details->youtube_link}}"><i class="fa fa-youtube"></i></a></li>
                             @endif

                             @if($user_details && $user_details->linkedin_link)
                              <li class="list-inline-item"><a target="_blank" href="{{$user_details->linkedin_link}}"><i class="fa fa-linkedin"></i></a></li>
                             @endif

                             @if($user_details && $user_details->facebook_link)
                              <li class="list-inline-item"><a target="_blank" href="{{$user_details->facebook_link}}"><i class="fa fa-facebook"></i></a></li>
                             @endif


                             @if($user_details && $user_details->instagram_link)
                              <li class="list-inline-item"><a target="_blank" href="{{$user_details->instagram_link}}"><i class="fa fa-instagram"></i></a></li>
                             @endif

                             
                            
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 mt-4 mt-md-0">
                 
                    <div class="circle-img">
                    @if(isset($user_details) && $user_details->getMedia('profile_picture')->count() > 0 && file_exists($user_details->getFirstMedia('profile_picture')->getPath()))  
                    <img src="{{ $user_details->getFirstMedia('profile_picture')->getFullUrl() }}" alt="" class="img-fluid">

                    @else
                    <img src="{{asset(config('constants.NO_IMAGE_URL')) }}" alt="" class="img-fluid">
                    @endif
                    </div>

                  

                </div>
            </div>
        </div>
    </section>

    <section class="courses-main">
        <div class="container">
            <div class="section-title mb-lg-5 mb-3">
                <h2 class="text-blue">@lang('website.nav.courses')</h2>
            </div>

            <div class="slider courses-slider">


                @if(count($courses))
                @foreach($courses as $course)
                <div class="">
                    <div class="listing-box">
                        <div class="listing-image">
                            @if(isset($course) && $course->getMedia('course_picture')->count() > 0 && file_exists($course->getFirstMedia('course_picture')->getPath()))
                            <img class="img-fluid course-inner-img" src="{{ $course->getFirstMedia('course_picture')->getFullUrl() }}" alt="" width="325">
                            @else
                            <img class="img-fluid course-inner-img" src="{{asset(config('constants.NO_IMAGE_URL')) }}" alt=""width="325">
                            @endif
                        </div>
                        <div class="listing-box-content">
                            <p><a href="{{route('course-details',$course->slug)}}">{{$course->title??''}}</a></p>
                            <p class="p1">{{$course->category->title??''}}</p>
                            <p class="p2">{{$course->subCategory->title??''}}</p>
                            <div class="listing-review-content">
                               
                                @php
                                    $course_ratings = $course->reviews->avg('rating');
                                    $course_review_count = $course->reviews->count();

                                @endphp
                                <p class="p2 mb-0"><i class="my-rating-4" data-rating="{{$course_ratings??0}}"></i> ( {{$course_review_count}} @lang('website.common.reviews') )</p>
                            </div>
                            <p class="listing-price">${{$course->online_price??''}} 
                               @if($course->old_price>0) <del>@if($course->old_price) ${{$course->old_price??''}} @endif</del>@endif
                            </p>
                        </div>
                    </div>
                </div>
                @endforeach
                @endif

            </div>
        </div>
    </section>

    <section class="feedback-main">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="row justify-content-center">
                        <div class="col-lg-5 col-6">
                            <div class="service-box">
                                <img class="img-fluid" src="{{ asset('web_assets/frontend')}}/images/icc1.svg" alt="">
                                <h4>{{$course_like_count??0}} @lang('website.profile.like')</h4>
                            </div>
                        </div>
                        <div class="col-lg-5 col-6">
                            <div class="service-box">
                                <img class="img-fluid" src="{{ asset('web_assets/frontend')}}/images/icc2.svg" alt="">
                                <h4>{{$user_review_count??0}} @lang('website.profile.review')</h4>
                            </div>
                        </div>
                        <div class="col-lg-5 col-6 mt-4">
                            <div class="service-box">
                                <img class="img-fluid" src="{{ asset('web_assets/frontend')}}/images/icc3.svg" alt="">
                                <h4>{{$course_purchase_count??0}} @lang('website.profile.purchase')</h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mt-5 mt-md-0">
                    <div class="circle-img">
                    @if(isset($user_details) && $user_details->getMedia('profile_picture')->count() > 0 && file_exists($user_details->getFirstMedia('profile_picture')->getPath()))  
                    <img src="{{ $user_details->getFirstMedia('profile_picture')->getFullUrl() }}" alt="" class="img-fluid">
                    @else
                    <img src="{{asset(config('constants.NO_IMAGE_URL')) }}" alt="" class="img-fluid">
                    @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="reviews-main">
        <div class="container">
            <div class="section-title mb-lg-5 mb-3">
                <h2 class="text-blue">@lang('website.profile.review')</h2>
            </div>

            <div class="slider review-slider">

                @if(count($reviews) > 0)
                 @foreach($reviews as $review)
                <div class="p-3">
                    <div class="review-box">
                        <div class="author">
                            @if(isset($review->user) && $review->user->getMedia('profile_picture')->count() > 0 && file_exists($review->user->getFirstMedia('profile_picture')->getPath()))
                            <img src="{{ $review->user->getFirstMedia('profile_picture')->getFullUrl() }}" alt="" class="img-fluid user-header-img" width="100">
                            @else
                            <img src="{{asset(config('constants.NO_IMAGE_URL')) }}" alt="" class="img-fluid user-header-img">
                            @endif

                            <div class="author-details">
                                <h4>{{$review->user->first_name??''}} {{$review->user->last_name??''}} </h4>
                                <p class="p2"><i class="fa fa-clock-o"></i> {{ $review->created_at->diffForHumans() }} </p>
                            </div>
                        </div>
                        <p class="p1">{{$review->comment??''}}</p>
                        <div class="listing-review-content">
                            <div class="customer_review">
                                <i class="my-rating-4" data-rating="{{$review->rating??0}}"></i>
                            </div>
                            <p class="p2 mb-0">({{$review->rating??''}} @lang('website.profile.rating') )</p>
                        </div>
                    </div>
                </div>
                 @endforeach
                 @else
                 <div>@lang('website.common.no_reviews')</div>
                @endif

            </div>
        </div>
    </section>

    @endsection


    @section('styles')
    <link href="{{ asset('web_assets/frontend/star-rating-svg/star-rating-svg.css') }}" rel="stylesheet">
    <style>
    .my-rating-4 .jq-star {
        cursor: default;
    }
    </style>
    @endsection 

    @section('scripts')

    <script src="{{ asset('web_assets/frontend/star-rating-svg/star-rating-svg.js') }}"></script>

    <script>
        jQuery(document).ready(function () {

            $(".my-rating-4").starRating({
                totalStars: 5,
                strokeColor: '#efc273',
                activeColor: '#ffa12f',
                starShape: 'rounded',
                starSize: 20,
                useGradient: false,
                readOnly: true

            });

 
            jQuery('.courses-slider').slick({
                infinite: true,
                speed: 300,
                slidesToShow: 4,
                // autoplay: true,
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
        })

    </script>

<script>
    jQuery(document).ready(function () {
        jQuery('.review-slider').slick({
            infinite: true,
            speed: 300,
            slidesToShow: 4,
            // autoplay: true,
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
            slidesToShow: 1,
            arrows: false,
                dots: true,
            }
        }]
        });
    })

</script>

@endsection









