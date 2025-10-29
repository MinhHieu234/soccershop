@extends('layouts.app')

@section('content')
<div class="container">
    <h2>📞 Chăm sóc khách hàng</h2>

    {{-- Form gửi yêu cầu --}}
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('support.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Tiêu đề</label>
                    <input type="text" name="subject" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nội dung</label>
                    <textarea name="message" rows="4" class="form-control" required></textarea>
                </div>
                <button class="btn btn-primary">Gửi yêu cầu</button>
            </form>
        </div>
    </div>

    {{-- Danh sách yêu cầu --}}
    <h4>Lịch sử yêu cầu hỗ trợ</h4>
    <table class="table table-bordered align-middle">
        <thead class="table-light">
            <tr>
                <th>Mã</th>
                <th>Tiêu đề</th>
                <th>Nội dung</th>
                <th>Phản hồi CSKH</th>
                <th>Trạng thái</th>
                <th>Ngày gửi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($supports as $sp)
                <tr>
                    <td>#{{ $sp->id }}</td>
                    <td>{{ $sp->subject }}</td>
                    <td>{{ $sp->message }}</td>
                    <td>
                        @if($sp->reply)
                            <span class="text-success">{{ $sp->reply }}</span>
                        @else
                            <span class="text-muted">Chưa có phản hồi</span>
                        @endif
                    </td>
                    <td>
                        @if($sp->status === 'pending')
                            <span class="badge bg-warning">⏳ Chưa phản hồi</span>
                        @elseif($sp->status === 'answered')
                            <span class="badge bg-success">✔️ Đã phản hồi</span>
                        @elseif($sp->status === 'closed')
                            <span class="badge bg-secondary">🔒 Đã đóng</span>
                        @else
                            <span class="badge bg-info">Đang xử lý</span>
                        @endif
                    </td>
                    <td>{{ $sp->created_at->format('d/m/Y H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">Bạn chưa có yêu cầu hỗ trợ nào.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $supports->links() }}
</div>
@endsection
