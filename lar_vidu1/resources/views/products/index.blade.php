@extends('layouts.app')

@section('content')
<div class="container">

  {{-- SLIDER --}}
  <div id="productCarousel" class="carousel slide mb-5 shadow-sm rounded-4 overflow-hidden" data-bs-ride="carousel">
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="https://file.hstatic.net/1000398692/collection/banner_giay_pan_ps_760330b40ac5409aa60af78aaafdf732.jpg" class="d-block w-100" alt="Banner 1">
      </div>
      <div class="carousel-item">
        <img src="https://shopco.com.vn/upload/hinhanh/banner-the-thao-2683.png" class="d-block w-100" alt="Banner 2">
      </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#productCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
    </button>
  </div>

  {{-- SECTION: GIÀY BÓNG ĐÁ --}}
  <h2 class="mb-4 fw-bold text-uppercase text-primary">⚽ Giày Bóng Đá</h2>
  <div class="row g-4">
    @forelse($products->where('category_id', 1) as $p)
      <div class="col-6 col-md-4 col-lg-3">
        @include('partials.product-card', ['p' => $p])
      </div>
    @empty
      <div class="col-12 text-center"><em>Chưa có sản phẩm</em></div>
    @endforelse
  </div>

  {{-- SECTION: QUẦN ÁO BÓNG ĐÁ --}}
  <h2 class="mt-5 mb-4 fw-bold text-uppercase text-danger">👕 Quần Áo Bóng Đá</h2>
  <div class="row g-4">
    @forelse($products->where('category_id', 2) as $p)
      <div class="col-6 col-md-4 col-lg-3">
        @include('partials.product-card', ['p' => $p])
      </div>
    @empty
      <div class="col-12 text-center"><em>Chưa có sản phẩm</em></div>
    @endforelse
  </div>

  {{-- SECTION: PHỤ KIỆN BÓNG ĐÁ --}}
  <h2 class="mt-5 mb-4 fw-bold text-uppercase text-success">🥅 Phụ Kiện Bóng Đá</h2>
  <div class="row g-4">
    @forelse($products->where('category_id', 3) as $p)
      <div class="col-6 col-md-4 col-lg-3">
        @include('partials.product-card', ['p' => $p])
      </div>
    @empty
      <div class="col-12 text-center"><em>Chưa có sản phẩm</em></div>
    @endforelse
  </div>

</div>

{{-- Custom CSS --}}
@push('styles')
<style>
  .product-card {
    background: #fff;
    padding: 12px;
    border-radius: 12px;
    transition: all 0.3s ease;
    border: 1px solid #eee;
  }
  .product-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 6px 18px rgba(0,0,0,0.08);
  }
  .product-img {
    width: 100%;
    height: 260px;
    object-fit: cover;
    border-radius: 10px;
  }
</style>
@endpush
@endsection
