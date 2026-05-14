@extends('admin.layouts.app')
@section('content')
                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h3 class="text-blue m-0">Plans</h3>
                        <a href="{{route('admin.plans.create')}}" class="btn dark-btn mt-0 small-btn">Add Plan</a>
                    </div>

                    <div class="admin-wrapper">
                        <div class="admin-table">
                            <div class=" mb-4">
                                <div class="table-responsive">
                                    <table class="table table-striped" id="plans" width="100%" cellspacing="0">
                                        <thead>
                                            <tr>
                                                <th scope="col">Name</th>
                                                <th scope="col">Activate</th>
                                                <th scope="col">Action</th> 
                                            </tr>
                                        </thead>
                                        <tfoot>
                                        <tr>
                                            <th>Name</th>
                                            <th>Activate</th>
                                            <th>Action</th>
                                        </tr>
                                       </tfoot>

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
    getPlans();
});
 
function getPlans(){
    jQuery('#plans').dataTable().fnDestroy();
    jQuery('#plans tbody').empty();
    jQuery('#plans').DataTable({
        processing: false,
        serverSide: true,
        ajax: {
            url: '{{ route('admin.plans.getPlans') }}',
            method: 'POST'
        },
        columns: [
            {data: 'name', name: 'name'},
            {data: 'is_active', name: 'is_active', class: 'text-center', "width": "10%"},
            {data: 'action', name: 'action', orderable: false, searchable: false, "width": "15%"},
        ],
        order: [[0, 'desc']]
    });
}  

</script>
@endsection


