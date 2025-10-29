@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Đánh giá & Góp ý</h2>

    {{-- Form gửi feedback --}}
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('feedback.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Chọn sản phẩm</label>
                    <select name="product_id" class="form-select" required>
                        <option value="">-- Chọn sản phẩm --</option>
                        @foreach(\App\Models\Product::all() as $product)
                            <option value="{{ $product->id }}">{{ $product->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Đánh giá (sao)</label>
                    <select name="rating" class="form-select" required>
                        <option value="">-- Chọn số sao --</option>
                        @for($i=1; $i<=5; $i++)
                            <option value="{{ $i }}">{{ $i }} ⭐</option>
                        @endfor
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nội dung góp ý</label>
                    <textarea name="content" rows="3" class="form-control" required></textarea>
                </div>

                <button class="btn btn-success">Gửi góp ý</button>
            </form>
        </div>
    </div>

    {{-- Danh sách feedback --}}
    <h4>Ý kiến từ khách hàng</h4>
    @forelse($feedbacks as $fb)
        <div class="border rounded p-3 mb-3 bg-light d-flex align-items-start">
            @if($fb->product && $fb->product->image_path)
                <img src="{{ asset('storage/'.$fb->product->image_path) }}" 
                     alt="{{ $fb->product->name }}" 
                     class="me-3 rounded" style="width:80px; height:80px; object-fit:cover;">
            @endif

            <div class="flex-grow-1">
                <strong>{{ $fb->user->name ?? 'Ẩn danh' }}</strong>
                <span class="text-warning">{{ str_repeat('⭐', $fb->rating) }}</span><br>
                <small class="text-muted">Sản phẩm: {{ $fb->product->name ?? 'Đã xóa' }}</small>
                <p class="mb-1">{{ $fb->content }}</p>
                <small class="text-muted">{{ $fb->created_at->format('d/m/Y H:i') }}</small>

                {{-- ✅ Nút Sửa và Xóa, chỉ hiển thị cho người đã tạo --}}
                @if(Auth::check() && Auth::id() === $fb->user_id)
                    <div class="mt-2">
                        <a href="{{ route('feedback.edit', $fb->id) }}" class="btn btn-sm btn-primary">✏️ Sửa</a>

                        <form action="{{ route('feedback.destroy', $fb->id) }}" 
                              method="POST" 
                              style="display:inline;"
                              onsubmit="return confirm('Bạn có chắc chắn muốn xóa góp ý này không?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">🗑 Xóa</button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    @empty
        <p>Chưa có góp ý nào.</p>
    @endforelse

    {{ $feedbacks->links() }}
</div>
@endsection
