@extends('layouts.app')
@section('content')
<div class="container">
  <h2>✏️ Sửa Sản phẩm</h2>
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

  <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')

    {{-- Danh mục --}}
    <div class="form-group mb-3">
      <label>Danh mục</label>
      <select name="category_id" class="form-control">
        @foreach($categories as $c)
          <option value="{{ $c->id }}" @selected(old('category_id',$product->category_id)==$c->id)>
            {{ $c->name }}
          </option>
        @endforeach
      </select>
    </div>

    {{-- Tên sản phẩm --}}
    <div class="form-group mb-3">
      <label>Tên sản phẩm</label>
      <input name="name" class="form-control" value="{{ old('name', $product->name) }}">
    </div>

    {{-- Mô tả --}}
    <div class="form-group mb-3">
      <label>Mô tả</label>
      <textarea name="description" class="form-control" rows="3">{{ old('description', $product->description) }}</textarea>
    </div>

    {{-- Giá + số lượng --}}
    <div class="row">
      <div class="col-md-2 mb-3">
        <label>Số lượng (tổng)</label>
        <input type="number" name="quantity" class="form-control" value="{{ old('quantity', $product->quantity) }}">
      </div>
      <div class="col-md-2 mb-3">
        <label>Giá gốc</label>
        <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price', $product->price) }}">
      </div>
      <div class="col-md-2 mb-3">
        <label>Giá khuyến mãi</label>
        <input type="number" step="0.01" name="sale_price" class="form-control" value="{{ old('sale_price', $product->sale_price) }}">
      </div>
      <div class="col-md-2 mb-3">
        <label>Giảm giá (%)</label>
        <input type="number" step="0.01" name="discount" class="form-control" value="{{ old('discount', $product->discount) }}">
      </div>
      <div class="col-md-2 mb-3">
        <label>Thương hiệu</label>
        <input name="brand" class="form-control" value="{{ old('brand', $product->brand) }}">
      </div>
      <div class="col-md-2 mb-3">
        <label>Màu sắc</label>
        <input name="color" class="form-control" value="{{ old('color', $product->color) }}">
      </div>
    </div>

    {{-- Vị trí --}}
    <div class="form-group mb-3">
      <label>Vị trí</label>
      <select name="position" class="form-control">
        <option value="">-- Chọn vị trí --</option>
        <option value="defender" @selected(old('position',$product->position)=='defender')>Hậu vệ</option>
        <option value="midfield" @selected(old('position',$product->position)=='midfield')>Tiền vệ</option>
        <option value="wing" @selected(old('position',$product->position)=='wing')>Tiền vệ cánh</option>
        <option value="striker" @selected(old('position',$product->position)=='striker')>Tiền đạo</option>
      </select>
    </div>

   {{-- Size (chọn size & nhập số lượng) --}}
<div class="form-group mb-3">
  <label>Chọn Size & Số lượng</label>
  <div class="row">
    @foreach($sizes as $s)
      @php
        // lấy số lượng tồn kho cho size này từ pivot
        $qty = old("sizes.$s->id", optional($product->sizes->find($s->id))->pivot->quantity ?? 0);
      @endphp
      <div class="col-md-2 mb-2">
        <div class="border rounded p-2 text-center">
          <label for="size{{ $s->id }}" class="d-block">{{ $s->name }}</label>
          <input type="number" name="sizes[{{ $s->id }}]" id="size{{ $s->id }}"
                 class="form-control form-control-sm"
                 value="{{ $qty }}" min="0">
        </div>
      </div>
    @endforeach
  </div>
</div>

    {{-- Đặc điểm --}}
    <div class="form-group mb-3">
      <label>Đặc điểm (phân tách dấu phẩy)</label>
      <input name="features" class="form-control"
             value="{{ old('features', is_array($product->features) ? implode(', ', $product->features) : $product->features) }}">
    </div>

    {{-- Ảnh --}}
    <div class="form-group mb-3">
      <label>Ảnh sản phẩm</label><br>
      @if($product->image_path)
        <img src="{{ asset('storage/'.$product->image_path) }}" style="max-width:120px" class="mb-2 d-block rounded shadow">
      @endif
      <input type="file" name="image" class="form-control-file">
    </div>

    <button class="btn btn-primary">💾 Cập nhật sản phẩm</button>
  </form>
</div>
@endsection
