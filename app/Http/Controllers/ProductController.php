<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Category;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        // Lấy từ khóa tìm kiếm
        $keyword = $request->input('keyword');

        // Query sản phẩm với Eager Loading category
        $query = Product::with('category');

        // Nếu có từ khóa, lọc theo tên sản phẩm
        if ($keyword) {
            $query->where('name', 'like', "%{$keyword}%");
        }

        // Phân trang 10 sản phẩm / trang
        $products = $query->orderBy('id', 'desc')->paginate(10);

        // Giữ từ khóa trong pagination links
        $products->appends(['keyword' => $keyword]);

        return view('products.index', compact('products', 'keyword'));
    }



    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
        ]);

        Product::create($validated);

        return redirect()->route('products.index')->with('success', 'Sản phẩm đã được tạo!');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
        ]);

        $product->update($validated);

        return redirect()->route('products.index')->with('success', 'Sản phẩm đã được cập nhật!');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Sản phẩm đã bị xóa!');
    }

    public function productsAbove100k()
    {
        $products = Product::where('price', '>', 100000)->get();

        return view('products.above100k', compact('products'));
    }

    public function productCountPerCategory()
    {
        // Thêm withCount('products')
        $categories = Category::withCount('products')->get();

        return view('categories.product_count', compact('categories'));
    }
}
