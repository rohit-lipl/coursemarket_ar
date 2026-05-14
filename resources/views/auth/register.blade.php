@extends('auth.app')
@section('content')

<div class="login-wrapper">
        <div class="container">
            <div class="row justify-content-center justify-content-lg-between align-items-center">
                <div class="col-xl-7 col-lg-6">
                    <div class="login-content">
                        <h2 class="h1">@lang('website.auth.already_have_account')</h2>
                        <p>@lang('website.auth.login_to_get_started')</p>
                        <a href="{{route('login')}}" class="btn dark-btn md-btn">@lang('buttons.login')</a>
                        <a href="{{route('home')}}" class="btn dark-btn md-btn">@lang('buttons.home')</a>
                    </div>
                </div>

                <div class="col-xl-5 col-lg-6 mt-5 mt-lg-0">
                    <div class="box-with-shadow py-4 px-3 px-md-5">
                        <h3 class="text-blue mb-3">@lang('website.auth.register_intro')</h3>
                        <div class="bts">
                            <a href="#" class="fblogin social"><i class="fa fa-facebook"></i><span>@lang('website.auth.login_with_facebook')</span></a>
                            <a href="#" class="gplogin social"><i class="fa fa-google-plus"></i><span>@lang('website.auth.login_with_google')</span></a>
                            <a href="#" class="linklogin social"><i class="fa fa-linkedin"></i><span>@lang('website.auth.login_with_linkedin')</span></a>
                        </div>

                        <div class="seprate-text text-center">
                            <p>@lang('website.auth.or')</p>
                        </div>


                            @if($flash = session('error'))            
                            <div class="alert alert-danger alert-dismissible" role="alert">
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
                                {{ $flash }}
                            </div>
                            @endif
                            @if($flash = session('success'))      
                            <div class="alert alert-success alert-dismissible" role="alert">
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span></button>
                                {{ $flash }}
                            </div>
                            @endif


                        <form method="POST" action="{{ route('register') }}" id="frmRegister" class="user mt-4">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">@lang('website.auth.enter_first_name')</label>
                                <input type="text" class="form-control @error('first_name') is-invalid @enderror" name="first_name" value="{{ old('first_name') }}" placeholder="@lang('website.auth.enter_first_name')">
                                @if($errors->has('first_name'))
                                 <strong for="first_name" class="invalid-feedback">{{ $errors->first('first_name') }}</strong>
                                @endif
                            </div>

                            <div class="mb-3">
                                <label class="form-label">@lang('website.auth.enter_last_name')</label>
                                <input type="text" class="form-control @error('last_name') is-invalid @enderror" name="last_name" value="{{ old('last_name') }}" placeholder="@lang('website.auth.enter_last_name')">
                                @if($errors->has('last_name'))
                                 <strong for="last_name" class="invalid-feedback">{{ $errors->first('last_name') }}</strong>
                                @endif
                            </div>

                            <div class="mb-3">
                                <label class="form-label">@lang('website.auth.username')</label>
                                <input type="text" class="form-control @error('username') is-invalid @enderror" name="username" value="{{ old('username') }}" placeholder="@lang('website.auth.enter_username')" id="username">
                                @if($errors->has('username'))
                                 <strong for="username" class="invalid-feedback">{{ $errors->first('username') }}</strong>
                                @endif
                            </div>


                            <div class="mb-3">
                                <label class="form-label">@lang('website.auth.enter_email')</label>
                                <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="@lang('website.auth.enter_email')" >
                                 @if($errors->has('email'))
                                    <strong for="email" class="invalid-feedback">{{ $errors->first('email') }}</strong>
                                @endif
                            </div>

                            <div class="mb-3">
                                <label class="form-label">@lang('website.auth.password')</label>
                                <div class="input-group">
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" name="password" id="password" placeholder="@lang('website.auth.password')" data-error-container = "#error_pass">
                                    <span toggle="#password" class="fa fa-fw fa-eye field-icon toggle-password password-eye"></span>
                                    @if($errors->has('password'))
                                    <strong for="password" class="invalid-feedback">{{ $errors->first('password') }}</strong>
                                    @endif
                                 </div>
                                 <span id="error_pass"> </span>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">@lang('website.auth.confirm_password')</label>
                                <div class="input-group">
                                     <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" name="password_confirmation" id="password_confirmation" placeholder="@lang('website.auth.confirm_password')" data-error-container = "#error_passconfirm">
                                     <span toggle="#password_confirmation" class="fa fa-fw fa-eye field-icon toggle-password-confirm password-eye"></span>

                                    @if($errors->has('password_confirmation'))
                                    <strong for="password_confirmation" class="invalid-feedback">{{ $errors->first('password_confirmation') }}</strong>
                                    @endif
                                 </div>
                                 <span id="error_passconfirm"> </span>
                            </div>

                            <div class="privacy-text mt-3 mb-3">
                                <div class="custom-control custom-checkbox small"> 
                                    <input type="checkbox" class="custom-control-input" name="privacy" id="customCheck" data-error-container="#error_privacy">
                                    <label class="custom-control-label" for="customCheck">{!! __('website.auth.privacy_accept', ['policy' => '<a href="'.route('privacy-policy').'">'.__('website.auth.privacy_policy').'</a>']) !!}</label>
                                </div>
                                <span id="error_privacy"> </span>
                            </div>


                             <button type="submit" class="btn dark-btn mt-1">@lang('buttons.register')
                                    </button>

                            
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>


@endsection

 @section('styles')
<!-- Custom styles for this page -->
 <style type="text/css">
    .help-block{
      color:#ff0000 !important;
    }
 </style>

@endsection  

@section('scripts')
<script type="text/javascript">
jQuery(document).ready(function(){

    jQuery.validator.addMethod("noSpace", function(value, element) { 
      return value.indexOf(" ") < 0 && value != ""; 
    }, @json(__('website.validation.no_space')));

    jQuery.validator.addMethod("alphanumeric", function(value, element) {
        return this.optional(element) || /^[\w.]+$/i.test(value);
    }, @json(__('website.validation.alphanumeric')));

    jQuery.validator.addMethod("alphates", function(value, element) {
        return this.optional(element) || /^[a-zA-Z\s]+$/.test(value);
    }, @json(__('website.validation.letters_spaces')));

    jQuery('#frmRegister').validate({
        rules: {
            first_name: {
                required: true
            },
            last_name: {
                required: true
            },
            username: {
                required: true,
                required: true,
                minlength:6,
                maxlength:25,
                noSpace: true,
                alphanumeric:true,
            },
            email: {
                required: true,
                email: true
            },
            privacy: {
                required: true,
            },
            password: {
                required: true,
                minlength:6,
                noSpace:true
            },
            password_confirmation: {
                required: true,
                equalTo: '[name="password"]'
            }
        }
    });
});
</script>

 <script>

    $(".toggle-password").click(function () {
        $(this).toggleClass("fa-eye fa-eye-slash");
        var input = $($(this).attr("toggle"));
        if (input.attr("type") == "password") {
            input.attr("type", "text");
        } else {
            input.attr("type", "password");
        }
    });


     $(".toggle-password-confirm").click(function () {
        $(this).toggleClass("fa-eye fa-eye-slash");
        var input = $($(this).attr("toggle"));
        if (input.attr("type") == "password") {
            input.attr("type", "text");
        } else {
            input.attr("type", "password");
        }
    });

</script>

<script>
$(document).ready(function(){
    // Function to remove spaces when input changes
    $('#username').on('input', function() {
        $(this).val($(this).val().trim());
    });
});
</script>
@endsection
