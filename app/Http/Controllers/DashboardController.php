<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Student;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Sản phẩm > 100.000
        $productsAbove100k = Product::where('price', '>', 100000)->get();

        // 2. Đếm số sản phẩm mỗi danh mục
        $categories = Category::withCount('products')->get();

        // 3. Sinh viên kèm số môn học
        $students = Student::withCount('courses')->get();

        return view('dashboard.index', compact(
            'productsAbove100k',
            'categories',
            'students'
        ));
    }
}
