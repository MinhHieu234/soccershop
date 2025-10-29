@extends('layouts.app')

@section('title', 'Cổng thanh toán Online')

@section('content')
<div class="card shadow-sm border-0 rounded-4 p-4 text-center">
  <h3 class="fw-bold mb-3 text-primary">
    <i class="bi bi-credit-card"></i> Thanh toán Online
  </h3>

  <p class="mb-1">Mã đơn hàng: <strong>#{{ $order->id }}</strong></p>
  <p class="mb-1">Khách hàng: <strong>{{ $order->customer_name }}</strong></p>
  <p class="mb-3">Tổng tiền: <span class="h4 text-danger fw-bold">{{ number_format($order->total, 0) }} đ</span></p>

  <div class="alert alert-info">
    Đây là cổng thanh toán demo (giả lập).  
    Thực tế bạn sẽ tích hợp VNPay, MoMo, PayPal...
  </div>

  <a href="{{ route('thankyou') }}" class="btn btn-success btn-lg rounded-pill shadow">
    <i class="bi bi-check-circle"></i> Thanh toán thành công
  </a>
</div>
@endsection
