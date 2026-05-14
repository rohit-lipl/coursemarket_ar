@extends('auth.app')
@section('content')

<div class="login-wrapper">
        <div class="container">
            <div class="row justify-content-center justify-content-lg-between align-items-center">
                <div class="col-xl-12 col-lg-12">
                    @if($user->stripe_account_id==NULL)
                    <div class="login-content text-center">
                        <p>@lang('website.membership_page.membership_subscribed')</p>
                        <h3>@lang('website.membership_page.stripe_account_note')</h3>
                        <div class="text-create">@lang('website.membership_page.create_your_account_here')</div>
                       
                        <a  target="_blank" href="{{$stripe_connect_url}}" class="btn dark-btn md-btn">@lang('website.membership_page.create_account')</a>
                        <div class="bottom-text">@lang('website.membership_page.account_settings_note')</div>
                    </div>
                    @else
                     <div class="login-content text-center">
                        <p>@lang('website.membership_page.membership_subscribed')</p>
                        <a href="{{route('home')}}" class="btn dark-btn md-btn">@lang('website.actions.go_to_home')</a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

@endsection

@section('styles')
<style>
 .login-content h3 {
    color: #FEC681;
    font-size: 35px;
    display: block;
    width: 44%;
    margin: 0px auto;
    font-weight: 600;
    line-height: 40px;
}   

.login-content p {
    margin-bottom: 5px;
}

.text-create {
    color: #fff;
    font-size: 25px;
    font-weight: 500;
    margin: 10px 0px;
}

.login-content a.btn {
    margin-top: 10px;
}

.login-content .bottom-text {
    color: #ffc488;
    font-size: 16px;
    font-weight: 700;
    margin-top: 20px;
}


</style>
@endsection 

@section('scripts')

@endsection
