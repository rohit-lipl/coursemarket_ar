@extends('auth.app')
@section('content')

<div class="login-wrapper">
        <div class="container">
            <div class="row justify-content-center justify-content-lg-between align-items-center">
                <div class="col-xl-12 col-lg-12">
                    <div class="login-content text-center">
                        <p>@lang('website.membership_page.cancelled_subscription')</p>
                        <a href="{{route('home')}}" class="btn dark-btn md-btn">@lang('website.actions.go_to_home')</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('styles')

@endsection 

@section('scripts')

@endsection
