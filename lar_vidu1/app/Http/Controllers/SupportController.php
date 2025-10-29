<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Support;
use Illuminate\Support\Facades\Auth;

class SupportController extends Controller
{
    // Trang danh sách yêu cầu hỗ trợ của user
    public function index()
    {
        // Lấy cả phản hồi và trạng thái để hiển thị
        $supports = Support::where('user_id', Auth::id())
            ->select('id', 'subject', 'message', 'status', 'reply', 'created_at')
            ->latest()
            ->paginate(10);

        return view('support.index', compact('supports'));
    }

    // Lưu yêu cầu hỗ trợ
    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        Support::create([
            'user_id' => Auth::id(),
            'subject' => $request->subject,
            'message' => $request->message,
            'status'  => 'pending',   // mặc định chờ xử lý
            'reply'   => null         // chưa có phản hồi
        ]);

        return redirect()->route('support.index')
            ->with('success', 'Yêu cầu của bạn đã được gửi tới CSKH!');
    }
}
