
 @extends('admin.layouts.app')
 @section('content')

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h3 class="text-blue m-0">Admin User</h3>
                        <!-- <a href="#" class="btn dark-btn mt-0 small-btn">Add User</a> -->
                    </div>

                    <div class="admin-wrapper">
                        <div class="admin-table">
                            <div class=" mb-4">
                                <div class="table-responsive">
                                    <table class="table table-striped" id="users" width="100%" cellspacing="0">
                                        <thead>
                                            <tr>
                                                <th scope="col">Image</th>
                                                <th scope="col">Full Name</th>
                                                <th scope="col">User Name</th>
                                                <th scope="col">Email</th>
                                                <th scope="col">Registration&nbsp;Date</th> 
                                                <th>Status</th>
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
jQuery(document).ready(function(){
    getUsers();
});
 
function getUsers(){
    jQuery('#users').dataTable().fnDestroy();
    jQuery('#users tbody').empty();
    jQuery('#users').DataTable({
        processing: false,
        serverSide: true,
        ajax: {
            url: '{{ route('admin.users.getUsers') }}',
            method: 'POST'
        },
        columns: [
            {data: 'profile_picture', name: 'profile_picture', class: 'text-center', orderable: false, searchable: false},
            {data: 'first_name', name: 'first_name'},
            {data: 'username', name: 'username'},
            {data: 'email', name: 'email'},
            {data: 'created_at', name: 'created_at'},
            {data: 'is_active', name: 'is_active', class: 'text-center', "width": "5%", orderable: false, searchable: false},
            {data: 'action', name: 'action', orderable: false, searchable: false, "width": "15%"},
        ],
        order: [[0, 'desc']]
    });
}
</script>
@endsection
 

           