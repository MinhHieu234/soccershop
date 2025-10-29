<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Support;

class AdminSupportController extends Controller
{
    // Hiển thị danh sách tất cả yêu cầu
    public function index()
    {
        $supports = Support::with('user')->latest()->paginate(15);
        return view('admin.support.index', compact('supports'));
    }

    // Admin trả lời yêu cầu
    public function reply(Request $request, Support $support)
    {
        $request->validate([
            'reply' => 'required|string|max:2000',
        ]);

        $support->update([
            'reply'  => $request->reply,
            'status' => 'answered',
        ]);

        return redirect()->route('admin.support.index')
            ->with('success', 'Đã trả lời yêu cầu hỗ trợ!');
    }
}
