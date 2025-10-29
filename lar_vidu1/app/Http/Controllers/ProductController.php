<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Size;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Route as RouteFacade;

class ProductController extends Controller
{
    // ============ PUBLIC ============

    public function index(Request $request)
    {
        $query = Product::with(['category','sizes'])->latest();

        // 🔎 Tìm kiếm theo tên, mô tả, brand, màu
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%")
                    ->orWhere('brand', 'like', "%{$q}%")
                    ->orWhere('color', 'like', "%{$q}%");
            });
        }

        // 📂 Lọc theo danh mục
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // 🏷️ Lọc theo thương hiệu
        if ($request->filled('brand')) {
            $query->where('brand', $request->brand);
        }

        // 📏 Lọc theo size
        if ($request->filled('size')) {
            $query->whereHas('sizes', function($q) use ($request) {
                $q->where('name', $request->size);
            });
        }

        $products = $query->paginate(12)->withQueryString();

        // Nếu route admin.* => admin view
        if ($request->routeIs('admin.*')) {
            return view('admin.products.index', compact('products'));
        }

        return view('products.index', compact('products'));
    }

    // Chi tiết sản phẩm
    public function show(Product $product)
    {
        $product->load(['category','sizes']);

        if (request()->routeIs('admin.*')) {
            return view('admin.products.show', compact('product'));
        }

        return view('products.show', compact('product'));
    }

    // ============ ADMIN ============

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $sizes = Size::orderBy('name')->get();
        return view('admin.products.create', compact('categories','sizes'));
    }

    public function store(Request $request)
{
    $data = $request->validate([
        'category_id' => ['required','exists:categories,id'],
        'name'        => ['required','string','max:255'],
        'description' => ['nullable','string'],
        'quantity'    => ['required','integer','min:0'],
        'price'       => ['required','numeric','min:0'],
        'sale_price'  => ['nullable','numeric','min:0'],
        'discount'    => ['nullable','numeric','min:0'],
        'brand'       => ['nullable','string','max:255'],
        'color'       => ['nullable','string','max:255'],
        'position'    => ['nullable','string','max:50'],
        'features'    => ['nullable'],
        'sizes'       => ['array'],
        'sizes.*'     => ['nullable','integer','min:0'], // ✅ validate số lượng size
        'image'       => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
    ]);

    // xử lý features (JSON)
    if (is_string($data['features'] ?? null)) {
        $data['features'] = array_filter(array_map('trim', explode(',', $data['features'])));
    }

    // upload ảnh
    if ($request->hasFile('image')) {
        $data['image_path'] = $request->file('image')->store('products', 'public');
    }

    // tạo sản phẩm
    $product = Product::create($data);

    // lưu sizes với số lượng
    $sizes = $request->input('sizes', []);
    $syncData = [];
    foreach ($sizes as $sizeId => $qty) {
        if ((int)$qty > 0) {
            $syncData[$sizeId] = ['quantity' => (int)$qty];
        }
    }
    $product->sizes()->sync($syncData);

    return redirect()->route('admin.products.index')->with('success', 'Thêm sản phẩm thành công.');
}
    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        $sizes = Size::orderBy('name')->get();
        $product->load('sizes');

        return view('admin.products.edit', compact('product','categories','sizes'));
    }

    public function update(Request $request, Product $product)
{
    $data = $request->validate([
        'category_id' => ['required','exists:categories,id'],
        'name'        => ['required','string','max:255'],
        'description' => ['nullable','string'],
        'quantity'    => ['required','integer','min:0'],
        'price'       => ['required','numeric','min:0'],
        'sale_price'  => ['nullable','numeric','min:0'],
        'discount'    => ['nullable','numeric','min:0'],
        'brand'       => ['nullable','string','max:255'],
        'color'       => ['nullable','string','max:255'],
        'position'    => ['nullable','string','max:50'],
        'features'    => ['nullable'],
        'sizes'       => ['array'],                      // mảng size_id => quantity
        'sizes.*'     => ['nullable','integer','min:0'], // số lượng phải là số >= 0
        'image'       => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
    ]);

    // Xử lý features (chuỗi -> mảng)
    if (is_string($data['features'] ?? null)) {
        $data['features'] = array_filter(array_map('trim', explode(',', $data['features'])));
    }

    // Upload ảnh mới (nếu có)
    if ($request->hasFile('image')) {
        if ($product->image_path && Storage::disk('public')->exists($product->image_path)) {
            Storage::disk('public')->delete($product->image_path);
        }
        $data['image_path'] = $request->file('image')->store('products', 'public');
    }

    // Cập nhật product
    $product->update($data);

    // Lưu sizes vào bảng product_size với số lượng
    $sizes = $request->input('sizes', []);
    $syncData = [];
    foreach ($sizes as $sizeId => $qty) {
        if ((int)$qty > 0) {
            $syncData[$sizeId] = ['quantity' => (int)$qty];
        }
    }
    $product->sizes()->sync($syncData);

    $to = ($request->routeIs('admin.*') && RouteFacade::has('admin.products.index'))
        ? 'admin.products.index'
        : 'products.index';

    return redirect()->route($to)->with('success', 'Cập nhật sản phẩm thành công.');
}

    public function destroy(Product $product)
    {
        if ($product->image_path && Storage::disk('public')->exists($product->image_path)) {
            Storage::disk('public')->delete($product->image_path);
        }
        $product->delete();

        $to = (request()->routeIs('admin.*') && RouteFacade::has('admin.products.index'))
            ? 'admin.products.index'
            : 'products.index';

        return redirect()->route($to)->with('success', 'Xóa sản phẩm thành công.');
    }

    // Lọc theo brand
    public function brand(Request $request, $brand)
    {
        $query = Product::where('brand', $brand);

        if ($request->filled('size')) {
            $query->whereHas('sizes', function($q) use ($request) {
                $q->where('name', $request->size);
            });
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        $products = $query->with('sizes')->paginate(12)->withQueryString();

        return view('products.brand', compact('products', 'brand'));
    }

   // Lọc theo position
public function position(Request $request, $position)
{
    $query = Product::where('position', $position);

    // 🏷️ Lọc theo thương hiệu
    if ($request->filled('brand')) {
        $query->where('brand', $request->brand);
    }

    // 📏 Lọc theo size
    if ($request->filled('size')) {
        $query->whereHas('sizes', function($q) use ($request) {
            $q->where('name', $request->size);
        });
    }

    // 💰 Lọc theo giá min-max
    if ($request->filled('min_price')) {
        $query->where('price', '>=', $request->min_price);
    }
    if ($request->filled('max_price')) {
        $query->where('price', '<=', $request->max_price);
    }

    $products = $query->with('sizes')->paginate(12)->withQueryString();

    return view('products.position', compact('products', 'position'));
}
}
