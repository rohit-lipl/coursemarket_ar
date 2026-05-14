@extends('admin.layouts.app')
@section('content')
                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h3 class="text-blue m-0">@lang('admin.menu.categories')</h3>
                        <a href="{{route('admin.categories.create')}}" class="btn dark-btn mt-0 small-btn">@lang('admin.add_category')</a>
                    </div>

                    <div class="admin-wrapper">
                        <div class="admin-table">
                            <div class=" mb-4">
                                <div class="table-responsive">
                                    <table class="table table-striped" id="categories" width="100%" cellspacing="0">
                                        <thead>
                                            <tr>
                                                <th scope="col">@lang('admin.image')</th>
                                                <th scope="col">@lang('admin.title')</th>
                                                <th scope="col">@lang('admin.parent')</th>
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
    getCategories();
});
 
function getCategories(){
    jQuery('#categories').dataTable().fnDestroy();
    jQuery('#categories tbody').empty();
    jQuery('#categories').DataTable({
        processing: false,
        serverSide: true,
        ajax: {
            url: '{{ route('admin.categories.getCategories') }}',
            method: 'POST'
        },
        columns: [
            {data: 'category_picture', name: 'category_picture', class: 'text-center', orderable: false, searchable: false, "width": "15%"},
            {data: 'title', name: 'title'},
            {data: 'parent.title', name: 'parent.title', orderable: false },
            {data: 'is_active', name: 'is_active', class: 'text-center', "width": "10%"},
            {data: 'action', name: 'action', orderable: false, searchable: false, "width": "15%"},
        ],
        order: [[0, 'desc']]
    });
}  

</script>
@endsection


