@extends('admin.layouts.app')
@section('content')
  <!-- new form start -->
   <div class="container-fluid">
        <div class="d-flex align-items-center justify-content-between mb-5">
            <h3 class="text-blue m-0">@lang('admin.menu.pages')</h3>
        </div>
         <div class="admin-wrapper">
          {!! Form::open(['method' => 'POST', 'files'=>true, 'route' => ['admin.pages.store'], 'class' => 'form-horizontal', 'id' => 'frmSetting']) !!}
            <div class="custom-form">
                <div class="row"> 
                    <div class="col-xl-12 col-lg-6"> 
                        <div class="mb-3 {{$errors->has('about') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                            <label class="form-label">@lang('admin.about')</label>
                            {!! Form::textarea('about', old('about',getSetting('about')), ['rows'=>'6','class' => 'form-control', 'placeholder' => 'About']) !!}
                            @if($errors->has('about'))
                            <strong for="about" class="help-block">{{ $errors->first('about') }}</strong>
                            @endif
                        </div>
                    </div>
                    <div class="row"> 
                        <div class="col-xl-12 col-lg-6"> 
                            @php $about_logo = getSetting('about_logo'); @endphp
                            @if(isset($about_logo) && $about_logo!=''  && \Storage::exists(config('constants.SETTING_IMAGE_URL').$about_logo)) 
                            <div class="form-group">
                                <div class="col-md-12">                            
                                    <img width="50" height="50" src="{{asset(config('constants.SETTING_IMAGE_URL_GET')).'/'.$about_logo }}">
                                </div>
                            </div>
                            @endif
                            <div class="form-group {{$errors->has('about_logo') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                                <label class="col-md-12" for="title">@lang('admin.about_page_logo')</label>
                                <div class="col-md-12">
                                   {{ Form::file('about_logo') }}
                                   @if($errors->has('about_logo'))
                                   <strong for="about_logo" class="help-block">{{ $errors->first('about_logo') }}</strong>
                                   @endif
                               </div>
                           </div>
                       </div>
                    </div>
               </div>

                <div class="row"> 
                    <div class="col-xl-12 col-lg-6"> 
                        <div class="mb-3 {{$errors->has('privacy_policy') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                        <label class="form-label">@lang('admin.privacy_policy')</label>
                        {!! Form::textarea('privacy_policy', old('privacy_policy',getSetting('privacy_policy')), ['rows'=>'6','class' => 'form-control', 'placeholder' => 'Privacy Policy']) !!}
                        @if($errors->has('privacy_policy'))
                        <strong for="privacy_policy" class="help-block">{{ $errors->first('privacy_policy') }}</strong>
                        @endif
                        </div>
                    </div>
                </div>

                <div class="row"> 
                    <div class="col-xl-12 col-lg-6"> 
                        <div class="mb-3 {{$errors->has('term_condition') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                        <label class="form-label">@lang('admin.terms_conditions')</label>
                        {!! Form::textarea('term_condition', old('term_condition',getSetting('term_condition')), ['rows'=>'6','class' => 'form-control', 'placeholder' => 'Terms']) !!}
                        @if($errors->has('term_condition'))
                        <strong for="term_condition" class="help-block">{{ $errors->first('term_condition') }}</strong>
                        @endif
                        </div>
                    </div>
                </div>


                <div class="row"> 
                    <div class="col-xl-12 col-lg-6"> 
                        <div class="mb-3 {{$errors->has('eula') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                        <label class="form-label">@lang('admin.eula')</label>
                        {!! Form::textarea('eula', old('eula',getSetting('eula')), ['rows'=>'6','class' => 'form-control', 'placeholder' => 'EULA']) !!}
                        @if($errors->has('eula'))
                        <strong for="eula" class="help-block">{{ $errors->first('eula') }}</strong>
                        @endif
                        </div>
                    </div>
                </div>

                <div class="row"> 
                    <div class="col-xl-12 col-lg-6"> 
                        <div class="mb-3 {{$errors->has('return_policy') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                        <label class="form-label">@lang('admin.return_policy')</label>
                        {!! Form::textarea('return_policy', old('return_policy',getSetting('return_policy')), ['rows'=>'6','class' => 'form-control', 'placeholder' => 'Return Policy']) !!}
                        @if($errors->has('return_policy'))
                        <strong for="return_policy" class="help-block">{{ $errors->first('return_policy') }}</strong>
                        @endif
                        </div>
                    </div>
                </div>

                <div class="row"> 
                    <div class="col-xl-12 col-lg-6"> 
                        <div class="mb-3 {{$errors->has('disclaimer') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                        <label class="form-label">@lang('admin.disclaimer')</label>
                        {!! Form::textarea('disclaimer', old('disclaimer',getSetting('disclaimer')), ['rows'=>'6','class' => 'form-control', 'placeholder' => 'Disclaimer']) !!}
                        @if($errors->has('disclaimer'))
                        <strong for="disclaimer" class="help-block">{{ $errors->first('disclaimer') }}</strong>
                        @endif
                        </div>
                    </div>
                </div>

                <div class="row"> 
                    <div class="col-xl-12 col-lg-6"> 
                        <div class="mb-3 {{$errors->has('acceptable_policy') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                        <label class="form-label">@lang('admin.acceptable_use_policy')</label>
                        {!! Form::textarea('acceptable_policy', old('acceptable_policy',getSetting('acceptable_policy')), ['rows'=>'6','class' => 'form-control', 'placeholder' => 'Acceptable Use Policy']) !!}
                        @if($errors->has('acceptable_policy'))
                        <strong for="acceptable_policy" class="help-block">{{ $errors->first('acceptable_policy') }}</strong>
                        @endif
                        </div>
                    </div>
                </div>

                <div class="row"> 
                    <div class="col-xl-12 col-lg-6"> 
                        <div class="mb-3 {{$errors->has('top_courses') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                        <label class="form-label">@lang('admin.top_courses')</label>
                        {!! Form::textarea('top_courses', old('top_courses',getSetting('top_courses')), ['rows'=>'6','class' => 'form-control', 'placeholder' => '']) !!}
                        @if($errors->has('top_courses'))
                        <strong for="top_courses" class="help-block">{{ $errors->first('top_courses') }}</strong>
                        @endif
                        </div>
                    </div>
                </div>

                <div class="row"> 
                    <div class="col-xl-12 col-lg-6"> 
                        <div class="mb-3 {{$errors->has('premium_listings') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                        <label class="form-label">@lang('admin.premium_listings')</label>
                        {!! Form::textarea('premium_listings', old('premium_listings',getSetting('premium_listings')), ['rows'=>'6','class' => 'form-control', 'placeholder' => '']) !!}
                        @if($errors->has('premium_listings'))
                        <strong for="premium_listings" class="help-block">{{ $errors->first('premium_listings') }}</strong>
                        @endif
                        </div>
                    </div>
                </div>

                <div class="row"> 
                    <div class="col-xl-12 col-lg-6"> 
                        <div class="mb-3 {{$errors->has('community') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                        <label class="form-label">@lang('admin.community')</label>
                        {!! Form::textarea('community', old('community',getSetting('community')), ['rows'=>'6','class' => 'form-control ckeditor-init', 'placeholder' => '']) !!}
                        @if($errors->has('community'))
                        <strong for="community" class="help-block">{{ $errors->first('community') }}</strong>
                        @endif
                        </div>
                    </div>
                   <div class="row"> 
                        <div class="col-xl-12 col-lg-6"> 
                        @php $community_logo = getSetting('community_logo'); @endphp
                        @if(isset($community_logo) && $community_logo!=''  && \Storage::exists(config('constants.SETTING_IMAGE_URL').$community_logo)) 
                        <div class="form-group">
                            <div class="col-md-12">                            
                                <img width="50" height="50" src="{{asset(config('constants.SETTING_IMAGE_URL_GET')).'/'.$community_logo }}">
                            </div>
                        </div>
                        @endif

                        <div class="form-group {{$errors->has('community_logo') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                            <label class="col-md-12" for="title">@lang('admin.community_page_logo')</label>
                            <div class="col-md-12">
                                 {{ Form::file('community_logo') }}
                                @if($errors->has('community_logo'))
                                <strong for="community_logo" class="help-block">{{ $errors->first('community_logo') }}</strong>
                                @endif
                            </div>
                        </div>
                    </div>
                    </div>
                    <!-- Community Logo -->
                </div>

                <div class="row"> 
                    <div class="col-xl-12 col-lg-6"> 
                        <div class="mb-3 {{$errors->has('mycourse') ? config('constants.ERROR_FORM_GROUP_CLASS') : ''}}">
                        <label class="form-label">@lang('admin.my_courses')</label>
                        {!! Form::textarea('mycourse', old('mycourse',getSetting('mycourse')), ['rows'=>'6','class' => 'form-control', 'placeholder' => '']) !!}
                        @if($errors->has('mycourse'))
                        <strong for="mycourse" class="help-block">{{ $errors->first('mycourse') }}</strong>
                        @endif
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
<script type="text/javascript" src="{{ asset('ckeditor/js/ckeditor.js') }}"></script>


<script type="text/javascript">
jQuery(document).ready(function(){
    jQuery('#frmSetting').validate({
        rules: {
            about: {
                required: true
            },
            privacy_policy: {
                required: true
            }
        }
    });
});
</script>

<script>

    document.querySelectorAll('#frmSetting .ckeditor-init').forEach(function(item, i){
        CKEDITOR.replace( item , {
            customConfig : 'config.js',
            toolbar : 'Basic',
            height : '15em'
        }).on('change', function() {
            this.updateElement();
        });
    });

</script>






@endsection