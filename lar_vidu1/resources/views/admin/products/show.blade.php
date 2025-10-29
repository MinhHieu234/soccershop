@extends('layouts.app')

@section('content')
<div class="container py-4">
    {{-- Nút quay lại --}}
    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary mb-4">
        ← Quay lại danh sách sản phẩm
    </a>

    <div class="row g-4">
        {{-- Hình ảnh sản phẩm --}}
        <div class="col-md-5 text-center">
            @if($product->image_path)
                <img src="{{ asset('storage/'.$product->image_path) }}" 
                     alt="{{ $product->name }}" 
                     class="img-fluid rounded shadow-sm border"
                     style="max-height:400px; object-fit:contain;">
            @else
                <div class="text-muted border rounded p-5">Không có ảnh</div>
            @endif
        </div>

        {{-- Thông tin sản phẩm --}}
        <div class="col-md-7">
            <h3 class="fw-bold mb-3">{{ $product->name }}</h3>

            {{-- Giá sản phẩm --}}
            <div class="mb-3">
                @if($product->sale_price)
                    <span class="text-danger fw-bold fs-4">{{ number_format($product->sale_price, 0, ',', '.') }} đ</span>
                    <span class="text-muted text-decoration-line-through ms-2">
                        {{ number_format($product->price, 0, ',', '.') }} đ
                    </span>
                    @if($product->discount)
                        <span class="badge bg-danger ms-2">-{{ $product->discount }}%</span>
                    @endif
                @else
                    <span class="fw-bold fs-4">{{ number_format($product->price, 0, ',', '.') }} đ</span>
                @endif
            </div>

            {{-- Thương hiệu và màu sắc --}}
            <p><strong>Thương hiệu:</strong> {{ $product->brand ?? 'Không rõ' }}</p>
            <p><strong>Màu sắc:</strong> 
                <span class="badge bg-light text-dark border">{{ $product->color ?? 'N/A' }}</span>
            </p>

            {{-- Form chứa cả chọn size + thêm giỏ hàng --}}
            <form action="{{ route('cart.add', $product->id) }}" method="POST" id="add-to-cart-form">
                @csrf

                {{-- Chọn size --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">Chọn size:</label>
                    <div class="d-flex flex-wrap gap-2 mt-2" id="size-options">
                        @forelse($product->sizes as $size)
                            @if($size->pivot->quantity > 0)
                                <button type="button" 
                                        class="btn btn-outline-dark btn-size"
                                        data-size="{{ $size->name }}">
                                    {{ $size->name }}
                                </button>
                            @else
                                <button type="button" 
                                        class="btn btn-outline-secondary" 
                                        disabled>
                                    {{ $size->name }} (hết)
                                </button>
                            @endif
                        @empty
                            <span class="text-muted">Sản phẩm chưa có size.</span>
                        @endforelse
                    </div>

                    {{-- input ẩn lưu size --}}
                    <input type="hidden" name="size" id="selected-size" required>
                </div>

                {{-- Nút thêm giỏ hàng --}}
                <button type="submit" class="btn btn-success me-2">
                    🛒 Thêm vào giỏ hàng
                </button>
                <button type="submit" class="btn btn-danger">
                    ⚡ Mua ngay
                </button>
            </form>

            {{-- Thông tin khác --}}
            <hr class="my-4">
            <p><strong>Số lượng tồn:</strong> {{ $product->quantity }}</p>
            <p><strong>Đặc điểm:</strong>
                @if(is_array($product->features))
                    @foreach($product->features as $f)
                        <span class="badge bg-primary-subtle text-primary me-1">{{ $f }}</span>
                    @endforeach
                @else
                    {{ $product->features ?? 'Không có' }}
                @endif
            </p>
        </div>
    </div>

    {{-- Mô tả chi tiết --}}
    <div class="card mt-5 shadow-sm border-0">
        <div class="card-body">
            <h5 class="fw-bold mb-3">📝 Mô tả sản phẩm</h5>
            <p class="text-muted mb-0">{{ $product->description ?? 'Không có mô tả.' }}</p>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {
    const sizeButtons = document.querySelectorAll(".btn-size");
    const selectedSizeInput = document.getElementById("selected-size");
    const form = document.getElementById("add-to-cart-form");

    sizeButtons.forEach(btn => {
        btn.addEventListener("click", function () {
            // Xóa trạng thái active ở các nút khác
            sizeButtons.forEach(b => b.classList.remove("active", "btn-dark"));
            sizeButtons.forEach(b => b.classList.add("btn-outline-dark"));

            // Gán active cho nút được chọn
            this.classList.remove("btn-outline-dark");
            this.classList.add("btn-dark", "active");

            // Lưu giá trị vào input ẩn
            selectedSizeInput.value = this.dataset.size;
        });
    });

    form.addEventListener("submit", function (e) {
        if (!selectedSizeInput.value) {
            e.preventDefault();
            alert("⚠️ Vui lòng chọn size giày trước khi thêm vào giỏ hàng!");
        }
    });
});
</script>
@endsection
