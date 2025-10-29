<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Admin - SoccerShop')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body { margin:0; font-family:"Segoe UI", sans-serif; background:#f4f6f9; }
    .layout { display:flex; min-height:100vh; }
    /* Sidebar */
    .sidebar { width:240px; background:#fff; border-right:1px solid #eee; padding:1rem 0; }
    .sidebar a { padding:.75rem 1.25rem; display:flex; align-items:center; gap:.5rem; text-decoration:none; color:#333; font-weight:500; transition:.2s; }
    .sidebar a:hover { background:#f0f4ff; color:#0d6efd; }
    .sidebar .active { background:#e7f1ff; color:#0d6efd; }
    /* Main content */
    .content { flex:1; padding:1.5rem; }
  </style>
  @stack('styles')
</head>
<body>
  {{-- Header ngang --}}
  <nav class="navbar navbar-expand-lg navbar-dark sticky-top" style="background:#111;">
  <div class="container-fluid">
    {{-- Logo --}}
    <a class="navbar-brand fw-bold text-warning" href="{{ route('admin.dashboard') }}">
      <i class="bi bi-trophy-fill"></i> SoccerShop Admin
    </a>

    {{-- User menu --}}
    <ul class="navbar-nav ms-auto">
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown">
          <i class="bi bi-person-circle"></i> {{ auth()->user()->name ?? 'Admin' }}
        </a>
        <ul class="dropdown-menu dropdown-menu-end">
          <li><a class="dropdown-item" href="{{ route('home') }}"><i class="bi bi-house"></i> Về trang chủ</a></li>
          <li>
            <form action="{{ route('logout') }}" method="POST" class="mb-0">@csrf
              <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right"></i> Đăng xuất</button>
            </form>
          </li>
        </ul>
      </li>
    </ul>
  </div>
</nav>

  <div class="layout">
    {{-- Sidebar dọc --}}
    <div class="sidebar">
      <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i> Dashboard
      </a>
      <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
        <i class="bi bi-collection"></i> Danh mục
      </a>
      <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
        <i class="bi bi-basket3"></i> Sản phẩm
      </a>
      <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
        <i class="bi bi-people"></i> Khách hàng
      </a>
      <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
        <i class="bi bi-receipt"></i> Đơn hàng
      </a>
      <a href="{{ route('admin.reports.index') }}" class="{{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
        <i class="bi bi-graph-up"></i> Báo cáo
      </a>
      <a href="{{ route('admin.reports.charts') }}" class="{{ request()->routeIs('admin.reports.charts') ? 'active' : '' }}">
        <i class="bi bi-pie-chart"></i> Biểu đồ
      </a>
    </div>

    {{-- Nội dung --}}
    <div class="content">
      @yield('content')
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  @stack('scripts')
</body>
</html>
