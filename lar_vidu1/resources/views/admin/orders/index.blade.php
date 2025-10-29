@extends('layouts.admin')

@section('title', 'Danh sách đơn hàng')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Danh sách đơn hàng</h3>

  <!-- Form lọc trạng thái -->
  <form action="{{ route('admin.orders.index') }}" method="GET" class="form-inline">
    <label class="mr-2">Lọc theo trạng thái:</label>
    <select name="shipping_status" class="form-control mr-2" onchange="this.form.submit()">
      <option value="">-- Tất cả --</option>
      @foreach([
        'not_shipped' => 'Mới',
        'packaged'    => 'Đã đóng gói',
        'shipping'    => 'Đang vận chuyển',
        'completed'   => 'Thành công',
        'cancelled'   => 'Hủy'
      ] as $key => $label)
        <option value="{{ $key }}" {{ request('shipping_status') === $key ? 'selected' : '' }}>
          {{ $label }}
        </option>
      @endforeach
    </select>
  </form>
</div>

@if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered table-hover table-striped">
  <thead class="thead-dark">
    <tr>
      <th>ID</th>
      <th>Khách hàng</th>
      <th>Điện thoại</th>
      <th>Địa chỉ</th>
      <th>Tổng tiền</th>
      <th>Ngày đặt</th>
      <th>Trạng thái đơn</th>
      <th>Giao hàng</th>
      <th>Thao tác</th>
    </tr>
  </thead>
  <tbody>
    @forelse($orders as $order)
      <tr>
        <td>{{ $order->id }}</td>
        <td>{{ $order->name }}</td>
        <td>{{ $order->phone }}</td>
        <td>{{ $order->address }}</td>
        <td><strong>{{ number_format($order->total_price, 0, ',', '.') }} đ</strong></td>
        <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
        <td><span class="badge badge-info">{{ $order->status }}</span></td>
        <td>
          <form action="{{ route('admin.orders.update', $order->id) }}" method="POST">
            @csrf
            @method('PATCH')
            <select name="shipping_status" class="form-control form-control-sm" onchange="this.form.submit()">
              @foreach([
                  'not_shipped'=>'Mới',
                  'packaged'=>'Đã đóng gói',
                  'shipping'=>'Đang vận chuyển',
                  'completed'=>'Thành công',
                  'cancelled'=>'Hủy'
              ] as $key=>$label)
                <option value="{{ $key }}" {{ $order->shipping_status === $key ? 'selected' : '' }}>
                  {{ $label }}
                </option>
              @endforeach
            </select>
          </form>
        </td>
        <td>
          <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-info">Chi tiết</a>
        </td>
      </tr>
    @empty
      <tr>
        <td colspan="9" class="text-center">❌ Không có đơn hàng nào.</td>
      </tr>
    @endforelse
  </tbody>
</table>

<!-- ✅ Phân trang -->
<div class="d-flex justify-content-center">
  {{ $orders->appends(request()->query())->links() }}
</div>
@endsection
