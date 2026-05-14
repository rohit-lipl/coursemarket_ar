
@extends('auth.app')
@section('content')
<div class="login-wrapper">
        <div class="container">
            <div class="row justify-content-center justify-content-lg-between align-items-center">

                <div class="col-xl-3 col-lg-3 mt-5 mt-lg-0"></div>
                <div class="col-xl-6 col-lg-6 mt-5 mt-lg-0">
                    <div class="box-with-shadow py-4 px-3 px-md-5">
                        <h3 class="text-blue mb-3">@lang('website.auth.reset_password')</h3>

                        @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                        @endif

                        <form class="user" method="POST" action="{{ route('password.email') }}" id="frmForgetPassword">
                            @csrf
                            <div class="form-group">
                                <input id="email" type="email" class="form-control form-control-user @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus  placeholder="@lang('website.auth.enter_email')">
                                @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>

                             <button type="submit" class="btn dark-btn mt-4">
                                @lang('buttons.send_password_reset_link')
                            </button>
                        </form>
                         <hr>
                        @if (Route::has('register'))
                        <div class="text-center">
                            <a href="{{ route('register') }}" class="small font-weight-normal forgot-password">@lang('website.auth.create_account')</a>
                        </div>
                        @endif
                        @if (Route::has('login'))
                        <div class="text-center">
                            <a href="{{ route('login') }}" class="small font-weight-normal forgot-password">@lang('website.auth.go_to_login')</a>
                        </div>
                        @endif
                    </div>
                </div>
               <div class="col-xl-3 col-lg-3 mt-5 mt-lg-0"></div>
            </div>
        </div>
    </div>

@endsection
@section('scripts')
<script type="text/javascript">
jQuery(document).ready(function(){
    jQuery('#frmForgetPassword').validate({
        rules: {
            email: {
                required: true,
                email: true
            }
        }
    });
});
</script>
@endsection
