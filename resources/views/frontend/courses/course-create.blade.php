
@php
if(isset($course)){
$select_tags = $course->tags->pluck('id');
}else{
  $select_tags="";  
}
@endphp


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
                    </div>
                    <div class="course-builder-inner">
                        <div class="course-builder-top-row">
                            <ul class="nav nav-tabs" id="myTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                	 <a class="nav-link active" aria-current="page" href="javascript:void(0)">@lang('website.common.course_details')</a>
                                </li>
                                <li class="nav-item" role="presentation">

                                 @if(isset($course->id))  
                                 <a class="nav-link" aria-current="page" href="{{route('sections',[$course->id])}}">@lang('website.common.course_section')</a>
                                   @else
                                 <a class="nav-link" aria-current="page" href="javascript:void(0)">@lang('website.common.course_section')</a>
                                   @endif

                                </li>
                            </ul>
						</div>
                         
                        <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="first" role="tabpanel" aria-labelledby="first-tab">
                                {!! Form::open(['method' => 'POST', 'route' => isset($course->id)?['courses.update',$course->id]:['courses.store'],'class' => 'form-horizontal','id' => 'course', 'files' => true]) !!}
                                @csrf
                                @if(isset($course->id))
                                @method('PUT')
                                @endif    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">@lang('website.course.course_title') <span style="color:red">*</span></label>
                                                {!! Form::text('title', old('title',isset($course->title)?$course->title:''), ['class' => 'form-control', 'placeholder' => __('website.course.enter_title'),'id'=>'title']) !!}
                                                 @if($errors->has('title'))
                                                 <strong for="title" class="help-block">{{ $errors->first('title') }}</strong>
                                                @endif
                                                 <span id="title_validate"> </span>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">@lang('website.common.description') <span style="color:red">*</span></label>
                                                {!! Form::textarea('description', old('description',isset($course->description)?$course->description:''), ['class' => 'form-control', 'placeholder' => __('website.course.enter_description'),'id'=>'description']) !!}
                                                @if($errors->has('description'))
                                                 <strong for="description" class="help-block">{{ $errors->first('description') }}</strong>
                                                @endif
                                                <span id="description_validate"> </span>
                                            </div>
                                        </div>
            
                                        <div class="col-md-6">
                                            <label class="form-label text-center w-100">@lang('website.course.cover_image') <span style="color:red">*</span></label>
                                            <div class="add-plus-btn mb-4">
                                                <label for="input-file2">
                                                @if(isset($course) && $poster_image_url)
                                                <img class="img-fluid" id="poster_image_url" src="{{ $poster_image_url}}"  width="100%">
                                                @else
                                                <img class="img-fluid" id="poster_image_url" src="{{ asset('web_assets/frontend')}}/images/drag-drop.svg" width="80%">
                                                @endif
                                                 <h6>@lang('website.common.browse')</h6>
                                                </label>
                                                {{ Form::file('course_picture', ['accept' => 'image/*','data-error-container'=>'#error_image','class'=>'form-control','id'=>'input-file2', 'onchange'=>"document.getElementById('poster_image_url').src = window.URL.createObjectURL(this.files[0])"]) }}
                                                 @if($errors->has('course_picture'))
                                                 <strong for="course_picture" >{{ $errors->first('course_picture') }}</strong>
                                                 @endif
                                            </div>
                                        </div>
            
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">@lang('website.common.categories') <span style="color:red">*</span></label>
                                                {!! Form::select('category', $categories, old('category',isset($course->category_id)?$course->category_id:''), ['id'=>'category', 'class' => 'form-select form-control']) !!}
                                                @if($errors->has('category'))
                                                 <strong for="category" class="help-block">{{ $errors->first('category') }}</strong>
                                                @endif
                                                 <span id="category_validate"></span>
                                              </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">@lang('website.common.sub_categories')</label>
                                                <select class="form-select form-control" name="subcategory" id="subcategory">
                                                    <option>@lang('website.course.select_sub_categories')</option>
                                                </select>
                                                @if($errors->has('subcategory'))
                                                 <strong for="subcategory" class="help-block">{{ $errors->first('subcategory') }}</strong>
                                                @endif
                                                <span id="subcategory_validate"> </span>
                                              </div>
                                        </div>
            
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">@lang('website.course.add_tag') <span style="color:red">*</span></label>
                                                 {!! Form::select('tag[]', $tags, old('tag',$select_tags??[]), ['id'=>'tag', 'class' => 'form-control','multiple' => true,'data-error-container'=>'#error_tag']) !!}  
                                                @if($errors->has('tag'))
                                                 <strong for="tag" class="help-block">{{ $errors->first('tag') }}</strong>
                                                @endif
                                                <span id="tag_validate"> </span>   
                                         </div> 

                                        </div>
            
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">@lang('website.course.add_preview_video')</label>
                                                <div class="form-group position-relative">
                                                    <!--  -->
                                                    <div class="input-group custom-file-button">
                                                         @if(isset($course->id))

                                                         <label class="input-group-text" for="inputGroupFile1" onclick="$('#file_div').show(); $(this).hide();" >@lang('website.common.browse')</label>
                                                        <div style="display:none;" id="file_div" class="input-group custom-file-button">
                                                        <label class="input-group-text" for="inputGroupFile">@lang('website.common.browse')</label>
                                                        {{ Form::file('course_video', ['accept' => 'video/*','class'=>'upload form-control','id'=>'inputGroupFile']) }}
                                                         </div>
                                                         @else

                                                         <label class="input-group-text" for="inputGroupFile">@lang('website.common.browse')</label>
                                                        {{ Form::file('course_video', ['accept' => 'video/*','class'=>'upload form-control','id'=>'inputGroupFile']) }}

                                                         @endif


                                                    </div>
                                                    <!--  -->

                                                    <!-- <input class="form-control" name="course_video" placeholder="Enter Video" readonly="true">
                                                <div class="fileUpload">
                                                <span>Browse</span>
                                                {{ Form::file('course_video', ['accept' => 'video/*','class'=>'upload form-control','id'=>'uploadBtn']) }}
                                                </div> -->
                                                </div>
                                            </div>
                                             @if(isset($course) && $preview_video_url )
                                             <video width="300" height="200" controls>
                                                <source src="{{ $preview_video_url}}" type="">
                                            </video>
                                             @endif
                                        </div>  
            
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">@lang('website.course.length_of_course') <span style="color:red">*</span></label>
                                                {!! Form::text('length', old('length',isset($course->length)?$course->length:''), ['class' => 'form-control', 'placeholder' => 'HH : MM','id'=>'length']) !!}
                                                @if($errors->has('length'))
                                                 <strong for="length" class="help-block">{{ $errors->first('length') }}</strong>
                                                @endif
                                                <span id="length_validate"> </span>   
                                            </div>
                                        </div>



                                        <div class="col-md-6">
                                            <div class="mb-3">
                                               <label class="form-label">@lang('website.course.old_course_price')</label>
                                                {!! Form::text('old_price', old('old_price',isset($course->old_price)?$course->old_price:''), ['class' => 'form-control', 'placeholder' => 'USD','id'=>'old_price']) !!}
                                                @if($errors->has('old_price'))
                                                 <strong for="online_price" class="help-block">{{ $errors->first('old_price') }}</strong>
                                                @endif
                                                <span id="old_price_validate"> </span>   
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="mb-3">
                                               <label class="form-label">@lang('website.course.online_course_price') <span style="color:red">*</span></label>
                                                {!! Form::text('online_price', old('online_price',isset($course->online_price)?$course->online_price:''), ['class' => 'form-control', 'placeholder' => 'USD','id'=>'online_price']) !!}
                                                @if($errors->has('online_price'))
                                                 <strong for="online_price" class="help-block">{{ $errors->first('online_price') }}</strong>
                                                @endif
                                                <span id="online_price_validate"> </span>   
                                            </div>
                                        </div>


                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">
                                                    <input type="checkbox" value="1" name="is_download" id="is_download" @if(isset($course) && $course->is_download==1) checked @endif > @lang('website.course.downloadable_course_price')
                                                </label> 

                                                <div id="download_price_div" @if(isset($course) && $course->is_download==1) @else style="display:none" @endif >
                                                {!! Form::text('download_price', old('download_price',isset($course->download_price)?$course->download_price:''), ['class' => 'form-control', 'placeholder' => 'USD','id'=>'download_price']) !!}
                                                </div>
                                                @if($errors->has('download_price'))
                                                 <strong for="download_price" class="help-block">{{ $errors->first('download_price') }}</strong>
                                                @endif
                                                 <span id="download_price_validate"> </span>   
                                            </div>
                                        </div>

                                        
                                        <div class="col-md-12 text-center">
                                            <button type="submit" name="save" value="0" class="btn dark-btn border-0 md-btn">@lang('buttons.save')</button>
                                            @if(isset($course->id))
                                            <a  href="{{route('sections',[$course->id])}}" class="btn blue-btn border-0 md-btn">@lang('website.actions.continue')</a>
                                            @else
                                            <a class="btn blue-btn border-0 md-btn disabled">@lang('website.actions.continue')</a>
                                            @endif
                                            
                                            <?php /*
                                             @if(isset($course->is_approved) && $course->is_approved > 0)  
                                             <button type="submit" name="save" value="1" class="btn blue-btn border-0 md-btn disabled">{{ __('website.actions.submit_for_approval') }}</button>
                                             @else
                                             <button type="submit" name="save" value="1" class="btn blue-btn border-0 md-btn">{{ __('website.actions.submit_for_approval') }}</button>
                                             @endif */ ?>
                                        </div>
                                    </div>
                                  {!! Form::close() !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

 @section('styles')
 <link href="{{ asset('select2/select2.min.css')}}" rel="stylesheet">
 <link href="{{ asset('admin-theme/vendor/bootstrap-datetimepicker/css/bootstrap-datetimepicker.min.css')}}" rel="stylesheet">

<!-- Custom styles for this page -->
 <style type="text/css">
    .error{
      color:#ff0000 !important;
    }
 </style>

@endsection             

@section('scripts')


<script type="text/javascript" src="{{ asset('js/jquery-validation/dist/jquery.validate.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('js/jquery-validation/dist/additional-methods.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('select2/select2.min.js') }}"></script>
<script src="{{ asset('admin-theme/vendor/bootstrap-datetimepicker/js/moment.min.js') }}"></script>
<script src="{{ asset('admin-theme/vendor/bootstrap-datetimepicker/js/bootstrap-datetimepicker.js') }}"></script>

<script type="text/javascript">


    // Custom validation method for HH:mm format
$.validator.addMethod("timeFormat", function(value, element) {
    // Regular expression for HH:mm format with range validation
    return this.optional(element) || /^([0-9]|[0-9][0-9]):([0-5][0-9])$/.test(value);
}, @json(__('website.js.time_invalid')));

// Custom validation method to disallow ',' and '"' for price field
$.validator.addMethod("noSpecialChars", function(value, element) {
  return this.optional(element) || !/[,"\']/g.test(value);
}, @json(__('website.js.price_invalid')));

jQuery(document).ready(function(){

    $("#is_download").click(function(){
         if ($(this).prop('checked')==true){ 
            $('#download_price_div').show();
        }else{
            $('#download_price_div').hide();
        }
    });

    jQuery('#course').validate({
        rules: {
            title: {
                required: true
            },  
            description: {
                required: true
            },
            category:{
                required: true
            },
            // subcategory: {
            //     required: true
            // },
            length: {
                required: true,
                timeFormat: true 
            },
            download_price: {
                number: true,
                noSpecialChars:true,
                min:5
            },
            online_price: {
                required: true,
                number: true,
                noSpecialChars:true,
                min:5
            },
            old_price: {
                number: true,
                noSpecialChars:true,
            },
                                         
        },
        errorPlacement: function (error, element) {
                var name = $(element).attr("id");
               error.appendTo($("#" + name + "_validate"));
            },


    });

    // for get subcategoey
 
    jQuery('#category').on('change', function() {
        var category_id = jQuery('#category').val();
        $.post("{{route('course-subcategory')}}", { category_id:category_id, '_token':"{{ csrf_token() }}" }, function(response){
            if(response){
                jQuery('#subcategory').html(response.html);
                <?php if(isset($course->subcategory_id)){ ?>
                    jQuery('#subcategory').val('{{$course->subcategory_id}}');
                <?php } ?>
            }else{
                jQuery('#subcategory').html('');
            }
         });
    }).trigger('change');

  $("#tag").select2({
        multiple: true,
        maximumSelectionLength: 20,
        placeholder: "Please select Tags",
    });

});
</script>
@endsection
