
 @extends('admin.layouts.app')
 @section('content')

            <!-- Begin Page Content -->
                <div class="container-fluid">
                    <div class="d-flex align-items-center justify-content-between mb-5">
                        <h3 class="text-blue m-0">Tag {{ isset($tag->id)?'Edit':'Add' }}  </h3>
                    </div>
                    <div class="admin-wrapper">
                        <div class="custom-form">
                            {!! Form::open(['method' => 'POST', 'url' => isset($tag->id)?route('admin.tags.update',[$tag->id]):route('admin.tags.store'),'class' => 'form-horizontal','id' => 'frmTags']) !!}
                            @csrf
                            @if(isset($tag->id))
                            @method('PUT')
                            @endif
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="col-md-12 form-group {{$errors->has('title') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                                            <label for="title">Title <span style="color:red">*</span></label>
                                            {!! Form::text('title', old('title',isset($tag->title)?$tag->title:''), ['id'=>'title', 'class' => 'form-control', 'placeholder' => 'Title']) !!}
                                            @if($errors->has('title'))
                                            <p class="help-block error">
                                                <strong>{{ $errors->first('title') }}</strong>
                                            </p>
                                            @endif
                                        </div>
                                        
                                    </div>
                                                
                                    <div class="col-md-12">
                                        <button type="submit" class="btn dark-btn border-0 md-btn">@lang('buttons.save')</button>
                                        <a href="{{route('admin.tags.index')}}"  class="btn btn-secondary md-btn">@lang('buttons.cancel')</a>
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

    jQuery('#frmTags').validate({
        rules: {
            title: {
                required: true
            }             
        }

    });
});
</script>
@endsection
 

           