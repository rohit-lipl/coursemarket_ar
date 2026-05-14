@extends('admin.layouts.app')
@section('content')
                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h3 class="text-blue m-0">@lang('admin.menu.tags')</h3>
                        <a href="{{route('admin.tags.create')}}" class="btn dark-btn mt-0 small-btn">@lang('admin.add_tag')</a>
                    </div>

                    <div class="admin-wrapper">
                        <div class="admin-table">
                            <div class=" mb-4">
                                <div class="table-responsive">
                                    <table class="table table-striped" id="tags" width="100%" cellspacing="0">
                                        <thead>
                                            <tr>
                                                <th scope="col">@lang('admin.title')</th>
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
    getTags();
});
 
function getTags(){
    jQuery('#tags').dataTable().fnDestroy();
    jQuery('#tags tbody').empty();
    jQuery('#tags').DataTable({
        processing: false,
        serverSide: true,
        ajax: {
            url: '{{ route('admin.tags.getTags') }}',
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


