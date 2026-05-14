@extends('frontend.layouts.app')
@section('content')
   
    <section class="inner-banner">
        <div class="container">
            <h1>@lang('website.common.course_builder')</h1>
        </div>
    </section>

    <section class="course-builder-main over-banner pt-0">
        <div class="container">
            <div class="box-with-shadow">
                <div class="py-5 px-3 px-md-5">
                    <div class="section-title title-with-btn mb-5">
                        <h2 class="text-blue mb-3 mb-md-0">@lang('website.lesson.course_overview')</h2>
                        <div class="text-md-end">
                           
                        </div>
                    </div>

                 {!! Form::open(['method' => 'POST', 'files'=>true, 'route' => ['submit-lesson'], 'class' => 'form-horizontal', 'id' => 'lesson']) !!}
                  @csrf
                   <div class="add-more-box mb-4">
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-3">
                                <h2 class="form-label text-orange">@lang('website.common.section')</h2>
                            </div>
                            {!! Form::text('section_title', old('section_title',isset($section->title)?$section->title:''), ['class' => 'form-control video', 'placeholder' => 'section_title','id'=>'section_title']) !!}
                            @if($errors->has('section_title'))
                             <strong for="section_title" class="help-block">{{ $errors->first('section_title') }}</strong>
                            @endif

                        </div>
                    </div>

                    <input type="text" name="course_id" value="{{$section->course_id}}" hidden>
                    <input type="text" name="section_id" value="{{$section->id}}" hidden>
                   
                    <div class="p-4 border-1" style="border:1px solid #2c6a96;">
                        <div>
                            <h3 class="text-blue mb-2" style="margin-left: 30px;">@lang('website.lesson.lessons')</h3>
                        </div>
                        <div class="course-builder-inner" id="container">
                            <!--  -->
                            @if(count($lessons) > 0)
                            @foreach($lessons as $key=> $lesson)
                            <div class="add-more-box mb-4  remove_field">
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between mb-3">
                                        <label class="form-label">@lang('website.lesson.enter_lesson_title')</label>
                                        <a href="javascript:;" class="delete"><img src="{{ asset('web_assets/frontend')}}/images/delete-box.svg" alt=""></a>
                                    </div>

                                     {!! Form::text('title[]', old('title',$lesson->title), ['class' => 'form-control', 'placeholder' => __('website.lesson.enter_lesson_title'),'id'=>'title']) !!}

                                    {!! Form::hidden('lesson_ids[]', old('id',$lesson->id)) !!}

                                    <div class="form-group position-relative my-3">
                                        <div class="input-group custom-file-button">
                                              <label class="input-group-text" onclick="$('#file_div_{{$key}}').show(); $(this).hide();">@lang('website.common.browse')</label>
                                            <div style="display:none;" id="file_div_{{$key}}" class="input-group custom-file-button">
                                                <label class="input-group-text" for="video_{{$key}}">@lang('website.common.browse')</label>
                                            <input  type="file"  data-id="video_{{$key}}" id="video_{{$key}}" class="upload video_input"   name="lesson_file[]"  accept="video/mp4,audio/*,application/pdf,application/zip,application/x-zip-compressed">
                                            </div>
                                            
                                            
                                        </div>
                                        <div style="color:#D57349;font-weight: 700;">@lang('website.lesson.valid_file_types')</div>

                                        <!-- <input class="form-control" placeholder="Choose File" readonly="true">
                                        <div class="fileUpload">
                                            <span>Browse</span>
                                            <input id="videoInput" type="file"  data-id="video_{{$key}}" class="upload video_input"   name="lesson_file[]">
                                        </div> -->
                                        <input type="hidden" name="duration[]" value="{{$lesson->duration}}"  id="video_{{$key}}">
                                    </div>

                                    @if(isset($lesson) && isset($lesson->url)  &&  \Storage::disk('s3')->exists($lesson->url))
                                    <?php

                                        $video_url = \Storage::disk('s3')->url($lesson->url);
                                    ?>
                                    <div class="img-thumb-with-close">
                                        <?php if($lesson->file_type=="video" || $lesson->file_extension=="mp3"){ ?>
                                        <video height="200" width="250" controls>
                                            <source src="{{ $video_url}}" type="" poster="{{$poster_image_url}}">
                                        </video>
                                    <?php }else{ ?>
                                        <a href="{{$video_url}}" target="_blank">@lang('website.lesson.view_file')</a>
                                        <!-- <iframe src="{{ $video_url}}" title="description"></iframe> -->
                                    <?php } ?>
                                    </div>
                                    @endif

                                </div>
                            </div>
                            @endforeach
                            @else

                            <!--  -->

                            <div class="add-more-box mb-4  remove_field">
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between mb-3">
                                        <label class="form-label">@lang('website.lesson.enter_lesson_title')</label>
                                        <a href="javascript:;" class="delete"><img src="{{ asset('web_assets/frontend')}}/images/delete-box.svg" alt=""></a>
                                    </div>
                                    {!! Form::text('title[]', old('title',''), ['class' => 'form-control', 'placeholder' => __('website.lesson.enter_lesson_title'),'id'=>'title']) !!}

                                    <div class="form-group position-relative my-3">
                                        <!--  -->
                                        <div class="input-group custom-file-button">
                                            <label class="input-group-text" for="vvideo_0">@lang('website.common.browse')</label>
                                             <input type="file" class="upload video_input" name="lesson_file[]"  id="vvideo_0" data-id="vvideo_0"  accept="video/mp4,audio/*,application/pdf,application/zip,application/x-zip-compressed">
                                        </div>
                                        <div style="color:#D57349;font-weight: 700;">@lang('website.lesson.valid_file_types')</div>
                                        <!--  -->
                                       <!--  <input class="form-control" placeholder="Choose File" readonly="true">
                                        <div class="fileUpload">
                                            <span>Browse</span>
                                            <input id="uploadBtn" type="file" class="upload video_input" name="lesson_file[]"  data-id="vvideo_0">

                                        </div> -->
                                             <input type="hidden" name="duration[]"  id="vvideo_0">
                                    </div>
                                </div>
                            </div> 
                            @endif
                        </div>
                        <div class="text-center">
                            <input value="1" type="hidden" id="add_more_value">
                            <a href="javascript:;" class="btn blue2-btn md-btn mt-0" id="addButton"><i class="fa fa-plus-circle" aria-hidden="true"></i> @lang('website.lesson.add_lesson')</a>
                        </div>
                    </div>
                    <div class="text-end">
                        <button type="submit" class="btn dark-btn border-0">@lang('buttons.save')</button>
                         <a href="{{route('sections',[$section->course_id])}}" class="btn blue-btn md-btn">@lang('buttons.back')</a>
                    </div>
                    
                  {!! Form::close() !!}
                </div>
            </div>
        </div>
    </section>
   
     <div id="for_loading" style="display:none">
          <img src="{{asset('web_assets/frontend/images/loader.gif')}}">
      </div>  
