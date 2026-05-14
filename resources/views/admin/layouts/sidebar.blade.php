        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
            <a class="sidebar-brand" href="{{route('admin.dashboard')}}">
                <div class="sidebar-brand-logo">
                      @php $logo = getSetting('logo'); @endphp
                      @if(isset($logo) && $logo!=''  && \Storage::exists(config('constants.SETTING_IMAGE_URL').$logo)) 
                      <img src="{{asset(config('constants.SETTING_IMAGE_URL_GET')).'/'.$logo }}" alt="" class="img-fluid" width="110">
                      @endif
                </div>
            </a>

             @can('admin.dashboard')
            <li class="nav-item {{ Route::currentRouteName() == 'admin.dashboard' ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('admin.dashboard') }}"> <i class="fas fa fa-tachometer"></i><span>@lang('admin.menu.dashboard')</span>
                </a>
            </li>
              @endcan

             @can('admin.categories.index')
            <li class="nav-item {{ Str::is('admin.categories.*', Route::currentRouteName()) ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('admin.categories.index') }}"> <i class="fas fa-fw fa-bars"></i><span>@lang('admin.menu.categories')</span>
                </a>
            </li>
              @endcan

              @can('admin.tags.index')
            <li class="nav-item {{  Str::is('admin.tags.*', Route::currentRouteName()) ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('admin.tags.index') }}"> <i class="fa fa-globe"></i><span>@lang('admin.menu.tags')</span>
                </a>
            </li>
              @endcan  

              @can('admin.plans.index')
            <li class="nav-item {{ Str::is('admin.plans.*', Route::currentRouteName())  ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('admin.plans.index') }}"> <i class="fa fa-recycle"></i><span>@lang('admin.menu.plans')</span>
                </a>
            </li>
              @endcan       

             @can('admin.users.index')
            <li class="nav-item {{ Str::is('admin.users.*', Route::currentRouteName()) ? 'active' : '' }}">
                <a class="nav-link" href="{{route('admin.users.index')}}">
                     <i class="fas fa-fw fa-users"></i><span>@lang('admin.menu.users')</span>
                </a>
            </li>
              @endcan     

             @can('admin.courses.index')
            <li class="nav-item {{ Str::is('admin.admin-courses.*', Route::currentRouteName())  ? 'active' : '' }}">
                <a class="nav-link" href="{{route('admin.admin-courses.index')}}">
                   <i class="fa-solid fa-book"></i><span>@lang('admin.menu.courses')</span>
                </a>
            </li>
             @endcan  

            @can('admin.coupons.index')
            <li class="nav-item {{ Str::is('admin.coupons.*', Route::currentRouteName()) ? 'active' : '' }}">
                <a class="nav-link" href="{{route('admin.coupons.index')}}">
                   <i class="fa-solid fa-gift"></i><span>@lang('admin.menu.coupons')</span>
                </a>
            </li>
             @endcan 

            @can('admin.reviews.index')
            <li class="nav-item {{ Str::is('admin.reviews.*', Route::currentRouteName())  ? 'active' : '' }}">
                <a class="nav-link" href="{{route('admin.reviews.index')}}">
                   <i class="fas fa-fw fa-users"></i><span>@lang('admin.menu.reviews')</span>
                </a>
            </li>
             @endcan


            @can('admin.contacts.index')
            <li class="nav-item {{ Str::is('admin.contacts.*', Route::currentRouteName()) ? 'active' : '' }}">
                <a class="nav-link" href="{{route('admin.contacts.index')}}">
                   <i class="fas fa-fw fa-users"></i><span>@lang('admin.menu.contacts')</span>
                </a>
            </li>
             @endcan


            @can('admin.transactions.index')
            <li class="nav-item {{ Str::is('admin.transactions.*', Route::currentRouteName()) ? 'active' : '' }}">
                <a class="nav-link" href="{{route('admin.transactions.index')}}">
                   <i class="fas fa-fw fa-exchange"></i><span>@lang('admin.menu.transactions')</span>
                </a>
            </li>
             @endcan


            @can('admin.subscriptions.index')
            <li class="nav-item {{ Str::is('admin.subscriptions.*', Route::currentRouteName()) ? 'active' : '' }}">
                <a class="nav-link" href="{{route('admin.subscriptions.index')}}">
                   <i class="fas fa-fw fa-users"></i><span>@lang('admin.menu.subscriptions')</span>
                </a>
            </li>
             @endcan


            @can('admin.pages.index')
            <li class="nav-item {{ Str::is('admin.pages.*', Route::currentRouteName()) ? 'active' : '' }}">
                <a class="nav-link" href="{{route('admin.pages.index')}}">
                   <i class="fa fa-file-text"></i><span>@lang('admin.menu.pages')</span>
                </a>
            </li>
             @endcan

             @can('admin.banners.index')
             <li class="nav-item {{ Str::is('admin.banners.*', Route::currentRouteName())  ? 'active' : '' }}">
                 <a class="nav-link" href="{{route('admin.banners.index')}}">
                    <i class="fa fa-file-text"></i><span>@lang('admin.menu.banner')</span>
                 </a>
             </li>
              @endcan

       

            <div class="">
                <a href="#" class="logout-btn" data-toggle="modal" data-target="#logoutModal"><span>@lang('buttons.logout')</span> <img src="{{ asset('web_assets/admin')}}/images/logout-icon.svg" alt="" class="img-fluid"></a>

            </div>
        </ul>
