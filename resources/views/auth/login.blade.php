@extends('auth.app')
@section('content')

<div class="login-wrapper">
        <div class="container">
            <div class="row justify-content-center justify-content-lg-between align-items-center">
                <div class="col-xl-7 col-lg-6">
                    <div class="login-content">
                        <h2 class="h1">@lang('website.auth.new_here')</h2>
                        <p>@lang('website.auth.signup_to_join')</p>
                        <a href="{{route('register')}}" class="btn dark-btn md-btn">@lang('buttons.sign_up')</a>
                        <a href="{{route('home')}}" class="btn dark-btn md-btn">@lang('buttons.home')</a>
                    </div>
                </div>

                 @if(session()->has('coupon_id'))
                 {{session()->forget('coupon_id')}}
                 @endif

                <div class="col-xl-5 col-lg-6 mt-5 mt-lg-0">
                    <div class="box-with-shadow py-4 px-3 px-md-5">
                        <h3 class="text-blue mb-3">{!! __('website.auth.welcome_back') !!}</h3>
                        <div class="bts">
                            <a href="{{route('auth.facebook')}}" class="fblogin social"><i class="fa fa-facebook"></i><span>@lang('website.auth.login_with_facebook')</span></a>
                            <a href="{{route('auth.google')}}" class="gplogin social"><i class="fa fa-google-plus"></i><span>@lang('website.auth.login_with_google')</span></a>
                            <a href="{{route('auth.linkedin')}}" class="linklogin social"><i class="fa fa-linkedin"></i><span>@lang('website.auth.login_with_linkedin')</span></a>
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

                        <form  method="POST" action="{{ route('login') }}" id="frmLogin" class="user mt-4">
                             @csrf
                            <div class="mb-3">
                                <label class="form-label">@lang('website.auth.enter_email')</label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="@lang('website.auth.enter_email')" @if(isset($_COOKIE["email"]))  value="{{ $_COOKIE['email'] }}" @endif>
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">@lang('website.auth.password')</label>
                                <div class="input-group">
                                     <input type="password" class="form-control  @error('password') is-invalid @enderror" name="password" id="password-field" @if(isset($_COOKIE["password"]))  value="{{ $_COOKIE['password'] }}" @endif  placeholder="@lang('website.auth.password')" data-error-container = "#error_pass">
                                     <span toggle="#password-field" class="fa fa-fw fa-eye field-icon toggle-password password-eye"></span>
                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                 </div>
                                 <span id="error_pass"> </span>
                            </div>

                            <div class="privacy-text d-flex justify-content-between align-items-center">
                                <div class="custom-control custom-checkbox small">
                                        <input type="checkbox" class="custom-control-input" id="remember" name="remember" value="1" @if(isset($_COOKIE["email"]))  checked="" @endif>
                                        <label class="custom-control-label" for="remember">@lang('website.auth.remember_me')</label>
                                    </div>

                                @if (Route::has('password.request'))  
                                <a class="small font-weight-normal forgot-password" href="{{ route('password.request') }}">@lang('website.auth.forgot_password')</a>
                                @endif
                            </div>

                            <button type="submit" class="btn dark-btn mt-4">@lang('buttons.login')
                                    </button>
                             
                            <div class="privacy-text mt-4">
                                <p>@lang('website.auth.signup_terms')<br><a href="{{route('terms')}}">@lang('website.auth.terms_and_condition')</a> & <a href="{{route('privacy-policy')}}">@lang('website.auth.privacy_policy')</a></p>
                            </div>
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
    jQuery('#frmLogin').validate({
        rules: {
            email: {
                required: true,
                email: true
            },
            password: {
                required: true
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

</script>
@endsection
