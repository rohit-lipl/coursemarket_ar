 @extends('admin.layouts.app')
 @section('content')
      <!-- Begin Page Content -->
    <div class="container-fluid">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h3 class="text-blue m-0">Subcriptions</h3>
        </div>

        <div class="admin-wrapper">
            <div class="admin-table">
                <div class=" mb-4">
                    <div class="table-responsive">
                        <table class="table table-striped" id="subcriptions" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th scope="col">User</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Plan</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Action</th>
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
    getSubscriptions();
});
 
function getSubscriptions(){
    jQuery('#subcriptions').dataTable().fnDestroy();
    jQuery('#subcriptions tbody').empty();
    jQuery('#subcriptions').DataTable({
        processing: false,
        serverSide: true,
        ajax: {
            url: '{{ route('admin.subscriptions.getSubscriptions') }}',
            method: 'POST'
        },
        columns: [
            {data: 'user.first_name', name: 'user.first_name'},
            {data: 'user.email', name: 'user.email'},
            {data: 'plan.name', name: 'plan.name'},
            {data: 'status', name: 'status', class: 'text-center', "width": "10%"},
            {data: 'is_active', name: 'is_active', class: 'text-center', "width": "15%"},
        ],
        order: [[0, 'desc']]
    });
}  

</script>
@endsection

