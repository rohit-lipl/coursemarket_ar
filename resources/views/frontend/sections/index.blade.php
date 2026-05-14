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
                <div class="py-5 px-4 px-md-5">
                    <div class="section-title title-with-btn mb-5">
                        <h2 class="text-blue mb-3 mb-md-0">@lang('website.course.configure_your_course')</h2>
                        <span class="text-md-end"></span>
                    </div>
                    <div class="course-builder-inner">
                        <div class="course-builder-top-row">
                            <ul class="nav nav-tabs" id="myTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                	 <a class="nav-link " aria-current="page" href="{{route('courses.edit', [$course_id])}}">@lang('website.common.course_details')</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                 <a class="nav-link active" aria-current="page" href="javascript:void(0)">@lang('website.common.course_section')</a>
                                </li>
                            </ul>
                           
						</div>
                          
                        <div class="tab-content" id="myTabContent">
                            <div class="text-center"> 
                                <a href="#" data-bs-toggle="modal" data-bs-target="#logoutModal" class="btn dark-btn md-btn mt-0"><i class="fa fa-plus-circle" aria-hidden="true"></i> @lang('website.course.add_section')</a>
                            </div>
                            <div>
                                <div class="custom-table">
                                    <div class=" mb-4">
                                        <div class="table-responsive">
                                            <table class="table table-striped" id="section_table" width="100%" cellspacing="0">
                                              <thead>
                                                <tr>
                                                    <th scope="col">@lang('website.common.number')</th>
                                                    <th scope="col">@lang('website.common.section')</th>
                                                    <th scope="col">@lang('website.common.lesson')</th>
                                                    <th scope="col">@lang('website.common.action')</th> 
                                                </tr>
                                               </thead>    
                                            </table>
                                        </div>
                                     </div>
                                </div>
                            </div>
                            <div class="text-center"> 
                                {!! Form::open(['method' => 'POST', 'route' => isset($course->id)?['courses.update',$course->id]:['courses.store'],'class' => 'form-horizontal','id' => 'course', 'files' => true]) !!}
                                @csrf
                                @if(isset($course->id))
                                @method('PUT')
                                @endif    
                                @if(isset($course->is_complete) && $course->is_complete > 0)  
                                <button type="submit" name="save" value="1" class="btn blue-btn border-0 md-btn disabled">@lang('website.actions.submit_for_approval')</button>
                                @else
                                <button type="submit" name="save" value="1" class="btn blue-btn border-0 md-btn">@lang('website.actions.submit_for_approval')</button>
                                @endif
                                {!! Form::close() !!}

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
      {!! Form::open(['method' => 'POST', 'files'=>true, 'route' => ['submit-section'], 'class' => 'form-horizontal', 'id' => 'section']) !!}
       @csrf
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <button class="close" type="button" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true"><img src="{{ asset('web_assets/frontend')}}/images/close-icon.svg" alt=""></span>
                </button>
                <div class="modal-body p-4">
                    <div class="section-title mb-3">
                        <h2 class="text-blue">@lang('website.course.add_section')</h2>
                    </div>

                    <div class="mb-1">
                        <input type="text" name="course_id" value="{{$course_id}}" hidden>
                        <label class="form-label">@lang('website.course.enter_section_title') <span style="color:red">*</span></label>
                        <input type="text" name="title" class="form-control" placeholder="{{ __('website.course.enter_section_title') }}">
                    </div>

                    <button type="submit" class="btn dark-btn border-0">@lang('buttons.save')</button>
                </div>
            </div>
        </div>
      {!! Form::close() !!}
    </div>



    <!-- Model For lesson  open -->
     <div class="modal fade" id="ModalLesson" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        {!! Form::open(['method' => 'POST', 'files'=>true, 'route' => ['add-lesson'], 'class' => 'form-horizontal', 'id' => 'lesson']) !!}
        @csrf
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <button class="close" type="button" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true"><img src="{{ asset('web_assets/frontend')}}/images/close-icon.svg" alt=""></span>
                </button>
                <div class="modal-body p-4">
                    <div class="section-title mb-3">
                        <h2 class="text-blue">@lang('website.lesson.add_lesson')</h2>
                    </div>

                    <div class="mb-1">
                        <input type="text" name="course_id" value="{{$course_id}}" hidden>
                        <input type="text" name="section_id"  id="section_id"  hidden>
                        <input type="text" name="section_title"  id="section_title"  hidden>

                        <label class="form-label">@lang('website.lesson.enter_lesson_title') <span style="color:red">*</span></label>
                        <input type="text" name="title[]" class="form-control" placeholder="{{ __('website.lesson.enter_lesson_title') }}">
                    </div>

                    <div class="input-group custom-file-button">
                        <label class="input-group-text" for="vvideo_0">@lang('website.common.browse')</label>
                         <input type="file" class="upload video_input" name="lesson_file[]"  id="vvideo_0" data-id="v_video_0" accept="video/mp4,audio/*,application/pdf,application/zip,application/x-zip-compressed">
                    </div>
                    <div style="color:#D57349;font-weight: 700;">@lang('website.lesson.valid_file_types')</div>
                    <input type="hidden" name="duration[]"  id="v_video_0">
                    <button type="submit" class="btn dark-btn border-0" id="lesson_button">@lang('buttons.save')</button>
                </div>
            </div>
        </div>
      {!! Form::close() !!}
    </div>

    <!-- Model For lesson  close -->




