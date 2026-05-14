@extends('frontend.layouts.app')
@section('content')

    {{-- content --}}
    <section class="hero-banner">
        <div class="container">
            <div class="row align-items-center g-md-0">
                <div class="col-md-6">
                    <div class="hero-banner-inner">
                        <!-- <h3 class="mb-md-4 mb-2">A course marketplace for the eLearning community.</h3> -->
                         <h3 class="mb-md-4 mb-2">{{ $banner->title ?? '' }}</h3>
                        <h1><span>{{ $banner->sub_title ?? '' }}</span><br> {{ $banner->sub_heading_one ?? '' }} </h1>
                        <p class="my-md-3 mb-0">{{ $banner->sub_heading_two ?? '' }}</p>
                        @guest
                        <a href="{{route('courses.index')}}" class="btn dark-btn">@lang('website.actions.click_here')</a>
                        @else
                        <a href="{{route('courses.index')}}" class="btn dark-btn">@lang('website.actions.click_here')</a>
                        @endguest
                    </div>
                </div>
                <div class="col-md-6 d-none d-md-block">
                    @if(isset($banner) && $banner->getMedia('banner_picture')->count() > 0 && file_exists($banner->getFirstMedia('banner_picture')->getPath()))
                        <img src="{{ asset($banner->getFirstMedia('banner_picture')->getUrl()) }}" alt="" class="img-fluid">
                    @else
                    @php $banner_image = \App\Models\Setting::where('option_name', 'banner_image')->first(); @endphp
                    @if(isset($banner_image) && $banner_image!=''  && \Storage::exists(config('constants.SETTING_IMAGE_URL').$banner_image->option_value))                        
                            <img src="{{asset(config('constants.SETTING_IMAGE_URL_GET')).'/'.$banner_image->option_value }}" alt="" class="img-fluid">
                    @endif
                    @endif
                </div>
            </div>
        </div>
    </section>
    <section class="search-bar">
        <div class="container">
             {!! Form::open(['method' => 'POST','route' => ['searchCourse'],'class' => 'form-horizontal','id' => 'searchCourse']) !!}
            <div class="search-content">
                {!! Form::text('search_title', old('search_title',''), ['class' => 'form-control', 'placeholder' => __('website.common.search_course'),'autocomplete'=>'off','id'=>'search_title']) !!}
                <button class="white-btn m-0" type="submit"><i class="fa fa-search"></i></button>
                <span id="search_title_validate" style="color: #ff0000 !important;"> </span>
            </div>
            {!! Form::close() !!}
        </div>
    </section>

    <section class="courses-main py-0">
        <div class="container">
            <div class="section-title mb-lg-5 mb-2">
                <h2 class="text-blue">{!! getSetting('top_courses') !!} </h2>
            </div>
            <div class="slider top-courses-slider">
                @if(count($courses))
                @foreach($courses as $course)
                <div class="">
                    <div class="listing-box">
                       <a href="{{route('course-details',$course->slug)}}" class="link-color">
                        <div class="listing-image">
                            <?php

                                //if(Storage::disk('s3')->exists($course->poster_image_url)) {
                             if(isset($course) && $course->getMedia('course_picture')->count() > 0 && file_exists($course->getFirstMedia('course_picture')->getPath())){
                                    //$poster_image_url = \Storage::disk('s3')->url($course->poster_image_url);
                                    $poster_image_url = $course->getFirstMedia('course_picture')->getFullUrl();

                                }else{
                                 $poster_image_url =asset(config('constants.NO_IMAGE_URL'));
                                }

                            ?>
                             @if(isset($course) && $poster_image_url)
                            <img class="img-fluid course-inner-img" src="{{ $poster_image_url }}" alt="" width="325">
                            @else
                            <img class="img-fluid course-inner-img" src="{{asset(config('constants.NO_IMAGE_URL')) }}" alt=""width="325">
                            @endif
                        </div>
                        <div class="listing-box-content">
                            <p>{{$course->title??''}}</p>
                           
                            <p class="p1">{{$course->category->title??''}}</p>
                            <p class="p2">{{$course->subCategory->title??''}}</p>
                            <div class="listing-review-content">
                            @php
                                $course_ratings = $course->reviews->avg('rating');
                                $course_review_count = $course->reviews->count();
                            @endphp

                                <p class="p2 mb-0">
                                <i class="my-rating-4" data-rating="{{$course_ratings??0}}"></i>
                                ( {{$course_review_count}} @lang('website.common.reviews') )
                               </p>
                            </div>
                           <div class="listing-price-row d-flex justify-content-between">
                                <p class="listing-price">${{ number_format($course->online_price??'0',2)}} 
                                   @if($course->old_price>0) <del>${{number_format($course->old_price??0,2) }}</del> @endif
                                </p>
                                @if($course->is_download)
                                <p class="listing-price"><i class="fa fa-download" aria-hidden="true"></i> ${{number_format($course->download_price??0,2)}}</p>
                                @endif
                            </div>
                        </div>
                      </a>
                    </div>
                </div>
                @endforeach
                @endif
            </div>
        </div>
    </section>


    <section class="service-icons">
        <div class="container">
            <div class="slider service-box-slider">
                @if(count($categories))
                @foreach($categories as $category)
                <div class="">
                    <a href="{{route('searchCourse')}}?category_id={{$category->id}}">
                    <div class="service-box">
                         @if(isset($category) && $category->getMedia('category_picture')->count() > 0 && file_exists($category->getFirstMedia('category_picture')->getPath()))
                        <img class="img-fluid" src="{{ $category->getFirstMedia('category_picture')->getFullUrl() }}" width="114" alt="">
                         @else
                         <img class="img-fluid" src="{{asset(config('constants.NO_IMAGE_URL')) }}" width="114" alt="">
                         @endif
                        <h4>{{$category->title}}</h4>
                    </div>
                    </a>
                </div>
                @endforeach
                @endif
            </div>
        </div>
    </section>


    <section class="courses-main py-0">
        <div class="container">
            <div class="section-title mb-lg-5 mb-2">
                <h2 class="text-blue">{!! getSetting('premium_listings') !!} </h2>
            </div>
            <div class="slider premium-listing-slider">
                @if(count($premium_courses))
                @foreach($premium_courses as $premium_course)
                <div class="">
                    <div class="listing-box">
                       <a href="{{route('course-details',$premium_course->slug)}}" class="link-color">
                        <div class="listing-image">
                            <?php
                                //if(Storage::disk('s3')->exists($premium_course->poster_image_url)) {
                                if(isset($premium_course) && $premium_course->getMedia('course_picture')->count() > 0 && file_exists($premium_course->getFirstMedia('course_picture')->getPath())){
                                    //$poster_image_url = \Storage::disk('s3')->url($premium_course->poster_image_url);
                                    $poster_image_url = $premium_course->getFirstMedia('course_picture')->getFullUrl();
                                }else{
                                 $poster_image_url =asset(config('constants.NO_IMAGE_URL'));
                                }
                            ?>
                             @if(isset($premium_course) && $poster_image_url)

                            <img class="img-fluid course-inner-img" src="{{ $poster_image_url }}" alt="" width="325">
                            @else
                            <img class="img-fluid course-inner-img" src="{{asset(config('constants.NO_IMAGE_URL')) }}" alt=""width="325">
                            @endif
                        </div>
                        <div class="listing-box-content">
                            <p>{{$premium_course->title??''}}</p>

                            <p class="p1">{{$premium_course->category->title??''}}</p>
                            <p class="p2">{{$premium_course->subCategory->title??''}}</p>
                            <div class="listing-review-content">
                            @php
                                $premium_course_ratings = $premium_course->reviews->avg('rating');
                                $premium_course_review_count = $premium_course->reviews->count();
                            @endphp

                                <p class="p2 mb-0">
                                <i class="my-rating-4" data-rating="{{$premium_course_ratings??0}}"></i>
                                ( {{$premium_course_review_count}} @lang('website.common.reviews') )
                               </p>
                            </div>
                            <div class="listing-price-row d-flex justify-content-between">
                                <p class="listing-price">${{number_format($premium_course->online_price??0,2)}}
                                  @if($premium_course->old_price>0)<del>${{number_format($premium_course->old_price??0,2)}}</del>@endif
                             </p>
                                @if($premium_course->is_download)
                                <p class="listing-price"><i class="fa fa-download" aria-hidden="true"></i> ${{number_format($premium_course->download_price??0,2)}}</p>
                                @endif
                            </div>
                        </div>
                        </a>
                    </div>
                </div>
                @endforeach
                @endif

               
            </div>
        </div>
    </section>

     @if(count($category_courses))
    <section class="courses-main pt-0">
        <div class="container">
            <div class="section-title mb-lg-5 mb-3 mt-3">
                <h2 class="text-blue">{!! __('website.home.top_courses_in', ['category' => '<a href="'.route('searchCourse').'?category_id='.($course_category->id ?? '').'">'.($course_category->title ?? '').'</a>']) !!}</h2>
            </div>
            <div class="slider top-courses-data-modling-slider">
               
                @foreach($category_courses as $category_course)
                <div class="">
                    <div class="listing-box">
                        <a href="{{route('course-details',$category_course->slug)}}" class="link-color">
                        <div class="listing-image">
                             <?php
                              //if(Storage::disk('s3')->exists($category_course->poster_image_url)) {
                              if(isset($category_course) && $category_course->getMedia('course_picture')->count() > 0 && file_exists($category_course->getFirstMedia('course_picture')->getPath())){
                                //$poster_image_url = \Storage::disk('s3')->url($category_course->poster_image_url);
                                $poster_image_url = $category_course->getFirstMedia('course_picture')->getFullUrl();
                              }else{
                                 $poster_image_url =asset(config('constants.NO_IMAGE_URL'));
                              }
                            // 
                            
                            ?>
                             @if(isset($category_course) && $poster_image_url)
                            <img class="img-fluid course-inner-img" src="{{ $poster_image_url }}" alt="" width="325">
                            @else
                            <img class="img-fluid course-inner-img" src="{{asset(config('constants.NO_IMAGE_URL')) }}" alt=""width="325">
                            @endif
                        </div>
                        <div class="listing-box-content">
                            <p>{{$category_course->title??''}}</p>
                            <p class="p1">{{$category_course->category->title??''}}</p>
                            <p class="p2">{{$category_course->subCategory->title??''}}</p>
                            <div class="listing-review-content">
                            @php
                                $category_course_ratings = $category_course->reviews->avg('rating');
                                $category_course_review_count = $category_course->reviews->count();
                            @endphp

                                <p class="p2 mb-0">
                                <i class="my-rating-4" data-rating="{{$category_course_ratings??0}}"></i>
                                ( {{$category_course_review_count}} @lang('website.common.reviews') )
                               </p>
                            </div>
                            <div class="listing-price-row d-flex justify-content-between">
                                <p class="listing-price">${{number_format($category_course->online_price??0,2)}} 
                                    @if($category_course->old_price>0)<del>${{number_format($category_course->old_price??0,2)}}</del>@endif
                                </p>
                                @if($category_course->is_download)
                                <p class="listing-price"><i class="fa fa-download" aria-hidden="true"></i> ${{number_format($category_course->download_price??'',2)}}</p>
                                @endif
                            </div>
                        </div>
                        </a>
                    </div>
                </div>
                @endforeach
                
            </div>
        </div>
    </section>
    @endif

