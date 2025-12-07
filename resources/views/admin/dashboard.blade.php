@extends('admin.layouts.app')
@section('panel')
<div class="row">
  <!-- Order Statistics -->
  <div class="col-md-6 col-lg-4 col-xl-4 order-0 mb-4">
    <div class="card h-100">
      <div class="card-header d-flex align-items-center justify-content-between pb-0">
        <div class="card-title mb-0">
          <h5 class="m-0 me-2">Total Products</h5>
          <h3 class="text-muted mt-2">0</h3>
        </div>
      </div>
    </div>
  </div>
  <!--/ Order Statistics -->

  <!-- Order Statistics -->
  <div class="col-md-6 col-lg-4 col-xl-4 order-0 mb-4">
    <div class="card h-100">
      <div class="card-header d-flex align-items-center justify-content-between pb-0">
        <div class="card-title mb-0">
          <h5 class="m-0 me-2">Total Customers</h5>
          <h3 class="text-muted mt-2">0</h3>
        </div>
      </div>
    </div>
  </div>
  <!--/ Order Statistics -->

  <!-- Order Statistics -->
  <div class="col-md-6 col-lg-4 col-xl-4 order-0 mb-4">
    <div class="card h-100">
      <div class="card-header d-flex align-items-center justify-content-between pb-0">
        <div class="card-title mb-0">
          <h5 class="m-0 me-2">Total Orders</h5>
          <h3 class="text-muted mt-2">0</h3>
        </div>
      </div>
    </div>
  </div>
  <!--/ Order Statistics -->
</div>
@endsection