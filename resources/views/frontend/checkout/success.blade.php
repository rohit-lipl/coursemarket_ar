@extends('auth.app')
@section('content')

<div class="login-wrapper">
        <div class="container">
            <div class="row justify-content-center justify-content-lg-between align-items-center">
                <div class="col-xl-12 col-lg-12">
                   
                     <div class="login-content text-center">
                        <p>@lang('website.payment.course_purchased')</p>
                        <a href="{{route('home')}}" class="btn dark-btn md-btn">@lang('website.actions.go_to_home')</a>
                    </div>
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
