@extends('auth.app')
@section('content')

<div class="login-wrapper">
    <div class="container">
        <div class="row justify-content-center justify-content-lg-between align-items-center">
            <div class="col-xl-3 col-lg-3"></div>    
            <div class="col-xl-5 col-lg-6 mt-5 mt-lg-0">
                <div class="box-with-shadow py-4 px-3 px-md-5">
                    <h3 class="text-blue mb-3">{!! __('website.auth.welcome_back') !!}</h3>

                    <div class="bts"></div>
                    <div class="seprate-text text-center"></div>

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

                    <form class="user mt-4" method="POST" action="{{ route('admin.admin-login') }}" id="frmLogin">
                         @csrf
                        <div class="mb-3">
                            <label class="form-label">@lang('website.auth.enter_email')</label>
                            <!-- <input type="email" class="form-control" placeholder="Enter Your Email ID" value=""> -->
                             <input id="email" type="email" class="form-control autoFillOff form-control-user @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus  placeholder="@lang('website.auth.enter_email')">
                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror

                        </div>

                        <div class="mb-3">
                            <label class="form-label">@lang('website.auth.password')</label>
                            <div class="input-group">
                                <input id="password-field" type="password" class="form-control autoFillOff form-control-user @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="@lang('website.auth.enter_password')" data-error-container = "#error_pass">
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
                                <!-- <input type="checkbox" class="custom-control-input"  name="remember" id="remember" <?php //echo old('remember')?'checked':''; ?>  value="1">
                                <label class="custom-control-label" for="remember">{{ __('Remember Me') }}</label> -->

                            </div>

                            @if(Route::has('password.request'))
                              <div class="text-center">
                                <a href="{{ route('password.request') }}" class="small font-weight-normal forgot-password">@lang('website.auth.forgot_password')</a>
                              </div>
                            @endif
                        </div>

                         <button type="submit" class="btn dark-btn  mt-4 btn-user btn-block">
                          @lang('buttons.login')
                        </button>
                         
                    </form>
                </div>
            </div>

            <div class="col-xl-3 col-lg-3"></div> 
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
