@extends('frontend.layouts.app')
@section('content')
 
    <section class="inner-banner inner-small-banner">
        <div class="container">
            <h1>{!! __('website.course.my_courses') !!}</h1>
            <p>{{ getSetting('mycourse') }}</p>
        </div>
    </section>

    <section class="my-courses-main">
        <div class="container">
            <div class="text-center">
                 @if($subcription && $subcription->available_course_count > 0)

                 @elseif($subcription && $subcription->available_course_count == 0)
                    <span class="text-danger h3">@lang('website.course.available_course_exhausted')</span>
                    <a href="{{route('about')}}" class="btn blue-btn">@lang('website.actions.view_membership')</a>
                 @else
                  <span class="text-danger h3">@lang('website.course.no_current_membership')</span>
                 <a href="{{route('about')}}" class="btn blue-btn">@lang('website.actions.view_membership')</a>
                 @endif
               
            </div>
            <div class="my-courses-inner">
                <div class="my-courses-top-row">
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                          <button class="nav-link active" id="first-tab" data-bs-toggle="tab" data-bs-target="#first" type="button" role="tab" aria-controls="first" aria-selected="true">@lang('website.course.uploaded_content')</button>
                        </li>
                        <li class="nav-item" role="presentation">
                          <button class="nav-link" id="second-tab" data-bs-toggle="tab" data-bs-target="#second" type="button" role="tab" aria-controls="second" aria-selected="false">@lang('website.course.purchased_content')</button>
                        </li>
                    </ul>

                      @if($subcription && $subcription->available_course_count > 0)
                      <a href="{{route('courses.create')}}" class="btn dark-btn md-btn creat-course">@lang('website.actions.build_course')</a>
                      @else
                       <a class="btn dark-btn md-btn disabled creat-course">@lang('website.actions.build_course')</a>
                      @endif  

                   
                </div>
                  
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="first" role="tabpanel" aria-labelledby="first-tab">
                        <div class="row">
                            @foreach($user_courses as $user_course)
                            <div class="col-xl-3 col-lg-4 col-6">
                                <div class="listing-box p-0 mb-4">
                                    <div class="listing-image">
                                        <?php

                                        //if(Storage::disk('s3')->exists($user_course->poster_image_url)) {
                                        if(isset($user_course) && $user_course->getMedia('course_picture')->count() > 0 && file_exists($user_course->getFirstMedia('course_picture')->getPath())){
                                             //$poster_image_url = \Storage::disk('s3')->url($user_course->poster_image_url);
                                             $poster_image_url = $user_course->getFirstMedia('course_picture')->getFullUrl();
                                        }else{
                                             $poster_image_url =asset(config('constants.NO_IMAGE_URL'));
                                        }

                                        ?>
                                        @if(isset($user_course) && $poster_image_url)
                                        <img  src="{{ $poster_image_url }}" class="course-inner-img" alt="" width="325" height="255">
                                        @else
                                        <img  src="{{asset(config('constants.NO_IMAGE_URL')) }}" class="course-inner-img" alt="" width="325" height="255">
                                        @endif
                                        @if($user_course->is_approved==1)
                                        <div class="approve-batch">@lang('website.common.approved')</div>
                                        @elseif($user_course->is_approved==2)
                                        <div class="rejected-batch">@lang('website.common.rejected')</div>
                                        @else
                                        <div class="pending-batch">@lang('website.common.pending')</div>
                                        @endif
                                        <div class="listing-icons">
                                            <a href="{{route('courses.edit',$user_course->id)}}"><img class="img-fluid" src="{{ asset('web_assets/frontend') }}/images/edit-icon.svg" alt=""></a>

                                           {!! Form::open(array(
                                            'style' => 'display: inline-block;',
                                            'method' => 'DELETE',
                                            'onsubmit'=>"return confirm('".__('messages.confirm_delete')."')",
                                            'route' => ['courses.destroy', $user_course->id])).
                                        ' <button type="submit" style="border:none;background: transparent;">
                                            <img class="img-fluid" src="'.asset('web_assets/frontend').'/images/delete-icon.svg" alt="">
                                        </button>'.
                                        Form::close() !!}
                                        </div>
                                    </div>
                                    <div class="listing-box-content">
                                        <p><a href="{{route('course-details',$user_course->slug)}}">{{$user_course->title??''}}</a></p>
                                        <p class="p1">{{$user_course->category->title??''}}</p>
                                        <p class="p2">{{$user_course->subCategory->title??''}}</p>
                                        <div class="listing-review-content">
                                            @php
                                                $course_ratings = $user_course->reviews->avg('rating');
                                                $course_review_count = $user_course->reviews->count();
                                            @endphp
                                               <p class="p2 mb-0">
                                                <i class="my-rating-4" data-rating="{{$course_ratings??0}}"></i>
                                                ( {{$course_review_count}} @lang('website.common.reviews') )
                                               </p>
                                        </div>
                                        <div class="listing-price-row d-flex justify-content-between">
                                            <p class="listing-price">${{number_format($user_course->online_price??0,2) }} 
                                               @if($user_course->old_price>0) <del>${{number_format($user_course->old_price??0,2)}}</del> @endif
                                            </p>
                                            @if($user_course->is_download)
                                            <p class="listing-price"><i class="fa fa-download" aria-hidden="true"></i> ${{number_format($user_course->download_price??0,2)}}</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach

                            
                        </div>
                    </div>

                    <div class="tab-pane fade" id="second" role="tabpanel" aria-labelledby="second-tab">
                        <div class="row"> 
                            @foreach($user_purchase_courses as $user_purchase_course)
                            <?php

                                if(isset($user_purchase_course) && $user_purchase_course->getMedia('course_picture')->count() > 0 && file_exists($user_purchase_course->getFirstMedia('course_picture')->getPath())){
                                    // $poster_image_url = \Storage::disk('s3')->url($user_purchase_course->poster_image_url);
                                    $poster_image_url = $user_purchase_course->getFirstMedia('course_picture')->getFullUrl();
                                }else{
                                     $poster_image_url =asset(config('constants.NO_IMAGE_URL'));
                                }

                            ?>
                            <div class="col-xl-3 col-lg-4 col-6">
                                <a href="{{route('course-details',$user_purchase_course->slug)}}" style="color: #313E3B !important;">
                                <div class="listing-box p-0 mb-4">
                                    <div class="listing-image">
                                         
                                       @if(isset($user_purchase_course) && $poster_image_url)
                                        <img  src="{{ $poster_image_url }}" alt="" width="325" height="255" class="course-inner-img" />
                                        @else
                                        <img  src="{{asset(config('constants.NO_IMAGE_URL')) }}" alt="" width="325" height="255" class="course-inner-img"/>
                                        @endif

                                    </div>
                                    <div class="listing-box-content">
                                        <p>{{$user_purchase_course->title??''}}</p>
                                        <p class="p1">{{$user_purchase_course->category->title??''}}</p>
                                        <p class="p2">{{$user_purchase_course->subCategory->title??''}}</p>
                                        <div class="listing-review-content">

                                        @php
                                            $course_purchase_ratings = $user_purchase_course->reviews->avg('rating');
                                            $course_purchase_review_count = $user_purchase_course->reviews->count();
                                        @endphp
                                           <p class="p2 mb-0">
                                            <i class="my-rating-4" data-rating="{{$course_purchase_ratings??0}}"></i>
                                            ( {{$course_purchase_review_count}} @lang('website.common.reviews') )
                                           </p>

                                        </div>
                                    </div>
                                </div>
                                </a>
                            </div>
                            @endforeach

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
   
@endsection


@section('styles')
<link href="{{ asset('web_assets/frontend/star-rating-svg/star-rating-svg.css') }}" rel="stylesheet">

<style>
.creat-course {
    margin-bottom: auto;
} 
.my-rating-4 .jq-star {
    cursor: default;
}
section.my-courses-main {
    padding: 20px 0px;
}

.my-courses-top-row {
    margin-bottom: 20px;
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

         @if(session('open_tab2')=="1")  
            $('#second-tab').click();
         @endif
    })

</script>

@endsection  

