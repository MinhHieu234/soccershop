@extends('layouts.app')

@section('content')
<div class="container">
  <h2 class="fw-bold text-uppercase mb-4">
    ⚡ Giày cho vị trí: {{ ucfirst($position) }}
  </h2>

  {{-- FORM BỘ LỌC --}}
  <form method="GET" action="{{ route('products.position', $position) }}" class="mb-4">
    <div class="row g-3 align-items-end">
      {{-- Thương hiệu --}}
      <div class="col-md-3">
        <label class="form-label">Thương hiệu</label>
        <select name="brand" class="form-select">
          <option value="">-- Tất cả --</option>
          <option value="Nike" @selected(request('brand')=='Nike')>Nike</option>
          <option value="Adidas" @selected(request('brand')=='Adidas')>Adidas</option>
          <option value="Puma" @selected(request('brand')=='Puma')>Puma</option>
          <option value="Mizuno" @selected(request('brand')=='Mizuno')>Mizuno</option>
        </select>
      </div>

      {{-- Size --}}
      <div class="col-md-3">
        <label class="form-label">Size</label>
        <select name="size" class="form-select">
          <option value="">-- Tất cả --</option>
          @foreach(\App\Models\Size::orderBy('name')->get() as $s)
            <option value="{{ $s->name }}" @selected(request('size')==$s->name)>
              {{ $s->name }}
            </option>
          @endforeach
        </select>
      </div>

      {{-- Giá từ --}}
      <div class="col-md-2">
        <label class="form-label">Giá từ</label>
        <input type="number" name="min_price" value="{{ request('min_price') }}"
               class="form-control" placeholder="0">
      </div>

      {{-- Giá đến --}}
      <div class="col-md-2">
        <label class="form-label">Giá đến</label>
        <input type="number" name="max_price" value="{{ request('max_price') }}"
               class="form-control" placeholder="1000000">
      </div>

      {{-- Nút lọc --}}
      <div class="col-md-2">
        <button type="submit" class="btn btn-primary w-100">
          <i class="bi bi-funnel"></i> Lọc
        </button>
      </div>
    </div>
  </form>

  {{-- DANH SÁCH SẢN PHẨM --}}
  <div class="row g-4">
    @forelse($products as $p)
      <div class="col-6 col-md-4 col-lg-3">
        @include('partials.product-card',['p'=>$p])
      </div>
    @empty
      <div class="col-12 text-center">
        <em>Không có sản phẩm nào cho vị trí này</em>
      </div>
    @endforelse
  </div>

  {{-- PHÂN TRANG --}}
  <div class="mt-4">
    {{ $products->appends(request()->query())->links() }}
  </div>
</div>
@endsection
