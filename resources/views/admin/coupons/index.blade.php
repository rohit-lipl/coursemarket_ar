 @extends('admin.layouts.app')
 @section('content')
      <!-- Begin Page Content -->
    <div class="container-fluid">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h3 class="text-blue m-0">Coupons</h3>
             <a href="{{route('admin.coupons.create')}}" class="btn dark-btn mt-0 small-btn">Add Coupon</a>
        </div>

        <div class="admin-wrapper">
            <div class="admin-table">
                <div class=" mb-4">
                    <div class="table-responsive">
                        <table class="table table-striped" id="coupon" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th scope="col">Coupon&nbsp;Name</th>
                                    <th scope="col">Code</th>
                                    <th scope="col">Amount</th>
                                    <th scope="col">Type</th>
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
    getCoupons();
});
 
function getCoupons(){
    jQuery('#coupon').dataTable().fnDestroy();
    jQuery('#coupon tbody').empty();
    jQuery('#coupon').DataTable({
        processing: false,
        serverSide: true,
        ajax: {
            url: '{{ route('admin.coupons.getCoupons') }}',
            method: 'POST'
        },
        columns: [
            {data: 'name', name: 'name'},
            {data: 'code', name: 'code'},
            {data: 'amount', name: 'amount'},
            {data: 'type', name: 'type'},
            {data: 'is_active', name: 'is_active', class: 'text-center', "width": "10%" ,orderable: false },
            {data: 'action', name: 'action', class: 'text-center', "width": "15%", orderable: false },
        ],
        order: [[0, 'desc']]

    });
}  

</script>
@endsection

