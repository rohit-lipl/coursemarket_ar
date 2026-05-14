@extends('frontend.layouts.app')
@section('content')
    <div class="course-details-main">
    <section class="hero-banner">
        <div class="container">
            <div class="row align-items-center g-md-0">
                <div class="col-md-6">
                    <div class="hero-banner-inner">
                        <h1><span>{{$course->title}}</span><br> {{$course->category->title??''}}</h1>
                        @if(isset($course->user))
                        <a href="{{route('user-profile',['slug'=>$course->user->slug])}}">
                        <h3 class="my-4">
                             @if(isset($course->user) && $course->user->getMedia('profile_picture')->count() > 0 && file_exists($course->user->getFirstMedia('profile_picture')->getPath()))
                            <img src="{{ $course->user->getFirstMedia('profile_picture')->getFullUrl() }}" alt="" class="img-fluid course-detail-img"> 
                            @else
                            <img src="{{asset(config('constants.NO_IMAGE_URL')) }}" alt="" class="img-fluid course-detail-img" > 
                            @endif
                            @lang('website.payment.created_by') <span>{{$course->user->full_name??''}}</span></h3>
                            </a>

                        @endif
                        <p class="my-3">{{$course->description}}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="course-main">
        <div class="container">
            <div class="row">
                <div class="col-xl-8 col-md-6">
                    @if(count($course->tags))
                    <div class="course-tags">
                        <h4><i class="fa fa-tag"></i> @lang('website.common.tags')</h4>
                        <ul class="list-inline">
                            @foreach($course->tags as $tag)
                            <li class="list-inline-item">
                                <!-- <a href="{{route('searchCourse')}}?tag_id={{$tag->id}}"> -->
                                <a href="javascript:;" style="pointer-events: none;">
                                    {{$tag->title??''}}
                                </a>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <div class="row">
                        <div class="col-xl-6 col-lg-6">
                            <div class="course-detail-box">
                                <img src="{{ asset('web_assets/frontend')}}/images/copy-icon.svg" alt="" class="img-fluid">
                                <div class="course-detail-box-content">
                                    <h4>@lang('website.course.subject')</h4>
                                    <p>{{$course->subCategory->title??''}}</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-6 col-lg-6">
                            <div class="course-detail-box">
                                <img src="{{ asset('web_assets/frontend')}}/images/time-icon.svg" alt="" class="img-fluid">
                                <div class="course-detail-box-content">
                                    <h4>@lang('website.course.length')</h4>
                                    <p>{{$course->length??0}}</p>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="section-title mt-5 mb-3">
                        <h2 class="text-blue">@lang('website.course.course_content')</h2>
                    </div>

                    <div class="accordion" id="accordionExample">
                        @if(count($course->sections))
                        @foreach($course->sections as $key=> $section)
                        <?php
                            $lessons = \App\Models\Lesson::where(['section_id'=>$section->id])->get();
                        ?>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading_{{$key}}">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse_{{$key}}" aria-expanded="true"
                                    aria-controls="collapse_{{$key}}">
                                    <span>{{$key+1}}</span>{{$section->title??''}}
                                    <small>{{count($lessons)}} @lang('website.course.lectures')</small>
                                </button>
                            </h2>
                            <div id="collapse_{{$key}}" class="accordion-collapse collapse"
                                aria-labelledby="heading_{{$key}}" >
                                <div class="accordion-body">
                                    @foreach($lessons  as $lesson_key=> $lesson)
                                    <div class="Lesson-row">
                                        <h4><span>{{$lesson_key+1}}</span>{{$lesson->title??''}}</h4>
                                    @if($online_transaction)   
                                     <div>
                                        @if($lesson->file_type=="video" || $lesson->file_extension=="mp3")
                                        <i class="fa fa-play-circle-o" onclick="showLessonVideo('{{$lesson->id}}')" role="button" title="{{ (isset($lesson->file_type) && $lesson->file_type == 'video') ? 'video' : ''}}"></i>
                                        @else
                                        <!-- <i class="fa fa-file-o" onclick="showLessonFileDownload('{{$lesson->id}}')" role="button"></i> -->
                                        <?php

                                        $encoded_course_id = \Crypt::encryptString($course->id);
                                        $encoded_lesson_id = \Crypt::encryptString($lesson->id);

                                        ?>
                                        <?php if($lesson->is_scorm==1){ ?>
                                        <a  href="{{route('scorm-view')}}?cD={{$encoded_course_id}}&lD={{$encoded_lesson_id}}"><i class="fa fa-file-code-o" title="HTML file"></i></a>
                                    <?php }else{ ?>

                                        @if($lesson->file_extension=="pdf")

                                        <a href="javascript:;" onclick="showLessonFile('{{$lesson->id}}')" ><i class="fa fa-file-o" title="{{ isset($lesson->file_extension) ? $lesson->file_extension : '' }}" role="button" ></i></a>

                                        @else
                                         <a  href="{{route('clickToDownload')}}?cD={{$encoded_course_id}}&lD={{$encoded_lesson_id}}"><i class="fa fa-file-o" title="{{ isset($lesson->file_extension) ? $lesson->file_extension : '' }}"></i></a>
                                        @endif
                                       
                                    <?php } ?>
                                    
                                        <!-- <div id="lesson_file_{{$lesson->id}}"></div> -->
                                        @endif
                                        </div>
                                        @endif

                                        @if($download_transaction)
                                        <div>
                                        <?php

                                            $encoded_course_id = \Crypt::encryptString($course->id);
                                            $encoded_lesson_id = \Crypt::encryptString($lesson->id);

                                        ?>
                                        <?php if($lesson->file_extension=="zip"){ ?>
                                            @if($lesson->zip_url)
                                            <a  href="{{route('clickToDownload')}}?cD={{$encoded_course_id}}&lD={{$encoded_lesson_id}}"><i class="fa fa-download" title="{{ isset($lesson->file_extension) ? $lesson->file_extension : '' }}"></i></a>
                                            @endif
                                        <?php }else{ ?>
                                             <a  href="{{route('clickToDownload')}}?cD={{$encoded_course_id}}&lD={{$encoded_lesson_id}}"><i class="fa fa-download" title="{{ isset($lesson->file_extension) ? $lesson->file_extension : '' }}"></i></a>

                                        <?php } ?>
                                        </div>
                                        @endif

                                        <p>{{secTomin($lesson->duration??0)}}</p>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @endforeach
                        @endif

                    </div>

                </div>

                <div class="col-xl-4 col-md-6">
                    <?php   if($online_transaction || $download_transaction){ ?>
                    <?php }else{ ?>
                    <div class="course-sidebar">
                        <div class="video-box">
                            <a data-fancybox data-width="100%" data-height="100%">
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
                                <img src="{{ $poster_image_url }}" alt="" width="100%">
                                @else
                                <img src="{{asset(config('constants.NO_IMAGE_URL')) }}" alt="" width="100%"> 
                                @endif
                                <div class="play-icon" onclick="showVideoPreview()" role="button">
                                    <img src="{{ asset('web_assets/frontend')}}/images/play-icon.svg" alt="">
                                </div>
                            </a>
                        </div>


                        <div class="course-price2 my-4">
                            @if($online_transaction || $download_transaction)
                            
                            @else
                            <div class="course-price2-inner">
                                <h3>@lang('website.course.online')</h3>
                                <h2>${{number_format($course->online_price??0,2)}}</h2>
                            </div>
                            @endif
                            @if($online_transaction || $download_transaction)

                            @else
                            <div class="course-price2-inner">
                                <h3>@lang('website.common.download')</h3>
                                @if($course->is_download)
                                <h2>${{number_format($course->download_price??0,2)}}</h2>
                                @else
                                <h2>N/A</h2>
                                @endif
                            </div>
                            @endif
                        </div>

                        <div class="course-sidebar-content">
                             @if($online_transaction || $download_transaction)

                             @else
                             <h3>@lang('website.course.promo_code')</h3>
                            <div class="d-flex position-relative">
                                <input  name="coupon_code" id="coupon_code"  value="{{ old('coupon_code') }}" type="text" class="form-control" placeholder="{{ __('website.course.enter_promo_code') }}"  style="text-transform: uppercase;">

                                <input type="hidden" id="coupon_code_apply">


                                <button id="subscribe-btn" class="white-btn m-0" type="button" aria-label="subscribe-btn">@lang('website.course.apply_now')</button>
                            </div>

                            <div  id="coupon-applied" class="text-center text-success" style="display:none;">
                                     <small>@lang('website.course.coupon_code_applied')</small>
                            </div>
                            <div  id="coupon-error" class="text-center text-danger">
                            </div>
                            @endif
                            

                            @if($online_transaction || $download_transaction)
                                <!-- <a  class="btn dark-btn d-block disabled">Purchase To Take Online</a> -->
                            @else
                                <a onclick="$('#terms_online_purchase').modal('show');" class="btn dark-btn d-block mt-2">@lang('website.actions.purchase_to_take_online')</a>
                            @endif
                            @if($course->is_download)
                                @if($online_transaction || $download_transaction)
                                    <!-- <a  class="btn blue-btn d-block disabled">Purchase To Download</a> -->
                                @else
                                    <a  onclick="$('#terms_download_purchase').modal('show');" class="btn blue-btn d-block">@lang('website.actions.purchase_to_download')</a>
                                @endif
                            @endif



                            @if($online_transaction || $download_transaction)
                                @if(@$course_like)
                                 <a class="btn blue-btn d-block mt-2 course_like" data-course-user-id="{{ $course->user_id}}"  data-course="{{ $course->id}}"><i class="fa fa-thumbs-up" style="color:#FEC681; text-shadow: 0 3px 5px black" aria-hidden="true"></i> @lang('website.profile.liked')</a>
                                @else
                                 <a  class="btn blue-btn d-block mt-2 course_like" data-course-user-id="{{ $course->user_id}}"  data-course="{{ $course->id }}"> <i class="fa fa-thumbs-up" aria-hidden="true"></i> @lang('website.profile.like') </a>
                                @endif

                            @endif

                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </section>


    <section class="course-main pt-0">
         <div class="container">
            <!-- start reviews -->
            <div class="row">
                 <div class="section-title mt-md-0 mt-5 mb-1">
                    <h2 class="text-blue">@lang('website.common.reviews')</h2>
                </div> 

              <div class="col-md-6"> 
                <!--  -->
                @if($online_transaction || $download_transaction)
                 @if($user_reviews < 1)
                {!! Form::open(['method' => 'POST','route' => ['submit-review'],'class' => 'form-horizontal','id' => 'rating']) !!}

                <div class="mb-3">
                <input type="text" name="course_id" value="{{$course->id}}" hidden>
                <i id="rating-system" data-rating="{{$user_review->rating??4}}"></i>
                <input id="rating_input" name="rating" value="{{$user_review->rating??4}}" type="hidden" class="" min="1" max="5" step="1">
                </div>

                <div class="">
                {!! Form::textarea('comment', old('comment',''), ['class' => 'form-control comment-box', 'placeholder'=> __('website.common.comment'),'id'=>'comment','rows'=>'5','aria-describedby'=>'basic-addon1','data-error-container' => '#error_comment']) !!}
                <span id="comment_validate" style="color: #ff0000 !important;"> </span>

                @if($errors->has('comment'))
                <strong for="comment" class="help-block error">{{ $errors->first('comment') }}</strong>
                @endif
                </div>

                <button type="submit" class="btn dark-btn border-0" style="margin-bottom: 20px;">@lang('buttons.submit')</button>
                <hr>

                {!! Form::close() !!}
                @endif
              @endif
                <!--  -->

                
                    @if(count($reviews))
                    @foreach($reviews as $review)
                    <div class="verified_customer_section mb-4">
                    <div class="image_review">
                       <div class="customer_image">
                            @if(isset($review->user) && $review->user->getMedia('profile_picture')->count() > 0 && file_exists($review->user->getFirstMedia('profile_picture')->getPath()))
                            <img src="{{ $review->user->getFirstMedia('profile_picture')->getFullUrl() }}" alt="" class="img-fluid course-detail-img" width="100">
                            @else
                            <img src="{{asset(config('constants.NO_IMAGE_URL')) }}" alt="" class="img-fluid course-detail-img">
                            @endif
                       </div>

                        <div class="customer_name_review_status">
                            <div class="customer_name">{{$review->user->first_name??''}} {{$review->user->last_name??''}}</div>
                            <div class="customer_review">
                                <i class="my-rating-4" data-rating="{{$review->rating??0}}"></i>
                            </div>
                        </div>
                    </div>

                    <div class="customer_comment">
                        {{$review->comment??''}} 
                    </div>
                    </div>
                   @endforeach
                   @else
                   <div>@lang('website.common.no_reviews')</div>
                   @endif

                
              </div>

           

            </div>  
            <!-- end reviews -->
         </div>   
    </section> <br><br>
    </div>
     <div id="for_loading" style="display:none">
          <img src="{{asset('web_assets/frontend/images/loader.gif')}}">
      </div>  

      <div class="modal fade" id="videoModel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content" style="background-color:transparent;">
                <button class="close" type="button" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true"><img src="{{ asset('web_assets/frontend')}}/images/close-icon.svg" alt=""></span>
                </button>
                <div class="modal-body p-0" id="video_body">
                   <!--  -->

                   <!--  -->
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="fileModel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content" style="background-color:transparent;">
                <button class="close" type="button" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true"><img src="{{ asset('web_assets/frontend')}}/images/close-icon.svg" alt=""></span>
                </button>
                <div class="modal-body" id="file_body">
                   <!--  -->

                   <!--  -->
                </div>
            </div>
        </div>
    </div>


  <div class="modal fade" id="terms_online_purchase" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <button class="close" type="button" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true"><img src="{{ asset('web_assets/frontend')}}/images/close-icon.svg" alt=""></span>
                </button>
                <div class="modal-body py-5 px-4 " id="plan_model_body">
                     <div class="custom-control custom-checkbox small">
                        <input type="checkbox" class="custom-control-input" id="online_terms" name="terms" value="1">
                    
                    {!! __('website.course.terms_purchase_notice', ['terms' => '<a href="'.route('terms').'" style="color: #F98246;" target="_blank">'.__('website.nav.terms').'</a>']) !!}
                    <div id="online_disabled">
                         <a class="btn dark-btn d-block disabled">@lang('website.actions.purchase_to_take_online')</a>
                    </div>
                    <div id="online_link" style="display: none;">
                        <?php

                            $encoded_course_id = \Crypt::encryptString($course->id);
                            $encoded_lesson_type = \Crypt::encryptString('online');
                        ?>
                         <a href="{{route('course-payment')}}?cD={{$encoded_course_id}}&tY={{$encoded_lesson_type}}" class="btn dark-btn d-block mt-2">@lang('website.actions.purchase_to_take_online')</a>
                    </div>

                   
                    </div>
                </div>
            </div>
        </div>
    </div>  


    <div class="modal fade" id="terms_download_purchase" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <button class="close" type="button" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true"><img src="{{ asset('web_assets/frontend')}}/images/close-icon.svg" alt=""></span>
                </button>
                <div class="modal-body py-5 px-4 " id="plan_model_body">
                    <div class="custom-control custom-checkbox small">
                        <input type="checkbox" class="custom-control-input" id="download_terms" name="terms" value="1">
                    
                    {!! __('website.course.terms_purchase_notice', ['terms' => '<a href="'.route('terms').'" style="color: #F98246;" target="_blank">'.__('website.nav.terms').'</a>']) !!}
                    <div id="download_disabled">
                         <a class="btn blue-btn d-block disabled">@lang('website.actions.purchase_to_download')</a>
                    </div>
                    <div id="download_link" style="display: none;">
                        <?php

                            $encoded_course_id = \Crypt::encryptString($course->id);
                            $encoded_lesson_type = \Crypt::encryptString('download');
                        ?>

                         <a href="{{route('course-payment')}}?cD={{$encoded_course_id}}&tY={{$encoded_lesson_type}}" class="btn blue-btn d-block">@lang('website.actions.purchase_to_download')</a>
                    </div>
                    
                     </div>
                </div>
            </div>
        </div>
    </div>      
    

@endsection

@section('styles')

<link href="{{ asset('web_assets/frontend/star-rating-svg/star-rating-svg.css') }}" rel="stylesheet">
<!-- Custom styles for this page -->
 <style type="text/css">
    .error{
      color:#ff0000 !important;
    }
    .comment-box{
        border-radius: 10px;
    }
    .loading_ajx_bg {
                background-color: #ffffff;
                opacity: 0.1;
                z-index: -5 !important;
                position: relative;
        }

        div#for_loading {
            position: absolute;
            top: 70%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        div#for_loading img {
            width: 73px;
        }


        div#fileModel div#file_body iframe {
            width: 100%;
            height: 700px;
        }



        div#fileModel .modal-dialog {
            max-width: 90%;
            margin: 1.75rem auto;
        }


        div#fileModel div#file_body {
            padding: 0;
        }

        .list-inline {
            margin-top: 10px;
        }
        .customer_comment {
          margin-bottom: 12px;  

        }

        .my-rating-4 .jq-star {
            cursor: default;
        }


 </style>
