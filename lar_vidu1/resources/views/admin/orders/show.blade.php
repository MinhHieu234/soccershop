@extends('layouts.admin')

@section('title', 'Chi tiết đơn hàng')

@section('content')
<div class="container mt-4" id="invoice">
  <h3 class="mb-3">Chi tiết đơn hàng #{{ $order->id }}</h3>

  <div class="mb-4">
    <p><strong>Khách hàng:</strong> {{ $order->name }}</p>
    <p><strong>Email:</strong> {{ $order->email ?? '—' }}</p>
    <p><strong>Điện thoại:</strong> {{ $order->phone }}</p>
    <p><strong>Địa chỉ giao hàng:</strong> {{ $order->address }}</p>
    <p><strong>Thời gian đặt:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
    <p><strong>Trạng thái đơn:</strong> {{ $order->status }}</p>
    <p><strong>Trạng thái giao hàng:</strong> {{ $order->shipping_status ?? 'chưa cập nhật' }}</p>
    <p><strong>Tổng tiền:</strong> 
        <span class="text-danger fw-bold">
            {{ number_format($order->total_price, 0, ',', '.') }} đ
        </span>
    </p>
  </div>

  <h5>🛒 Sản phẩm đã đặt:</h5>
  <table class="table table-bordered table-hover">
    <thead class="table-light">
      <tr>
        <th>#</th>
        <th>Sản phẩm</th>
        <th>Đơn giá</th>
        <th>Số lượng</th>
        <th>Thành tiền</th>
      </tr>
    </thead>
    <tbody>
      @foreach($order->items as $index => $item)
        <tr>
          <td>{{ $index + 1 }}</td>
          <td>
            {{ $item->product->name ?? 'Sản phẩm đã xóa' }}
            @if($item->product && $item->product->image_path)
              <br>
              <img src="{{ asset('storage/'.$item->product->image_path) }}" 
                   alt="ảnh {{ $item->product->name }}" 
                   width="60" class="mt-1 rounded shadow-sm print-hidden">
            @endif
          </td>
          <td>{{ number_format($item->price, 0, ',', '.') }} đ</td>
          <td>{{ $item->quantity }}</td>
          <td>{{ number_format($item->price * $item->quantity, 0, ',', '.') }} đ</td>
        </tr>
      @endforeach
    </tbody>
  </table>

  {{-- Nút thao tác (ẩn khi in) --}}
  <div class="mt-3 no-print">
    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">
      ← Quay lại
    </a>
    <button onclick="printInvoice()" class="btn btn-success ms-2">
      🖨 In hóa đơn
    </button>
  </div>
</div>

{{-- CSS ẩn nút và ảnh khi in --}}
<style>
  @media print {
    .no-print {
      display: none !important;
    }
    .print-hidden {
      display: none !important;
    }
  }
</style>

{{-- Script in hóa đơn --}}
<script>
function printInvoice() {
  let content = document.getElementById('invoice').innerHTML;

  let printWindow = window.open('', '', 'width=900,height=650');
  printWindow.document.write(`
    <html>
      <head>
        <title>Hóa đơn đơn hàng #{{ $order->id }}</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
          body { padding: 20px; font-family: DejaVu Sans, Arial, sans-serif; }
          h3 { text-align: center; margin-bottom: 20px; }
          table { margin-top: 15px; }
          .footer { margin-top: 40px; text-align: center; font-size: 0.9rem; color: #555; }
          .no-print { display: none !important; }
          .print-hidden { display: none !important; }
        </style>
      </head>
      <body>
        <h3>🧾 HÓA ĐƠN BÁN HÀNG</h3>
        ${content}
        <div class="footer">
          <p>Cảm ơn quý khách đã mua hàng tại SoccerShop!</p>
        </div>
      </body>
    </html>
  `);
  printWindow.document.close();
  printWindow.print();
}
</script>
@endsection
