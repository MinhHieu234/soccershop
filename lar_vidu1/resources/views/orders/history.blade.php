@extends('layouts.app')

@section('title', 'Chi tiết đơn hàng')

@section('content')
<div class="container mt-4">
  <h3 class="mb-3">Chi tiết đơn hàng #{{ $order->id }}</h3>

  <div class="mb-4">
    <p><strong>Khách hàng:</strong> {{ $order->name }}</p>
    <p><strong>Địa chỉ giao hàng:</strong> {{ $order->address }}</p>
    <p><strong>Điện thoại:</strong> {{ $order->phone }}</p>
    <p><strong>Thời gian đặt:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
    <p><strong>Trạng thái:</strong>
      @if($order->status === 'thanh toán MoMo thất bại')
        <span class="badge bg-danger">Thanh toán MoMo thất bại</span>
      @elseif($order->status === 'đã thanh toán (MoMo)')
        <span class="badge bg-success">Đã thanh toán (MoMo)</span>
      @elseif($order->status === 'đã đặt (COD)')
        <span class="badge bg-primary">Thanh toán COD</span>
      @else
        <span class="badge bg-secondary">{{ $order->status }}</span>
      @endif
    </p>
    <p><strong>Tổng tiền:</strong>
      <span class="fw-bold text-danger">{{ number_format($order->total_price, 0, ',', '.') }} đ</span>
    </p>
  </div>

  <h5>🛒 Sản phẩm trong đơn:</h5>
  <table class="table table-bordered table-hover">
    <thead class="table-light">
      <tr>
        <th>#</th>
        <th>Sản phẩm</th>
        <th>Giá</th>
        <th>Số lượng</th>
        <th>Thành tiền</th>
      </tr>
    </thead>
    <tbody>
      @foreach($order->items as $index => $item)
        <tr>
          <td>{{ $index + 1 }}</td>
          <td>{{ $item->product->name ?? 'Sản phẩm đã xóa' }}</td>
          <td>{{ number_format($item->price, 0, ',', '.') }} đ</td>
          <td>{{ $item->quantity }}</td>
          <td>{{ number_format($item->price * $item->quantity, 0, ',', '.') }} đ</td>
        </tr>
      @endforeach
    </tbody>
  </table>

  <div class="mt-3">
    <a href="{{ route('orders.history') }}" class="btn btn-secondary">
      ← Quay lại lịch sử
    </a>

    @if($order->status === 'thanh toán MoMo thất bại')
      <a href="{{ route('orders.payagain', $order->id) }}" class="btn btn-danger ms-2">
        🔄 Thanh toán lại
      </a>
    @endif
  </div>
</div>
@endsection
