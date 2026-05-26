<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/signup', [AuthController::class, 'showSignupForm'])->name('signup');
Route::post('/signup', [AuthController::class, 'signup']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Public Routes
Route::get('/', function () {
    $products = \App\Models\Product::take(8)->get();
    return view('index', compact('products'));
})->name('index');

Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/blog', [PageController::class, 'blog'])->name('blog');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/shop', [ProductController::class, 'index'])->name('shop');
Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show');

// User Cart Routes - Accessible to all logged-in users
Route::middleware(['auth'])->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{productId}', [CartController::class, 'add'])->name('cart.add');
    Route::put('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/purchase', [CartController::class, 'purchase'])->name('cart.purchase');
});

// Admin Routes - Only accessible to admin users
Route::middleware(['auth'])->group(function () {
    // Admin Routes - Product Management
    Route::get('/admin/add-product', [ProductController::class, 'create'])->name('products.create');
    Route::post('/admin/add-product', [ProductController::class, 'store'])->name('products.store');
    Route::get('/admin/edit-product/{id}', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/admin/edit-product/{id}', [ProductController::class, 'update'])->name('products.update');
    
    // Admin Dashboard Routes
    Route::prefix('admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('/products', [AdminController::class, 'products'])->name('admin.products');
        Route::delete('/products/{id}', [AdminController::class, 'destroyProduct'])->name('admin.products.destroy');
        Route::get('/sales', [AdminController::class, 'sales'])->name('admin.sales');
    });
});
