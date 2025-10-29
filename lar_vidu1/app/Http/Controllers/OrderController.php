<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;

class OrderController extends Controller
{
    // ========================
    // ⚙️ Cấu hình MoMo Test
    // ========================
    private $endpoint    = 'https://test-payment.momo.vn/v2/gateway/api/create';
    private $partnerCode = 'MOMOBKUN20180529';
    private $accessKey   = 'klm05TvNBzhg7h7j';
    private $secretKey   = 'at67qH6mk8w5Y1nAyMoYKMWACiEi2bsa';

    // 🧾 Trang checkout
    public function index()
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Giỏ hàng của bạn đang trống.');
        }
        return view('cart', compact('cart'));
    }

    // 💳 Xử lý đặt hàng (COD / MoMo)
    public function processPayment(Request $request)
    {
        Log::info('=== processPayment called ===', $request->all());

        $request->validate([
            'name'           => 'required|string|max:100',
            'address'        => 'required|string|max:255',
            'phone'          => 'required|string|max:20',
            'payment_method' => 'required|in:cod,momo',
        ]);

        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Không thể thanh toán vì giỏ hàng trống.');
        }

        // ✅ Tính tổng tiền
        $total = collect($cart)->sum(fn($i) => $i['price'] * $i['quantity']);

        // ✅ Tạo đơn hàng
        $order = Order::create([
            'user_id'     => Auth::id(),
            'name'        => $request->name,
            'address'     => $request->address,
            'phone'       => $request->phone,
            'total_price' => $total,
            'status'      => 'chờ thanh toán',
        ]);

        // ✅ Lưu chi tiết đơn hàng + trừ tồn kho đúng theo size
