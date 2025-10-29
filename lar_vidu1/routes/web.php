<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;

// Controllers
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\SupportController;
use App\Http\Controllers\Admin\SupportController as AdminSupportController;

/* ------------------- HOME ------------------- */
Route::get('/', [HomeController::class, 'index'])->name('home');

/* ------------------- AUTH ------------------- */
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

/* ------ Email Verification ------ */
Route::get('/email/verify', fn () => view('auth.verify-email'))
    ->middleware('auth')
    ->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();
    return redirect()->route('home')->with('success', 'Xác thực email thành công!');
})->middleware(['auth', 'signed'])->name('verification.verify');

Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();
    return back()->with('success', 'Đã gửi lại liên kết xác thực.');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');

/* ------------------- PUBLIC ------------------- */
// Danh sách + tìm kiếm sản phẩm
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
// Chi tiết sản phẩm
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

// 📂 Lọc sản phẩm theo brand
Route::get('/brand/{brand}', [ProductController::class, 'brand'])->name('products.brand');

// 📏 Lọc sản phẩm theo size (tách riêng route cho dễ gọi nếu muốn)
Route::get('/size/{size}', [ProductController::class, 'index'])->name('products.size');
Route::get('/position/{position}', [ProductController::class, 'position'])->name('products.position');

/* ------------------- CART + ĐƠN HÀNG (User) ------------------- */
Route::middleware('auth')->group(function () {
    // Giỏ hàng
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

    // Checkout
    Route::get('/checkout', [OrderController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [OrderController::class, 'processPayment'])->name('checkout.process');

    // Lịch sử đơn hàng
    Route::get('/orders/history', [OrderController::class, 'orderHistory'])->name('orders.history');

    // Callback & IPN từ MoMo
    Route::get('/payment/momo/callback', [OrderController::class, 'momoCallback'])->name('payment.momo.callback');
    Route::post('/payment/momo/ipn', [OrderController::class, 'ipn'])->name('payment.momo.ipn');

    // Thanh toán lại
    Route::get('/orders/{order}/pay-again', [OrderController::class, 'payAgain'])->name('orders.payagain');

       Route::get('/feedback', [FeedbackController::class, 'index'])->name('feedback.index');
    Route::post('/feedback', [FeedbackController::class, 'store'])->name('feedback.store');

    // 👉 Thêm 3 dòng mới dưới đây:
    Route::get('/feedback/{id}/edit', [FeedbackController::class, 'edit'])->name('feedback.edit');
    Route::put('/feedback/{id}', [FeedbackController::class, 'update'])->name('feedback.update');
    Route::delete('/feedback/{id}', [FeedbackController::class, 'destroy'])->name('feedback.destroy');

      Route::get('/support', [SupportController::class, 'index'])->name('support.index');
    Route::post('/support', [SupportController::class, 'store'])->name('support.store');
});

/* ------------------- ADMIN ------------------- */
Route::middleware(['auth', 'verified', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

        Route::resource('categories', CategoryController::class)->names('categories');
        Route::resource('products', ProductController::class)->names('products');
        Route::resource('users', UserController::class)->names('users');

        // Quản lý đơn hàng
        Route::resource('orders', AdminOrderController::class)->only(['index', 'show', 'update']);

        // Báo cáo
        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/charts', [ReportController::class, 'charts'])->name('reports.charts');

        // 📌 Quản lý CSKH (Support)
        Route::get('support', [AdminSupportController::class, 'index'])->name('support.index');
        Route::post('support/{support}/update', [AdminSupportController::class, 'update'])->name('support.update');
    });

/* ------------------- THANK YOU ------------------- */
Route::get('/thank-you', fn () => view('thank_you'))->name('thankyou');

/* ------------------- CHATBOT ------------------- */

Route::get('/chatbot', fn () => view('chatbot'))->name('chatbot.view');
