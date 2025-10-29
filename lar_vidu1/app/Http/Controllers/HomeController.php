<?php

namespace App\Http\Controllers;

use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $hotDeals = Product::where('discount', '>', 0)->take(8)->get();
        $newArrivals = Product::orderBy('created_at', 'desc')->take(8)->get();

        return view('home', compact('hotDeals', 'newArrivals'));
    }
}
