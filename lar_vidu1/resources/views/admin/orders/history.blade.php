@extends('layouts.app')

@section('title', 'Lịch sử đơn hàng')

@section('content')
<h3 class="mb-3">Lịch sử đơn hàng</h3>

<table class="table table-bordered table-hover">
  <thead class="table-dark">
    <tr>
      <th>Mã đơn</th>
      <th>Tổng tiền</th>
      <th>Trạng thái</th>
      <th>Ngày tạo</th>
      <th>Thao tác</th>
    </tr>
  </thead>
  <tbody>
    @forelse($orders as $order)
      <tr>
        <td>#{{ $order->id }}</td>
        <td>{{ number_format($order->total_price, 0, ',', '.') }} đ</td>
        <td>{{ $order->status }}</td>
        <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
        <td>
          {{-- Nếu đơn thanh toán MoMo thất bại thì hiện nút thanh toán lại --}}
          @if(str_contains($order->status, 'thất bại'))
            <form action="{{ route('payment.retry', $order->id) }}" method="POST">
              @csrf
              <button type="submit" class="btn btn-sm btn-warning">
                <i class="bi bi-arrow-clockwise"></i> Thanh toán lại
              </button>
            </form>
          @else
            <span class="text-muted">-</span>
          @endif
        </td>
      </tr>
    @empty
      <tr>
        <td colspan="5" class="text-center">❌ Bạn chưa có đơn hàng nào.</td>
      </tr>
    @endforelse
  </tbody>
</table>
@endsection
