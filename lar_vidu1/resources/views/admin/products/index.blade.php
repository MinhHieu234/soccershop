@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <h2 class="fw-bold text-primary">🛒 Quản lý Sản phẩm</h2>
  <a class="btn btn-success shadow-sm" href="{{ route('admin.products.create') }}">
    <i class="bi bi-plus-circle"></i> Thêm Sản phẩm
  </a>
</div>

@if(session('success'))
  <div class="alert alert-success shadow-sm">{{ session('success') }}</div>
@endif
@if(session('error'))
  <div class="alert alert-danger shadow-sm">{{ session('error') }}</div>
@endif

<div class="card shadow-sm border-0">
  <div class="card-body p-0">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-primary">
        <tr>
          <th style="width:60px">ID</th>
          <th style="width:90px">Ảnh</th>
          <th>Tên sản phẩm</th>
          <th>Danh mục</th>
          <th>Giá</th>
          <th>SL</th>
          <th class="text-center" style="width:260px">Hành động</th>
        </tr>
      </thead>
      <tbody>
        @forelse($products as $p)
          <tr>
            <td><span class="badge bg-secondary">{{ $p->id }}</span></td>
            <td>
              @if($p->image_path)
                <img src="{{ asset('storage/'.$p->image_path) }}" class="img-fluid rounded" style="max-height:60px" alt="">
              @else
                <span class="text-muted">Không ảnh</span>
              @endif
            </td>
            <td class="fw-medium">{{ $p->name }}</td>
            <td>{{ $p->category?->name }}</td>
            <td>{{ number_format($p->price, 0, ',', '.') }} đ</td>
            <td>{{ $p->quantity }}</td>
            <td class="text-center">
              <a class="btn btn-light btn-sm shadow-sm action-btn" href="{{ route('admin.products.show',$p->id) }}" title="Xem">
                <i class="bi bi-eye text-info mr-1"></i> <span>Xem</span>
              </a>
              <a class="btn btn-light btn-sm shadow-sm action-btn" href="{{ route('admin.products.edit',$p->id) }}" title="Sửa">
                <i class="bi bi-pencil text-primary mr-1"></i> <span>Sửa</span>
              </a>
              <form action="{{ route('admin.products.destroy',$p->id) }}" method="POST" style="display:inline">
                @csrf @method('DELETE')
                <button class="btn btn-light btn-sm shadow-sm action-btn" onclick="return confirm('Xoá sản phẩm này?')" title="Xoá">
                  <i class="bi bi-trash text-danger mr-1"></i> <span>Xoá</span>
                </button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="7" class="text-center py-5 text-muted">
              <i class="bi bi-box-seam" style="font-size:2rem;"></i>
              <p class="mt-2 mb-0">Chưa có sản phẩm nào</p>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

@if(method_exists($products,'links'))
  <div class="mt-3">
    {{ $products->links('pagination::bootstrap-5') }}
  </div>
@endif

@push('styles')
<style>
  .table-hover tbody tr:hover { background-color: #f8fbff; }
  .action-btn { border-radius: 999px; padding: .25rem .6rem; }
</style>
@endpush
@endsection
