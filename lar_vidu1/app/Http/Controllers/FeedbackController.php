<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Feedback;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class FeedbackController extends Controller
{
    // 🧾 Trang danh sách feedback
    public function index()
    {
        $feedbacks = Feedback::with(['user', 'product'])
            ->latest()
            ->paginate(10);

        return view('feedback.index', compact('feedbacks'));
    }

    // 📨 Lưu feedback mới
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'content'    => 'required|string|max:1000',
            'rating'     => 'required|integer|min:1|max:5',
        ]);

        Feedback::create([
            'user_id'    => Auth::id(),
            'product_id' => $request->product_id,
            'content'    => $request->content,
            'rating'     => $request->rating,
        ]);

        return redirect()->route('feedback.index')
            ->with('success', 'Cảm ơn bạn đã đánh giá sản phẩm!');
    }

    // ✏️ Trang sửa feedback
    public function edit($id)
    {
        $feedback = Feedback::findOrFail($id);

        // Chỉ cho phép chủ feedback sửa
        if ($feedback->user_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Bạn không có quyền sửa góp ý này!');
        }

        $products = Product::all();
        return view('feedback.edit', compact('feedback', 'products'));
    }

    // 💾 Cập nhật feedback
    public function update(Request $request, $id)
    {
        $feedback = Feedback::findOrFail($id);

        if ($feedback->user_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Bạn không có quyền cập nhật góp ý này!');
        }

        $request->validate([
            'product_id' => 'required|exists:products,id',
            'content'    => 'required|string|max:1000',
            'rating'     => 'required|integer|min:1|max:5',
        ]);

        $feedback->update($request->only('product_id', 'content', 'rating'));

        return redirect()->route('feedback.index')
            ->with('success', 'Cập nhật góp ý thành công!');
    }

    // 🗑️ Xóa feedback
    public function destroy($id)
    {
        $feedback = Feedback::findOrFail($id);

        if ($feedback->user_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Bạn không có quyền xóa góp ý này!');
        }

        $feedback->delete();

        return redirect()->route('feedback.index')
            ->with('success', 'Đã xóa góp ý.');
    }
}
