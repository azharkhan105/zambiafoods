@extends('admin.layouts.app')
@push('style-datatable')
<link rel="stylesheet" href="{{ asset('backend/assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css') }}">
<link rel="stylesheet" href="{{ asset('backend/assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css') }}">
<link rel="stylesheet" href="{{ asset('backend/assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.css') }}">
<link rel="stylesheet" href="{{ asset('backend/assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css') }}">
<link rel="stylesheet" href="{{ asset('backend/assets/vendor/libs/flatpickr/flatpickr.css') }}" />
<!-- Row Group CSS -->
<link rel="stylesheet" href="{{ asset('backend/assets/vendor/libs/datatables-rowgroup-bs5/rowgroup.bootstrap5.css') }}">
@endpush
@section('panel')
<style>
.pagination-div{ 
  padding: 10px 25px 10px 10px;
  float: right;
  margin-top: 15px;
}
</style>
<div class="card">
  <div class="card-body">
    <div class="row">
      @php
      if(isset($_GET['from_date']) && !empty($_GET['from_date'])){
        $from_date = old('from_date') ? old('from_date') : @$_GET['from_date'];
      }else{
        $from_date = date('Y-m-d', strtotime(' -2 day'));
      }
      
      if(isset($_GET['to_date']) && !empty($_GET['to_date'])){
        $to_date   = old('to_date') ? old('to_date') : @$_GET['to_date']; 
      }else{
        $to_date = date('Y-m-d');
      }
       
      
      @endphp
      <div class="col-md-12">
        <form action="" method="GET" id="DateSearchForm">
          <div class="row">
            <div class="col-md-5">
              <input type="date" id="from_date" class="form-control" placeholder="From Date" name="from_date" value="<?=$from_date;?>" required />
            </div>
            <div class="col-md-5">
              <input type="date" id="to_date" class="form-control" placeholder="To Date" name="to_date" value="<?=$to_date;?>" required />
            </div>
            <div class="col-md-2">
              <button type="submit" class="btn btn-primary">Search</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Advanced Search -->
<div class="card">
  <div class="card-datatable table-responsive">
    @if(Session::has('success'))
    <div class="alert alert-success">
        {{ Session::get('success') }}
        @php
          Session::forget('success');
        @endphp
    </div>
    @endif
    @if(Session::has('error'))
    <div class="alert alert-danger">
        {{ Session::get('error') }}
        @php
          Session::forget('error');
        @endphp
    </div>
    @endif
    <div id="DataTables_Table_0_wrapper" class="dataTables_wrapper dt-bootstrap5 no-footer">
      <div class="card-header flex-column flex-md-row">
        <div class="head-label text-center">
          <h5 class="card-title" style="float: left;">Order Lists</h5>
        </div>
      </div>
      <div class="card-datatable text-nowrap">
        <table id="OrdersTables" class="datatables-ajax table table-bordered">
          <thead>
            <tr>
                <th>#</th>
                <th>Cutomer Name</th>
                <th>Cutomer Email</th>
                <th>Cutomer Mobile</th>
                <th>Order Date</th>
                <th>Total Amount</th>
                <th>Discount</th>
                <th>Final Amount</th>
                <th>Action</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
  </div>
</div>
<!--/ Add New Credit Card Modal -->
@endsection
@push('script-datatable')
<script src="{{ asset('backend/assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>
<script src="{{ asset('backend/assets/js/tables-datatables-basic.js') }}"></script>
<script type="text/javascript"> 
@php 
$from_date = date('Y-m-d', strtotime(' -2 day'));
if(!empty($_GET['from_date'])){
  $from_date = date('Y-m-d', strtotime($_GET['from_date']));
}

$to_date = date('Y-m-d');
if(!empty($_GET['to_date'])){
  $to_date = date('Y-m-d', strtotime($_GET['to_date']));
}
@endphp
$(document).ready(function(){
  var from_date = "{{$from_date}}";
  var to_date = "{{$to_date}}";
  // DataTable
  $('#OrdersTables').DataTable({
    processing: true,
    serverSide: true,
    order: [[0, "desc"]],
    pageLength:25,
    ajax: {
      url :"{{route('getAllOrders')}}",
      data : { 'from_date':from_date, 'to_date':to_date },
      type : "GET"
    },
    columns: [
      {data: 'id', name: 'id'},
      {data: 'customer_name', name: 'customers.customer_name'},
      {data: 'customer_email', name: 'customers.customer_email'},
      {data: 'customer_mobile', name: 'customers.customer_mobile'},
      {data: 'order_date', name: 'orders.order_date'},
      {data: 'total_amount', name: 'orders.total_amount'},
      {data: 'discount', name: 'orders.discount'},
      {data: 'final_amount', name: 'orders.final_amount'},
      {data: 'Action', "orderable": false}
    ],
    columnDefs: [{
      "targets": 8,
      "orderable": false,
      "render": function (data, type, row, meta) {
        let text="";
        let base_url="{{URL::to('/') }}";
        let view_url =base_url+"/admin/orders/details/"+row["encrypted_id"];
        let delete_url =base_url+"/admin/orders/destroy/"+row["encrypted_id"];
        let generate_invoice =base_url+"/admin/orders/generate-invoice/"+row["encrypted_id"];
        return `
        <a title="View" class="btn btn-primary btn-sm" href="${view_url}">
          <i class="bx bx-show-alt me-1" aria-hidden="true"></i>
        </a>
        <a title="Download Invoice" class="btn btn-primary btn-sm" href="${generate_invoice}">
          <i class="bx bx-download me-1" aria-hidden="true"></i>
        </a>
        <!--a class="btn btn-danger btn-sm" onclick="return confirm(\'Are you sure you want to delete this record?\');" title="Delete" href="${delete_url}">
          <i class="bx bx-trash-alt me-1" aria-hidden="true"></i>
        </a-->`
      }
    }],
  });
});
</script>
@endpush