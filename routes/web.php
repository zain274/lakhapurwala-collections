<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| Web Routes - MyStore Fashion Shop
|--------------------------------------------------------------------------
*/

// ── HOME / SHOP ──
Route::get('/', [ShopController::class, 'index'])->name('home');
Route::get('/products', [ShopController::class, 'products'])->name('products');
Route::get('/products/{product}', [ShopController::class, 'show'])->name('products.show');
Route::get('/featured', [ShopController::class, 'featured'])->name('featured');

// ── CART ──
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

// ── CHECKOUT ──
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout/place-order', [CheckoutController::class, 'placeOrder'])->name('checkout.place-order');
Route::get('/checkout/success/{order}', [CheckoutController::class, 'success'])->name('checkout.success');

// ── INFO PAGES ──
Route::get('/size-guide',      [PageController::class, 'sizeGuide'])->name('size-guide');
Route::get('/shipping-policy', [PageController::class, 'shippingPolicy'])->name('shipping-policy');
Route::get('/returns',         [PageController::class, 'returns'])->name('returns');
Route::get('/track-order',     [PageController::class, 'trackOrder'])->name('track-order');
Route::post('/track-order/api', [PageController::class, 'trackOrderApi'])->name('track-order.api');

// ── AUTH ──
Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register',[AuthController::class, 'register'])->name('register.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout',  [AuthController::class, 'logout'])->name('logout');
});

// ── OTP ──
Route::get('/verify-otp',  [AuthController::class, 'showVerify'])->name('otp.verify');
Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])->name('otp.verify.post');
Route::post('/resend-otp', [AuthController::class, 'resendOtp'])->name('otp.resend');

// ── ADMIN PANEL ──
Route::get('/admin',  [AdminController::class, 'loginForm'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.post');
Route::get('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/admin/orders', [AdminController::class, 'orders'])->name('admin.orders');
Route::get('/admin/orders/{order}', [AdminController::class, 'orderShow'])->name('admin.orders.show');
Route::put('/admin/orders/{order}', [AdminController::class, 'orderUpdate'])->name('admin.orders.update');
Route::get('/admin/products', [AdminController::class, 'products'])->name('admin.products');
Route::get('/admin/products/create', [AdminController::class, 'productCreate'])->name('admin.products.create');
Route::post('/admin/products', [AdminController::class, 'productStore'])->name('admin.products.store');
Route::get('/admin/products/{product}/edit', [AdminController::class, 'productEdit'])->name('admin.products.edit');
Route::put('/admin/products/{product}', [AdminController::class, 'productUpdate'])->name('admin.products.update');
Route::delete('/admin/products/{product}', [AdminController::class, 'productDelete'])->name('admin.products.delete');