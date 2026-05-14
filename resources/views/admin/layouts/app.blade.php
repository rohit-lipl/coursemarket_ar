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
  <link rel="shortcut icon" href="{{asset(config('constants.SETTING_IMAGE_URL_GET')).'/'.$favicon }}">
  @endif
    <!-- Bootstrap -->
    <link rel="stylesheet" href="{{ asset('web_assets/admin/css/bootstrap.min.css')}}">

    <!-- font-awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" rel="stylesheet">
     <link href="{{ asset('web_assets/frontend/css/font-awesome-4.7.0/css/font-awesome.css') }}" rel="stylesheet">
    <!-- <link href="{{ asset('web_assets/admin/css/all.min.css')}}" rel="stylesheet"> -->
    <!-- Custom styles for this template-->
    <link href="{{ asset('web_assets/admin/css/sb-admin-2.css')}}" rel="stylesheet">
    <link href="{{ asset('web_assets/frontend/css/style.css')}}" rel="stylesheet">
    <link href="{{ asset('css/rtl.css') }}" rel="stylesheet">
    <link href="{{asset('sweetalert/sweetalert.css')}}" rel="stylesheet">
    <link href="{{ asset('toastr/toastr.css') }}" rel="stylesheet">
      @yield('styles')
</head>
<body id="page-top" class="{{ app()->getLocale() === 'ar' ? 'rtl locale-ar' : 'ltr locale-en' }}">
    <div id="wrapper">
     @include('admin.layouts.sidebar')
     <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
               <!-- Topbar -->
                @include('admin.layouts.header')
                <!-- End of Topbar -->  

                 <!-- Begin Page Content -->
                <div class="container-fluid">
                  @if($flash = (session('error') ?: session('danger')))
                      <div class="alert alert-danger alert-dismissible" role="alert">
                          <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                           {{ $flash }}
                      </div>
                  @endif
                  @if($flash = session('success'))
                      <div class="alert alert-success alert-dismissible" role="alert">
                          <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                           {{ $flash }}
                      </div>
                  @endif
                </div>

                @yield('content')
            </div>
            <!-- End of Main Content -->
         </div>
          <!-- End of Content Wrapper -->
    </div>
    <!-- End of Page Wrapper -->


      <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">@lang('admin.logout_modal_title')</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="@lang('buttons.close')">
                        <!-- <span aria-hidden="true">×</span> -->
                    </button>
                </div>
                <div class="modal-body">@lang('admin.logout_modal_body')</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">@lang('buttons.cancel')</button>
                    <form id="frm-logout" action="{{ route('logout') }}" method="POST" style="display: none;">
                        {{ csrf_field() }}
                    </form>
                    <a href="{{ route('logout') }}" class="btn dark-btn  mt-4 btn-user" onclick="event.preventDefault(); document.getElementById('frm-logout').submit();">
                        @lang('buttons.logout')
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- jQuery library -->
    <script src="{{ asset('web_assets/admin')}}/js/jquery.min.js"></script>

    <!-- Popper JS -->
    <script src="{{ asset('web_assets/admin')}}/js/popper.min.js"></script>

    <!-- Latest compiled JavaScript -->
    <script src="{{ asset('web_assets/admin')}}/js/bootstrap.min.js"></script>

    <script src="{{ asset('web_assets/admin')}}/js/sb-admin-2.min.js"></script>
    <script src="{{asset('sweetalert/sweetalert.min.js')}}"></script>
     <script src="{{ asset('toastr/toastr.min.js') }}"></script> 

    <script type="text/javascript">
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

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


    @yield('scripts')

</body>

</html>
        
