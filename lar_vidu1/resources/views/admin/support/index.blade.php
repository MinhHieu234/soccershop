@extends('layouts.app')

@section('title', 'Chăm sóc khách hàng')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white d-flex align-items-center">
        <i class="bi bi-headset me-2 text-danger"></i>
        <strong>Chăm sóc khách hàng</strong>
    </div>
    <div class="card-body">
        {{-- Form gửi yêu cầu --}}
        <form action="{{ route('support.store') }}" method="POST" class="mb-4">
            @csrf
            <div class="mb-3">
                <label class="form-label">Tiêu đề</label>
                <input type="text" name="subject" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Nội dung</label>
                <textarea name="message" class="form-control" rows="4" required></textarea>
            </div>
            <button class="btn btn-primary">Gửi yêu cầu</button>
        </form>

        {{-- Lịch sử yêu cầu --}}
        <h5 class="mb-3">Lịch sử yêu cầu hỗ trợ</h5>
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Mã</th>
                        <th>Tiêu đề</th>
                        <th>Nội dung</th>
                        <th>Trạng thái</th>
                        <th>Phản hồi CSKH</th> {{-- thêm cột này --}}
                        <th>Ngày gửi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($supports as $s)
                        <tr>
                            <td>#{{ $s->id }}</td>
                            <td>{{ $s->subject }}</td>
                            <td>{{ $s->message }}</td>
                            <td>
                                @if($s->status === 'pending')
                                    <span class="badge bg-warning">⏳ Chưa phản hồi</span>
                                @elseif($s->status === 'answered')
                                    <span class="badge bg-success">✔️ Đã phản hồi</span>
                                @else
                                    <span class="badge bg-secondary">Đã đóng</span>
                                @endif
                            </td>
                            <td>
                                @if($s->reply)
                                    {{ $s->reply }}
                                @else
                                    <span class="text-muted">Chưa có</span>
                                @endif
                            </td>
                            <td>{{ $s->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">Chưa có yêu cầu hỗ trợ nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
