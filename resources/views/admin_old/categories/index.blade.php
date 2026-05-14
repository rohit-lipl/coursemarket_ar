@extends('admin.layouts.app')
@section('content')
 <!-- Begin Page Content -->
        <div class="container-fluid">
           <h1 class="h3 mb-2 text-gray-800">Categories</h1>
        <!-- Page Heading -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <a href="{{route('admin.categories.create')}}" class="btn btn-primary btn-sm btn-icon-split float-right">
                  <span class="icon text-white-50">
                    <i class="fas fa-plus"></i>
                  </span>
                  <span class="text">Add Category</span>
              </a>
            <h6 class="m-0 font-weight-bold text-primary">Categories</h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="tblCategories" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                        <th>Title</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                  </thead>
                  <tfoot>
                    <tr>
                        <th>Title</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                  </tfoot>
                </table>
              </div>
            </div>
          </div>
        </div>
        <!-- /.container-fluid -->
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
jQuery(document).ready(function(){
    getCategories();
});
 
function getCategories(){
    jQuery('#tblCategories').dataTable().fnDestroy();
    jQuery('#tblCategories tbody').empty();
    jQuery('#tblCategories').DataTable({
        processing: false,
        serverSide: true,
        ajax: {
            url: '{{ route('admin.categories.getCategories') }}',
            method: 'POST'
        },
        columns: [
            {data: 'title', name: 'title'},
            {data: 'is_active', name: 'is_active', class: 'text-center', "width": "10%"},
            {data: 'action', name: 'action', orderable: false, searchable: false, "width": "15%"},
        ],
        order: [[0, 'desc']]
    });
}
</script>
@endsection
