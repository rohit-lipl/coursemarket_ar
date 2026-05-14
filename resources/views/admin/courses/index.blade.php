 @extends('admin.layouts.app')
 @section('content')
      <!-- Begin Page Content -->
    <div class="container-fluid">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h3 class="text-blue m-0">Courses</h3>
        </div>

        <div class="admin-wrapper">
            <div class="admin-table">
                <div class=" mb-4">
                    <div class="table-responsive">
                        <table class="table table-striped" id="courses" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th scope="col">Course&nbsp;Name</th>
                                    <th scope="col">User</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Activate</th>
                                    <th scope="col">Premium</th>
                                    <th scope="col">Top</th>
                                    <th scope="col">Approval Request</th>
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


   <!-- <div class="modal fade" id="statusModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true"><img src="{{ asset('web_assets/frontend')}}/images/close-icon.svg" alt=""></span>
                </button>
                <div class="modal-body p-4">
                    <div class="section-title mb-3">
                        <h2 class="text-blue">Status</h2>
                    </div>

                    <div class="mb-1">
                        <select class="form-select form-control">
                            <option>Approved</option>
                            <option>Rejected</option>
                        </select>
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn dark-btn border-0">Submit</button>
                    </div>
                </div>

            </div>
        </div>
    </div>-->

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
    getCourses();
});
 
function getCourses(){
    jQuery('#courses').dataTable().fnDestroy();
    jQuery('#courses tbody').empty();
    jQuery('#courses').DataTable({
        processing: false,
        serverSide: true,
        ajax: {
            url: '{{ route('admin.admin-courses.getCourses') }}',
            method: 'POST'
        },
        columns: [
            {data: 'title', name: 'title'},
            {data: 'user.first_name', name: 'user.first_name', orderable: false },
            {data: 'user.email', name: 'user.email', orderable: false },
            {data: 'is_active', name: 'is_active', class: 'text-center', "width": "10%"},
            {data: 'is_premium', name: 'is_premium', class: 'text-center', "width": "10%"},
            {data: 'is_top', name: 'is_top', class: 'text-center', "width": "10%"},
            {data: 'is_complete', name: 'is_complete', class: 'text-center', "width": "10%"},
            {data: 'is_approved', name: 'is_approved', class: 'text-center'},
            {data: 'action', name: 'action', class: 'text-center', "width": "2%"},
        ],
        order: [[0, 'desc']],
        "drawCallback": function( settings, json ) {
            $(".status_change").change(function(){
             var request_id = $(this).attr("data-id");
             var status = $(this).val();
             changeStatus(request_id,status);
            });
        }


    });
}  


       function changeStatus(id,status){
        swal(
            {   
                title: "Are you sure?",
                text: "Do you really want to change status?",
                type: "warning",
                showLoaderOnConfirm: true,
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Yes, change it!",
                cancelButtonText: "No, cancel!",
                closeOnConfirm: false,
            },
            function(isConfirm){
              if(isConfirm) {
                window.location.href = "{{route('admin.admin-courses.index')}}/"+id+"/"+status+"/approveStatus";
              }else{
                //location.reload();
                return false;
              }
        });

     }



</script>
@endsection

