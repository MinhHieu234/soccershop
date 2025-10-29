@extends('layouts.app')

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
            <h2 class="fw-bold mt-3">Welcome! <br> To Our New Website.</h2>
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

          {{-- Right side: Form --}}
          <div class="col-md-6 bg-white p-5">
            <h3 class="fw-bold mb-4 text-center">Sign In</h3>
            
            {{-- Alerts --}}
            @if (session('success'))
              <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
              <div class="alert alert-danger small">
                <ul class="mb-0">
                  @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                  @endforeach
                </ul>
              </div>
            @endif

            {{-- Form --}}
            <form action="{{ route('login.post') }}" method="POST">
              @csrf
              <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <div class="input-group">
                  <span class="input-group-text bg-light"><i class="bi bi-envelope-fill"></i></span>
                  <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
                </div>
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold">Password</label>
                <div class="input-group">
                  <span class="input-group-text bg-light"><i class="bi bi-lock-fill"></i></span>
                  <input type="password" name="password" class="form-control" placeholder="Enter password" required>
                </div>
              </div>
              <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="remember" id="remember">
                  <label class="form-check-label" for="remember">Remember me</label>
                </div>
                <a href="#" class="small text-decoration-none">Forgot password?</a>
              </div>
              <button class="btn btn-danger w-100 py-2 fw-bold">Sign In</button>
            </form>

            {{-- Footer --}}
            <p class="text-center small mt-4 mb-0">
              Don’t have an account? <a href="{{ route('register') }}" class="fw-bold text-decoration-none">Sign up</a>
            </p>
          </div>

        </div>
      </div>
      
    </div>
  </div>
</div>
@endsection
