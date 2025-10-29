@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-4">✏️ Sửa góp ý</h3>

    {{-- Hiển thị thông báo thành công / lỗi --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form chỉnh sửa --}}
    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('feedback.update', $feedback->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Chọn sản phẩm --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">Sản phẩm</label>
                    <select name="product_id" class="form-select" required>
                        @foreach($products as $p)
                            <option value="{{ $p->id }}" 
                                {{ $feedback->product_id == $p->id ? 'selected' : '' }}>
                                {{ $p->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Chọn số sao --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">Đánh giá (sao)</label>
                    <select name="rating" class="form-select" required>
                        @for($i=1; $i<=5; $i++)
                            <option value="{{ $i }}" {{ $feedback->rating == $i ? 'selected' : '' }}>
                                {{ $i }} ⭐
                            </option>
                        @endfor
                    </select>
                </div>

                {{-- Nội dung góp ý --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">Nội dung góp ý</label>
                    <textarea name="content" rows="4" class="form-control" required>{{ $feedback->content }}</textarea>
                </div>

                {{-- Nút hành động --}}
                <div class="d-flex justify-content-between">
                    <a href="{{ route('feedback.index') }}" class="btn btn-secondary">
                        ← Quay lại danh sách
                    </a>
                    <button class="btn btn-success">💾 Cập nhật góp ý</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
