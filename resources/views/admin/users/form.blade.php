
 @extends('admin.layouts.app')
 @section('content')

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <div class="d-flex align-items-center justify-content-between mb-5">
                        <h3 class="text-blue m-0">User Edit</h3>
                    </div>

                    <div class="admin-wrapper">
                        <div class="custom-form">
                            {!! Form::open(['method' => 'POST', 'url' => isset($user->id)?route('admin.users.update',[$user->id]):route('admin.users.store'),'class' => 'form-horizontal','id' => 'frmusers','files' => true]) !!}
                            @csrf
                            @if(isset($user->id))
                            @method('PUT')
                            @endif
                                <div class="row">
                                    <div class="col-xl-6 col-lg-6">
                                        <div class="mb-3 {{$errors->has('first_name') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                                        <label class="form-label">First Name</label>

                                        {!! Form::text('first_name', old('first_name',isset($user->first_name)?$user->first_name:''), ['class' => 'form-control', 'placeholder' => 'First Name']) !!}
                                         @if($errors->has('first_name'))
                                        <strong for="first_name" class="help-block">{{ $errors->first('first_name') }}</strong>
                                        @endif
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6">
                                        <div class="mb-3 {{$errors->has('last_name') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                                        <label class="form-label">Last Name</label>

                                        {!! Form::text('last_name', old('last_name',isset($user->last_name)?$user->last_name:''), ['class' => 'form-control', 'placeholder' => 'Last Name']) !!}
                                        @if($errors->has('last_name'))
                                        <strong for="last_name" class="help-block">{{ $errors->first('last_name') }}</strong>
                                        @endif
                                        </div>
                                    </div> 
                                </div> 
                                <div class="row"> 
                                    <div class="col-xl-6 col-lg-6">
                                        <div class="mb-3 {{$errors->has('username') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                                        <label class="form-label">User Name</label>
                                        {!! Form::text('username', old('username',isset($user->username)?$user->username:''), ['class' => 'form-control', 'placeholder' => 'Enter User Name','autocomplete' => 'off']) !!}    
                                        @if($errors->has('username'))
                                        <strong for="username" class="help-block">{{ $errors->first('username') }}</strong>
                                        @endif
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-lg-6">
                                        <div class="mb-3 {{$errors->has('email') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                                        <label class="form-label">Email Id</label>
                                        
                                        {!! Form::text('email',old('email',isset($user->email)?$user->email:''), ['class' => 'form-control autoFillOff', 'placeholder' => 'Email']) !!}
                                        @if($errors->has('email'))
                                        <strong for="email" class="help-block">{{ $errors->first('email') }}</strong>
                                        @endif    
                                        </div>
                                    </div>

                                </div> 

                                <div class="form-group">
                                    <label>
                                        {{Form::checkbox('reset_password', TRUE, null,['id'=>'reset_password'])}}
                                        {{ __('Reset Password') }}
                                    </label>
                                </div>


                                <div class="row" id="password_container"> 
                                     <div class="col-xl-6 col-lg-6">
                                        <div class="mb-3 {{$errors->has('password') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                                        <label class="form-label">New Password</label>
                                        {!! Form::password('password',['class' => 'form-control autoFillOff', 'placeholder' => 'New Password', 'id'=>'password']) !!} 
                                        @if($errors->has('password'))
                                        <strong for="password" class="help-block">{{ $errors->first('password') }}</strong>
                                        @endif
                                        </div>

                                     </div>

                                     <div class="col-xl-6 col-lg-6">
                                        <div class="mb-3 {{$errors->has('password_confirmation') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                                        <label class="form-label">Confirm Password</label>
                                         {!! Form::password('password_confirmation', ['class' => 'form-control autoFillOff', 'placeholder' => 'Confirm Password']) !!}
                                        @if($errors->has('password_confirmation'))
                                        <strong for="password_confirmation" class="help-block">{{ $errors->first('password_confirmation') }}</strong>
                                        @endif
                                        </div>
                                     </div>   
                                </div>    

                                <div class="row"> 
                                    <div class="col-xl-6 col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label">Image</label>
                                            
                                            <div class="form-group position-relative mb-3">
                                                <input class="form-control" placeholder="Select a file" readonly="true">
                                                <div class="fileUpload">
                                                    <span>Browse</span>
                                                    <input id="uploadBtn" type="file" name="profile_picture" class="upload">
                                                </div>
                                            </div>
                                            <div class="img-thumb-with-close">
                                            @if(isset($user) && $user->getMedia('profile_picture')->count() > 0 && file_exists($user->getFirstMedia('profile_picture')->getPath()))
                                             <img src="{{ $user->getFirstMedia('profile_picture')->getFullUrl() }}" alt=""  width="100">
                                             @endif
                                            <!-- <a href="#" class="thumb-play">
                                                <img src="{{ asset('web_assets/frontend')}}/images/play-thumb.svg" alt="">
                                            </a> -->
                                            <!-- <a href="#" class="thumb-close"><img src="{{ asset('web_assets/frontend')}}/images/close-icon.svg" alt=""></a> -->
                                            </div>
                                        </div>
                                    </div> 
                                   
                                   <div class="col-md-12">
                                        <button type="submit" class="btn dark-btn border-0 md-btn">Save</button>
                                        <a href="{{route('admin.users.index')}}"  class="btn btn-secondary md-btn">Cancel</a>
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
                jQuery('#reset_password').change(function(){
                    resetPassword();
                }).trigger('change');

                jQuery('#frmusers').validate({
                    rules: {
                        first_name: {
                            required: true
                        },
                        last_name: {
                            required: true
                        },
                        username: {
                            required: true
                        },
                        email: {
                            required: true,
                            email:true
                        },
                        password: {
                            required: function(){
                                if(jQuery('#frmusers #reset_password').prop('checked')==false){
                                    return false;
                                }else{
                                    return true;
                                }
                            }
                        },
                        password_confirmation: {
                            required: function(){  
                                if(jQuery('#frmusers #reset_password').prop('checked')==false){
                                    return false;
                                }else{
                                    return true;
                                }
                            },
                            equalTo: "#password"
                        }
                    }
                });
            });
            function resetPassword(){
                jQuery('#password_container').hide();
                if(jQuery('#reset_password').prop('checked')==true){
                    jQuery('#password_container').show();
                }
            }
            </script>
            @endsection
 

           