@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">🛒 Giỏ hàng của bạn</h2>

    {{-- Hiển thị thông báo --}}
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Nếu giỏ hàng trống --}}
    @if(empty($cart) || count($cart) === 0)
        <div class="alert alert-info">
            Giỏ hàng đang trống. <a href="{{ route('products.index') }}">Mua hàng ngay</a>
        </div>
    @else
        @php $total = 0; @endphp
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>Sản phẩm</th>
                    <th>Đơn giá</th>
                    <th>Số lượng</th>
                    <th>Thành tiền</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cart as $id => $item)
                    @php $line = $item['price'] * $item['quantity']; $total += $line; @endphp
                    <tr>
                        <td>{{ $item['name'] }}</td>
                        <td>{{ number_format($item['price'], 0) }} đ</td>
                        <td>{{ $item['quantity'] }}</td>
                        <td class="fw-bold text-danger">{{ number_format($line, 0) }} đ</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <h4 class="mt-3 text-end">Tổng cộng: 
            <strong class="text-danger">{{ number_format($total, 0) }} đ</strong>
        </h4>

        {{-- Form checkout --}}
        <form action="{{ route('checkout.process') }}" method="POST" class="mt-4">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Họ và tên</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                    @error('name') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Số điện thoại</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" required>
                    @error('phone') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-12">
                    <label class="form-label">Địa chỉ</label>
                    <input type="text" name="address" class="form-control" value="{{ old('address') }}" required>
                    @error('address') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                {{-- hidden total để tránh lỗi validate --}}
                <input type="hidden" name="total_price" value="{{ $total }}">
            </div>

            <div class="mt-4">
                <label class="form-label fw-bold">Phương thức thanh toán</label>
                <div class="form-check">
                    <input type="radio" id="cod" name="payment_method" value="cod" class="form-check-input" checked>
                    <label class="form-check-label" for="cod">Thanh toán khi nhận hàng (COD)</label>
                </div>
                <div class="form-check">
                    <input type="radio" id="momo" name="payment_method" value="momo" class="form-check-input">
                    <label class="form-check-label" for="momo">Thanh toán qua MoMo</label>
                </div>
                @error('payment_method') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-danger mt-4 px-4">
                <i class="bi bi-bag-check"></i> Đặt hàng ngay
            </button>
        </form>
    @endif
</div>
@endsection
