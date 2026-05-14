    <header id="header">
        <nav class="navbar navbar-expand-lg navbar-light">
            <div class="container">
                <a class="navbar-brand" href="{{route('home')}}">
                <!--<img src="{{ asset('web_assets/frontend/images/logo.png') }}" alt="" class="img-fluid">-->
                  @php $front_logo = getSetting('front_logo'); @endphp
                    @if(isset($front_logo) && $front_logo!=''  && \Storage::exists(config('constants.SETTING_IMAGE_URL').$front_logo)) 
                    <img src="{{asset(config('constants.SETTING_IMAGE_URL_GET')).'/'.$front_logo }}" alt="" class="img-fluid">
                  @endif
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#collapsibleNavbar" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                 @php $authUser = Auth::user(); @endphp

                <div class="collapse navbar-collapse justify-content-end" id="collapsibleNavbar">
                    <ul class="navbar-nav align-items-lg-center">
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('home')}}">@lang('website.nav.home')</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link " href="{{route('about')}}">@lang('website.nav.about')</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link " href="{{route('course-filter')}}">@lang('website.nav.courses')</a>
                        </li>

                        @if(!$authUser)
                       
                        <li class="nav-item">  
                            <a class="nav-link " href="{{route('login')}}">@lang('website.nav.login')</a>
                        </li>
                         @endif  

                        @if($authUser)
                    
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="true">
                                 @if(isset($authUser) && $authUser->getMedia('profile_picture')->count() > 0 && file_exists($authUser->getFirstMedia('profile_picture')->getPath()))
                                <img src="{{ $authUser->getFirstMedia('profile_picture')->getFullUrl() }}" alt="" class="img-fluid user-header-img" width="55" style="border-radius: 200px;">
                                 @else
                                 <img class="img-fluid user-header-img" src="{{asset(config('constants.NO_IMAGE_URL')) }}" width="55" style="border-radius: 200px;">
                                 @endif

                            </a>

                            <div class="dropdown-menu" data-popper-placement="bottom-start">
                              <a class="dropdown-item" href="{{route('users-profile')}}">@lang('website.nav.view_profile')</a>
                              <a class="dropdown-item" href="{{route('courses.index')}}">@lang('website.nav.my_courses')</a>
                              <a class="dropdown-item" href="{{route('user-memberships')}}">@lang('website.nav.membership')</a>
                              <a class="dropdown-item" href="{{route('user-logout')}}">@lang('website.nav.sign_out')</a>
                            </div>
                        </li>
                         @endif  
                        <li class="nav-item language-switcher">
                            <a class="nav-link {{ app()->getLocale() === 'en' ? 'active' : '' }}" href="{{ route('language.switch', 'en') }}">@lang('website.english')</a>
                            <span class="nav-link px-0">/</span>
                            <a class="nav-link {{ app()->getLocale() === 'ar' ? 'active' : '' }}" href="{{ route('language.switch', 'ar') }}">@lang('website.arabic')</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
