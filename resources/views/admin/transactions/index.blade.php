 @extends('admin.layouts.app')
 @section('content')
      <!-- Begin Page Content -->
    <div class="container-fluid">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h3 class="text-blue m-0">Transactions</h3>
        </div>

        <div class="admin-wrapper">
            <div class="admin-table">
                <div class=" mb-4">
                    <div class="table-responsive">
                        <table class="table table-striped" id="transactions" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th scope="col">Course&nbsp;Name</th>
                                    <th scope="col">User</th>
                                    <th scope="col">Type</th>
                                    <th scope="col">Amount</th>
                                    <th scope="col">Discount Amount</th>
                                    <th scope="col">Transaction Id</th>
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
    getTransactions();
});
 
function getTransactions(){
    jQuery('#transactions').dataTable().fnDestroy();
    jQuery('#transactions tbody').empty();
    jQuery('#transactions').DataTable({
        processing: false,
        serverSide: true,
        ajax: {
            url: '{{ route('admin.transactions.getTransactions') }}',
            method: 'POST'
        },
        columns: [
            {data: 'course.title', name: 'course.title'},
            {data: 'user.first_name', name: 'user.first_name'},
            {data: 'type', name: 'type'},
            {data: 'amount', name: 'amount'},
            {data: 'discount_amount', name: 'discount_amount'},
            {data: 'txn_id', name: 'txn_id'},
           
        ],
        order: [[0, 'desc']]
    });
}  

</script>
@endsection

