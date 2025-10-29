@extends('layouts.app')

@section('content')
  <div class="text-center mt-5">
    <h2 class="text-success">🎉 Cảm ơn bạn đã đặt hàng!</h2>
    <p>Chúng tôi sẽ xử lý đơn hàng của bạn trong thời gian sớm nhất.</p>
    <a href="{{ route('products.index') }}" class="btn btn-primary mt-3">Tiếp tục mua sắm</a>
  </div>
@endsection