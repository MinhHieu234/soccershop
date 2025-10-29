@extends('layouts.app')

@section('content')
<div class="container py-4">

  {{-- Nút quay lại --}}
  <a class="btn btn-outline-secondary rounded-pill mb-4 shadow-sm" href="{{ route('products.index') }}">
    <i class="bi bi-arrow-left"></i> Quay lại danh sách
  </a>

  <div class="row g-4">
    <!-- IMAGE GALLERY -->
    <div class="col-md-6">
      <div class="d-flex">
        {{-- Thumbnail --}}
        <div class="me-2 d-flex flex-column gap-2" style="width: 90px;">
          @if($product->gallery && count($product->gallery) > 0)
            @foreach($product->gallery as $img)
              <img src="{{ asset('storage/'.$img) }}" 
                   class="img-thumbnail rounded shadow-sm" 
                   style="cursor:pointer;object-fit:cover;height:90px"
                   onclick="document.getElementById('mainImage').src=this.src">
            @endforeach
          @endif
        </div>

        {{-- Ảnh chính --}}
        <div class="flex-grow-1">
          <div class="product-card border-0 rounded-4 overflow-hidden shadow-sm position-relative">
            {{-- Badge giảm giá --}}
            @if($product->sale_price && $product->sale_price < $product->price)
              <span class="badge-sale">
                -{{ round(100 - ($product->sale_price / $product->price * 100)) }}%
              </span>
            @endif

            @if($product->image_path)
              <img id="mainImage" 
                   src="{{ asset('storage/'.$product->image_path) }}" 
                   class="img-fluid w-100 product-image" 
                   alt="{{ $product->name }}" 
                   style="max-height:600px;object-fit:contain">
            @else
              <img src="https://via.placeholder.com/500x500?text=No+Image" 
                   class="img-fluid w-100 product-image" alt="Không có ảnh">
            @endif
          </div>
        </div>
      </div>
    </div>

    <!-- PRODUCT INFO -->
    <div class="col-md-6">
      <div class="card border-0 shadow-sm rounded-4 p-4">
        <h2 class="fw-bold mb-2">{{ $product->name }}</h2>
        <p class="text-muted mb-1">SKU: {{ $product->sku ?? 'N/A' }}</p>

        {{-- Giá bán --}}
        <div class="mb-3">
          @if($product->sale_price && $product->sale_price < $product->price)
            <p class="mb-1 text-muted text-decoration-line-through">
              {{ number_format($product->price, 0, ',', '.') }} đ
            </p>
            <p class="h3 text-danger fw-bold">
              {{ number_format($product->sale_price, 0, ',', '.') }} đ
              @if($product->discount)
                <span class="badge bg-danger ms-2">-{{ $product->discount }}%</span>
              @endif
            </p>
          @else
            <p class="h3 text-danger fw-bold">
              {{ number_format($product->price, 0, ',', '.') }} đ
            </p>
          @endif
        </div>

        {{-- Thông tin --}}
        <ul class="list-unstyled mb-4">
          <li><strong>Danh mục:</strong> {{ $product->category?->name ?? 'Không có' }}</li>
          <li><strong>Thương hiệu:</strong> {{ $product->brand ?? 'Không có' }}</li>
          <li><strong>Vị trí:</strong> 
            @if($product->position)
              @switch($product->position)
                @case('defender') Hậu vệ @break
                @case('midfield') Tiền vệ @break
                @case('wing') Tiền vệ cánh @break
                @case('striker') Tiền đạo @break
                @default {{ ucfirst($product->position) }}
              @endswitch
            @else
              N/A
            @endif
          </li>
          <li><strong>Màu sắc:</strong> 
            <span class="badge bg-light border text-dark">{{ $product->color ?? 'Không rõ' }}</span>
          </li>
          <li><strong>Số lượng còn:</strong> {{ $product->quantity }}</li>
        </ul>

        {{-- FORM ADD TO CART --}}
        @auth
        <form action="{{ route('cart.add', $product->id) }}" method="POST" id="addToCartForm">
          @csrf

          {{-- CHỌN SIZE --}}
          <div class="mb-3">
            <label class="fw-bold">Chọn size:</label>
            <div class="d-flex flex-wrap gap-2 mt-2" id="size-options">
              @foreach($product->sizes as $size)
                @if($size->pivot->quantity > 0)
                  <button type="button" 
                          class="btn btn-outline-dark btn-size"
                          data-size="{{ $size->name }}">
                    {{ $size->name }}
                  </button>
                @else
                  <button type="button" class="btn btn-outline-secondary" disabled>
                    {{ $size->name }} (hết)
                  </button>
                @endif
              @endforeach
            </div>
            <input type="hidden" name="size" id="selected-size">
          </div>

          {{-- SỐ LƯỢNG --}}
          <div class="d-flex align-items-center mb-3">
            <label for="quantity" class="fw-semibold me-2">Số lượng:</label>
            <div class="input-group" style="width:150px;">
              <button type="button" class="btn btn-outline-secondary" onclick="this.nextElementSibling.stepDown()">-</button>
              <input type="number" name="quantity" id="quantity"
                     value="1" min="1" max="{{ $product->quantity }}"
                     class="form-control text-center" required>
              <button type="button" class="btn btn-outline-secondary" onclick="this.previousElementSibling.stepUp()">+</button>
            </div>
          </div>

          {{-- NÚT --}}
          <div class="d-flex gap-3">
            <button type="submit" name="action" value="buy" class="btn btn-buy shadow-sm px-4">
              Mua ngay
            </button>
            <button type="submit" name="action" value="add" class="btn btn-cart shadow-sm px-4">
              <i class="bi bi-cart-plus"></i> Thêm vào giỏ
            </button>
          </div>
        </form>
        @else
          <p class="text-muted mt-3">
            Vui lòng <a href="{{ route('login') }}">đăng nhập</a> để thêm sản phẩm vào giỏ hàng.
          </p>
        @endauth
      </div>
    </div>
  </div>

  <!-- DESCRIPTION TABS -->
  <div class="card border-0 shadow-sm rounded-4 mt-5 p-4">
    <ul class="nav nav-tabs" id="productTab" role="tablist">
      <li class="nav-item" role="presentation">
        <button class="nav-link active fw-semibold" id="desc-tab" data-bs-toggle="tab" 
                data-bs-target="#desc" type="button" role="tab">
          Mô tả sản phẩm
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link fw-semibold" id="policy-tab" data-bs-toggle="tab" 
                data-bs-target="#policy" type="button" role="tab">
          Chính sách đổi hàng
        </button>
      </li>
    </ul>

    <div class="tab-content mt-3" id="productTabContent">
      <div class="tab-pane fade show active" id="desc" role="tabpanel">
        <p class="text-muted mb-0">
          {!! nl2br(e($product->description)) !!}
        </p>
      </div>

      <div class="tab-pane fade" id="policy" role="tabpanel">
        <p class="text-muted">
          - Sản phẩm được đổi trong vòng <strong>7 ngày</strong> kể từ khi nhận hàng nếu có lỗi từ nhà sản xuất.<br>
          - Sản phẩm đổi phải còn nguyên tem, mác, chưa qua sử dụng và kèm hóa đơn mua hàng.<br>
          - Không áp dụng đổi trả cho sản phẩm giảm giá, khuyến mãi.<br>
        </p>
      </div>
    </div>
  </div>

