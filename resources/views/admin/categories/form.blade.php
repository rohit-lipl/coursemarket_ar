
 @extends('admin.layouts.app')
 @section('content')

            <!-- Begin Page Content -->
                <div class="container-fluid">
                    <div class="d-flex align-items-center justify-content-between mb-5">
                        <h3 class="text-blue m-0">Category {{ isset($category->id)?'Edit':'Add' }}  </h3>
                    </div>
                    <div class="admin-wrapper">
                        <div class="custom-form">
                            {!! Form::open(['method' => 'POST', 'url' => isset($category->id)?route('admin.categories.update',[$category->id]):route('admin.categories.store'),'class' => 'form-horizontal','id' => 'frmCategories','files' => true]) !!}
                            @csrf
                            @if(isset($category->id))
                            @method('PUT')
                            @endif
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="col-md-12 form-group {{$errors->has('parent_id') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                                        <label for="parent_id" >@lang('admin.parent_category') <span style="color:red"></span></label>
                                        {!! Form::select('parent_id', $categories, old('parent_id',isset($category->parent_id)?$category->parent_id:''), ['id'=>'parent_id', 'class' => 'form-control', 'placeholder' => 'Select Parent category']) !!}

                                        @if($errors->has('parent_id'))
                                        <p class="help-block">
                                            <strong>{{ $errors->first('parent_id') }}</strong>
                                        </p>
                                        @endif
                                    </div>
                                   
                                    <div class="col-md-12 form-group {{$errors->has('title') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                                        <label for="title">Title <span style="color:red">*</span></label>
                                        {!! Form::text('title', old('title',isset($category->title)?$category->title:''), ['id'=>'title', 'class' => 'form-control', 'placeholder' => 'Title']) !!}
                                        @if($errors->has('title'))
                                        <p class="help-block error">
                                            <strong>{{ $errors->first('title') }}</strong>
                                        </p>
                                        @endif
                                        <span id="title_validate"> </span>
                                    </div>
                                    
                                    @php $is_image=0; @endphp
                                    @if(isset($category) && $category->getMedia('category_picture')->count() > 0 && file_exists($category->getFirstMedia('category_picture')->getPath()))
                                    @php $is_image=1; @endphp
                                    <div class="col-md-12 form-group">
                                        <div class="col-md-2">
                                            <img class="img-fluid" src="{{ $category->getFirstMedia('category_picture')->getFullUrl() }}" width="200">
                                        </div>
                                    </div>
                                    @endif
                                    
                                    <div class="col-md-12 form-group {{$errors->has('category_picture') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                                        <label for="category_picture" >@lang('admin.category_image') @if($is_image==0)<span style="color:red"></span> @endif</label>
                                        <div class="clearfix"></div>
                                        {{ Form::file('category_picture', ['id'=>'category_picture']) }}
                                        @if($errors->has('category_picture'))
                                        <strong for="category_picture" class="help-block error">{{ $errors->first('category_picture') }}</strong>
                                        @endif
                                    </div> 
                                     <span id="category_picture_validate" style="margin-left: 10px;"> </span>
                                </div>
                                                
                                <div class="col-md-12">
                                    <button type="submit" class="btn dark-btn border-0 md-btn">@lang('buttons.save')</button>
                                    <a href="{{route('admin.categories.index')}}"  class="btn btn-secondary md-btn">@lang('buttons.cancel')</a>
                                </div>

                            </div>
                           {!! Form::close() !!}
                        </div>
                    </div>
                </div>
            @endsection

 @section('styles')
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


<script type="text/javascript">
jQuery(document).ready(function(){

    jQuery('#frmCategories').validate({
        rules: {
            title: {
                required: true
            }

            // @if($is_image==0)
            // category_picture: {
            //     required: true,
            //     extension: "jpg|jpeg|png|svg"
            // } 
            // @endif

        },
         errorPlacement: function (error, element) {
                var name = $(element).attr("id");
               error.appendTo($("#"+name+"_validate"));
            },  

    });
});
</script>
@endsection
 

           