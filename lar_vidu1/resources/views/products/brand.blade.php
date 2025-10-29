@extends('layouts.app')

@section('content')
<div class="container">
  <h2 class="fw-bold text-uppercase mb-4">
    🏷️ Thương hiệu: {{ $brand }}
  </h2>

  {{-- FORM LỌC --}}
  <form method="GET" class="row g-3 mb-4">
    <div class="col-md-3">
      <input type="number" name="min_price" class="form-control"
             placeholder="Giá tối thiểu" value="{{ request('min_price') }}">
    </div>
    <div class="col-md-3">
      <input type="number" name="max_price" class="form-control"
             placeholder="Giá tối đa" value="{{ request('max_price') }}">
    </div>
    <div class="col-md-3">
      <select name="size" class="form-control">
        <option value="">-- Chọn size --</option>
        <option value="38" @selected(request('size')=='38')>38</option>
        <option value="39" @selected(request('size')=='39')>39</option>
        <option value="40" @selected(request('size')=='40')>40</option>
        <option value="41" @selected(request('size')=='41')>41</option>
        <option value="42" @selected(request('size')=='42')>42</option>
      </select>
    </div>
    <div class="col-md-3">
      <button class="btn btn-primary w-100">Lọc</button>
    </div>
  </form>

  <div class="row g-4">
    @forelse($products as $p)
      <div class="col-6 col-md-4 col-lg-3">
        @include('partials.product-card',['p'=>$p])
      </div>
    @empty
      <div class="col-12 text-center">
        <em>Không có sản phẩm thuộc thương hiệu {{ $brand }}</em>
      </div>
    @endforelse
  </div>

  <div class="mt-4">
    {{ $products->links() }}
  </div>
</div>
@endsection
