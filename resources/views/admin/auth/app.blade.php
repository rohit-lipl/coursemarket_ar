<!DOCTYPE html>
<!-- <html lang="en"> -->
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
     <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Bootstrap -->
    <link href="{{ asset('web_assets/frontend/css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- font-awesome -->
    <link href="{{ asset('web_assets/frontend/css/font-awesome-4.7.0/css/font-awesome.min.css') }}" rel="stylesheet">
    <link href="{{ asset('web_assets/frontend/css/slick.css') }}" rel="stylesheet">
    <link href="{{ asset('web_assets/frontend/css/slick-theme.css') }}" rel="stylesheet">

    <!-- Custom style Css -->
    <link href="{{ asset('web_assets/frontend/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('css/rtl.css') }}" rel="stylesheet">
    @yield('styles')
</head>
<body class="{{ app()->getLocale() === 'ar' ? 'rtl locale-ar' : 'ltr locale-en' }}">
    <div class="language-switcher auth-language-switcher">
        <a href="{{ route('language.switch', 'en') }}" class="{{ app()->getLocale() === 'en' ? 'active' : '' }}">@lang('website.english')</a>
        <span>/</span>
        <a href="{{ route('language.switch', 'ar') }}" class="{{ app()->getLocale() === 'ar' ? 'active' : '' }}">@lang('website.arabic')</a>
    </div>
    @yield('content')

    <!-- jQuery library -->
    <script src="{{ asset('web_assets/frontend')}}/js/jquery.min.js"></script>
    <script src="{{ asset('web_assets/frontend')}}/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('web_assets/frontend')}}/js/slick.js"></script>
    <script type="text/javascript" src="{{ asset('js/jquery-validation/dist/jquery.validate.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('js/jquery-validation/dist/additional-methods.min.js') }}"></script>
    
    <script>

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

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
    @yield('scripts')
</body>
</html>
