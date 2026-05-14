@extends('auth.app')

@section('content')

<div class="login-wrapper">
        <div class="container">
            <div class="row justify-content-center justify-content-lg-between align-items-center">

                <div class="col-xl-3 col-lg-3 mt-5 mt-lg-0"></div>
                <div class="col-xl-6 col-lg-6 mt-5 mt-lg-0">
                    <div class="box-with-shadow py-4 px-3 px-md-5">
                        <h3 class="text-blue mb-3">{{ __('Reset Password') }}</h3>
                        <form class="user" method="POST" action="{{ route('password.update') }}" id="frmResetPassword">
                                @csrf
                                <input type="hidden" name="token" value="{{ $token }}">
                                <div class="form-group" hidden>
                                    <input  id="email" type="email" class="form-control  form-control-user @error('email') is-invalid @enderror" name="email" value="{{ $email ?? old('email') }}" required autocomplete="email" autofocus  placeholder="Enter {{ __('E-Mail Address') }}...">
                                    @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div> <br>

                                <div class="form-group">
                                    <input id="password" type="password" class="form-control  form-control-user @error('password') is-invalid @enderror" name="password" required autocomplete="password" autofocus  placeholder="Enter {{ __('Password') }}...">
                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div> <br>

                                <div class="form-group">
                                    <input id="password-confirm" type="password" class="form-control  form-control-user @error('password') is-invalid @enderror" name="password_confirmation" required autocomplete="password" autofocus  placeholder="Enter {{ __('Confirm Password') }}...">
                                    @error('password_confirmation')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <button type="submit" class="btn dark-btn mt-4">
                                    {{ __('Reset Password') }}
                                </button>
                                </form>
                         <hr>
                        <div class="text-center">
                            <a class="small" href="{{ route('login')}}">Already have an account? Login!</a>
                        </div>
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
    jQuery('#frmResetPassword').validate({
        rules: {
            // email: {
            //     required: true,
            //     email: true
            // },
            password: {
                required: true
            },
            password_confirmation: {
                required: true,
                equalTo: '[name="password"]'
            }
        }
    });
});
</script>
@endsection
