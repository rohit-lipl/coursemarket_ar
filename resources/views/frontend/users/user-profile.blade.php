@extends('frontend.layouts.app')
@section('content')

    <section class="inner-banner">
        <div class="container">
            <h1>{!! __('website.profile.edit_profile') !!}</h1>
        </div>
    </section>

    <section class="edit-profile over-banner pt-0">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4 mb-md-0">
                    <div class="edit-profile-box box-with-shadow">

                    {!! Form::open(['method' => 'POST', 'files'=>true, 'route' => ['user-update-profile'], 'class' => 'form-horizontal', 'id' => 'frmProfile','autocomplete'=>'nope']) !!}

                        <div class="edit-profile-header">
                            <div class="user-details">
                                <div class="user-image">

                                    @if(isset($user_details) && $user_details->getMedia('profile_picture')->count() > 0 && file_exists($user_details->getFirstMedia('profile_picture')->getPath()))
                                    <img src="{{ $user_details->getFirstMedia('profile_picture')->getFullUrl() }}" alt="" class="img-fluid user-profile-img" width="100" id="profile_picture_preview">
                                    @else
                                    <img class="img-fluid user-profile-img" src="{{asset(config('constants.NO_IMAGE_URL')) }}" width="100" id="profile_picture_preview">
                                    @endif

                                    <div class="add-image-btn">
                                        <label for="input-file3" class="">
                                            <img src="{{ asset('web_assets/frontend')}}/images/camera.svg" alt="" class="img-fluid">
                                        </label>
                                        <input id="input-file3" type="file" name="profile_picture" class="d-none" accept="image/png, image/gif, image/jpeg"  onchange="document.getElementById('profile_picture_preview').src = window.URL.createObjectURL(this.files[0])" >
                                    </div>

                                </div>
                                <div class="user-content">
                                    <h2>{{$user_details->first_name??''}} {{$user_details->last_name??''}}</h2>
                                    <p>{{$user_details->designation??''}}</p>
                                </div>
                            </div>
                        </div>

                        <div class="edit-profile-form">

                                <div class="mb-3">
                                  <label class="form-label">@lang('website.common.enter_first_name') <span style="color:red">*</span></label>
                                    {!! Form::text('first_name', old('first_name',isset($user_details->first_name)?$user_details->first_name:''), ['class' => 'form-control', 'placeholder' => __('website.common.enter_first_name'),'id'=>'first_name']) !!}
                                    @if($errors->has('first_name'))
                                     <strong for="first_name" class="help-block error">{{ $errors->first('first_name') }}</strong>
                                    @endif
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">@lang('website.common.enter_last_name') <span style="color:red">*</span></label>
                                    {!! Form::text('last_name', old('last_name',isset($user_details->last_name)?$user_details->last_name:''), ['class' => 'form-control', 'placeholder' => __('website.common.enter_last_name'),'id'=>'last_name']) !!}
                                    @if($errors->has('last_name'))
                                     <strong for="last_name" class="help-block error">{{ $errors->first('last_name') }}</strong>
                                    @endif
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">@lang('website.profile.enter_email_id') <span style="color:red">*</span></label>
                                    {!! Form::email('email', old('email',isset($user_details->email)?$user_details->email:''), ['class' => 'form-control', 'placeholder' => __('website.common.enter_email'),'id'=>'email']) !!}
                                    @if($errors->has('email'))
                                     <strong for="email" class="help-block error">{{ $errors->first('email') }}</strong>
                                    @endif
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">@lang('website.profile.enter_username') <span style="color:red">*</span></label>
                                    {!! Form::text('username', old('username',isset($user_details->username)?$user_details->username:''), ['class' => 'form-control', 'placeholder' => __('website.profile.enter_username'),'id'=>'username','autocomplete'=>'nope']) !!}
                                    @if($errors->has('username'))
                                     <strong for="username" class="help-block error">{{ $errors->first('username') }}</strong>
                                    @endif    
                                </div>

                                <!-- <div class="mb-3">
                                    <label class="form-label">Designation <span style="color:red">*</span></label>
                                    {!! Form::text('designation', old('designation',isset($user_details->designation)?$user_details->designation:''), ['class' => 'form-control', 'placeholder' => 'Enter Designation','id'=>'designation']) !!}
                                    @if($errors->has('designation'))
                                     <strong for="designation" class="help-block error">{{ $errors->first('designation') }}</strong>
                                    @endif    
                                </div> -->

                                 
                                <div class="mb-3">
                                    {!! Form::checkbox('reset_password', '1', old('reset_password'), ['id'=>'reset_password','class'=>'form-check-input']) !!} 
                                    <label class="form-label">@lang('website.profile.reset_password')</label>
                                </div> 

                                <div class="mb-3 passwordCont">
                                    <label class="form-label">@lang('website.profile.old_password') <span style="color:red">*</span></label>
                                    <input type="password" name="old_password" class="form-control @error('old_password') is-invalid @enderror"  autocomplete="new-password" placeholder="{{ __('website.profile.enter_old_password') }}">

                                    @if($errors->has('old_password'))
                                    <strong for="old_password" class="help-block error">{{ $errors->first('old_password') }}</strong>
                                    @endif

                                </div>  

                                <div class="mb-3 passwordCont">
                                    <div class="d-flex justify-content-between">
                                        <label class="form-label">@lang('website.profile.new_password') <span style="color:red">*</span></label>
                                    </div>
                                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="{{ __('website.auth.enter_password') }}" id='password'>
                                    @if($errors->has('password'))
                                    <strong for="password" class="help-block error">{{ $errors->first('password') }}</strong>
                                    @endif
                                </div>

                                <div class="mb-3 passwordCont">
                                    <label class="form-label">@lang('website.profile.confirm_password') <span style="color:red">*</span></label>
                                    <input type="password" name="password_confirmation" class="form-control @error('password_confirmation') is-invalid @enderror" placeholder="{{ __('website.profile.enter_confirm_password') }}">
                                     @if($errors->has('password_confirmation'))
                                    <strong for="password_confirmation" class="help-block error">{{ $errors->first('password_confirmation') }}</strong>
                                    @endif
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">@lang('website.profile.bio') <span style="color:red">*</span></label>
                                    {!! Form::textarea('bio', old('bio',isset($user_details->bio)?$user_details->bio:''), ['class' => 'form-control', 'placeholder' => __('website.profile.enter_bio'),'id'=>'bio','rows'=>'4']) !!}
                                    @if($errors->has('bio'))
                                     <strong for="bio" class="help-block error ">{{ $errors->first('bio') }}</strong>
                                    @endif  
                                </div>
 
                              <button type="submit" class="btn dark-btn border-0">@lang('buttons.save')</button>
                             {!! Form::close() !!}
                            
                        </div>
                    </div>
                </div>

                <div class="col-lg-8 mt-4 mt-lg-0">
                    <div class="edit-profile-box box-with-shadow h-100">
                        <div class="edit-profile-header">
                            <h2>@lang('website.profile.social_links')</h2>
                        </div>

                        <div class="edit-profile-form">
                           
                               {!! Form::open(['method' => 'POST', 'files'=>true, 'route' => ['update-user-social-link'], 'class' => 'form-horizontal', 'id' => 'frmProfilesocial']) !!}    
                                <div class="mb-3">
                                    <label class="form-label">@lang('website.profile.website_link') <span style="color:red"></span></label>
                                    {!! Form::text('website_link', old('website_link',isset($user_details->website_link)?$user_details->website_link:''), ['class' => 'form-control', 'placeholder' => __('website.profile.enter_website_link'),'id'=>'website_link']) !!}
                                    @if($errors->has('website_link'))
                                     <strong for="website_link" class="help-block error">{{ $errors->first('website_link') }}</strong>
                                    @endif

                                </div>

                                <div class="mb-3">
                                     <label class="form-label">Twitter</label>
                                     {!! Form::text('twitter_link', old('twitter_link',isset($user_details->twitter_link)?$user_details->twitter_link:''), ['class' => 'form-control', 'placeholder' => __('website.profile.enter_twitter_link'),'id'=>'twitter_link']) !!}
                                     @if($errors->has('twitter_link'))
                                     <strong for="twitter_link" class="help-block error">{{ $errors->first('twitter_link') }}</strong>
                                     @endif
                        
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Facebook</label>
                                    {!! Form::text('facebook_link', old('facebook_link',isset($user_details->facebook_link)?$user_details->facebook_link:''), ['class' => 'form-control', 'placeholder' => __('website.profile.enter_facebook_link'),'id'=>'facebook_link']) !!}
                                    @if($errors->has('facebook_link'))
                                     <strong for="facebook_link" class="help-block error">{{ $errors->first('facebook_link') }}</strong>
                                    @endif
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Instagram</label>
                                    {!! Form::text('instagram_link', old('instagram_link',isset($user_details->instagram_link)?$user_details->instagram_link:''), ['class' => 'form-control', 'placeholder' => __('website.profile.enter_instagram_link'),'id'=>'instagram_link']) !!}
                                    @if($errors->has('instagram_link'))
                                     <strong for="instagram_link" class="help-block error">{{ $errors->first('instagram_link') }}</strong>
                                    @endif
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Linkedin</label>
                                    {!! Form::text('linkedin_link', old('linkedin_link',isset($user_details->linkedin_link)?$user_details->linkedin_link:''), ['class' => 'form-control', 'placeholder' => __('website.profile.enter_linkedin_link'),'id'=>'linkedin_link']) !!}
                                    @if($errors->has('linkedin_link'))
                                     <strong for="linkedin_link" class="help-block error">{{ $errors->first('linkedin_link') }}</strong>
                                    @endif
                
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Youtube</label>
                                    {!! Form::text('youtube_link', old('youtube_link',isset($user_details->youtube_link)?$user_details->youtube_link:''), ['class' => 'form-control', 'placeholder' => __('website.profile.enter_youtube_link'),'id'=>'youtube_link']) !!}
                                    @if($errors->has('youtube_link'))
                                     <strong for="youtube_link" class="help-block error">{{ $errors->first('youtube_link') }}</strong>
                                    @endif
                                </div>

                                <button type="submit" class="btn dark-btn border-0">@lang('buttons.save')</button>
                                <a class="btn blue-btn border-0" href="{{route('user-memberships')}}">@lang('website.actions.view_membership')</a>

                             {!! Form::close() !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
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
<script type="text/javascript">
jQuery(document).ready(function(){
    jQuery('#reset_password').change(function(){
        var checked = jQuery(this).prop('checked');
        jQuery('.passwordCont').hide();

        if(checked==true)
            jQuery('.passwordCont').show();
    }).trigger('change');


    jQuery.validator.addMethod("noSpace", function(value, element) { 
      return value.indexOf(" ") < 0 && value != ""; 
    }, @json(__('website.validation.no_space')));

    jQuery.validator.addMethod("alphanumeric", function(value, element) {
        return this.optional(element) || /^[\w.]+$/i.test(value);
    }, @json(__('website.validation.alphanumeric')));

    jQuery.validator.addMethod("alphates", function(value, element) {
        return this.optional(element) || /^[a-zA-Z\s]+$/.test(value);
    }, @json(__('website.validation.letters_spaces')));

    jQuery('#frmProfile').validate({
        rules: {
            first_name: {
                required: true,
                noSpace:true,
                maxlength:25,
            },
            last_name: {
                required: true,
                maxlength:25
            },
            username: {
                required: true,
                minlength:6,
                maxlength:25,
                noSpace: true,
                alphanumeric:true,

            },
            // designation: {
            //     required: true
            // },
            email: {
                required: true,
                email:true
            },
            bio: {
                required: true,

            },
            old_password: {
                required: function(){
                    if(jQuery('#frmProfile #reset_password').prop('checked')==false){
                        return false;
                    }else{
                        return true;
                    }
                },
                 noSpace:true,

            },
            password: {
                required: function(){
                    if(jQuery('#frmProfile #reset_password').prop('checked')==false){
                        return false;
                    }else{
                        return true;
                    }
                },
                 noSpace:true,
            },
            password_confirmation: {
                required: function(){  
                    if(jQuery('#frmProfile #reset_password').prop('checked')==false){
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



jQuery('#frmProfilesocial').validate({
        rules: {
            // website_link: {
            //     required: true
            // },
            // twitter_link: {
            //     required: true
            // },
            // facebook_link: {
            //     required: true
            // },
            // linkedin_link: {
            //     required: true,
            // },
            // youtube_link: {
            //     required: true,

            // }
    
        }
    });


</script>
@endsection
