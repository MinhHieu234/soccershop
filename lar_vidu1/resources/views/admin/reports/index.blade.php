@extends('layouts.admin')


@section('title', 'Báo cáo hệ thống')

@section('content')
<div class="container mt-4">
  <h2 class="mb-4">📊 Báo cáo hệ thống</h2>

  {{-- KPI --}}
  <div class="row mb-4">
    <div class="col-md-4">
      <div class="card p-3 shadow-sm">
        <strong>Tổng số đơn hàng</strong>
        <h4 class="text-primary">{{ $totalOrders }}</h4>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card p-3 shadow-sm">
        <strong>Tổng số khách hàng</strong>
        <h4 class="text-success">{{ $totalCustomers }}</h4>
      </div>
    </div>
  </div>

  {{-- Doanh thu theo danh mục --}}
  <h5 class="mt-4">💰 Doanh thu theo danh mục</h5>
  <table class="table table-bordered table-striped">
    <thead class="table-light">
      <tr>
        <th>Danh mục</th>
        <th>Tổng số lượng</th>
        <th>Tổng doanh thu</th>
      </tr>
    </thead>
    <tbody>
      @forelse($categoryRevenue as $row)
        <tr>
          <td>{{ $row->category_name }}</td>
          <td>{{ $row->total_qty }}</td>
          <td>{{ number_format($row->total_revenue, 0, ',', '.') }} đ</td>
        </tr>
      @empty
        <tr><td colspan="3" class="text-center text-muted">Chưa có dữ liệu</td></tr>
      @endforelse
    </tbody>
  </table>

  {{-- Doanh thu theo ngày --}}
  <h5 class="mt-5">📅 Doanh thu theo ngày</h5>
  <table class="table table-bordered table-hover">
    <thead class="table-light">
      <tr>
        <th>Ngày</th>
        <th>Số đơn</th>
        <th>Doanh thu</th>
      </tr>
    </thead>
    <tbody>
      @forelse($revenueByDate as $row)
        <tr>
          <td>{{ $row->date }}</td>
          <td>{{ $row->order_count }}</td>
          <td>{{ number_format($row->total_revenue, 0, ',', '.') }} đ</td>
        </tr>
      @empty
        <tr><td colspan="3" class="text-center text-muted">Chưa có dữ liệu</td></tr>
      @endforelse
    </tbody>
  </table>

  {{-- Doanh thu theo tháng --}}
  <h5 class="mt-5">📆 Doanh thu theo tháng</h5>
  <table class="table table-bordered table-hover">
    <thead class="table-light">
      <tr>
        <th>Tháng</th>
        <th>Số đơn</th>
        <th>Doanh thu</th>
      </tr>
    </thead>
    <tbody>
      @forelse($revenueByMonth as $row)
        <tr>
          <td>{{ $row->month }}</td>
          <td>{{ $row->order_count }}</td>
          <td>{{ number_format($row->total_revenue, 0, ',', '.') }} đ</td>
        </tr>
      @empty
        <tr><td colspan="3" class="text-center text-muted">Chưa có dữ liệu</td></tr>
      @endforelse
    </tbody>
  </table>

  {{-- Doanh thu theo năm --}}
  <h5 class="mt-5">📊 Doanh thu theo năm</h5>
  <table class="table table-bordered table-hover">
    <thead class="table-light">
      <tr>
        <th>Năm</th>
        <th>Số đơn</th>
        <th>Doanh thu</th>
      </tr>
    </thead>
    <tbody>
      @forelse($revenueByYear as $row)
        <tr>
          <td>{{ $row->year }}</td>
          <td>{{ $row->order_count }}</td>
          <td>{{ number_format($row->total_revenue, 0, ',', '.') }} đ</td>
        </tr>
      @empty
        <tr><td colspan="3" class="text-center text-muted">Chưa có dữ liệu</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
