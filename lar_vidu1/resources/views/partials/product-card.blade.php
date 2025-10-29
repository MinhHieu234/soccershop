<div class="product-card text-center position-relative h-100 p-3 shadow-sm rounded-4">

  {{-- Badge giảm giá --}}
  @if($p->sale_price && $p->sale_price < $p->price)
    <span class="badge-sale">
      -{{ round(100 - ($p->sale_price / $p->price * 100)) }}%
    </span>
  @endif

  {{-- Ảnh sản phẩm --}}
  <a href="{{ route('products.show',$p->id) }}">
    @if($p->image_path)
      <img src="{{ asset('storage/'.$p->image_path) }}" alt="{{ $p->name }}" class="product-img mb-2">
    @else
      <img src="https://via.placeholder.com/400x500?text=No+Image" alt="No Image" class="product-img mb-2">
    @endif
  </a>

  {{-- Tên --}}
  <h6 class="fw-bold text-truncate" title="{{ $p->name }}">{{ $p->name }}</h6>

  {{-- Giá --}}
  @if($p->sale_price && $p->sale_price < $p->price)
    <p class="text-muted text-decoration-line-through mb-0">
      {{ number_format($p->price,0,',','.') }} đ
    </p>
    <p class="fw-bold text-danger mb-1">
      {{ number_format($p->sale_price,0,',','.') }} đ
    </p>
  @else
    <p class="fw-bold text-danger mb-1">
      {{ number_format($p->price,0,',','.') }} đ
    </p>
  @endif

  {{-- Nút hành động --}}
  <div class="d-flex justify-content-center gap-2 mt-2">
    <a href="{{ route('products.show',$p->id) }}" class="btn btn-sm btn-buy">
      Mua ngay
    </a>
    <form action="{{ route('cart.add',$p->id) }}" method="POST">
      @csrf
      <button type="submit" class="btn btn-sm btn-cart">
        <i class="bi bi-cart-plus"></i>
      </button>
    </form>
  </div>
</div>
