<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function store(Request $request)
    {
        // Lấy giỏ hàng từ session
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->back()->with('error', 'Giỏ hàng trống!');
        }

        // Validate dữ liệu form
        $validated = $request->validate([
            'customer_name'    => 'required|string|max:255',
            'customer_email'   => 'required|email',
            'customer_phone'   => 'required|string|max:20',
            'shipping_address' => 'required|string|max:255',
            'payment_method'   => 'required|in:cod,online',
        ]);

        // Tính tổng tiền
        $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);

        // Tạo đơn hàng
        $order = Order::create([
            'user_id'          => Auth::id(),
            'customer_name'    => $validated['customer_name'],
            'customer_email'   => $validated['customer_email'],
            'customer_phone'   => $validated['customer_phone'],
            'shipping_address' => $validated['shipping_address'],
            'payment_method'   => $validated['payment_method'],
            'total'            => $total,
            'expires_at'       => now()->addMinutes(10), // ⏰ 10 phút hết hạn
            'status'           => 'pending',             // pending | paid | cancelled
        ]);

        // Lưu từng item vào order_items + trừ tồn kho
        foreach ($cart as $productId => $item) {
            $order->items()->create([
                'product_id'   => $productId,
                'product_name' => $item['name'],
                'quantity'     => $item['quantity'],
                'price'        => $item['price'],
            ]);

            $product = Product::find($productId);
            if ($product) {
                if ($product->quantity >= $item['quantity']) {
                    $product->decrement('quantity', $item['quantity']);
                } else {
                    // Nếu tồn kho không đủ → rollback (xóa đơn) + báo lỗi
                    $order->delete();
                    return redirect()->back()
                        ->with('error', 'Sản phẩm "' . $item['name'] . '" không đủ số lượng trong kho!');
                }
            }
        }

        // Xóa giỏ hàng
        session()->forget('cart');

        // Nếu chọn Online → sang trang QR MoMo
        if ($validated['payment_method'] === 'online') {
            return redirect()->route('payment.qr', $order->id);
        }

        // Nếu chọn COD → về trang cảm ơn
        return redirect()->route('thankyou')->with('success', 'Đặt hàng thành công!');
    }

    // Trang hiển thị QR MoMo
    public function showQr($orderId)
    {
        $order = Order::findOrFail($orderId);

        // Nếu đơn hàng đã hết hạn
        if ($order->expires_at && now()->greaterThan($order->expires_at)) {
            $order->update(['status' => 'cancelled']);
            return redirect()->route('cart.index')->with('error', 'Đơn hàng đã hết hạn!');
        }

        return view('payment.qr', compact('order'));
    }
}
