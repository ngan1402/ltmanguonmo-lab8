<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\UserController;

use App\Http\Controllers\CategoryController;

use App\Http\Controllers\DashboardController;

Route::get('/dashboard', [DashboardController::class, 'index']);


Route::get('/products/above100k', [ProductController::class, 'productsAbove100k']);
Route::get('/categories/product-count', [CategoryController::class, 'productCountPerCategory']);
Route::get('/students/course-count', [StudentController::class, 'studentsWithCourseCount']);


Route::prefix('products')->group(function () {
    Route::get('/', [ProductController::class, 'index'])->name('products.index');
    Route::get('/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/', [ProductController::class, 'store'])->name('products.store');
    Route::get('/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
});

Route::get('/users', [UserController::class, 'index']);

Route::get('/students', [StudentController::class, 'index'])->name('students.index');

Route::get('/products', [ProductController::class, 'index'])->name('products.index');

Route::get('/', function () {
    return view('welcome');
});
