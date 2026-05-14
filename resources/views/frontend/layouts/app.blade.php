<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>{{ config('app.name', 'Laravel') }}</title>
  @php $favicon = getSetting('favicon'); @endphp
  @if(isset($favicon) && $favicon!=''  && \Storage::exists(config('constants.SETTING_IMAGE_URL').$favicon))
  <link rel="shortcut icon" href="{{ \Storage::url(config('constants.SETTING_IMAGE_URL_GET').$favicon) }}">
  @endif
    <!-- Bootstrap -->
    <link href="{{ asset('web_assets/frontend/css/bootstrap.min.css') }}" rel="stylesheet">
    <!-- font-awesome -->
    <link href="{{ asset('web_assets/frontend/css/font-awesome-4.7.0/css/font-awesome.css') }}" rel="stylesheet">
    <link href="{{ asset('web_assets/frontend/css/slick.css') }}" rel="stylesheet">
    <link href="{{ asset('web_assets/frontend/css/slick-theme.css') }}" rel="stylesheet">
    <!-- Custom style Css -->
    <link href="{{ asset('web_assets/frontend/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('css/rtl.css') }}" rel="stylesheet">
    <link href="{{ asset('toastr/toastr.css') }}" rel="stylesheet">
     @yield('styles')
</head>

<body class="{{ app()->getLocale() === 'ar' ? 'rtl locale-ar' : 'ltr locale-en' }}">
    <!-- Start Header -->
    @include('frontend.layouts.header')

    @yield('content')

    @include('frontend.layouts.footer')

    <!-- jQuery library -->
    <script src="{{ asset('web_assets/frontend/js/jquery.min.js') }}"></script>
    <script src="{{ asset('web_assets/frontend/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('web_assets/frontend/js/slick.js') }}"></script>
    <script src="{{ asset('toastr/toastr.min.js') }}"></script> 

    <script type="text/javascript" src="{{ asset('js/jquery-validation/dist/jquery.validate.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('js/jquery-validation/dist/additional-methods.min.js') }}"></script>



    <script type="text/javascript">
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    @if($flash = (session('error') ?: session('danger')))            
    toastr.error('{{ $flash }}', "",{
      "positionClass": "toast-top-right",
      //"progressBar": true,
      "closeButton": true,
    });
    @endif
    @if($flash = session('success'))      
    toastr.success('{{ $flash }}', "",{
      "positionClass": "toast-top-right",
      //"progressBar": true,
      "closeButton": true,
    });
    @endif


    var formValidationOptions = {
        errorElement: 'strong', //default input error message container
        errorClass: 'help-block', // default input error message class
        focusInvalid: true, // do not focus the last invalid input
        ignore: "",
        errorPlacement: function (error, element) { // render error placement for each input type
            if (element.attr("data-error-container")) {
                error.appendTo(element.attr("data-error-container"));
            }else{
                error.insertAfter(element); // for other inputs, just perform default behavior
            }
        },
        highlight: function (element) { // hightlight error inputs
            jQuery(element)
                .closest('.form-group').addClass('{{ config("constants.ERROR_FORM_GROUP_CLASS") }}').removeClass('has-success'); // set error class to the control group
        },
        unhighlight: function (element) { // revert the change done by hightlight
            jQuery(element)
                .closest('.form-group').removeClass('{{ config("constants.ERROR_FORM_GROUP_CLASS") }}'); // set error class to the control group
        },
        success: function (label) {
            label
            .closest('.form-group').removeClass('{{ config("constants.ERROR_FORM_GROUP_CLASS") }}'); // set success class to the control group
        }
    };
     </script>
     <script type="text/javascript">
        jQuery('#subscribe').validate({
            rules: {
                email: {
                    required: true,
                    email:true
                }
               
            }
            ,
         errorPlacement: function (error, element) {
                var name = $(element).attr("id");
               error.appendTo($("#" + name + "_validate"));
            },
        });
        </script>
  @yield('scripts')

</body>

</html>