@endsection 

@section('scripts')
<link rel="stylesheet" href="{{ asset('plyr/plyr.css') }}" />
<script src="{{ asset('plyr/plyr.polyfilled.js') }}"></script>


<script src="{{ asset('web_assets/frontend/star-rating-svg/star-rating-svg.js') }}"></script>


<script type="text/javascript">
 

jQuery(document).ready(function(){


    $("#online_terms").click(function() {
        if($(this).prop('checked')==true){
             $("#online_disabled").hide();
             $("#online_link").show();
        }else{
            $("#online_disabled").show();
             $("#online_link").hide();
        }
    });

    $("#download_terms").click(function() {
        if($(this).prop('checked')==true){
             $("#download_disabled").hide();
             $("#download_link").show();
        }else{
            $("#download_disabled").show();
             $("#download_link").hide();
        }
    });
    //

    $('#videoModel').on('hidden.bs.modal', function () {
        //background player kill
        var container1 = document.querySelector(".video_container");
        mainVideo1 = container1.querySelector("video");
        mainVideo1.pause();
    });

    $(".my-rating-4").starRating({
        totalStars: 5,
        strokeColor: '#efc273',
        activeColor: '#ffa12f',
        starShape: 'rounded',
        starSize: 20,
        useGradient: false,
        readOnly: true

    });

    $("#rating-system").starRating({
        totalStars: 5,
        strokeColor: '#ffd333',
        activeColor: '#ffa12f',
        starShape: 'rounded',
        starSize: 20,
        useGradient: false,
        disableAfterRate:false,
        minRating: 1,
        useFullStars: true,
        callback: function(currentRating, $el){
            $('#rating_input').val(currentRating);
            //alert(currentRating);
        }
        //readOnly: true

    });   
     
   
jQuery('#rating').validate({
    rules: {
        comment: {
            required: true,
        },
        rating: {
            required: true,
        }
       
    }
    ,
 errorPlacement: function (error, element) {
        var name = $(element).attr("id");
       error.appendTo($("#" + name + "_validate"));
    },
});
});


