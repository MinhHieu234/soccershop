@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Lịch sử đơn hàng</h2>

    @if($orders->isEmpty())
        <p>Bạn chưa có đơn hàng nào.</p>
    @else
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Mã đơn</th>
                    <th>Tổng tiền</th>
                    <th>Trạng thái</th>
                    <th>Ngày tạo</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                <tr>
                    <td>#{{ $order->id }}</td>
                    <td>{{ number_format($order->total_price, 0, ',', '.') }} đ</td>
                    <td>
                        @if($order->status === 'thanh toán MoMo thất bại')
                            <span class="badge bg-danger">Thất bại</span>
                        @elseif($order->status === 'đã thanh toán (MoMo)')
                            <span class="badge bg-success">Đã thanh toán</span>
                        @elseif($order->status === 'đã đặt (COD)')
                            <span class="badge bg-primary">COD</span>
                        @else
                            <span class="badge bg-secondary">{{ $order->status }}</span>
                        @endif
                    </td>
                    <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        {{-- Nút Thanh toán lại chỉ hiện khi thất bại --}}
                        @if($order->status === 'thanh toán MoMo thất bại')
                            <a href="{{ route('orders.payagain', $order->id) }}" 
                               class="btn btn-sm btn-warning">
                               🔄 Thanh toán lại
                            </a>
                        @else
                            <small>-</small>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
