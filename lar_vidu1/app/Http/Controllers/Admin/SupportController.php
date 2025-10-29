<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Support;

class SupportController extends Controller
{
    // Danh sách yêu cầu hỗ trợ
    public function index()
    {
        $supports = Support::with('user')->latest()->paginate(10);
        return view('admin.support.index', compact('supports'));
    }

    // Admin phản hồi
    public function update(Request $request, Support $support)
    {
        $request->validate([
            'reply' => 'required|string|max:2000',
        ]);

       $support->update([
    'reply'  => $request->reply,
    'status' => 1, // thay vì 'answered'
]);

        return redirect()->route('admin.support.index')
            ->with('success', 'Đã phản hồi yêu cầu hỗ trợ!');
    }
}
