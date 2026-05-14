@extends('frontend.layouts.app')
@section('styles')
<style type="text/css">
    .iframe_view{
        height: 100vh;
    }
    .iframe_div{
        margin-bottom: -7px;
    }
</style>
@endsection

@section('content')

<div class="iframe_div">
    <div class="section-title title-with-btn mb-3 mt-4 p-2">
        <h2 class="text-blue mb-3 mb-md-0">{{$course->title}}</h2>
        <div class="text-md-end">
            <!-- <a href="{{route('course-details',$course->slug)}}" class="btn blue-btn md-btn mt-0">Back</a> -->
             <a href="{{url()->previous()}}" class="btn blue-btn md-btn mt-0">@lang('buttons.back')</a>
        </div>
    </div>
        <iframe src="{{$url}}" class="iframe_view"  height="100vh" width="100%"></iframe>
</div>

@endsection
