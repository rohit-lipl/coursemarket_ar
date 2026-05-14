
 @extends('admin.layouts.app')
 @section('content')

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <div class="d-flex align-items-center justify-content-between mb-5">
                        <h3 class="text-blue m-0">Coupon  {{ isset($coupon->id)?'Edit':'Add' }}</h3>
                    </div>

                    <div class="admin-wrapper">
                        <div class="custom-form">
                            {!! Form::open(['method' => 'POST', 'url' => isset($coupon->id)?route('admin.coupons.update',[$coupon->id]):route('admin.coupons.store'),'class' => 'form-horizontal','id' => 'frmcoupons','files' => true]) !!}
                            @csrf
                            @if(isset($coupon->id))
                            @method('PUT')
                            @endif
                                <div class="row">
                                    <div class="col-xl-6 col-lg-6">
                                        <div class="mb-3 {{$errors->has('name') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                                        <label class="form-label">Name <span style="color:red">*</span></label>
                                        {!! Form::text('name', old('name',isset($coupon->name)?$coupon->name:''), ['class' => 'form-control', 'placeholder' => 'Enter Name']) !!}
                                         @if($errors->has('name'))
                                        <strong for="name" class="help-block">{{ $errors->first('name') }}</strong>
                                        @endif
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6">
                                        <div class="mb-3 {{$errors->has('code') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                                        <label class="form-label">Code <span style="color:red">*</span></label>
                                        {!! Form::text('code', old('code',isset($coupon->code)?$coupon->code:''), ['class' => 'form-control','id'=>'code', 'placeholder' => 'Enter Code']) !!}
                                        @if($errors->has('code'))
                                        <strong for="code" class="help-block">{{ $errors->first('code') }}</strong>
                                        @endif
                                        </div>
                                    </div> 
                                </div> 
                                <div class="row"> 
                                    <div class="col-xl-6 col-lg-6">
                                        <div class="mb-3 {{$errors->has('amount') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                                        <label class="form-label">Enter Amount <span style="color:red">*</span></label>
                                        {!! Form::text('amount', old('amount',isset($coupon->amount)?$coupon->amount:''), ['class' => 'form-control', 'placeholder' => 'Enter Amount','autocomplete' => 'off']) !!}    
                                        @if($errors->has('amount'))
                                        <strong for="amount" class="help-block">{{ $errors->first('amount') }}</strong>
                                        @endif
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6">
                                        <div class="mb-3 {{$errors->has('type') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                                        <label class="form-label">Type  <span style="color:red;">*</span></label>
                                        {!! Form::select('type', array('percentage' => '%', 'flat' => '$'),old('type',isset($coupon->type)?$coupon->type:''), array('class' => 'form-control')) !!}
                                        @if($errors->has('type'))
                                        <strong for="type" class="help-block">{{ $errors->first('type') }}</strong>
                                        @endif    
                                        </div>
                                    </div>

                                </div> 
                                <div class="row"> 
                                    <div class="col-xl-6 col-lg-6">
                                        <div class="mb-3 {{$errors->has('limitation') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                                        <label class="form-label">limitation <span style="color:red">*</span></label>
                                        {!! Form::select('limitation', config('constants.COUPON_LIMITATION'),old('limitation',isset($coupon->limitation)?$coupon->limitation:''), array('class' => 'form-control','id'=>'limitation')) !!}
                                        @if($errors->has('limitation'))
                                        <strong for="limitation" class="help-block">{{ $errors->first('limitation') }}</strong>
                                        @endif    
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6"  id="expiry_date_div">
                                      <div class="mb-3 {{$errors->has('expiry_date') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                                       <label class="form-label">Expiry Date</label>

                                       <?php
                                        if(isset($coupon->expiry_date)){
                                            $expiry_date = date("m/d/Y",strtotime($coupon->expiry_date));
                                        }else{
                                            $expiry_date ="";
                                        }
                                       ?>

                                       {!! Form::text('expiry_date', old('expiry_date',$expiry_date??''), ['class' => 'form-control', 'placeholder' => 'Expiry Date', 'autocomplete' => 'off','id'=>'expiry_date']) !!}
                                       @if($errors->has('expiry_date'))
                                       <strong for="expiry_date" class="help-block">{{ $errors->first('expiry_date') }}</strong>
                                       @endif
                                      </div>
                                    </div> 
                                </div>
                                <div class="row"> 
                                    <div class="col-xl-6 col-lg-6" style="display: none;">
                                        <div class="mb-3 {{$errors->has('limit') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                                        <label class="form-label">Limit</label>
                                        {!! Form::text('limit', old('limit',isset($coupon->limit)?$coupon->limit:''), ['class' => 'form-control', 'placeholder' => 'Enter limit','autocomplete' => 'off']) !!}    
                                        @if($errors->has('limit'))
                                        <strong for="limit" class="help-block">{{ $errors->first('limit') }}</strong>
                                        @endif
                                        </div>
                                    </div>


                                      @php $status = isset($coupon->is_active) ? $coupon->is_active : null; @endphp

                                    <div class="col-xl-6 col-lg-6" style="display: none;">
                                        <div class="mb-3 {{$errors->has('is_active') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                                        <label class="form-label">Status</label>
                                         {!! Form::select('is_active', array('1' => 'Active', '0' => 'Inactive'), $status, array('class' => 'form-control')) !!}  
                                        @if($errors->has('is_active'))
                                        <strong for="is_active" class="help-block">{{ $errors->first('is_active') }}</strong>
                                        @endif
                                        </div>
                                    </div>
                                </div>     

                                <div class="row"> 
        
                                   <div class="col-md-12">
                                        <button type="submit" class="btn dark-btn border-0 md-btn">Save</button>
                                        <a href="{{route('admin.coupons.index')}}"  class="btn btn-secondary md-btn">Cancel</a>
                                  </div>
                                
                                </div>     
                            {!! Form::close() !!}
                        </div>
                    </div>
                </div>
            @endsection

            @section('styles')
             <link rel="stylesheet" type="text/css" href="{{ asset('admin-theme/vendor/datepicker/bootstrap-datepicker.min.css') }}">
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
            <script src="{{ asset('admin-theme/vendor/datepicker/bootstrap-datepicker.min.js') }}"></script>

            <script type="text/javascript">

                jQuery('#expiry_date').datepicker({
                       format: 'mm/dd/yyyy',
                       todayHighlight: true,
                       //startDate: new Date()
                }).on('changeDate', function(e) {  
                      //var date =e.format();
                });    



            jQuery(document).ready(function(){

                    $('#code').keyup(function(){
                            this.value = this.value.toUpperCase();
                    });

                    $('#limitation').change(function(){
                            var value = $(this).val();
                            if(value=='expiration_date'){
                                $('#expiry_date_div').show();
                            }else{
                                 $('#expiry_date_div').hide();
                            }
                    }).trigger('change');

                    $.validator.addMethod('onlyUpperCase', function(value) {
                        return value.match(/^[^a-z]+$/);
                    }, 'You must use only uppercase letters');


                jQuery('#frmcoupons').validate({
                    rules: {
                        name: {
                            required: true
                        },
                        code: {
                             required: true,
                             alphanumeric: true,
                             onlyUpperCase:true,
                        },
                        amount: {
                            required: true,
                              number:true
                        },
    
                       limitation:{
                           required: true,
                        },

                        expiry_date: {
                            required: true,
                        },
                 
                    }
                });
            });
         
            </script>
            @endsection
 

           