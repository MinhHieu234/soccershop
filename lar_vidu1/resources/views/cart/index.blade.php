@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="mb-4 fw-bold">🛒 Giỏ hàng của bạn</h2>

    {{-- Thông báo --}}
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Nếu giỏ hàng trống --}}
    @if(empty($cart) || count($cart) === 0)
        <div class="text-center py-5">
            <p class="fs-5 mb-3">🛍️ Giỏ hàng đang trống.</p>
            <a href="{{ route('products.index') }}" class="btn btn-primary">
                Mua hàng ngay
            </a>
        </div>
    @else
        <div class="table-responsive shadow-sm rounded">
            <table class="table align-middle table-bordered">
                <thead class="table-light">
                    <tr>
                        <th width="35%">Sản phẩm</th>
                        <th width="10%">Size</th>
                        <th width="15%">Giá</th>
                        <th width="15%">Số lượng</th>
                        <th width="15%">Thành tiền</th>
                        <th width="10%">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @php $total = 0; @endphp
                    @foreach($cart as $key => $item)
                        @php 
                            $line = $item['price'] * $item['quantity']; 
                            $total += $line; 
                        @endphp
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if(!empty($item['image']))
                                        <img src="{{ asset('storage/'.$item['image']) }}" 
                                             alt="{{ $item['name'] }}" 
                                             style="width:70px;height:70px;object-fit:cover" 
                                             class="me-3 rounded border">
                                    @endif
                                    <div>
                                        <strong>{{ $item['name'] }}</strong><br>
                                        <small class="text-muted">{{ $item['category'] ?? '' }}</small>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <span class="badge bg-dark text-white fs-6">{{ $item['size'] ?? '-' }}</span>
                            </td>

                            <td>{{ number_format($item['price'], 0, ',', '.') }} đ</td>

                            <td style="width:130px">
                                {{-- Form update số lượng --}}
                                <form action="{{ route('cart.update', $key) }}" method="POST" class="d-flex">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="quantity" value="{{ $item['quantity'] }}"
                                           min="1" class="form-control form-control-sm text-center me-2">
                                    <button type="submit" class="btn btn-sm btn-success">
                                        <i class="bi bi-arrow-repeat"></i>
                                    </button>
                                </form>
                            </td>

                            <td>{{ number_format($line, 0, ',', '.') }} đ</td>

                            <td>
                                {{-- Form xóa sản phẩm --}}
                                <form action="{{ route('cart.remove', $key) }}" method="POST"
                                      onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này khỏi giỏ hàng không?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Tổng tiền --}}
        <div class="text-end mt-3">
            <h4>Tổng cộng: <span class="text-danger fw-bold">{{ number_format($total, 0, ',', '.') }} đ</span></h4>
        </div>

        {{-- Form thanh toán --}}
        <form action="{{ route('checkout.process') }}" method="POST" class="mt-4 border-top pt-4">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="name" class="form-label fw-bold">Họ và tên</label>
                    <input type="text" id="name" name="name" class="form-control"
                           value="{{ old('name') }}" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="phone" class="form-label fw-bold">Số điện thoại</label>
                    <input type="text" id="phone" name="phone" class="form-control"
                           value="{{ old('phone') }}" required>
                </div>

                <div class="col-md-12 mb-3">
                    <label for="address" class="form-label fw-bold">Địa chỉ</label>
                    <input type="text" id="address" name="address" class="form-control"
                           value="{{ old('address') }}" required>
                </div>

                {{-- Truyền tổng tiền --}}
                <input type="hidden" name="total_price" value="{{ $total }}">
            </div>

            {{-- Phương thức thanh toán --}}
            <div class="mt-3">
                <label class="form-label fw-bold">Phương thức thanh toán:</label>
                <div class="form-check">
                    <input type="radio" id="cod" name="payment_method" value="cod"
                           class="form-check-input" {{ old('payment_method', 'cod') == 'cod' ? 'checked' : '' }}>
                    <label for="cod" class="form-check-label">Thanh toán khi nhận hàng (COD)</label>
                </div>
                <div class="form-check">
                    <input type="radio" id="momo" name="payment_method" value="momo"
                           class="form-check-input" {{ old('payment_method') == 'momo' ? 'checked' : '' }}>
                    <label for="momo" class="form-check-label">Thanh toán qua MoMo</label>
                </div>
            </div>

            <button type="submit" class="btn btn-primary mt-4 px-4">
                <i class="bi bi-bag-check"></i> Đặt hàng ngay
            </button>
        </form>
    @endif
</div>
@endsection