@endsection

 @section('styles')
 <link href="{{ asset('admin-theme/vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">

<!-- Custom styles for this page -->
 <style type="text/css">
    .error{
      color:#ff0000 !important;
    }
 </style>
 <style>
    .dark-btn {
      background-color: #333;
      color: white;
    }
    .loading-icon {
      display: none;
    }
    .btn-disabled {
      pointer-events: none;
      opacity: 0.6;
    }
  </style>

@endsection  

@section('scripts')
<script type="text/javascript" src="{{ asset('js/jquery-validation/dist/jquery.validate.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('js/jquery-validation/dist/additional-methods.min.js') }}"></script>
<script src="{{ asset('admin-theme/vendor/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('admin-theme/vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>


<script type="text/javascript">

    ///
    function getformatDuration() {
        $('.video_input').change(function() {
            //console.log('video_input');
            var file = this.files[0];
            if (file) {
                var video = document.createElement('video');
                video.preload = 'metadata';

                var dataId = $(this).attr('data-id'); // Get data-id attribute value
                var targetElement = $('#' + dataId); // Get target element by ID

                video.onloadedmetadata = function() {
                    window.URL.revokeObjectURL(video.src);
                    var duration = video.duration;
                    //console.log(duration);
                   // var formattedDuration = formatDuration(duration);
                    targetElement.val(duration); // Set duration in the target element

                };

                video.src = URL.createObjectURL(file);
            }
        });
    }
    ////


    function addLesson(section_id,section_title){
        $('#section_id').val(section_id);
        $('#section_title').val(section_title);
        $('#ModalLesson').modal('show');
    }
jQuery(document).ready(function(){

    jQuery('#section').validate({
        rules: {
            title: {
                required: true
            }           
        }

    });


    jQuery('#lesson').validate({
        rules: {
            'title[]': {
                required: true
            },'lesson_file[]': {
                required: true
            }               
        }

    });

    $('#lesson').submit(function(e) {
        if($('#lesson').valid()){
            //$('#lesson_button').prop('disabled', true);


      $('#lesson_button').addClass('btn-disabled');
      var originalContent = $('#lesson_button').html();
      $('#lesson_button').html('<i class="fa fa-refresh fa-spin" aria-hidden="true"></i> Save');
      
      // Simulate a loading process
              // setTimeout(function() {
              //   $('#lesson_button').html(originalContent);
              //   $('#lesson_button').removeClass('btn-disabled');
              // }, 2000); // Change the duration as needed
        }
    });


});
</script>


<script type="text/javascript">
  jQuery(document).ready(function(){
    getSections();
    getformatDuration();
});
 
function getSections(){
    jQuery('#section_table').dataTable().fnDestroy();
    jQuery('#section_table tbody').empty();
    jQuery('#section_table').DataTable({
        processing: false,
        serverSide: true,
        ajax: {
            url: '{{ route('getSections')}}',
            data:{course_id:'{{$course_id}}' },
            method: 'POST'
        },
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            {data: 'title', name: 'title'},
            {data: 'file_count', name: 'file_count'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
        ],
        order: [[0, 'desc']]
    });
}  

</script>

@endsection
