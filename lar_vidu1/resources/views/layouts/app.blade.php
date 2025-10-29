<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'SoccerShop')</title>

  {{-- Bootstrap 5 & Icons --}}
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/auth.css') }}">

  <meta name="csrf-token" content="{{ csrf_token() }}">

  <style>
    body {
      font-family: "Segoe UI", sans-serif;
      background: #f4f6f9;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }
    main { flex: 1; }

    /* Top bar */
    .topbar {
      background: #111;
      color: #aaa;
      font-size: .85rem;
      padding: 3px 0;
      text-align: center;
    }

    /* Navbar */
    .navbar-custom {
      background: #222 !important;
      padding: .5rem 1rem;
    }
    .navbar-brand {
      font-weight: 700;
      color: #facc15 !important; /* vàng */
      font-size: 1.3rem;
    }
    .navbar-nav .nav-link {
      color: #fff !important;
      font-weight: 500;
      margin: 0 .4rem;
      font-size: .95rem;
      text-transform: uppercase;
    }
    .navbar-nav .nav-link:hover {
      color: #facc15 !important;
    }

    /* Search box */
    .search-box input {
      border-radius: 0;
      font-size: .9rem;
    }
    .search-box button {
      border-radius: 0;
      background: #facc15;
      border: none;
      color: #000;
    }

    /* CTA Button */
    .cta-btn {
      background: #dc2626;
      color: #fff !important;
      font-weight: 600;
      margin-left: 1rem;
      padding: .4rem .9rem;
      text-transform: uppercase;
    }
    .cta-btn:hover {
      background: #b91c1c;
    }

    footer {
      padding: 20px 0;
      background: #fff;
      border-top: 1px solid #e5e5e5;
      font-size: .9rem;
      color: #777;
      text-align: center;
    }

    /* Chatbot */
 #chatbotWindow {
  width: 400px;          /* tăng chiều rộng */
  height: 500px;         /* thêm chiều cao */
  display: none;
}

#chatContent {
  height: 400px;         /* tăng vùng chat */
  overflow-y: auto;
  font-size: 0.95rem;    /* chữ to hơn */
}
/* Product Card */
.product-card {
  transition: all 0.3s ease;
  background: #fff;
  border: 1px solid #eee;
  border-radius: 12px;
  padding: 12px;
}
.product-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 6px 18px rgba(0,0,0,0.12);
}
.product-card img.product-img {
  width: 100%;
  height: 240px;
  object-fit: contain;
  transition: transform 0.4s ease;
  background: #f9f9f9;
  border-radius: 10px;
}
.product-card:hover img.product-img {
  transform: scale(1.05);
}
.badge-sale {
  position: absolute;
  top: 10px;
  right: 10px;
  background: #e60023;
  color: #fff;
  font-size: 0.85rem;
  font-weight: bold;
  padding: 4px 8px;
  border-radius: 30px;
}
.btn-buy {
  background: #e60023;
  color: #fff;
  border-radius: 20px;
  font-weight: bold;
  padding: 5px 12px;
}
.btn-buy:hover { background: #b3001a; }
.btn-cart {
  border: 2px solid #28a745;
  color: #28a745;
  border-radius: 20px;
  padding: 5px 12px;
}
.btn-cart:hover {
  background: #28a745;
  color: #fff;
}
  </style>

  @stack('styles')
</head>
<body>

  {{-- TOPBAR --}}
  <div class="topbar">
    HỆ THỐNG BÁN GIÀY CHÍNH HÃNG – UY TÍN TRÊN 12 NĂM
  </div>

  {{-- HEADER --}}
  <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
    <div class="container">
      {{-- Logo --}}
      <a class="navbar-brand" href="{{ route('home') }}">SoccerShop</a>

      {{-- Toggle --}}
      <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
        <span class="navbar-toggler-icon"></span>
      </button>

      {{-- Menu + Search + Icons --}}
      <div class="collapse navbar-collapse" id="mainNavbar">
        {{-- Menu --}}
        <ul class="navbar-nav me-auto">
          <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Trang chủ</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('products.index', ['category' => 1]) }}">Giày bóng đá</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('products.index', ['category' => 2]) }}">Quần áo bóng đá</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('products.index', ['category' => 3]) }}">Phụ kiện</a></li>
         <li class="nav-item">
  <a class="nav-link" href="{{ route('feedback.index') }}">
    Đánh giá & Góp ý
  </a>
   {{-- CSKH --}}
  <li class="nav-item">
    <a class="nav-link" href="{{ route('support.index') }}">
      CSKH
    </a>
  </li>
