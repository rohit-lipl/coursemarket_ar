
 @extends('admin.layouts.app')
 @section('content')

            <!-- Begin Page Content -->
                <div class="container-fluid">
                    <div class="d-flex align-items-center justify-content-between mb-5">
                        <h3 class="text-blue m-0">Plan {{ isset($plan->id)?'Edit':'Add' }}  </h3>
                    </div>
                    <div class="admin-wrapper">
                        <div class="custom-form">
                            {!! Form::open(['method' => 'POST', 'url' => isset($plan->id)?route('admin.plans.update',[$plan->id]):route('admin.plans.store'),'class' => 'form-horizontal','id' => 'frmPlans']) !!}
                            @csrf
                            @if(isset($plan->id))
                            @method('PUT')
                            @endif
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="col-md-12 form-group {{$errors->has('name') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                                            <label for="name">Name <span style="color:red">*</span></label>
                                            {!! Form::text('name', old('name',isset($plan->name)?$plan->name:''), ['id'=>'name', 'class' => 'form-control', 'placeholder' => 'Name']) !!}
                                            @if($errors->has('name'))
                                            <p class="help-block error">
                                                <strong>{{ $errors->first('name') }}</strong>
                                            </p>
                                            @endif
                                        </div>
                                    </div>
                                     <div class="col-md-6">
                                        <div class="col-md-12 form-group {{$errors->has('price') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                                            <label for="price">Price <span style="color:red">*</span></label>
                                            {!! Form::text('price', old('price',isset($plan->price)?$plan->price:''), ['id'=>'price', 'class' => 'form-control', 'placeholder' => 'Price']) !!}
                                            @if($errors->has('price'))
                                            <p class="help-block error">
                                                <strong>{{ $errors->first('price') }}</strong>
                                            </p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="col-md-12 form-group {{$errors->has('type') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                                            <label for="type">Type <span style="color:red">*</span></label>
                                            {!! Form::select('type',["month"=>"month","year"=>"year"], old('type',isset($plan->type)?$plan->type:''), ['id'=>'type', 'class' => 'form-control', 'placeholder' => 'type']) !!}
                                            @if($errors->has('type'))
                                            <p class="help-block error">
                                                <strong>{{ $errors->first('type') }}</strong>
                                            </p>
                                            @endif
                                        </div>
                                    </div>


                                   <div class="col-md-6">
                                        <div class="col-md-12 form-group {{$errors->has('course_count') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                                            <label for="course_count">Course Count <span style="color:red"></span></label>
                                            {!! Form::text('course_count', old('course_count',isset($plan->course_count)?$plan->course_count:''), ['id'=>'course_count', 'class' => 'form-control', 'placeholder' => 'Course Count']) !!}
                                            @if($errors->has('course_count'))
                                            <p class="help-block error">
                                                <strong>{{ $errors->first('course_count') }}</strong>
                                            </p>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="col-md-12 form-group {{$errors->has('sales_fee') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                                            <label for="sales_fee">Sales Fee(%) <span style="color:red">*</span></label>
                                            {!! Form::text('sales_fee', old('sales_fee',isset($plan->sales_fee)?$plan->sales_fee:''), ['id'=>'sales_fee', 'class' => 'form-control', 'placeholder' => 'Sales Fee']) !!}
                                            @if($errors->has('sales_fee'))
                                            <p class="help-block error">
                                                <strong>{{ $errors->first('sales_fee') }}</strong>
                                            </p>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                    
                             <div class="col-md-3" style="margin-left: 1050px; margin-bottom: 10px;">
                                <a class="btn dark-btn md-btn mt-0" id="addButton"><i class="fa fa-plus-circle" aria-hidden="true"></i> Add More</a>
                             </div>

                              <div class="course-builder-inner" id="container">

                                @if(count($plan_features) > 0)
                                @foreach($plan_features as $planfeature)
                                <div class="add-more-box mb-4  remove_field">
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between mb-3">
                                            <label class="form-label">Feature Title</label>
                                            <a href="javascript:void" class="delete"><img src="{{ asset('web_assets/frontend')}}/images/delete-box.svg" alt=""></a>
                                        </div>

                                         {!! Form::text('title[]', old('title',$planfeature->title), ['class' => 'form-control', 'placeholder' => 'Enter Feature Title','id'=>'title']) !!}
                                         {!! Form::hidden('planfeature_ids[]', old('id',$planfeature->id)) !!}

                                    </div>
                                </div>
                                @endforeach
                                @else

                                <div class="add-more-box mb-4  remove_field">
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between mb-3">
                                            <label class="form-label">Feature Title</label>
                                            <a href="javascript:void" class="delete"><img src="{{ asset('web_assets/frontend')}}/images/delete-box.svg" alt=""></a>
                                        </div>
                                        {!! Form::text('title[]', old('title',''), ['class' => 'form-control', 'placeholder' => 'Enter Feature Title','id'=>'title']) !!}
                                         @if($errors->has('title'))
                                        <p class="help-block error">
                                            <strong>{{ $errors->first('title') }}</strong>
                                        </p>
                                        @endif
                                    </div>
                                </div> 
                               
                              @endif  

                              </div>

                                <div class="col-md-12">
                                    <button type="submit" class="btn dark-btn border-0 md-btn">Save</button>
                                    <a href="{{route('admin.plans.index')}}"  class="btn btn-secondary md-btn">Cancel</a>
                                </div>

                           {!! Form::close() !!}
                        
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

    jQuery('#frmPlans').validate({
        rules: {
            name: {
                required: true
            },
            sales_fee: {
                required: true,
                number:true,
                max:90
            },
            price: {
                required: true,
                number: true
            },

            course_count: {
                number: true,
                integer: true
            },

            'title[]': {
                required: true
            },             
        }

    });
});


