<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use App\Models\Order; // ✅ thêm dòng này để đếm đơn hàng

class AdminController extends Controller
{
    public function dashboard()
    {
        // KPI
        $stats = [
            'products'   => Product::count(),
            'categories' => Category::count(),
            'avg_price'  => Product::avg('price'),
            'stock'      => Product::sum('quantity'),
            'users'      => User::count(),
            'orders'     => Order::count(), // ✅ đếm số lượng đơn hàng
        ];

        // Dữ liệu bảng “mới nhất”
        $latestProducts   = Product::with('category')->latest()->take(5)->get();
        $latestCategories = Category::latest()->take(5)->get();
        $latestUsers      = User::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'stats',
            'latestProducts',
            'latestCategories',
            'latestUsers'
        ));
    }
}