function showVideoPreview(){
     $('#video_body').html('');
     $('.course-details-main').addClass('loading_ajx_bg');
     $('#for_loading').show();
    jQuery.post("{{route('showVideoPreview')}}",{course_id:'{{$course->id}}'}, function(response){
        if(response.status){
             $('#video_body').html(response.html);
            $('#videoModel').modal('show');
        }
        $('.course-details-main').removeClass('loading_ajx_bg');
        $('#for_loading').hide();
        
    });
   
}

function showLessonVideo(lesson_id){
    $('#video_body').html('');
    $('.course-details-main').addClass('loading_ajx_bg');
    $('#for_loading').show();
    jQuery.post("{{route('showLessonVideo')}}",{course_id:'{{$course->id}}',lesson_id:lesson_id}, function(response){
        if(response.status){
             $('#video_body').html(response.html);
            $('#videoModel').modal('show');
        }else{

            toastr.error(response.message, "",{
              "positionClass": "toast-top-right",
              //"progressBar": true,
              "closeButton": true,
            });
            
        }

        $('.course-details-main').removeClass('loading_ajx_bg');
        $('#for_loading').hide();
        
    });
}


function showLessonFile(lesson_id){
    $('#file_body').html('');
    $('.course-details-main').addClass('loading_ajx_bg');
    $('#for_loading').show();
    jQuery.post("{{route('showLessonFile')}}",{course_id:'{{$course->id}}',lesson_id:lesson_id}, function(response){
        if(response.status){
            $('#file_body').html(response.html);
            $('#fileModel').modal('show');
        }else{

            toastr.error(response.message, "",{
              "positionClass": "toast-top-right",
              //"progressBar": true,
              "closeButton": true,
            });
            
        }

        $('.course-details-main').removeClass('loading_ajx_bg');
        $('#for_loading').hide();
        
    });
}

