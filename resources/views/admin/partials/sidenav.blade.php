<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
  <!-- ! Hide app brand if navbar-full -->
  <div class="app-brand demo">
    <a href="javascript:;" class="app-brand-link">
      <span class="app-brand-logo demo">
        {{-- <img src="{{ asset('backend/assets/img/logo.png') }}" alt="logo" style="width: 160px;"> --}}
        <h4>Order Management</h4>
      </span>
    </a>
    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
      <i class="bx bx-chevron-left bx-sm align-middle"></i>
    </a>
  </div>
  <div class="menu-inner-shadow"></div>
  <ul class="menu-inner py-1">
    <li class="menu-item active">
      <a href="{{route('dashboard')}}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-home-circle"></i>
        <div class="text-truncate">Dashboards</div>
      </a>
    </li>
    <li class="menu-item active">
      <a href="{{route('customers')}}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-home-circle"></i>
        <div class="text-truncate">Customers</div>
      </a>
    </li>
    <li class="menu-item active">
      <a href="{{route('products')}}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-home-circle"></i>
        <div class="text-truncate">Products</div>
      </a>
    </li>
    <li class="menu-item active">
      <a href="{{route('orders')}}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-home-circle"></i>
        <div class="text-truncate">Orders</div>
      </a>
    </li>
    <li class="menu-item active">
      <a href="{{route('admin.reports')}}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-home-circle"></i>
        <div class="text-truncate">Reports</div>
      </a>
    </li>
  </ul>
</aside>