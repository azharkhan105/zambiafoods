@extends('admin.layouts.app')
@section('panel')
<style>
.pagination-div{ 
  padding: 10px 25px 10px 10px;
  float: right;
  margin-top: 15px;
}
</style>
<!-- Advanced Search -->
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
    <form action="{{ route('admin.reports') }}" method="POST" id="orderReportsFilter">
    @csrf
    <div class="row">
      <div class="col-md-3">
        @php $from_date = old('from_date') ? old('from_date') : $from_date; @endphp
        <input type="date" class="form-control" name="from_date" id="from_date" format="dd-mm-YYYY" value="{{ $from_date }}" />
      </div>
      {{-- <div class="col-md-3">
        @php $to_date = old('to_date') ? old('to_date') : $to_date; @endphp
        <input type="date" class="form-control" name="to_date" id="to_date" format="dd-mm-YYYY" value="{{ $to_date }}" />
      </div> --}}
      {{-- <div class="col-md-3">
        <input type="text" id="formValidationName" class="form-control" placeholder="John Doe" name="name" />
      </div> --}}
      <div class="col-md-3">
        <button type="submit" name="submitButton" value="submit" class="btn btn-primary">Submit</button>
      </div>
      @if(!empty($from_date))
      <div class="col-md-6">
        <a href="{{ route('admin.reportsGenerate') }}?from_date={{ $from_date }}&page=1"><button type="button" name="generateCsv" class="btn btn-primary"><i class="bx bx-download me-1" aria-hidden="true"></i> Generate Csv 1</button></a>
        <a href="{{ route('admin.reportsGenerate') }}?from_date={{ $from_date }}&page=2"><button type="button" name="generateCsv" class="btn btn-primary"><i class="bx bx-download me-1" aria-hidden="true"></i> Generate Csv 2</button></a>
      </div>
      @endif
    </div>
    </form>
  </div>
</div>
<div class="card">
  <div class="card-datatable table-responsive">
    <div id="DataTables_Table_0_wrapper" class="dataTables_wrapper dt-bootstrap5 no-footer">
      <div class="card-datatable text-nowrap">
        @if(count($final_data)>0 && count($customer_data)>0)
        <table id="OrdersTables" class="datatables-ajax table table-bordered">
          <tr>
            <th>ZAMBIA FOODS</th>
            @foreach($final_data as $product)
            <td>{{ $product['name'] }}</td>
            @endforeach
          </tr>
          <tr>
            <th>{{ $from_date }}</th>
            @foreach($final_data as $product)
            <td>{{ $product['size'] }}</td>
            @endforeach
          </tr>
          @foreach($customer_data as $customer)
          <tr>
              @if($customer['name']!='')
              <th>{{ $customer['name'] }}</th>
              @foreach($final_data as $key => $product)
                <td>{{ isset($customer['products'][$key])?array_sum($customer['products'][$key]['quantity']):'0' }}</td>
              @endforeach
              @endif
          </tr>
          @endforeach
          <tr>
            <th>Total</th>
            @foreach($final_data as $product)
            <td>{{ !empty($product['quantity'])?$product['quantity']:0 }}</td>
            @endforeach
          </tr>
        </table>
        @else
          <h3 class="text-center">No records found</h3>
        @endif
      </div>
    </div>
  </div>
</div>
<!--/ Add New Credit Card Modal -->
@endsection
@push('script')
<script>
function exportCsv() {
  let from_date = $('#from_date').val();
  let to_date = $('#to_date').val();
  if((from_date) && (to_date)){
    $.ajax({
      type:'POST',
      url:"{{ route('admin.reportsGenerate') }}",
      dataType: "json",
      data:{
          from_date: from_date,
          to_date: to_date,
          _token   : "{{csrf_token()}}"
      },
      success: function (response) {
        alert(response.msg);
        location.reload();
      }
    });
  }else{
    alert('Please Select Date First');
  }
}
</script>
@endpush