@extends('layouts.app')

@section('content')
<div class="container">
  <h2>➕ Thêm Sản phẩm</h2>
  <a class="btn btn-secondary mb-3" href="{{ route('admin.products.index') }}">← Quay lại</a>

  {{-- Hiển thị lỗi --}}
  @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach ($errors->all() as $e)
          <li>{{ $e }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    {{-- Danh mục --}}
    <div class="form-group mb-3">
      <label>Danh mục</label>
      <select name="category_id" class="form-control">
        @foreach($categories as $c)
          <option value="{{ $c->id }}" @selected(old('category_id')==$c->id)>
            {{ $c->name }}
          </option>
        @endforeach
      </select>
    </div>

    {{-- Tên sản phẩm --}}
    <div class="form-group mb-3">
      <label>Tên sản phẩm</label>
      <input name="name" class="form-control" value="{{ old('name') }}">
    </div>

    {{-- Mô tả --}}
    <div class="form-group mb-3">
      <label>Mô tả</label>
      <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
    </div>

    {{-- Giá + số lượng --}}
    <div class="row">
      <div class="col-md-3 mb-3">
        <label>Số lượng (tổng)</label>
        <input type="number" name="quantity" class="form-control" value="{{ old('quantity',0) }}">
      </div>
      <div class="col-md-3 mb-3">
        <label>Giá gốc</label>
        <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price',0) }}">
      </div>
      <div class="col-md-3 mb-3">
        <label>Giá khuyến mãi</label>
        <input type="number" step="0.01" name="sale_price" class="form-control" value="{{ old('sale_price') }}">
      </div>
      <div class="col-md-3 mb-3">
        <label>Giảm giá (%)</label>
        <input type="number" step="0.01" name="discount" class="form-control" value="{{ old('discount') }}">
      </div>
    </div>

    {{-- Thương hiệu + màu sắc --}}
    <div class="row">
      <div class="col-md-6 mb-3">
        <label>Thương hiệu</label>
        <input name="brand" class="form-control" value="{{ old('brand') }}">
      </div>
      <div class="col-md-6 mb-3">
        <label>Màu sắc</label>
        <input name="color" class="form-control" value="{{ old('color') }}">
      </div>
    </div>

    {{-- Vị trí --}}
    <div class="form-group mb-3">
      <label>Vị trí</label>
      <select name="position" class="form-control">
        <option value="">-- Chọn vị trí --</option>
        <option value="defender" @selected(old('position')=='defender')>Hậu vệ</option>
        <option value="midfield" @selected(old('position')=='midfield')>Tiền vệ</option>
        <option value="wing" @selected(old('position')=='wing')>Tiền vệ cánh</option>
        <option value="striker" @selected(old('position')=='striker')>Tiền đạo</option>
      </select>
    </div>

   {{-- Size (nhiều lựa chọn + nhập số lượng) --}}
<div class="form-group mb-3">
  <label>Chọn Size & Số lượng</label>
  <div class="row">
    @foreach($sizes as $s)
      <div class="col-md-2 mb-2">
        <div class="border rounded p-2 text-center">
          <label for="size{{ $s->id }}" class="d-block">{{ $s->name }}</label>
          <input type="number" name="sizes[{{ $s->id }}]" id="size{{ $s->id }}"
                 class="form-control form-control-sm"
                 value="{{ old('sizes.'.$s->id, 0) }}" min="0">
        </div>
      </div>
    @endforeach
  </div>
</div>

    {{-- Đặc điểm --}}
    <div class="form-group mb-3">
      <label>Đặc điểm (phân tách dấu phẩy)</label>
      <input name="features" class="form-control" value="{{ old('features') }}">
    </div>

    {{-- Ảnh --}}
    <div class="form-group mb-3">
      <label>Ảnh sản phẩm</label>
      <input type="file" name="image" class="form-control-file">
    </div>

    <button class="btn btn-success">💾 Lưu sản phẩm</button>
  </form>
</div>
@endsection
