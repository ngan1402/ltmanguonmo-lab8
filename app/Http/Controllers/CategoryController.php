<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function productCountPerCategory()
    {
        // Lấy danh mục kèm số lượng sản phẩm
        $categories = Category::withCount('products')->get();

        // Trả về view hoặc JSON
        return view('categories.product_count', compact('categories'));
    }
}
