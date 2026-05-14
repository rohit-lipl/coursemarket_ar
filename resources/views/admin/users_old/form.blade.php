
 @extends('admin.layouts.app')
 @section('content')

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <div class="d-flex align-items-center justify-content-between mb-5">
                        <h3 class="text-blue m-0">User Edit</h3>
                    </div>

                    <div class="admin-wrapper">
                        <div class="custom-form">
                            <form>
                                <div class="row">
                                    <div class="col-xl-3 col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label">Full Name</label>
                                            <input type="text" class="form-control" placeholder="Enter Title Full Name" value="">
                                        </div>
                                    </div>

                                    <div class="col-xl-3 col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label">User Name</label>
                                            <input type="text" class="form-control" placeholder="Enter User Name" value="">
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label">Email Id</label>
                                            <input type="email" class="form-control" placeholder="Enter Title Email Id" value="">
                                        </div>
                                    </div>

                                    <div class="col-xl-3 col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label">Registration Date</label>
                                            <input type="text" class="form-control" placeholder="Enter Registration Date" value="">
                                        </div>
                                    </div>
        
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label">Image</label>
                                            
                                            <div class="form-group position-relative mb-3">
                                                <input class="form-control" placeholder="Select a file" readonly="true" >
                                                <div class="fileUpload">
                                                    <span>Browse</span>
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
        
                                    <div class="col-lg-6">
                                        <div class="mb-3">
                                            <label class="form-label">Membership</label>
                                            <input type="text" class="form-control" placeholder="Enter Title Email Id" value="">
                                        </div>
                                    </div>
 
                                    <div class="col-md-12 text-right">
                                        <button type="submit" class="btn dark-btn border-0 md-btn">Save</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endsection
 

           