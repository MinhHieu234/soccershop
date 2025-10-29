@extends('layouts.app')

@section('title', 'Đăng ký')

@section('content')
<div class="d-flex align-items-center justify-content-center" 
     style="min-height:100vh; background: url('{{ asset('images/bg.jpg') }}') no-repeat center/cover;">
  <div class="container">
    <div class="row justify-content-center">
      
      {{-- Wrapper --}}
      <div class="col-md-10 col-lg-8 shadow-lg rounded-4 overflow-hidden" style="background: rgba(0,0,0,0.6);">
        <div class="row g-0">
          
          {{-- Left side: Banner --}}
          <div class="col-md-6 text-white d-flex flex-column justify-content-center p-5" 
               style="background: rgba(0,0,0,0.5);">
            <h3 class="fw-bold">Codehal</h3>
            <h2 class="fw-bold mt-3">Welcome! <br> Create your account.</h2>
            <p class="small text-light mt-3">
              Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptatum, unde.
            </p>
            <div class="mt-4">
              <a href="#" class="text-white me-3"><i class="bi bi-linkedin fs-5"></i></a>
              <a href="#" class="text-white me-3"><i class="bi bi-facebook fs-5"></i></a>
              <a href="#" class="text-white me-3"><i class="bi bi-instagram fs-5"></i></a>
              <a href="#" class="text-white"><i class="bi bi-twitter fs-5"></i></a>
            </div>
          </div>

          {{-- Right side: Register Form --}}
          <div class="col-md-6 bg-white p-5">
            <h3 class="fw-bold mb-4 text-center text-success">Sign Up</h3>

            {{-- Alerts --}}
            @if (session('success'))
              <div class="alert alert-success small py-2">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
              <div class="alert alert-danger small py-2">
                <ul class="mb-0">
                  @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                  @endforeach
                </ul>
              </div>
            @endif

            {{-- Form --}}
            <form action="{{ route('register.post') }}" method="POST">
              @csrf
              <div class="mb-3">
                <label class="form-label fw-semibold">Họ tên</label>
                <div class="input-group">
                  <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                  <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Nhập họ tên" required>
                </div>
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <div class="input-group">
                  <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                  <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="Nhập email" required>
                </div>
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold">Mật khẩu</label>
                <div class="input-group">
                  <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                  <input type="password" name="password" class="form-control" placeholder="Nhập mật khẩu" required>
                </div>
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold">Nhập lại mật khẩu</label>
                <div class="input-group">
                  <span class="input-group-text bg-light"><i class="bi bi-shield-lock"></i></span>
                  <input type="password" name="password_confirmation" class="form-control" placeholder="Xác nhận mật khẩu" required>
                </div>
              </div>
              <button class="btn w-100 py-2 fw-bold text-white" 
                      style="background: linear-gradient(90deg,#16a34a,#15803d); border-radius: 50px;">
                <i class="bi bi-check-circle me-1"></i> Đăng ký
              </button>
            </form>

            {{-- Footer --}}
            <p class="text-center small mt-4 mb-0">
              Đã có tài khoản? 
              <a href="{{ route('login') }}" class="fw-bold text-decoration-none text-success">👉 Đăng nhập ngay</a>
            </p>
          </div>

        </div>
      </div>
      
    </div>
  </div>
</div>
@endsection
