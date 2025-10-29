<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // Nếu bạn đã gán middleware ở routes nhóm admin thì có thể bỏ constructor này.
    public function __construct()
    {
        $this->middleware(['auth','admin'])->except(['publicIndex','publicShow']);
    }

    /**
     * (Tuỳ chọn) Public list nếu bạn cần cho khách xem
     */
    public function publicIndex()
    {
        $categories = Category::orderBy('name')->get();
        return view('categories.index', compact('categories')); // view public cũ
    }

    /**
     * (Tuỳ chọn) Public show nếu cần
     */
    public function publicShow(Category $category)
    {
        return view('categories.show', compact('category')); // view public cũ
    }

    // ------------------- ADMIN CRUD -------------------

    public function index()
    {
        $categories = Category::latest()->paginate(10);
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
        ]);

        Category::create($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category created successfully.');
    }

    public function show(Category $category)
    {
        return view('admin.categories.show', compact('category'));
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
        ]);

        $category->update($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category)
    {
        // Chặn xoá nếu còn product (tránh lỗi FK)
        if (method_exists($category, 'products') && $category->products()->exists()) {
            return back()->with('error', 'Cannot delete: this category still has products.');
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category deleted successfully.');
    }
}
