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
                <div class="py-5 px-4 px-md-5">
                    <div class="section-title title-with-btn mb-5">
                        <h2 class="text-blue mb-3 mb-md-0">{{ __("website.course.configure_your_course") }}</h2>
                        <span class="text-md-end"><a href="#" data-bs-toggle="modal" data-bs-target="#logoutModal" class="btn dark-btn md-btn mt-0"><i class="fa fa-plus-circle" aria-hidden="true"></i> {{ __("website.course.add_section") }}</a></span>
                    </div>
                    <div class="course-builder-inner">
                        <div class="course-builder-top-row">
                            <ul class="nav nav-tabs" id="myTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                	 <a class="nav-link active" aria-current="page" href="#">{{ __("website.common.course_details") }}</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                 <a class="nav-link" aria-current="page" href="{{route('course-section')}}">{{ __("website.common.course_section") }}</a>
                                </li>
                            </ul>
                            
						</div>
                          
                        <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="first" role="tabpanel" aria-labelledby="first-tab">
                                <form>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">{{ __("website.course.course_title") }}</label>
                                                <input type="text" class="form-control" placeholder="{{ __("website.course.enter_title") }}" value="">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">{{ __("website.common.description") }}</label>
                                                <textarea type="text" class="form-control" rows="5" placeholder="{{ __("website.common.description") }}" value=""></textarea>
                                            </div>
                                        </div>
            
                                        <div class="col-md-6">
                                            <label class="form-label text-center w-100">{{ __("website.course.cover_image") }}</label>
                                            <div class="add-plus-btn mb-4">
                                                <label for="input-file2">
                                                    <img class="img-fluid" src="{{ asset('web_assets/frontend')}}/images/drag-drop.svg" width="18">
                                                    <h6>{{ __("website.common.browse") }}</h6>
                                                </label>
                                                <input id="input-file2" type="file">
                                            </div>
                                        </div>
            
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label class="form-label">{{ __("website.common.categories") }}</label>
                                                <select class="form-select form-control" id="exampleSelect1">
                                                    <option>Enter {{ __("website.common.categories") }}</option>
                                                    <option>2</option>
                                                    <option>3</option>
                                                    <option>4</option>
                                                    <option>5</option>
                                                  </select>
                                              </div>
                                        </div>
            
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">{{ __("website.course.add_tag") }}</label>
                                                <div class="add-tag-btns">
                                                    <button>Laboratory <span class="close-btn-icon"><img class="img-fluid ml-2" src="{{ asset('web_assets/frontend')}}/images/btn-close.svg"></span></button>
                                                    <button>Lab <span class="close-btn-icon"><img class="img-fluid ml-2" src="{{ asset('web_assets/frontend')}}/images/btn-close.svg"></span></button>
                                                    <button>GxP <span class="close-btn-icon"><img class="img-fluid ml-2" src="{{ asset('web_assets/frontend')}}/images/btn-close.svg"></span></button>
                                                </div>
                                            </div>        
                                        </div>
            
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">{{ __("website.course.add_preview_video") }}</label>
                                                <div class="form-group position-relative">
                                                    <input class="form-control" placeholder="Enter Video">
                                                <div class="fileUpload">
                                                    <span>{{ __("website.common.browse") }}</span>
                                                    <input id="uploadBtn" type="file" class="upload">
                                                </div>
                                                </div>
                                            </div>
                                        </div>
            
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">{{ __("website.course.length_of_course") }}</label>
                                                <input type="text" class="form-control" placeholder="HH : MM" value="">
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">{{ __("website.course.downloadable_course_price") }}</label>
                                                <input type="text" class="form-control" placeholder="USD" value="">
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">{{ __("website.course.online_course_price") }}</label>
                                                <input type="text" class="form-control" placeholder="USD" value="">
                                            </div>
                                        </div>

                                        <div class="col-md-12 text-center">
                                            <button type="submit" class="btn dark-btn border-0 md-btn">{{ __("buttons.save") }}</button>
                                            <button class="btn blue-btn border-0 md-btn">{{ __("website.actions.submit_for_approval") }}</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
        
                            <div class="tab-pane fade" id="second" role="tabpanel" aria-labelledby="second-tab">
                                <div class="custom-table">
                                    <div class=" mb-4">
                                        <div class="table-responsive">
                                            <table class="table table-striped" id="dataTable3" width="100%" cellspacing="0">
                                                <tbody>
                                                    <tr>
                                                        <td><div class="number-td"><span>1</span> {{ __("website.lesson.course_overview") }}</div></td>
                                                        <td class="file-td"><i class="fa fa-file"></i> 3</td>
                                                        <td class="fw-normal">{{ __("buttons.view") }}</td>
                                                        <td>
                                                            <ul class="action-btns">
                                                                <li><a href="course-builder-edit.html"><img src="{{ asset('web_assets/frontend')}}/images/edit-pen.svg"></a></li>
                                                                <li><a href="#"><img src="{{ asset('web_assets/frontend')}}/images/delete-box.svg"></a></li>
                                                            </ul>
                                                        </td>
                                                    </tr>
                                                    
                                                    <tr>
                                                        <td><div class="number-td"><span>2</span> 7 reasons to start a mobile app development business</div></td>
                                                        <td class="file-td"><i class="fa fa-file"></i> 2</td>
                                                        <td class="fw-normal">{{ __("buttons.view") }}</td>
                                                        <td>
                                                            <ul class="action-btns">
                                                                <li><a href="course-builder-edit.html"><img src="{{ asset('web_assets/frontend')}}/images/edit-pen.svg"></a></li>
                                                                <li><a href="#"><img src="{{ asset('web_assets/frontend')}}/images/delete-box.svg"></a></li>
                                                            </ul>
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td><div class="number-td"><span>3</span> The Sprintkick story</div></td>
                                                        <td class="file-td"><i class="fa fa-file"></i> 3</td>
                                                        <td class="fw-normal">{{ __("buttons.view") }}</td>
                                                        <td>
                                                            <ul class="action-btns">
                                                                <li><a href="course-builder-edit.html"><img src="{{ asset('web_assets/frontend')}}/images/edit-pen.svg"></a></li>
                                                                <li><a href="#"><img src="{{ asset('web_assets/frontend')}}/images/delete-box.svg"></a></li>
                                                            </ul>
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td><div class="number-td"><span>4</span> 7 reasons to start a mobile app development business</div></td>
                                                        <td class="file-td"><i class="fa fa-file"></i> 2</td>
                                                        <td class="fw-normal">{{ __("buttons.view") }}</td>
                                                        <td>
                                                            <ul class="action-btns">
                                                                <li><a href="course-builder-edit.html"><img src="{{ asset('web_assets/frontend')}}/images/edit-pen.svg"></a></li>
                                                                <li><a href="#"><img src="{{ asset('web_assets/frontend')}}/images/delete-box.svg"></a></li>
                                                            </ul>
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td><div class="number-td"><span>5</span> The Sprintkick story</div></td>
                                                        <td class="file-td"><i class="fa fa-file"></i> 3</td>
                                                        <td class="fw-normal">{{ __("buttons.view") }}</td>
                                                        <td>
                                                            <ul class="action-btns">
                                                                <li><a href="course-builder-edit.html"><img src="{{ asset('web_assets/frontend')}}/images/edit-pen.svg"></a></li>
                                                                <li><a href="#"><img src="{{ asset('web_assets/frontend')}}/images/delete-box.svg"></a></li>
                                                            </ul>
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td><div class="number-td"><span>6</span> 7 reasons to start a mobile app development business</div></td>
                                                        <td class="file-td"><i class="fa fa-file"></i> 2</td>
                                                        <td class="fw-normal">{{ __("buttons.view") }}</td>
                                                        <td>
                                                            <ul class="action-btns">
                                                                <li><a href="course-builder-edit.html"><img src="{{ asset('web_assets/frontend')}}/images/edit-pen.svg"></a></li>
                                                                <li><a href="#"><img src="{{ asset('web_assets/frontend')}}/images/delete-box.svg"></a></li>
                                                            </ul>
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td><div class="number-td"><span>7</span> The Sprintkick story</div></td>
                                                        <td class="file-td"><i class="fa fa-file"></i> 3</td>
                                                        <td class="fw-normal">{{ __("buttons.view") }}</td>
                                                        <td>
                                                            <ul class="action-btns">
                                                                <li><a href="course-builder-edit.html"><img src="{{ asset('web_assets/frontend')}}/images/edit-pen.svg"></a></li>
                                                                <li><a href="#"><img src="{{ asset('web_assets/frontend')}}/images/delete-box.svg"></a></li>
                                                            </ul>
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td><div class="number-td"><span>8</span> 7 reasons to start a mobile app development business</div></td>
                                                        <td class="file-td"><i class="fa fa-file"></i> 2</td>
                                                        <td class="fw-normal">{{ __("buttons.view") }}</td>
                                                        <td>
                                                            <ul class="action-btns">
                                                                <li><a href="course-builder-edit.html"><img src="{{ asset('web_assets/frontend')}}/images/edit-pen.svg"></a></li>
                                                                <li><a href="#"><img src="{{ asset('web_assets/frontend')}}/images/delete-box.svg"></a></li>
                                                            </ul>
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td><div class="number-td"><span>9</span> The Sprintkick story</div></td>
                                                        <td class="file-td"><i class="fa fa-file"></i> 3</td>
                                                        <td class="fw-normal">{{ __("buttons.view") }}</td>
                                                        <td>
                                                            <ul class="action-btns">
                                                                <li><a href="course-builder-edit.html"><img src="{{ asset('web_assets/frontend')}}/images/edit-pen.svg"></a></li>
                                                                <li><a href="#"><img src="{{ asset('web_assets/frontend')}}/images/delete-box.svg"></a></li>
                                                            </ul>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <nav>
                                        <ul class="pagination justify-content-center mt-4">
                                            <li class="page-item disabled">
                                                <a class="page-link" href="javascript:void(0);" tabindex="-1"><i class="fa fa-chevron-left"></i></a>
                                            </li>
                                            <li class="page-item active" aria-current="page">
                                                <a class="page-link" href="javascript:void(0);">1</a>
                                            </li>
                                            <li class="page-item"><a class="page-link" href="javascript:void(0);">2</a></li>
                                            <li class="page-item"><a class="page-link" href="javascript:void(0);">3</a></li>
                                            <li class="page-item"><a class="page-link" href="javascript:void(0);">4</a></li>
                                            <li class="page-item"><a class="page-link" href="javascript:void(0);">5</a></li>
                                            <li class="page-item"><a class="page-link" href="javascript:void(0);">6</a></li>
                                            <li class="page-item">
                                                <a class="page-link" href="javascript:void(0);"><i class="fa fa-chevron-right"></i></a>
                                            </li>
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


@endsection
