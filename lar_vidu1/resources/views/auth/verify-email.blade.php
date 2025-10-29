@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height:70vh">
  <div class="card shadow-lg border-0" style="max-width: 500px; width:100%; border-radius:16px;">
    <div class="card-body text-center p-5">
      
      {{-- Icon --}}
      <div class="mb-3">
        <div class="rounded-circle d-inline-flex align-items-center justify-content-center bg-primary text-white" style="width:60px; height:60px; font-size:28px;">
          📧
        </div>
      </div>

      <h4 class="fw-bold mb-3">Xác thực email</h4>

      {{-- Flash messages --}}
      @if(session('success'))
        <div class="alert alert-success small">{{ session('success') }}</div>
      @endif

      @if (session('status') == 'verification-link-sent')
        <div class="alert alert-info small">
          Liên kết xác thực mới đã được gửi tới email của bạn.
        </div>
      @endif

      <p class="text-muted mb-4">
        Chúng tôi đã gửi một liên kết xác thực đến email của bạn.<br>
        Nếu chưa nhận được, hãy bấm nút bên dưới để gửi lại.
      </p>

      {{-- Resend form --}}
      <form method="POST" action="{{ route('verification.send') }}" class="d-grid gap-2 mb-3">
        @csrf
        <button class="btn btn-primary btn-lg">
          🔄 Gửi lại email xác thực
        </button>
      </form>

      {{-- Logout --}}
      <form id="logout-form" action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-outline-secondary btn-sm">Đăng xuất</button>
      </form>

    </div>
  </div>
</div>
@endsection
