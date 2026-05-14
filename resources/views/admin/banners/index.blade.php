@extends('admin.layouts.app')
@section('content')
                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h3 class="text-blue m-0">@lang('admin.menu.banners')</h3>
                        <a href="{{route('admin.banners.create')}}" class="btn dark-btn mt-0 small-btn">@lang('admin.add_banner')</a>
                    </div>

                    <div class="admin-wrapper">
                        <div class="admin-table">
                            <div class=" mb-4">
                                <div class="table-responsive">
                                    <table class="table table-striped" id="banners" width="100%" cellspacing="0">
                                        <thead>
                                            <tr>
                                                <th scope="col">@lang('admin.image')</th>
                                                <!-- <th scope="col">Course Name</th> -->
                                                <th scope="col">@lang('admin.title')</th>
                                                <th scope="col">@lang('admin.sub_title')</th>
                                                <th scope="col">@lang('admin.activate')</th>
                                                <th scope="col">@lang('admin.action')</th> 
                                            </tr>
                                        </thead>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
    @endsection
@section('styles')
<!-- Custom styles for this page -->
<link href="{{ asset('admin-theme/vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
@endsection    

@section('scripts')
<!-- Page level plugins -->
<script src="{{ asset('admin-theme/vendor/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('admin-theme/vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>
<script type="text/javascript">
    $.ajaxSetup({
          headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          }
    });

  jQuery(document).ready(function(){
    getBanners();
});
 
function getBanners(){
    jQuery('#banners').dataTable().fnDestroy();
    jQuery('#banners tbody').empty();
    jQuery('#banners').DataTable({
        processing: false,
        serverSide: true,
        ajax: {
            url: '{{ route('admin.banners.getBanners') }}',
            method: 'POST'
        },
        columns: [
            {data: 'banner_picture', name: 'banner_picture', class: 'text-center', orderable: false, searchable: false, "width": "15%"},
            // {data: 'course.title', name: 'course.title'},
            {data: 'title', name: 'title'},
            {data: 'sub_title', name: 'sub_title'},
            {data: 'is_active', name: 'is_active', class: 'text-center', "width": "10%"},
            {data: 'action', name: 'action', orderable: false, searchable: false, "width": "15%"},
        ],
        order: [[0, 'desc']]
    });
}  

</script>
@endsection