//add more functionality

// $(document).ready(function() {
//      $('#plan-feature').on('click', function() {

//        var newItem = '<div class="row remove_field">'+
//                        '<div class="col-md-10 form-group {{$errors->has('title') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">'+
//                             '<label for="title">Title <span style="color:red">*</span></label>'+
//                             '{!! Form::text('title[]', old('title'), ['id'=>'title', 'class' => 'form-control', 'placeholder' => 'title']) !!}'+
//                             @if($errors->has('title'))
//                             '<p class="help-block error">'+
//                                 '<strong>{{ $errors->first('title') }}</strong>'+
//                             '</p>'+
//                             @endif
//                         '</div>'+
//                         '<div class="col-md-2">'+
//                      '<a  class="btn dark-btn border-0 md-btn delete"><i class="fa fa-minus-circle" aria-hidden="true"></i> Delete</a>'+
//                     '</div>'+
//                     '</div>';
//                    ;  
//       $('.append-item').append(newItem); 
//      });

//     $('.append-item').on('click', '.delete', function() {
//     $(this).closest('.remove_field').remove();
//     });

// });

$(document).ready(function() {
    // Add new elements dynamically
    $('#addButton').on('click', function() { 

var newItem = '<div class="add-more-box mb-4 remove_field">'+
                '<div class="mb-3">'+
                    '<div class="d-flex justify-content-between mb-3">'+
                        '<label class="form-label">Title</label>'+
                        '<a href="javascript:void" class="delete"><img src="{{ asset('web_assets/frontend')}}/images/delete-box.svg" alt=""></a>'+
                    '</div>'+
                    '{!! Form::text('title[]', old('title',''), ['class' => 'form-control', 'placeholder' => 'Enter Title','id'=>'title']) !!}'+
                '</div>'+
            '</div>';

        $('#container').append(newItem);
    });
});


$('#container').on('click','.delete', function() {
 $(this).closest('.remove_field').remove();
});


</script>
@endsection
 

           