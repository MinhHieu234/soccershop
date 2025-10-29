@extends('layouts.admin')

@section('title', 'Bảng điều khiển - Shop Bóng Đá')

@push('styles')
<style>
  .hero { background: linear-gradient(135deg, #eaf6ff, #f9fbff); border: 1px solid #e4e9f7; border-radius: 18px; box-shadow: 0 8px 24px rgba(0,0,0,0.04); }
  .kpi-card { border: none; border-radius: 18px; padding: 1.25rem; background: #fff; box-shadow: 0 4px 12px rgba(0,0,0,.05); transition: all .2s ease; }
  .kpi-card:hover { transform: translateY(-3px); box-shadow: 0 12px 28px rgba(0,0,0,.08); }
  .kpi-icon { width: 52px; height: 52px; border-radius: 14px; display:flex; align-items:center; justify-content:center; background: linear-gradient(135deg, #eef4ff, #f9fbff); }
  .user-avatar { width:36px; height:36px; border-radius:50%; background:#e9ecef; display:flex; align-items:center; justify-content:center; font-weight:500; color:#495057; }
  .role-badge { padding: .35rem .65rem; border-radius: 10px; font-size: .75rem; }
  .role-admin { background:#ffe3e3; color:#d63333; }
  .role-user { background:#e7f5ff; color:#1864ab; }
</style>
@endpush

@section('content')
  {{-- HERO --}}
  <div class="hero p-4 p-md-5 mb-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between">
      <div class="mb-3 mb-md-0">
        <h2 class="fw-bold mb-1">Chào mừng bạn đến với trang quản lý</h2>
        <p class="text-muted mb-0">Theo dõi nhanh số liệu & quản lý cửa hàng dụng cụ bóng đá.</p>
      </div>
      <div class="d-flex gap-2">
        <a class="btn btn-primary shadow-sm" href="{{ route('admin.products.create') }}">
          <i class="bi bi-plus-circle"></i> Thêm sản phẩm
        </a>
        <a class="btn btn-outline-primary shadow-sm" href="{{ route('admin.categories.create') }}">
          <i class="bi bi-folder-plus"></i> Thêm danh mục
        </a>
      </div>
    </div>
  </div>

  {{-- KPIs --}}
  <div class="row g-3 mb-4">
    <div class="col-12 col-md-6 col-xl-3">
      <div class="kpi-card d-flex align-items-center">
        <div class="kpi-icon me-3"><i class="bi bi-list-ul fs-5 text-primary"></i></div>
        <div>
          <div class="text-muted small">Danh mục</div>
          <div class="h4 mb-0">{{ $stats['categories'] ?? 0 }}</div>
        </div>
      </div>
    </div>
    <div class="col-12 col-md-6 col-xl-3">
      <div class="kpi-card d-flex align-items-center">
        <div class="kpi-icon me-3"><i class="bi bi-basket3 fs-5 text-success"></i></div>
        <div>
          <div class="text-muted small">Sản phẩm</div>
          <div class="h4 mb-0">{{ $stats['products'] ?? 0 }}</div>
        </div>
      </div>
    </div>
    <div class="col-12 col-md-6 col-xl-3">
      <div class="kpi-card d-flex align-items-center">
        <div class="kpi-icon me-3"><i class="bi bi-people fs-5 text-primary"></i></div>
        <div>
          <div class="text-muted small">Khách hàng</div>
          <div class="h4 mb-0">{{ $stats['users'] ?? 0 }}</div>
        </div>
      </div>
    </div>
    <div class="col-12 col-md-6 col-xl-3">
      <div class="kpi-card d-flex align-items-center">
        <div class="kpi-icon me-3"><i class="bi bi-receipt fs-5 text-warning"></i></div>
        <div>
          <div class="text-muted small">Đơn hàng</div>
          <div class="h4 mb-0">{{ $stats['orders'] ?? 0 }}</div>
        </div>
      </div>
    </div>
  </div>

  {{-- USER TABLE --}}
  <div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white d-flex align-items-center">
      <i class="bi bi-person-lines-fill me-2 text-primary"></i>
      <strong>Khách hàng mới nhất</strong>
      <a href="{{ route('admin.users.index') }}" class="ms-auto small">Xem tất cả</a>
    </div>
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table mb-0 align-middle">
          <thead class="table-light">
            <tr>
              <th>ID</th>
              <th>Khách hàng</th>
              <th>Email</th>
              <th>Vai trò</th>
            </tr>
          </thead>
          <tbody>
            @forelse($latestUsers ?? [] as $u)
              <tr>
                <td><span class="badge bg-light text-dark">{{ $u->id }}</span></td>
                <td>
                  <div class="d-flex align-items-center gap-2">
                    <div class="user-avatar">{{ strtoupper(substr($u->name,0,1)) }}</div>
                    {{ $u->name }}
                  </div>
                </td>
                <td>{{ $u->email }}</td>
                <td>
                  <span class="role-badge {{ $u->role === 'admin' ? 'role-admin' : 'role-user' }}">
                    {{ $u->role === 'admin' ? 'Quản trị viên' : 'Khách hàng' }}
                  </span>
                </td>
              </tr>
            @empty
              <tr><td colspan="4" class="text-center text-muted py-4">Chưa có dữ liệu</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  {{-- CSKH TABLE --}}
  <div class="card shadow-sm border-0">
    <div class="card-header bg-white d-flex align-items-center">
      <i class="bi bi-headset me-2 text-success"></i>
      <strong>Yêu cầu hỗ trợ mới nhất</strong>
      <a href="{{ route('admin.support.index') }}" class="ms-auto small">Xem tất cả</a>
    </div>
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table mb-0 align-middle">
          <thead class="table-light">
            <tr>
              <th>ID</th>
              <th>Khách hàng</th>
              <th>Tiêu đề</th>
              <th>Trạng thái</th>
              <th>Ngày gửi</th>
            </tr>
          </thead>
          <tbody>
            @forelse($latestSupports ?? [] as $s)
              <tr>
                <td>#{{ $s->id }}</td>
                <td>{{ $s->user->name ?? 'Ẩn danh' }}</td>
                <td>{{ $s->subject }}</td>
                <td>
                  @if($s->status === 'pending')
                    <span class="badge bg-warning">⏳ Chờ xử lý</span>
                  @elseif($s->status === 'answered')
                    <span class="badge bg-success">✅ Đã trả lời</span>
                  @else
                    <span class="badge bg-secondary">Đã đóng</span>
                  @endif
                </td>
                <td>{{ $s->created_at->format('d/m/Y H:i') }}</td>
              </tr>
            @empty
              <tr><td colspan="5" class="text-center text-muted py-4">Chưa có yêu cầu hỗ trợ</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
@endsection
