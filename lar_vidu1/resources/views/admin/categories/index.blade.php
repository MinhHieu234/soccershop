@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <h2 class="fw-bold text-primary">📂 Quản lý Danh mục</h2>
  <a class="btn btn-success shadow-sm" href="{{ route('admin.categories.create') }}">
    <i class="bi bi-plus-circle"></i> Thêm Danh mục
  </a>
</div>

@if(session('success'))
  <div class="alert alert-success shadow-sm">{{ session('success') }}</div>
@endif
@if(session('error'))
  <div class="alert alert-danger shadow-sm">{{ session('error') }}</div>
@endif

<div class="card shadow-sm border-0">
  <div class="card-header bg-light d-flex justify-content-between align-items-center">
    <span class="fw-semibold"><i class="bi bi-list-ul"></i> Danh sách</span>

    {{-- Search box --}}
    <form method="GET" action="{{ route('admin.categories.index') }}" class="d-flex">
      <input type="text" name="q" class="form-control form-control-sm mr-2"
             placeholder="🔍 Tìm danh mục..." value="{{ request('q') }}">
      <button class="btn btn-sm btn-outline-primary">Tìm</button>
    </form>
  </div>

  <div class="card-body p-0">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-primary">
        <tr>
          <th style="width:70px">ID</th>
          <th>Tên danh mục</th>
          <th class="text-center" style="width:260px">Hành động</th>
        </tr>
      </thead>
      <tbody>
        @forelse($categories as $c)
          <tr>
            <td><span class="badge bg-secondary">{{ $c->id }}</span></td>
            <td class="fw-medium">{{ $c->name }}</td>
            <td class="text-center">
              <a class="btn btn-light btn-sm shadow-sm action-btn" href="{{ route('admin.categories.show',$c->id) }}" title="Xem">
                <i class="bi bi-eye text-info mr-1"></i> <span>Xem</span>
              </a>
              <a class="btn btn-light btn-sm shadow-sm action-btn" href="{{ route('admin.categories.edit',$c->id) }}" title="Sửa">
                <i class="bi bi-pencil text-primary mr-1"></i> <span>Sửa</span>
              </a>
              <form action="{{ route('admin.categories.destroy',$c->id) }}" method="POST" style="display:inline">
                @csrf @method('DELETE')
                <button class="btn btn-light btn-sm shadow-sm action-btn" onclick="return confirm('Xoá danh mục này?')" title="Xoá">
                  <i class="bi bi-trash text-danger mr-1"></i> <span>Xoá</span>
                </button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="3" class="text-center py-5 text-muted">
              <i class="bi bi-folder-x" style="font-size:2rem;"></i>
              <p class="mt-2 mb-0">Chưa có danh mục nào</p>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

@if(method_exists($categories,'links'))
  <div class="mt-3">
    {{ $categories->links('pagination::bootstrap-5') }}
  </div>
@endif

@push('styles')
<style>
  .table-hover tbody tr:hover { background-color: #f8fbff; }
  .action-btn { border-radius: 999px; padding: .25rem .6rem; }
</style>
@endpush
@endsection
