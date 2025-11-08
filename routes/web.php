<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CustomOrderController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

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

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/shop', [HomeController::class, 'shop'])->name('shop');
Route::get('/product/{id}', [HomeController::class, 'showProduct'])->name('product.show');
Route::get('/custom-order', [HomeController::class, 'customOrder'])->name('custom-order');
Route::post('/custom-order', [HomeController::class, 'storeCustomOrder'])->name('custom-order.submit');
Route::post('/feedback', [HomeController::class, 'submitFeedback'])->name('feedback.submit');

// Cart Routes
Route::post('/cart/add', [App\Http\Controllers\CartController::class, 'addToCart'])->name('cart.add');
Route::get('/cart', [App\Http\Controllers\CartController::class, 'viewCart'])->name('cart.view');
Route::put('/cart/{id}', [App\Http\Controllers\CartController::class, 'updateCart'])->name('cart.update');
Route::delete('/cart/{id}', [App\Http\Controllers\CartController::class, 'removeFromCart'])->name('cart.remove');
Route::post('/cart/clear', [App\Http\Controllers\CartController::class, 'clearCart'])->name('cart.clear');

// Admin Dashboard (Protected by Auth)
Route::get('/dashboard', [AdminController::class, 'dashboard'])
    ->middleware(['auth'])
    ->name('dashboard');

// Admin Routes - CRUD Operations for Custom Orders (Protected by Auth)
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    // Custom Orders CRUD
    Route::get('/orders', [CustomOrderController::class, 'index'])->name('orders.index');           // View all orders
    Route::get('/orders/{id}', [CustomOrderController::class, 'show'])->name('orders.show');        // View single order
    Route::get('/orders/{id}/edit', [CustomOrderController::class, 'edit'])->name('orders.edit');   // Edit form
    Route::put('/orders/{id}', [CustomOrderController::class, 'update'])->name('orders.update');    // Update order
    Route::delete('/orders/{id}', [CustomOrderController::class, 'destroy'])->name('orders.destroy'); // Delete order
    Route::post('/orders/{id}/status', [CustomOrderController::class, 'updateStatus'])->name('orders.updateStatus'); // Update status

    // Products CRUD
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');           // View all products
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');  // Create form
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');          // Store product
    Route::get('/products/bulk-upload', [ProductController::class, 'bulkUploadForm'])->name('products.bulk-upload'); // Bulk upload form
    Route::post('/products/bulk-upload', [ProductController::class, 'bulkUpload'])->name('products.bulk-upload.store'); // Process bulk upload
    Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');        // View single product
    Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');   // Edit form
    Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');    // Update product
    Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy'); // Delete product
    
    // Feedback Management
    Route::get('/feedback', [AdminController::class, 'feedbackIndex'])->name('feedback.index');     // View all feedback
    Route::get('/feedback/{id}', [AdminController::class, 'feedbackShow'])->name('feedback.show');  // View single feedback
    Route::delete('/feedback/{id}', [AdminController::class, 'feedbackDestroy'])->name('feedback.destroy'); // Delete feedback
    Route::post('/feedback/{id}/mark-read', [AdminController::class, 'feedbackMarkRead'])->name('feedback.mark-read'); // Mark as read
});

require __DIR__.'/auth.php';
