@extends('frontend.layouts.app')
@section('content')

    <section class="inner-banner">
        <div class="container">
            <h1>{{ __("website.common.course_builder") }}</h1>
        </div>
    </section>

    <section class="course-builder-main over-banner pt-0">
        <div class="container">
            <div class="box-with-shadow">
                <div class="py-5 px-3 px-md-5">
                    <div class="section-title title-with-btn mb-5">
                        <h2 class="text-blue mb-3 mb-md-0">{{ __("website.lesson.course_overview") }}</h2>
                        <div class="text-md-end">
                            <a href="course-builder.html" class="btn blue-btn md-btn mt-0">{{ __("buttons.back") }}</a>
                            <a href="#" class="btn dark-btn md-btn mt-0"><i class="fa fa-plus-circle" aria-hidden="true"></i> {{ __("buttons.add") }}</a>
                        </div>
                    </div>
                    <div class="course-builder-inner">
                        <div class="add-more-box mb-4">
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-3">
                                    <label class="form-label">{{ __("website.lesson.enter_lesson_title") }}</label>
                                    <a href="#"><img src="{{ asset('web_assets/frontend')}}/images/delete-box.svg" alt=""></a>
                                </div>

                                <input type="password" class="form-control" placeholder="{{ __("website.lesson.enter_lesson_title") }}">

                                <div class="form-group position-relative my-3">
                                    <input class="form-control" placeholder="{{ __("buttons.choose_file") }}">
                                    <div class="fileUpload">
                                        <span>{{ __("website.common.browse") }}</span>
                                        <input id="uploadBtn" type="file" class="upload">
                                    </div>
                                </div>

                                <div class="img-thumb-with-close">
                                    <img src="{{ asset('web_assets/frontend')}}/images/thumb.png" alt="">
                                    <a href="#" class="thumb-play">
                                        <img src="{{ asset('web_assets/frontend')}}/images/play-thumb.svg" alt="">
                                    </a>
                                    <a href="#" class="thumb-close"><img src="{{ asset('web_assets/frontend')}}/images/close-icon.svg" alt=""></a>
                                </div>
                            </div>
                        </div>

                        <div class="add-more-box mb-4">
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-3">
                                    <label class="form-label">{{ __("website.lesson.enter_lesson_title") }}</label>
                                    <a href="#"><img src="{{ asset('web_assets/frontend')}}/images/delete-box.svg" alt=""></a>
                                </div>

                                <input type="password" class="form-control" placeholder="{{ __("website.lesson.enter_lesson_title") }}">

                                <div class="form-group position-relative my-3">
                                    <input class="form-control" placeholder="{{ __("buttons.choose_file") }}">
                                    <div class="fileUpload">
                                        <span>{{ __("website.common.browse") }}</span>
                                        <input id="uploadBtn" type="file" class="upload">
                                    </div>
                                </div>

                                <div class="img-thumb-with-close">
                                    <img src="{{ asset('web_assets/frontend')}}/images/thumb.png" alt="">
                                    <a href="#" class="thumb-play">
                                        <img src="{{ asset('web_assets/frontend')}}/images/play-thumb.svg" alt="">
                                    </a>
                                    <a href="#" class="thumb-close"><img src="{{ asset('web_assets/frontend')}}/images/close-icon.svg" alt=""></a>
                                </div>
                            </div>
                        </div>

                        <div class="text-center">
                            <a href="#" class="btn dark-btn border-0">{{ __("buttons.save") }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


@endsection