</div>

{{-- JS CHỌN SIZE --}}
@section('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {
  const sizeButtons = document.querySelectorAll(".btn-size");
  const sizeInput = document.getElementById("selected-size");
  const form = document.getElementById("addToCartForm");

  sizeButtons.forEach(btn => {
    btn.addEventListener("click", function () {
      sizeButtons.forEach(b => b.classList.remove("active", "btn-dark"));
      this.classList.add("active", "btn-dark");
      sizeInput.value = this.dataset.size;
    });
  });

  form.addEventListener("submit", function (e) {
    if (!sizeInput.value) {
      e.preventDefault();
      alert("⚠️ Vui lòng chọn size giày trước khi thêm vào giỏ hàng!");
    }
  });
});
</script>
@endsection

{{-- CSS --}}
<style>
.product-card { position: relative; overflow: hidden; }
.product-card:hover img.product-image { transform: scale(1.05); }
.product-card img.product-image { transition: transform 0.4s ease; }
.badge-sale {
  position: absolute; top: 15px; right: 15px;
  background: #e60023; color: #fff;
  font-size: 0.9rem; font-weight: bold;
  padding: 6px 12px; border-radius: 30px; z-index: 10;
}
.btn-buy {
  background: #e60023; color: #fff; border-radius: 30px;
  font-size: 1.1rem; font-weight: bold;
}
.btn-buy:hover { background: #b3001a; }
.btn-cart {
  border: 2px solid #28a745; color: #28a745;
  border-radius: 30px; font-size: 1.1rem; font-weight: bold;
}
.btn-cart:hover { background: #28a745; color: #fff; }
.nav-tabs .nav-link.active {
  border-bottom: 3px solid #e60023 !important; font-weight: bold;
}
</style>
@endsection