{{-- content --}}
@endsection

@section('styles')
<link href="{{ asset('web_assets/frontend/star-rating-svg/star-rating-svg.css') }}" rel="stylesheet">
<style>
.my-rating-4 .jq-star {
    cursor: default;
}

.link-color {
    color: #313E3B !important;
}

</style>
@endsection  

@section('scripts')

<script src="{{ asset('web_assets/frontend/star-rating-svg/star-rating-svg.js') }}"></script>


    <script type="text/javascript">
        jQuery('#searchCourse').validate({
            rules: {
                search_title: {
                    required: true,
                }, 
                
               
            },errorPlacement: function (error, element) {
                    var name = $(element).attr("id");
                   error.appendTo($("#"+name+"_validate"));
                },
        });
    </script>


    <script>
        jQuery(document).ready(function () {
            jQuery('.top-courses-slider').slick({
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

            $(".my-rating-4").starRating({
                totalStars: 5,
                strokeColor: '#efc273',
                activeColor: '#ffa12f',
                starShape: 'rounded',
                starSize: 20,
                useGradient: false,
                readOnly: true

            });

        jQuery('.service-box-slider').slick({
            infinite: true,
            speed: 300,
            slidesToShow: 5,
            // autoplay: true,
            autoplaySpeed: 1500,
            responsive: [{
            breakpoint: 1200,
            settings: {
            slidesToShow: 4,
            }
        },
        {
            breakpoint: 991,
            settings: {
            slidesToShow: 3,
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
            jQuery('.premium-listing-slider').slick({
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
            jQuery('.top-courses-data-modling-slider').slick({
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



@endsection


