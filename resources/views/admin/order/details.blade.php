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
.order_quantity{
  width: 30%;
  text-align:center;
}
.order_quantity_width{
  width: 50%;
  text-align:center;
}
</style>
<div class="card">
  <div class="card-body">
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
    <div class="row">
      <div class="col-md-9">
        <form action="{{ route('order.addDiscount',$orders[0]['id'])}}" method="POST">
          @csrf
          <div class="row">
            <div class="col-md-5">
              <input type="text" id="formValidationName"  class="form-control" placeholder="Discount Amount" name="discount" required />
            </div>
            <div class="col-md-5">
              <input type="text" id="formValidationOldBalance"  class="form-control" placeholder="Old Balance" name="old_balance" required />
            </div>
            <div class="col-md-2">
              <button type="submit" name="submitButton" value="submit" class="btn btn-primary">Submit</button>
            </div>
          </div>
        </form>
      </div>
      <div class="col-md-3">
        <a href="{{route('order.generate-invoice',$orders[0]['id'])}}" class="btn btn-primary"> <i class="bx bx-download me-1" aria-hidden="true"></i> Generate Invoice</a>
      </div>
    </div>
  </div>
</div>

<!-- Advanced Search -->
<div class="card">
  <div class="card-datatable table-responsive">
    <div id="DataTables_Table_0_wrapper" class="dataTables_wrapper dt-bootstrap5 no-footer">
      <div class="card-header flex-column flex-md-row">
        <div class="head-label text-center">
          <h5 class="card-title" style="float: left;">Order Detail Lists</h5>
        </div>
      </div>
      <div class="card-datatable text-nowrap">
        <div class="row">
          <div class="col-12 col-lg-6">
            <div class="card mb-4">
              <div class="card-header d-flex justify-content-between">
                <h5 class="card-title m-0">Customer Details</h5>
              </div>
              <div class="card-body">
                <h6>Cutomer Name : {{ $orders[0]->customer_name }}</h6>
                <h6>Cutomer Email : {{ $orders[0]->email }}</h6>
                <h6>Cutomer Mobile : {{ $orders[0]->mobile }}</h6>
                {{-- <h6>Status : {{ ($orders[0]->status==1)?'Complete': (($orders[0]->status==2)?'Reject':'Pending') }}</h6> --}}
                <div class="row">
                  <div class="col-2 col-lg-2">
                    <h6>Status :</h6>
                  </div>
                  <div class="col-10 col-lg-10">
                    <select name="status" id="status" class="form-control">
                      <option value="0" {{ $orders[0]->status==0?'selected':'' }} class="text-primary">Pending</option>
                      <option value="1" {{ $orders[0]->status==1?'selected':'' }} class="text-success">Complete</option>
                      <option value="2" {{ $orders[0]->status==2?'selected':'' }} class="text-danger">Cancel</option>
                    </select>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-12 col-lg-6">
            <div class="card mb-4">
              <div class="card-header d-flex justify-content-between">
                <h5 class="card-title m-0">Customer Address</h5>
              </div>
              <div class="card-body">
                <p class="mb-4">{{ $orders[0]->address }}</p>
                <h6>Order Date : {{ date('d-m-Y', strtotime($orders[0]->order_date)) }}</h6>
              </div>

            </div>
          </div>
        </div>
        <table id="OrdersTables" class="datatables-ajax table table-bordered">
          <thead>
            <tr>
                <th>#</th>
                @if($orders[0]->status==0)
                <th>Action</th>
                @endif
                <th>Product Name</th>
                <th>Packing Style</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Total Price</th>
            </tr>
          </thead>
          <tbody>
            @foreach($orders as $key => $o)
            <tr>
              <td>{{ $key+1 }}</td>
              @if($orders[0]->status==0)
              <td>
                <a class="btn btn-danger btn-sm" onclick="deleteItem(<?=$o['order_details_id']?>, <?=$o['id']?>)" title="Delete" href="javascript:;">
                  <i class="bx bx-trash-alt me-1" aria-hidden="true"></i>
                </a>
              </td>
              @endif
              <td>{{ $o->product_name }} </td>
              <td>{{ $o->packing_style }}</td>
              <td>
                <input type="text" name="order_quantity" id="{{ 'quantity'.$o['order_details_id'] }}" class="{{ ($orders[0]->status!=0)?'order_quantity_width':'order_quantity' }}" value="{{ $o->quantity }}" {{ ($orders[0]->status!=0)?'disabled':'' }} >
                @if($orders[0]->status==0)
                  <a href="javascript:;" class="update_order_qty_btn btn btn-primary" attr-order-id="{{$o['order_details_id']}}">
                    <i class="fa fa-wrench" aria-hidden="true"></i>
                  </a>
                @endif
              </td>
              <td>&#8377;{{ number_format($o->order_price, 2) }}</td>
              <td>&#8377;{{ number_format($o->order_price*$o->quantity, 2) }}</td>
            </tr>
            @endforeach
            <tr>
              <th style="text-align: right;" colspan="<?=($orders[0]->status==0)?6:5?>">Total Amount</th>
              <th>&#8377;{{ number_format($orders[0]->total_amount, 2) }}</th>
            </tr>
            @if($orders[0]->discount>0)
            <tr>
              <th style="text-align: right;" colspan="<?=($orders[0]->status==0)?6:5?>">Discount</th>
              <th>&#8377;{{ number_format($orders[0]->discount, 2) }}</th>
            </tr>
            @endif
            <tr>
              <th style="text-align: right;" colspan="<?=($orders[0]->status==0)?6:5?>">Old Balance</th>
              <th>&#8377;{{ number_format($orders[0]->old_balance, 2) }}</th>
            </tr>
            <tr>
              <th style="text-align: right;" colspan="<?=($orders[0]->status==0)?6:5?>">Final Amount</th>
              <th>&#8377;{{ number_format($orders[0]->final_amount, 2) }}</th>
            </tr>
          </tbody>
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
@endpush
@push('script')
<script>
$(document).on('change', '#status', function(e){
  var status = $('#status').val();
  var order_id = "{{ $orders[0]->id }}";
  $.ajax({
    type:'POST',
    url:"{{ route('order.update_status') }}",
    dataType: "json",
    data:{
        status: status,
        order_id: order_id,
        _token   : "{{csrf_token()}}"
    },
    success: function (response) {
      alert(response.msg);
      location.reload();
    }
  });
});

function deleteItem(item_id, order_id){
    if (confirm("Are you sure you want to delete this item?")) {
        $.ajax({
            type:'POST',
            url:"{{ route('order.deleteItem') }}",
            dataType: "json",
            data:{
                item_id: item_id,
                order_id: order_id,
                _token   : "{{csrf_token()}}"
            },
            success: function (response) { 
                //console.log(response);
                alert(response.msg);
                location.reload();
            }
        });
    } else {
        console.log("Deletion cancelled.");
    }
}

$(document).on('click', '.update_order_qty_btn', function(e){
  let order_detail_id = $(this).attr('attr-order-id');
  let quantity = $('#quantity'+order_detail_id).val();
  $.ajax({
    type:'POST',
    url:"{{ route('order.quantity.update') }}",
    dataType: "json",
    data:{
      order_detail_id: order_detail_id,
      quantity: quantity,
      _token   : "{{csrf_token()}}"
    },
    success: function (response) { 
      //console.log(response);
      alert(response.msg);
      location.reload();
    }
  });
});
</script>
@endpush