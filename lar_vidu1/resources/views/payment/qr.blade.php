@extends('layouts.app')

@section('title', 'Thanh toán MoMo')

@section('content')
<div class="d-flex justify-content-center">
  <div class="card shadow-lg border-0 rounded-4 p-4" style="max-width: 520px; width:100%">
    <h3 class="fw-bold text-center mb-3 text-primary">
      <i class="bi bi-qr-code-scan"></i> Quét QR MoMo để thanh toán
    </h3>
    <p class="text-muted text-center mb-4">Vui lòng mở ứng dụng <strong>MoMo</strong> và quét mã QR bên dưới:</p>

    <!-- QR CODE -->
    <div class="text-center mb-4">
      <img src="{{ asset('images/qr-momo.png') }}" 
           alt="QR MoMo" 
           class="img-fluid shadow rounded-3 border p-2"
           style="max-width:280px">
    </div>

    <!-- Order info -->
    <div class="bg-light p-3 rounded-3 mb-3">
      <p class="mb-1"><strong>Số tiền cần thanh toán:</strong> 
        <span class="text-danger fw-bold h5">{{ number_format($order->total, 0) }} đ</span>
      </p>
      <p class="mb-1"><strong>Nội dung chuyển khoản:</strong> 
        <span class="fw-semibold text-primary">DH{{ $order->id }}</span>
      </p>
      <small class="text-warning"><i class="bi bi-exclamation-triangle"></i> 
        Nhớ nhập đúng nội dung để shop xác nhận nhanh.
      </small>
    </div>

    <!-- Action -->
    <div class="text-center">
      <a href="{{ route('thankyou') }}" 
         class="btn btn-success btn-lg rounded-pill px-5 shadow">
        <i class="bi bi-check-circle"></i> Tôi đã thanh toán
      </a>
    </div>
  </div>
</div>
@endsection
