 @extends('admin.layouts.app')
 @section('content')
      <!-- Begin Page Content -->
    <div class="container-fluid">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h3 class="text-blue m-0">Contacts</h3>
        </div>

        <div class="admin-wrapper">
            <div class="admin-table">
                <div class=" mb-4">
                    <div class="table-responsive">
                        <table class="table table-striped" id="contacts" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th scope="col">First Name</th>
                                    <th scope="col">Last Name</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Phone</th>
                                    <th scope="col">comment</th>
                    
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
    getContacts();
});
 
function getContacts(){
    jQuery('#contacts').dataTable().fnDestroy();
    jQuery('#contacts tbody').empty();
    jQuery('#contacts').DataTable({
        processing: false,
        serverSide: true,
        ajax: {
            url: '{{ route('admin.contacts.getContacts') }}',
            method: 'POST'
        },
        columns: [
            {data: 'first_name', name: 'first_name'},
            {data: 'last_name', name: 'last_name'},
            {data: 'email', name: 'email'},
            {data: 'phone', name: 'phone'},
            {data: 'comment', name: 'comment',"width": "30%"},
        ],
        order: [[0, 'desc']]
    });
}  

</script>
@endsection

