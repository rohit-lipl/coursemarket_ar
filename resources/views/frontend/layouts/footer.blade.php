    <footer id="footer">
        <div class="container">
            <div class="row gx-md-5 justify-content-center">
                <div class="col-xl-6 col-lg-4 col-md-6">
                    <!--<img src="{{ asset('web_assets/frontend') }}/images/foot-logo.png" alt="" class="img-fluid">-->
                    @php $footer_logo = getSetting('footer_logo'); @endphp
                      @if(isset($footer_logo) && $footer_logo!=''  && \Storage::exists(config('constants.SETTING_IMAGE_URL').$footer_logo)) 
                      <img src="{{asset(config('constants.SETTING_IMAGE_URL_GET')).'/'.$footer_logo }}" alt="" class="img-fluid">
                    @endif
                </div>

                <div class="col-xl-6 col-lg-8 col-md-12">
                    <ul class="navbar-nav ml-lg-auto flex-row flex-wrap align-items-center justify-content-between">
                        <li class="nav-item"><a href="{{route('privacy-policy')}}">@lang('website.nav.privacy_policy')</a></li>
                        <li class="nav-item"><a href="{{route('terms')}}">@lang('website.nav.terms')</a></li>
                        <li class="nav-item"><a href="{{route('about')}}">@lang('website.nav.contact_us')</a></li>
                        <li class="nav-item"><a href="{{route('eula')}}">@lang('website.nav.eula')</a></li>
                        <li class="nav-item"><a href="{{route('return-policy')}}">@lang('website.nav.return_policy')</a></li>
                        <li class="nav-item"><a href="{{route('disclaimer')}}">@lang('website.nav.disclaimer')</a></li>
                        <li class="nav-item"><a href="{{route('acceptable-policy')}}">@lang('website.nav.acceptable_policy')</a></li>
                    </ul>

                    <p class="p1 text-white"><b>@lang('website.footer.subscribe_newsletter')</b></p>

                   {!! Form::open(['method' => 'POST','route' => ['subscribe'],'class' => 'form-horizontal','id' => 'subscribe']) !!}
                    <div class="footer-subscribe">
                        <div class="input-group">
                        <span class="input-group-text" id="basic-addon1"><i class="fa fa-envelope"></i></span>
                        {!! Form::email('email', old('email',''), ['class' => 'form-control', 'placeholder' => __('website.footer.email_address'),'id'=>'email','aria-describedby'=>'basic-addon1','data-error-container' => '#error_subcribe']) !!}
                        
                        </div>

                        <button class="white-btn m-0" type="submit">@lang('buttons.subscribe')</button>
                    </div>
                     <span id="email_validate" style="color: #ff0000 !important;"> </span>
                    {!! Form::close() !!}
                    <p class="p2 text-white mt-4 text-md-start text-center"> @lang('website.footer.copyright') &copy; {{ config('app.name', 'Laravel') }} | {{date('Y')}} | @lang('website.footer.all_rights_reserved')</p>
                </div>
            </div>
        </div>
    </footer>
  


    