function showLessonFileDownload(lesson_id){
    $('#file_body').html('');
    $('.course-details-main').addClass('loading_ajx_bg');
    $('#for_loading').show();
    jQuery.post("{{route('showLessonFileDownload')}}",{course_id:'{{$course->id}}',lesson_id:lesson_id}, function(response){
        if(response.status){
           console.log(response.html);
           //$('#lesson_file_'+lesson_id).html('<a href="'+response.html+'" download><i class="fa fa-download"></i></a>');
           $('#lesson_file_'+lesson_id).html('<form method="get" action="'+response.html+'"><button type="submit">{{ __('buttons.download') }}</button></form>');
    
        }else{

            toastr.error(response.message, "",{
              "positionClass": "toast-top-right",
              //"progressBar": true,
              "closeButton": true,
            });
            
        }

        $('.course-details-main').removeClass('loading_ajx_bg');
        $('#for_loading').hide();
        
    });
}



// for coupon code


   jQuery(document).ready(function(){

        $('#subscribe-btn').on('click', function(event){
            $('#coupon_code_apply').val('');
            var coupon_code = $('#coupon_code').val();
            var coupon_Amount = "{{$course->online_price??0}}";
            var download_price = "{{$course->download_price??0}}";
            var course_id = "{{$course->id??0}}";


            if(coupon_code!=""){

                $.ajax({
                    url: "{{ route('verifyCoupon') }}",
                    method: 'POST',
                    data: {
                        coupon_code:coupon_code,
                        amount:coupon_Amount,
                        download_price:download_price,
                        course_id:course_id,
                    },
                    success: function(response) {
                       if(response.coupon_id){
                        $('#coupon_code_apply').val(coupon_code);
                        $('#coupon-error').hide();
                        $('#coupon-applied').text(response.message);
                        //$('#discount_value').val(response.discount_value);
                        //$('#coupon_id').val(response.coupon_id);
                        //$('#order_total').val(response.order_total);
                        $('#coupon_code').prop('readOnly', true);
                        $('#subscribe-btn').prop('disabled', true);
                        $('#coupon-applied').show();
                       }
                       else{
                        $('#coupon-applied').hide();
                        $('#coupon-error').text(response.message);
                        $('#coupon-error').show();
                       }
                    }
                });
            }else{
                 $('#coupon-applied').hide();
                 $('#coupon-error').text('Please enter promo code');
                 $('#coupon-error').show();
            }
            
        });

    });



// for course like

jQuery(document).ready(function(){
    $('.course_like').click(function(){
        var course_id = $(this).data('course');
        var course_user_id = $(this).data('course-user-id');
            if(course_id!=""){
                $.ajax({
                    url: "{{ route('course-like') }}",
                    method: 'POST',
                    data: {
                        course_id:course_id,
                        course_user_id:course_user_id,
                    },
                    success: function(response) {
                       if(response.is_like =="1"){
                        $('.course_like').html('<i class="fa fa-thumbs-up" style="color:#FEC681; text-shadow: 0 3px 5px black" aria-hidden="true"></i> {{ __('website.profile.liked') }}');
                       }
                       else{
                        $('.course_like').html('<i class="fa fa-thumbs-up"></i> {{ __('website.profile.like') }}');
                       }
                    }
                });
            }

    })
});


</script>
@endsection
