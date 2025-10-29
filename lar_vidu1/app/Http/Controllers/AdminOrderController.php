<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    // Danh sách đơn hàng + lọc + phân trang
    public function index(Request $request)
    {
        $query = Order::query()->latest();

        // Nếu có query lọc trạng thái giao hàng
        if ($request->has('shipping_status') && $request->shipping_status !== '') {
            $query->where('shipping_status', $request->shipping_status);
        }

        // Thêm phân trang (10 đơn / trang)
        $orders = $query->paginate(10);

        return view('admin.orders.index', compact('orders'));
    }

    // Chi tiết đơn hàng
    public function show($id)
    {
        // Load cả items và product của từng item
        $order = Order::with(['items.product'])->findOrFail($id);

        return view('admin.orders.show', compact('order'));
    }

    // Cập nhật trạng thái giao hàng
    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $validated = $request->validate([
            'shipping_status' => 'required|in:not_shipped,packaged,shipping,completed,cancelled'
        ]);

        // Cập nhật trạng thái giao hàng
        $order->shipping_status = $validated['shipping_status'];

        // Nếu giao hàng hoàn tất thì tự động cập nhật trạng thái đơn sang "đã thanh toán"
        if ($validated['shipping_status'] === 'completed') {
            $order->status = 'paid_momo'; // hoặc 'cod_ordered' nếu bạn muốn COD
        }

        $order->save();

        return redirect()->back()->with('success', 'Cập nhật trạng thái giao hàng thành công!');
    }
}
