
 @extends('admin.layouts.app')
 @section('content')

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <div class="d-flex align-items-center justify-content-between mb-5">
                        <h3 class="text-blue m-0">Banner  {{ isset($banner->id)?'Edit':'Add' }}</h3>
                    </div>

                    <div class="admin-wrapper">
                        <div class="custom-form">
                            {!! Form::open(['method' => 'POST', 'url' => isset($banner->id)?route('admin.banners.update',[$banner->id]):route('admin.banners.store'),'class' => 'form-horizontal','id' => 'frmbanners','files' => true]) !!}
                            @csrf
                            @if(isset($banner->id))
                            @method('PUT')
                            @endif

                              <!-- <div class="row"> 
                                    <div class="col-xl-10 col-lg-6">
                                        <div class="mb-3 {{$errors->has('course_id') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                                        <label class="form-label">@lang('admin.course')</label>
                                        {!! Form::select('course_id',$courses??[],old('course_id',isset($banner->course_id)?$banner->course_id:''), array('class' => 'form-control','id'=>'course_id')) !!}
                                        @if($errors->has('course_id'))
                                        <strong for="course_id" class="help-block">{{ $errors->first('course_id') }}</strong>
                                        @endif  
                                        <span id="course_id_validate"> </span>  
                                        </div>
                                    </div>
                                </div> -->

                                <div class="row"> 
                                    <div class="col-xl-10 col-lg-6">
                                        <div class="mb-3 {{$errors->has('title') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                                        <label class="form-label">Title <span style="color:red">*</span></label>
                                        {!! Form::text('title', old('title',isset($banner->title)?$banner->title:''), ['class' => 'form-control', 'placeholder' => 'Enter title','rows'=>'4','id'=>'title']) !!}
                                         @if($errors->has('title'))
                                        <strong for="title" class="help-block">{{ $errors->first('title') }}</strong>
                                        @endif
                                         <span id="title_validate"> </span>  
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-xl-10 col-lg-6">
                                        <div class="mb-3 {{$errors->has('sub_title') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                                        <label class="form-label">Sub Title <span style="color:red">*</span></label>
                                        {!! Form::textarea('sub_title', old('sub_title',isset($banner->sub_title)?$banner->sub_title:''), ['class' => 'form-control','id'=>'sub_title', 'placeholder' => 'Enter Sub Title','rows'=>'6']) !!}
                                        @if($errors->has('sub_title'))
                                        <strong for="sub_title" class="help-block">{{ $errors->first('sub_title') }}</strong>
                                        @endif
                                        <span id="sub_title_validate"> </span>  
                                        </div>
                                    </div> 
                                </div>
                                <div class="row"> 
                                    <div class="col-xl-10 col-lg-6">
                                        <div class="mb-3 {{$errors->has('sub_heading_one') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                                        <label class="form-label">@lang('admin.heading_one')</label>
                                        {!! Form::text('sub_heading_one', old('sub_heading_one',isset($banner->sub_heading_one)?$banner->sub_heading_one:''), ['class' => 'form-control', 'placeholder' => 'Enter Heading One','id'=>'sub_heading_one']) !!}
                                        </div>
                                    </div>
                                </div>
                                <div class="row"> 
                                    <div class="col-xl-10 col-lg-6">
                                        <div class="mb-3 {{$errors->has('sub_heading_two') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                                        <label class="form-label">@lang('admin.heading_two')</label>
                                        {!! Form::text('sub_heading_two', old('sub_heading_two',isset($banner->sub_heading_two)?$banner->sub_heading_two:''), ['class' => 'form-control', 'placeholder' => 'Enter Heading Two','id'=>'sub_heading_two']) !!}
                                        </div>
                                    </div>
                                </div>

                                <div class="row"> 
                                   @php $is_image=0; @endphp
                                    @if(isset($banner) && $banner->getMedia('banner_picture')->count() > 0 && file_exists($banner->getFirstMedia('banner_picture')->getPath()))
                                    @php $is_image=1; @endphp
                                    <div class="col-md-12 form-group">
                                        <div class="col-md-2">
                                            <img class="img-fluid" src="{{ $banner->getFirstMedia('banner_picture')->getFullUrl() }}" width="200">
                                        </div>
                                    </div>
                                    @else
                                    @php $banner_image = \App\Models\Setting::where('option_name', 'banner_image')->first(); @endphp
                                    @if(isset($banner_image) && $banner_image!=''  && \Storage::exists(config('constants.SETTING_IMAGE_URL').$banner_image->option_value))
                                    @php $is_image=1; @endphp
                                    <div class="col-md-12 form-group">
                                        <div class="col-md-2">                        
                                            <img src="{{asset(config('constants.SETTING_IMAGE_URL_GET')).'/'.$banner_image->option_value }}" alt="" class="img-fluid">
                                            </div>
                                        </div>
                                    @endif
                                    @endif
                                    
                                    <div class="col-md-12 form-group {{$errors->has('banner_picture') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                                        <label for="banner_picture" >@lang('admin.banner_image') @if($is_image==0)<span style="color:red">*</span> @endif</label>
                                        <div class="clearfix"></div>
                                        {{ Form::file('banner_picture', ['id'=>'banner_picture']) }}
                                        @if($errors->has('banner_picture'))
                                        <strong for="banner_picture" class="help-block error">{{ $errors->first('banner_picture') }}</strong>
                                        @endif
                                    </div> 
                                     <span id="banner_picture_validate" style="margin-left: 10px;"> </span>

                                </div> 
                                <div class="row"> 
                                   <div class="col-md-12">
                                        <button type="submit" class="btn dark-btn border-0 md-btn">@lang('buttons.save')</button>
                                        <a href="{{route('admin.banners.index')}}"  class="btn btn-secondary md-btn">@lang('buttons.cancel')</a>
                                  </div>
                                </div>     
                            {!! Form::close() !!}
                        </div>
                    </div>
                </div>
            @endsection

            @section('styles')
            <link href="{{ asset('select2/select2.min.css')}}" rel="stylesheet">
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
            <script type="text/javascript">

            
            jQuery(document).ready(function(){

                jQuery('#frmbanners').validate({
                rules: {
                    title: {
                        required: true
                    },
                    sub_title: {
                        required: true,   
                    },
            
                    @if($is_image==0)
                    banner_picture: {
                        required: true,
                        extension: "jpg|jpeg|png|svg"
                    } 
                    @endif

                   },
                   errorPlacement: function (error, element) {
                        var name = $(element).attr("id");
                       error.appendTo($("#"+name+"_validate"));
                    },  

                  });

                $("#course_id").select2({
                placeholder: "Please select Course",
                });

            });
         
            </script>
            @endsection
 

           