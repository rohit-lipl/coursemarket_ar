@extends('admin.layouts.app')
@section('content')
  <!-- new form start -->
   <div class="container-fluid">
        <div class="d-flex align-items-center justify-content-between mb-5">
            <h3 class="text-blue m-0">{{ __('global.setting.setting') }}</h3>
        </div>
         <div class="admin-wrapper">
          {!! Form::open(['method' => 'POST', 'files'=>true, 'route' => ['admin.settings.store'], 'class' => 'form-horizontal', 'id' => 'frmSetting']) !!}
            <div class="custom-form">
                <div class="row">
                    <div class="col-xl-6 col-lg-6">
                        <div class="mb-3 {{$errors->has('email') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                        <label class="form-label">{{ __('admin.setting.email') }}</label>
                        {!! Form::text('email', old('email',getSetting('email')), ['class' => 'form-control', 'placeholder' => __('admin.setting.email')]) !!}
                         @if($errors->has('email'))
                        <strong for="email" class="help-block">{{ $errors->first('email') }}</strong>
                        @endif
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6">
                        <div class="mb-3 {{$errors->has('contact_number') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                        <label class="form-label">{{ __('admin.setting.contact_number') }}</label>
                        {!! Form::text('contact_number', old('contact_number',getSetting('contact_number')), ['class' => 'form-control', 'placeholder' => __('admin.setting.contact_number')]) !!}
                        @if($errors->has('contact_number'))
                        <strong for="contact_number" class="help-block">{{ $errors->first('contact_number') }}</strong>
                        @endif
                        </div>
                    </div> 
                </div>
                <div class="row"> 
                    <div class="col-xl-12 col-lg-6"> 
                        <div class="mb-3 {{$errors->has('address') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                        <label class="form-label">{{ __('admin.setting.address') }}</label>
                        {!! Form::textarea('address', old('address',getSetting('address')), ['rows'=>'4','class' => 'form-control', 'placeholder' => __('admin.setting.address')]) !!}
                        @if($errors->has('address'))
                        <strong for="address" class="help-block">{{ $errors->first('address') }}</strong>
                        @endif
                        </div>
                    </div>
                </div>

                <!-- links -->
                <div class="row mb-2">
                    <div class="col-6">
                        <div class="form-group {{$errors->has('facebook_url') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                            <label class="col-md-12" for="facebook_url">{{__('global.setting.facebook_url') }} <span style="color:red"></span></label>
                             <div class="col-md-12">
                                {!! Form::text('facebook_url', old('facebook_url',getSetting('facebook_url')), ['class' => 'form-control', 'placeholder' => __('global.setting.facebook_url')]) !!}
                                @if($errors->has('facebook_url'))
                                <strong for="facebook_url" class="help-block">{{ $errors->first('facebook_url') }}</strong>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group {{$errors->has('youtube_url') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                            <label class="col-md-12" for="youtube_url">{{ __('global.setting.youtube_url') }} <span style="color:red"></span></label>
                             <div class="col-md-12">
                                {!! Form::text('youtube_url', old('youtube_url',getSetting('youtube_url')), ['class' => 'form-control', 'placeholder' => __('global.setting.youtube_url')]) !!}
                                @if($errors->has('youtube_url'))
                                <strong for="youtube_url" class="help-block">{{ $errors->first('youtube_url') }}</strong>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group {{$errors->has('instagram_url') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                            <label class="col-md-12" for="instagram_url">{{__('global.setting.instagram_url') }} <span style="color:red"></span></label>
                             <div class="col-md-12">
                                {!! Form::text('instagram_url', old('instagram_url',getSetting('instagram_url')), ['class' => 'form-control', 'placeholder' => __('global.setting.instagram_url')]) !!}
                                @if($errors->has('instagram_url'))
                                <strong for="instagram_url" class="help-block">{{ $errors->first('instagram_url') }}</strong>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group {{$errors->has('linkedin_url') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                            <label class="col-md-12" for="linkedin_url">{{__('global.setting.linkedin_url') }} <span style="color:red"></span></label>
                             <div class="col-md-12">
                                {!! Form::text('linkedin_url', old('linkedin_url',getSetting('linkedin_url')), ['class' => 'form-control', 'placeholder' => __('global.setting.linkedin_url')]) !!}
                                @if($errors->has('linkedin_url'))
                                <strong for="linkedin_url" class="help-block">{{ $errors->first('linkedin_url') }}</strong>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <!-- links -->
                <!-- stripe -->
                <div class="row mb-2">
                    <div class="col-6">
                        <div class="form-group {{$errors->has('stripe_public_key') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                            <label class="col-md-12" for="stripe_public_key">{{__('global.setting.stripe_public_key') }} <span style="color:red"></span></label>
                             <div class="col-md-12">
                                {!! Form::text('stripe_public_key', old('stripe_public_key',getSetting('stripe_public_key')), ['class' => 'form-control', 'placeholder' => __('global.setting.stripe_public_key')]) !!}
                                @if($errors->has('stripe_public_key'))
                                <strong for="stripe_public_key" class="help-block">{{ $errors->first('stripe_public_key') }}</strong>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group {{$errors->has('stripe_secret_key') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                            <label class="col-md-12" for="stripe_secret_key">{{ __('global.setting.stripe_secret_key') }} <span style="color:red"></span></label>
                             <div class="col-md-12">
                                {!! Form::text('stripe_secret_key', old('stripe_secret_key',getSetting('stripe_secret_key')), ['class' => 'form-control', 'placeholder' => __('global.setting.stripe_secret_key')]) !!}
                                @if($errors->has('stripe_secret_key'))
                                <strong for="stripe_secret_key" class="help-block">{{ $errors->first('stripe_secret_key') }}</strong>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <!-- stripe -->
                <div class="row">
                    <div class="col-3">
                        @php $logo = getSetting('logo'); @endphp
                        @if(isset($logo) && $logo!=''  && \Storage::exists(config('constants.SETTING_IMAGE_URL').$logo)) 
                        <div class="form-group">
                            <div class="col-md-12">                            
                                <img width="50" height="50" src="{{asset(config('constants.SETTING_IMAGE_URL_GET')).'/'.$logo }}">
                            </div>
                        </div>
                        @endif

                        <div class="form-group {{$errors->has('logo') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                            <label class="col-md-12" for="title">{{__('global.setting.logo') }} </label>
                            <div class="col-md-12">
                                 {{ Form::file('logo') }}
                                @if($errors->has('logo'))
                                <strong for="logo" class="help-block">{{ $errors->first('logo') }}</strong>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="col-3">
                        @php $footer_logo = getSetting('footer_logo'); @endphp
                        @if(isset($footer_logo) && $footer_logo!=''  && \Storage::exists(config('constants.SETTING_IMAGE_URL').$footer_logo)) 
                        <div class="form-group">
                            <div class="col-md-12">                            
                                <img width="50" height="50" src="{{asset(config('constants.SETTING_IMAGE_URL_GET')).'/'.$footer_logo }}">
                            </div>
                        </div>
                        @endif
                        <div class="form-group {{$errors->has('footer_logo') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                            <label class="col-md-12" for="title">{{__('global.setting.footer_logo') }} </label>
                            <div class="col-md-12">
                                 {{ Form::file('footer_logo') }}
                                @if($errors->has('footer_logo'))
                                <strong for="footer_logo" class="help-block">{{ $errors->first('footer_logo') }}</strong>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="col-3">
                        @php $favicon = getSetting('favicon'); @endphp
                        @if(isset($favicon) && $favicon!=''  && \Storage::exists(config('constants.SETTING_IMAGE_URL').$favicon)) 
                        <div class="form-group">
                            <div class="col-md-12">
                                <img width="50" height="50" src="{{asset(config('constants.SETTING_IMAGE_URL_GET')).'/'.$favicon }}">
                            </div>
                        </div>
                        @endif

                        <div class="form-group {{$errors->has('favicon') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                            <label class="col-md-12" for="title">{{__('global.setting.favicon') }} </label>
                            <div class="col-md-12">
                                {{ Form::file('favicon') }}
                                @if($errors->has('favicon'))
                                <strong for="favicon" class="help-block">{{ $errors->first('favicon') }}</strong>
                                @endif
                            </div>
                        </div>
                    </div>  


                    <div class="col-3">
                        @php $front_logo = getSetting('front_logo'); @endphp
                        @if(isset($front_logo) && $front_logo!=''  && \Storage::exists(config('constants.SETTING_IMAGE_URL').$front_logo)) 
                        <div class="form-group">
                            <div class="col-md-12">                            
                                <img width="50" height="50" src="{{asset(config('constants.SETTING_IMAGE_URL_GET')).'/'.$front_logo }}">
                            </div>
                        </div>
                        @endif

                        <div class="form-group {{$errors->has('front_logo') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                            <label class="col-md-12" for="title">{{ __('admin.setting.front_logo') }} </label>
                            <div class="col-md-12">
                                 {{ Form::file('front_logo') }}
                                @if($errors->has('front_logo'))
                                <strong for="front_logo" class="help-block">{{ $errors->first('front_logo') }}</strong>
                                @endif
                            </div>
                        </div>
                    </div>

                </div>  

                <div class="col-md-12">
                    <button type="submit" class="btn dark-btn border-0 md-btn">@lang('buttons.save')</button>
                    <a href="{{route('admin.dashboard')}}"  class="btn btn-secondary md-btn">@lang('buttons.cancel')</a>
                </div>

            </div>  
             {!! Form::close() !!} 
        </div>   

   </div>


  <!-- new form end -->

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
    jQuery('#frmSetting').validate({
        rules: {
            email: {
                required: true,
                email:true
            },
            contact_number: {
                required: true,
                // number: true,
                // maxlength:10,
                // minlength:10

            },
            address: {
                required: true
            }
        }
    });
});
</script>
@endsection