</ul>
</li>
        </ul>

        {{-- Search box --}}
        <form class="d-flex mx-3 search-box" action="{{ route('products.index') }}" method="GET">
          <input class="form-control form-control-sm" type="search" name="q" placeholder="Tìm kiếm...">
          <button class="btn btn-sm" type="submit"><i class="bi bi-search"></i></button>
        </form>

        {{-- Icons --}}
        <ul class="navbar-nav ms-auto align-items-center">
          {{-- Giỏ hàng --}}
          <li class="nav-item me-2">
            <a href="{{ route('cart.index') }}" class="nav-link"><i class="bi bi-cart3 fs-5"></i></a>
          </li>
          {{-- User --}}
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="userMenu" role="button" data-bs-toggle="dropdown">
              <i class="bi bi-person-circle fs-5"></i> {{ auth()->user()->name ?? 'Tài khoản' }}
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              @auth
                @if(auth()->user()->role === 'admin')
                  <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> Quản trị viên</a></li>
                  <li><hr class="dropdown-divider"></li>
                @endif
                <li><a class="dropdown-item" href="{{ route('orders.history') }}"><i class="bi bi-receipt"></i> Lịch sử mua hàng</a></li>
                <li>
                  <form action="{{ route('logout') }}" method="POST" class="mb-0">@csrf
                    <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right"></i> Đăng xuất</button>
                  </form>
                </li>
              @else
                <li><a class="dropdown-item" href="{{ route('login') }}">Đăng nhập</a></li>
                <li><a class="dropdown-item" href="{{ route('register') }}">Đăng ký</a></li>
              @endauth
            </ul>
          </li>
        </ul>

     
      </div>
    </div>
  </nav>

  {{-- MAIN CONTENT --}}
  <main class="container my-4">
    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
      <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @yield('content')
  </main>

  {{-- FOOTER --}}
  <footer>
    © {{ date('Y') }} SoccerShop. All rights reserved.
  </footer>

  {{-- Chatbot nổi --}}
  <div id="chatbot" class="position-fixed bottom-0 end-0 p-3" style="z-index: 1050;">
    <div class="card shadow-lg" id="chatbotWindow">
      <div class="card-header bg-success text-white p-2 d-flex justify-content-between align-items-center">
        <span><i class="bi bi-robot"></i> Chatbot</span>
        <button class="btn btn-sm btn-light" onclick="toggleChat()"><i class="bi bi-x"></i></button>
      </div>
      <div class="card-body p-2" id="chatContent">
        <div class="text-muted small">Xin chào! Hỏi tôi bất cứ điều gì 🤖</div>
      </div>
      <div class="card-footer p-2">
        <form id="chatForm" class="d-flex">
          <input type="text" id="chatInput" class="form-control form-control-sm me-2" placeholder="Nhập tin nhắn...">
          <button class="btn btn-sm btn-success"><i class="bi bi-send"></i></button>
        </form>
      </div>
    </div>
    <button class="btn btn-success rounded-circle shadow" id="chatbotToggle" onclick="toggleChat()">
      <i class="bi bi-chat-dots fs-5"></i>
    </button>
  </div>

  {{-- Bootstrap JS --}}
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  {{-- Chatbot JS --}}
  <script>
  const win = document.getElementById('chatbotWindow');
  const btn = document.getElementById('chatbotToggle');
  const content = document.getElementById('chatContent');
  const form = document.getElementById('chatForm');
  const input = document.getElementById('chatInput');

  win.style.display = 'none';

  function toggleChat() {
    if (win.style.display === 'none') {
      win.style.display = 'block';
      btn.style.display = 'none';
    } else {
      win.style.display = 'none';
      btn.style.display = 'block';
    }
  }

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const msg = input.value.trim();
    if (!msg) return;

    // Hiển thị message của user
    content.innerHTML += `<div class="text-end mb-1"><span class="badge bg-primary">${msg}</span></div>`;
    input.value = '';

    try {
      // Gửi sang Python FastAPI
      let res = await fetch("http://127.0.0.1:5000/chatbot", {
        method: "POST",
        headers: {
          "Content-Type": "application/json"
        },
        body: JSON.stringify({ message: msg })
      });

      let data = await res.json();

      // Hiển thị phản hồi bot
      content.innerHTML += `<div class="mb-1"><span class="badge bg-light text-dark">${data.reply}</span></div>`;
      content.scrollTop = content.scrollHeight;
    } catch (err) {
      content.innerHTML += `<div class="mb-1 text-danger">❌ Lỗi kết nối chatbot!</div>`;
    }
  });
</script>
  {{-- 👇 Thêm dòng này để kích hoạt script trong các trang con (ví dụ show.blade.php) --}}
  
  @yield('scripts')

  @stack('scripts')
</body>
</html>
