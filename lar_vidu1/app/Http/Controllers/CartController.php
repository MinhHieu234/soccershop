<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    // 🛒 Hiển thị giỏ hàng
    public function index(Request $request)
    {
        $cart = $request->session()->get('cart', []);
        return view('cart.index', compact('cart'));
    }

    // ➕ Thêm sản phẩm vào giỏ
    public function add(Request $request, Product $product)
    {
        // ✅ Bắt buộc phải chọn size
        $request->validate([
            'size' => 'required|string|max:10',
        ], [
            'size.required' => 'Vui lòng chọn size giày trước khi thêm vào giỏ hàng!',
        ]);

        $size = $request->input('size');
        $cart = $request->session()->get('cart', []);

        // ✅ Tạo key duy nhất theo sản phẩm + size
        $cartKey = "{$product->id}_{$size}";

        // ✅ Tính giá cuối cùng (ưu tiên sale_price, sau đó discount)
        $finalPrice = $product->sale_price 
            ?? ($product->discount > 0
                ? $product->price - ($product->price * $product->discount / 100)
                : $product->price);

        // ✅ Nếu sản phẩm + size đã có, tăng số lượng
        if (isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity']++;
        } else {
            $cart[$cartKey] = [
                'cart_key'   => $cartKey,           // 🔥 lưu thêm key gốc để debug
                'product_id' => (int) $product->id, // ✅ luôn là integer
                'name'       => $product->name,
                'size'       => $size,
                'quantity'   => 1,
                'price'      => (float) $finalPrice,
                'category'   => $product->category?->name,
                'image'      => $product->image_path,
            ];
        }

        // ✅ Lưu lại session
        $request->session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Đã thêm sản phẩm vào giỏ hàng.');
    }

    // 🔄 Cập nhật số lượng sản phẩm trong giỏ
    public function update(Request $request, $key)
    {
        $request->validate([
            'quantity' => ['required', 'integer', 'min:1']
        ]);

        $cart = $request->session()->get('cart', []);

        if (isset($cart[$key])) {
            $cart[$key]['quantity'] = (int) $request->quantity;
            $request->session()->put('cart', $cart);
            return redirect()->route('cart.index')->with('success', 'Cập nhật giỏ hàng thành công.');
        }

        return redirect()->route('cart.index')->with('error', 'Không tìm thấy sản phẩm trong giỏ.');
    }

    // ❌ Xóa sản phẩm trong giỏ
    public function remove(Request $request, $key)
    {
        $cart = $request->session()->get('cart', []);

        if (isset($cart[$key])) {
            unset($cart[$key]);
            $request->session()->put('cart', $cart);
            return redirect()->route('cart.index')->with('success', 'Đã xóa sản phẩm khỏi giỏ.');
        }

        return redirect()->route('cart.index')->with('error', 'Sản phẩm cần xóa không tồn tại.');
    }

    // 🧹 Xóa toàn bộ giỏ hàng
    public function clear(Request $request)
    {
        $request->session()->forget('cart');
        return redirect()->route('cart.index')->with('success', 'Giỏ hàng đã được làm trống.');
    }
}