foreach ($cart as $item) {
    $productId = (int) ($item['product_id'] ?? 0);
    $sizeName  = $item['size'] ?? null;

    // Tạo bản ghi chi tiết đơn
    OrderItem::create([
        'order_id'   => $order->id,
        'product_id' => $productId,
        'quantity'   => $item['quantity'],
        'price'      => $item['price'],
        'size'       => $sizeName,
    ]);

    // 🔻 Trừ tổng tồn kho sản phẩm
    $product = Product::find($productId);
    if ($product) {
        $product->decrement('quantity', $item['quantity']);
    }

    // 🔻 Nếu có size cụ thể, trừ đúng size trong bảng pivot product_size
    if ($sizeName) {
        $size = \App\Models\Size::where('name', $sizeName)->first();
        if ($size) {
            DB::table('product_size')
                ->where('product_id', $productId)
                ->where('size_id', $size->id)
                ->decrement('quantity', $item['quantity']);
        }
    }
}

        // ✅ Thanh toán MoMo
        if ($request->payment_method === 'momo') {
            return $this->redirectToMoMo($order);
        }

        // ✅ Thanh toán COD
        $order->update(['status' => 'đã đặt (COD)']);
        session()->forget('cart');
        return redirect()->route('orders.history')
            ->with('success', 'Đặt hàng thành công! Thanh toán khi nhận hàng.');
    }

    // 🚀 Gửi sang MoMo
    protected function redirectToMoMo(Order $order)
    {
        $redirectUrl = route('payment.momo.callback');
        $ipnUrl      = route('payment.momo.ipn');

        $orderId   = time() . '_' . $order->id;
        $requestId = uniqid();
        $orderInfo = "Thanh toán đơn hàng #{$order->id}";
        $amount    = (string) max(1000, (int) $order->total_price);
        $extraData = '';
        $requestType = 'payWithATM';

        $rawHash = "accessKey={$this->accessKey}&amount={$amount}&extraData={$extraData}&ipnUrl={$ipnUrl}"
            . "&orderId={$orderId}&orderInfo={$orderInfo}&partnerCode={$this->partnerCode}"
            . "&redirectUrl={$redirectUrl}&requestId={$requestId}&requestType={$requestType}";

        $signature = hash_hmac('sha256', $rawHash, $this->secretKey);

        $payload = [
            'partnerCode' => $this->partnerCode,
            'partnerName' => "SoccerShop",
            'storeId'     => "SoccerShop_01",
            'requestId'   => $requestId,
            'amount'      => $amount,
            'orderId'     => $orderId,
            'orderInfo'   => $orderInfo,
            'redirectUrl' => $redirectUrl,
            'ipnUrl'      => $ipnUrl,
            'lang'        => 'vi',
            'extraData'   => $extraData,
            'requestType' => $requestType,
            'signature'   => $signature,
        ];

        Log::info('MoMo request payload:', $payload);

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json; charset=UTF-8'
            ])->withoutVerifying()->post($this->endpoint, $payload);

            if (!$response->successful()) {
                Log::error('MoMo create payment failed', [
                    'status' => $response->status(),
                    'body'   => $response->body(),
                ]);
                return redirect()->route('orders.history')
                    ->with('error', 'Không thể kết nối MoMo (' . $response->status() . ')');
            }

            $json = $response->json();
            Log::info('MoMo response:', $json);

            if (!empty($json['payUrl'])) {
                $order->update([
                    'momo_request_id' => $requestId,
                    'momo_order_id'   => $orderId,
                ]);
                return redirect()->away($json['payUrl']);
            }

            $msg = $json['message'] ?? 'MoMo không trả về payUrl.';
            return redirect()->route('orders.history')
                ->with('error', 'Không tạo được link thanh toán MoMo: ' . $msg);
        } catch (\Exception $e) {
            Log::error('MoMo request exception', ['error' => $e->getMessage()]);
            return redirect()->route('orders.history')
                ->with('error', 'Lỗi khi tạo thanh toán MoMo: ' . $e->getMessage());
        }
    }

    // 🔁 Callback từ MoMo (khi user quay lại)
    public function momoCallback(Request $req)
    {
        $resultCode = $req->input('resultCode');
        $order = null;

        if ($req->filled('orderId')) {
            $parts = explode('_', $req->orderId);
            $orderId = end($parts);
            $order = Order::find($orderId);
        }

        if ($resultCode === '0' || $resultCode === 0) {
            if ($order) {
                $order->update(['status' => 'đã thanh toán (MoMo)']);
                session()->forget('cart');
            }
            return redirect()->route('orders.history')->with('success', 'Thanh toán MoMo thành công!');
        }

        if ($order) $order->update(['status' => 'thanh toán MoMo thất bại']);
        return redirect()->route('orders.history')->with('error', 'Thanh toán MoMo thất bại hoặc bị hủy.');
    }

    // 📩 IPN từ MoMo (server báo trạng thái)
    public function momoIpn(Request $req)
    {
        Log::info('MoMo IPN payload:', $req->all());

        if ($req->filled('orderId')) {
            $parts = explode('_', $req->orderId);
            $orderId = end($parts);
            if ($order = Order::find($orderId)) {
                if ((string)($req->resultCode) === '0') {
                    $order->update(['status' => 'đã thanh toán (MoMo)']);
                    session()->forget('cart');
                } else {
                    $order->update(['status' => 'thanh toán thất bại (MoMo)']);
                }
            }
        }

        return response()->json(['resultCode' => 0, 'message' => 'Received']);
    }

    // 📜 Lịch sử đơn hàng
    public function orderHistory()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with('items.product')
            ->latest()
            ->get();

        return view('user.payment.order', compact('orders'));
    }

    // 🔍 Xem chi tiết đơn hàng
    public function show(Order $order)
    {
        if ($order->user_id !== Auth::id()) abort(403);
        $order->load('items.product');
        return view('user.payment.show', compact('order'));
    }

    // ♻️ Thanh toán lại qua MoMo
    public function payAgain(Order $order)
    {
        if ($order->user_id !== Auth::id()) abort(403);
        if ($order->status === 'đã thanh toán (MoMo)') {
            return redirect()->route('orders.history')->with('info', 'Đơn này đã thanh toán thành công.');
        }

        $order->update(['status' => 'chờ thanh toán']);
        return $this->redirectToMoMo($order);
    }
}
