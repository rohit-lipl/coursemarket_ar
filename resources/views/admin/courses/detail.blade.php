
 @extends('admin.layouts.app')
 @section('content')
 @section('styles')
 <style type="text/css">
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
 </style>
 @endsection

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <div class="d-flex align-items-center justify-content-between mb-5">
                        <h3 class="text-blue m-0">Course Details</h3>
                        <div>
                            <a href="{{route('admin.admin-courses.index')}}" class="btn dark-btn mt-0 small-btn">Back</a>
                        </div>
                    </div>

                    <div class="admin-wrapper">
                        <div class="custom-form">
                           
                                <div class="row">
                                    <div class="col-xl-6 col-lg-6">
                                        <div class="mb-3 {{$errors->has('title') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                                        <label class="form-label">Course Name</label>
                                        {!! Form::text('title', old('title',isset($course->title)?$course->title:''), ['class' => 'form-control','readonly'=>'true']) !!}
                                         @if($errors->has('title'))
                                        <strong for="title" class="help-block">{{ $errors->first('title') }}</strong>
                                        @endif
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6">
                                        <div class="mb-3 {{$errors->has('category') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                                        <label class="form-label">Category</label>
                                        {!! Form::text('category', old('category',isset($course->category->title)?$course->category->title:''), ['class' => 'form-control','readonly'=>'true']) !!}
                                        @if($errors->has('category'))
                                        <strong for="category" class="help-block">{{ $errors->first('category') }}</strong>
                                        @endif
                                        </div>
                                    </div> 
                                </div> 
                                <div class="row"> 
                                    <div class="col-xl-6 col-lg-6">
                                        <div class="mb-3 {{$errors->has('subcategory') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                                        <label class="form-label">Sub Category</label>
                                        {!! Form::text('subcategory', old('subcategory',isset($course->subcategory->title)?$course->subcategory->title:''), ['class' => 'form-control', 'autocomplete' => 'off','readonly'=>'true']) !!}    
                                        @if($errors->has('subcategory'))
                                        <strong for="subcategory" class="help-block">{{ $errors->first('subcategory') }}</strong>
                                        @endif
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6">
                                        <div class="mb-3 {{$errors->has('online_price') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                                        <label class="form-label">Online Price</label>
                                        {!! Form::text('online_price',old('online_price',isset($course->online_price)?$course->online_price:''), ['class' => 'form-control autoFillOff','readonly'=>'true']) !!}
                                        @if($errors->has('online_price'))
                                        <strong for="online_price" class="help-block">{{ $errors->first('online_price') }}</strong>
                                        @endif    
                                        </div>
                                    </div>
                                </div>
                                <div class="row"> 
                                    <div class="col-xl-6 col-lg-6">
                                        <div class="mb-3 {{$errors->has('download_price') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                                        <label class="form-label">Download Price</label>
                                        {!! Form::text('download_price', old('download_price',isset($course->download_price)?$course->download_price:''), ['class' => 'form-control', 'autocomplete' => 'off','readonly'=>'true']) !!}    
                                        @if($errors->has('download_price'))
                                        <strong for="download_price" class="help-block">{{ $errors->first('download_price') }}</strong>
                                        @endif
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6">
                                        <div class="mb-3 {{$errors->has('old_price') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                                        <label class="form-label">Old Price</label>
                                        {!! Form::text('old_price',old('old_price',isset($course->old_price)?$course->old_price:''), ['class' => 'form-control autoFillOff','readonly'=>'true']) !!}
                                        @if($errors->has('old_price'))
                                        <strong for="old_price" class="help-block">{{ $errors->first('old_price') }}</strong>
                                        @endif    
                                        </div>
                                    </div>
                                </div> 

                                <div class="row"> 
                                    <div class="col-xl-12 col-lg-6">
                                        <div class="mb-3 {{$errors->has('description') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                                        <label class="form-label">Description</label>
                                        {!! Form::textarea('description', old('description',isset($course->description)?$course->description:''), ['class' => 'form-control', 'autocomplete' => 'off','rows'=>'5','readonly'=>'true']) !!}    
                                        @if($errors->has('description'))
                                        <strong for="description" class="help-block">{{ $errors->first('description') }}</strong>
                                        @endif
                                        </div>
                                    </div>   
                                </div> 

                          
                                <div class="row"> 
                                    <div class="col-xl-6 col-lg-6">
                                      <label class="form-label">Course Preview Image</label>
                                        <div class="mb-5">
                                        @if(isset($course) && $poster_image_url)
                                         <img src="{{ $poster_image_url }}" alt=""  width="325">
                                         @endif
                                        </div>
                                    </div> 
                                    <div class="col-xl-6 col-lg-6">
                                      <label class="form-label">Course Video</label>
                                        <div class="mb-5">
                                             @if(isset($course) && $preview_video_url)
                                             <video height="200" width="250" controls>
                                                <source src="{{ $preview_video_url}}" type="">
                                            </video>
                                             @endif
                                        </div>
                                    </div> 
                                </div>     
                          
                        </div>
                    </div>

                    <!--  -->
                    <section class="course-main">
                        <div id="accordion">
                              @if(count($course->sections))
                            @foreach($course->sections as $key=> $section)
                            <?php
                                $lessons = \App\Models\Lesson::where(['section_id'=>$section->id])->get();
                            ?>
                            <div class="card accordion-item">
                                <div class="card-header p-0" id="heading_{{$key}}">
                                    <h5 class="accordion-header mb-0">
                                        <button class="accordion-button" data-toggle="collapse" data-target="#collapse_{{$key}}" aria-expanded="true" aria-controls="collapse_{{$key}}">
                                            <span>{{$key+1}}</span> {{$section->title??''}} <small>{{count($lessons)}} Lectures</small>
                            
                                        </button>
                                    </h5>
                                </div>

                                <div id="collapse_{{$key}}" class="collapse show" aria-labelledby="heading_{{$key}}" data-parent="#accordion">
                                    <div class="accordion-body card-body">
                                        <div class="accordion-body">
                                    @foreach($lessons  as $lesson_key=> $lesson)
                                    <div class="Lesson-row">
                                        <h4><span>{{$lesson_key+1}}</span>{{$lesson->title??''}}</h4>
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

                                        <a href="javascript:;" onclick="showLessonFile('{{$lesson->id}}')" ><i class="fa fa-file-o" title="{{ isset($lesson->file_extension) ? $lesson->file_extension : '' }}" ></i></a>

                                        @else
                                         <a  href="{{route('clickToDownload')}}?cD={{$encoded_course_id}}&lD={{$encoded_lesson_id}}"><i class="fa fa-file-o" title="{{ isset($lesson->file_extension) ? $lesson->file_extension : '' }}"></i></a>
                                        @endif
                                       
                                    <?php } ?>
                                    
                                        <!-- <div id="lesson_file_{{$lesson->id}}"></div> -->
                                        @endif
                                        </div>

                                        <p>{{secTomin($lesson->duration??0)}}</p>
                                    </div>
                                    @endforeach
                                </div>
                                </div>
                            </div>
                            @endforeach
                            @endif

                            
                        </div>
                    </section>
                    <!--  -->
                </div>

    <div id="for_loading" style="display:none">
          <img src="{{asset('web_assets/frontend/images/loader.gif')}}">
    </div>  

      <div class="modal fade" id="videoModel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content" style="background-color:transparent;">
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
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
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true"><img src="{{ asset('web_assets/frontend')}}/images/close-icon.svg" alt=""></span>
                </button>
                <div class="modal-body p-0" id="file_body">
                   <!--  -->

                   <!--  -->
                </div>
            </div>
        </div>
    </div>

@endsection 

@section('scripts')
<script type="text/javascript">
    
     $('#videoModel').on('hidden.bs.modal', function () {
        //background player kill
        var container1 = document.querySelector(".video_container");
        mainVideo1 = container1.querySelector("video");
        mainVideo1.pause();
    });

    function showLessonVideo(lesson_id){
    $('#video_body').html('');
    $('.container-fluid').addClass('loading_ajx_bg');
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

        $('.container-fluid').removeClass('loading_ajx_bg');
        $('#for_loading').hide();
        
    });
}

function showLessonFile(lesson_id){
    $('#file_body').html('');
    $('.container-fluid').addClass('loading_ajx_bg');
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

        $('.container-fluid').removeClass('loading_ajx_bg');
        $('#for_loading').hide();
        
    });
}

</script>
            @endsection

 

           