@endsection


@section('styles')

<!-- Custom styles for this page -->
 <style type="text/css">
    .error{
      color:#ff0000 !important;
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
 </style>

@endsection  

@section('scripts')

<script type="text/javascript" src="{{ asset('js/jquery-validation/dist/jquery.validate.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('js/jquery-validation/dist/additional-methods.min.js') }}"></script>

<script type="text/javascript">
jQuery(document).ready(function(){

    jQuery('#lesson').validate({
        rules: {
            'title[]': {
                required: true
            },

            section_title: {
                required: true
            }                 
        }

    });

    $('#lesson').submit(function(e) {
        if($('#lesson').valid()){
            $('.course-builder-main').addClass('loading_ajx_bg');
            $('#for_loading').show();
        }
        
     });
});


$(document).ready(function() {
    // Add new elements dynamically
    $('#addButton').on('click', function() {

        var add_more_value = $('#add_more_value').val();
        $('#add_more_value').val(parseInt(add_more_value)+1);

var newItem = '<div class="add-more-box mb-4 remove_field">'+
                '<div class="mb-3">'+
                    '<div class="d-flex justify-content-between mb-3">'+
                        '<label class="form-label">{{ __('website.lesson.enter_lesson_title') }}</label>'+
                        '<a href="javascript:;" class="deletes"><img src="{{ asset('web_assets/frontend')}}/images/delete-box.svg" alt=""></a>'+
                    '</div>'+
                    '{!! Form::text('title[]', old('title',''), ['class' => 'form-control', 'placeholder' => __('website.lesson.enter_lesson_title'),'id'=>'title']) !!}'+

                    '<div class="form-group position-relative my-3">'+
                    '<div class="input-group custom-file-button">'+
                    '<label class="input-group-text" for="vvideo_'+add_more_value+'">{{ __('website.common.browse') }}</label>'+
                            '<input  type="file" class="upload video_input" data-id="vvideo_'+add_more_value+'" name="lesson_file[]" id="vvideo_'+add_more_value+'"  accept="video/mp4,audio/*,application/pdf,application/zip,application/x-zip-compressed"></div>'+
                        '<div style="color:#D57349;font-weight: 700;">{{ __('website.lesson.valid_file_types') }}</div><input type="hidden" name="duration[]" id="vvideo_'+add_more_value+'">'+
                    '</div>'+

                   
                '</div>'+
            '</div>';

        $('#container').append(newItem);
        getformatDuration();
    });
});

// for delete edit field
$('#container').on('click','.delete', function() {
    if (confirm(@json(__('website.js.confirm_delete_lesson')))) {
        $(this).closest('.remove_field').remove();
    } else {
        // If user cancels, do nothing
    }  

});

// for delete new field
$('#container').on('click','.deletes', function() {
    $(this).closest('.remove_field').remove();
});



$(document).ready(function() {

    getformatDuration();

});


    function getformatDuration() {
    $('.video_input').change(function() {
        var file = this.files[0];
        if (file) {
            var video = document.createElement('video');
            video.preload = 'metadata';

            var dataId = $(this).attr('data-id'); // Get data-id attribute value
            var targetElement = $('#' + dataId); // Get target element by ID

            video.onloadedmetadata = function() {
                window.URL.revokeObjectURL(video.src);
                var duration = video.duration;
               // var formattedDuration = formatDuration(duration);
                targetElement.val(duration); // Set duration in the target element

            };

            video.src = URL.createObjectURL(file);
        }
    });
}

    function formatDuration(seconds) {
        var minutes = Math.floor(seconds / 60);
        var remainingSeconds = Math.round(seconds % 60);
        return minutes + ' minutes ' + remainingSeconds + ' seconds';
    }


</script>

@endsection
