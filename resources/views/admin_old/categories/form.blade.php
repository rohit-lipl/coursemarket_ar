@extends('admin.layouts.app')

@section('content')
<div class="container-fluid"> 
    <!-- Page Heading -->
    <h1 class="h3 mb-2 text-gray-800">Categories</h1>
    <!-- Content Row -->
    <div class="card shadow mb-4">
        {!! Form::open(['method' => 'POST', 'route' => isset($category->id)?['admin.categories.update',$category->id]:['admin.categories.store'],'class' => 'form-horizontal','id' => 'frmCategories', 'files' => true]) !!}
        @csrf
        @if(isset($category->id))
        @method('PUT')
        @endif
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">{{ isset($category->id)?'Edit':'Add' }} Category</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">

                    <div class="col-md-12 form-group {{$errors->has('title') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                        <label for="title">Title <span style="color:red">*</span></label>
                        {!! Form::text('title', old('title',isset($category->title)?$category->title:''), ['class' => 'form-control', 'placeholder' => 'Title']) !!}

                        @if($errors->has('title'))
                        <p class="help-block">
                            <strong>{{ $errors->first('title') }}</strong>
                        </p>
                        @endif
                    </div>

                      
                </div>
                
            </div>
        </div>  
        <div class="card-footer">
            <button type="submit" class="btn btn-responsive btn-primary btn-sm">Submit</button>
            <a href="{{route('admin.categories.index')}}"  class="btn btn-responsive btn-danger btn-sm">Cancel</a>
        </div>
        {!! Form::close() !!}
    </div>
</div>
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
        }

    });
});
</script>
@endsection
