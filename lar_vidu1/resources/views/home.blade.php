@extends('layouts.app')

@section('content')
<div class="container">

  {{-- SLIDER --}}
  <div id="heroCarousel" class="carousel slide mb-5 shadow-sm rounded-4 overflow-hidden" data-bs-ride="carousel">
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="https://file.hstatic.net/1000398692/collection/banner_giay_pan_ps_760330b40ac5409aa60af78aaafdf732.jpg" class="d-block w-100" alt="Banner 1">
      </div>
      <div class="carousel-item">
        <img src="https://shopco.com.vn/upload/hinhanh/banner-the-thao-2683.png" class="d-block w-100" alt="Banner 2">
      </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
    </button>
  </div>

  {{-- SECTION: KÈO NGON --}}
  <h2 class="fw-bold text-danger text-uppercase mb-4">🔥 Kèo Ngon</h2>
  <div class="row g-4">
    @forelse($hotDeals as $p)
      <div class="col-6 col-md-4 col-lg-3">
        @include('partials.product-card',['p'=>$p])
      </div>
    @empty
      <div class="col-12 text-center"><em>Không có sản phẩm khuyến mãi</em></div>
    @endforelse
  </div>

  {{-- SECTION: HÀNG MỚI VỀ --}}
  <h2 class="fw-bold text-uppercase mt-5 mb-4">🆕 Hàng Mới Về</h2>
  <div class="row g-4">
    @forelse($newArrivals as $p)
      <div class="col-6 col-md-4 col-lg-3">
        @include('partials.product-card',['p'=>$p])
      </div>
    @empty
      <div class="col-12 text-center"><em>Chưa có sản phẩm mới</em></div>
    @endforelse
  </div>

  {{-- SECTION: THƯƠNG HIỆU --}}
<h2 class="fw-bold text-uppercase mt-5 mb-4">🏷️ Thương Hiệu</h2>
<div class="row g-3 text-center">

  <div class="col-6 col-md-3">
    <a href="{{ route('products.brand', 'Nike') }}" class="text-decoration-none text-dark">
      <div class="card border-0 shadow-sm h-100">
        <img src="/images/brands/nike.jpg" class="card-img-top img-fluid rounded" alt="Nike">
        <div class="card-body p-2">
          <p class="fw-semibold mb-0">Giày Nike</p>
        </div>
      </div>
    </a>
  </div>

  <div class="col-6 col-md-3">
    <a href="{{ route('products.brand', 'Adidas') }}" class="text-decoration-none text-dark">
      <div class="card border-0 shadow-sm h-100">
        <img src="/images/brands/adidas.jpg" class="card-img-top img-fluid rounded" alt="Adidas">
        <div class="card-body p-2">
          <p class="fw-semibold mb-0">Giày Adidas</p>
        </div>
      </div>
    </a>
  </div>

  <div class="col-6 col-md-3">
    <a href="{{ route('products.brand', 'Puma') }}" class="text-decoration-none text-dark">
      <div class="card border-0 shadow-sm h-100">
        <img src="/images/brands/puma.jpg" class="card-img-top img-fluid rounded" alt="Puma">
        <div class="card-body p-2">
          <p class="fw-semibold mb-0">Giày Puma</p>
        </div>
      </div>
    </a>
  </div>

  <div class="col-6 col-md-3">
    <a href="{{ route('products.brand', 'Mizuno') }}" class="text-decoration-none text-dark">
      <div class="card border-0 shadow-sm h-100">
        <img src="/images/brands/mizuno.jpg" class="card-img-top img-fluid rounded" alt="Mizuno">
        <div class="card-body p-2">
          <p class="fw-semibold mb-0">Giày Mizuno</p>
        </div>
      </div>
    </a>
  </div>

</div>


 {{-- SECTION: CHỌN GIÀY THEO VỊ TRÍ --}}
<h2 class="fw-bold text-uppercase mt-5 mb-4">⚡ Chọn Giày Theo Vị Trí</h2>
<div class="row g-4 text-center">
  <div class="col-6 col-md-3">
    <a href="{{ route('products.position', 'defender') }}" class="text-decoration-none text-dark">
      <img src="/images/positions/defender.jpg" class="img-fluid rounded shadow-sm">
      <h6>Hậu vệ</h6>
    </a>
  </div>
  <div class="col-6 col-md-3">
    <a href="{{ route('products.position', 'midfield') }}" class="text-decoration-none text-dark">
      <img src="/images/positions/midfield.jpg" class="img-fluid rounded shadow-sm">
      <h6>Tiền vệ</h6>
    </a>
  </div>
  <div class="col-6 col-md-3">
    <a href="{{ route('products.position', 'wing') }}" class="text-decoration-none text-dark">
      <img src="/images/positions/wing.jpg" class="img-fluid rounded shadow-sm">
      <h6>Tiền vệ cánh</h6>
    </a>
  </div>
  <div class="col-6 col-md-3">
    <a href="{{ route('products.position', 'striker') }}" class="text-decoration-none text-dark">
      <img src="/images/positions/striker.jpg" class="img-fluid rounded shadow-sm">
      <h6>Tiền đạo</h6>
    </a>
  </div>
</div>


</div>
@endsection
