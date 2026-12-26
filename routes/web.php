<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\SellerProductController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Home and contact page
Route::controller(SiteController::class)->group(function () {
    Route::get('/', 'index')->name('home');
    Route::get('/contact', 'contact')->name('contact.page');
    Route::post('/contact', 'contactSubmit')->name('contact.store');
});

// Password reset link request form route
Route::get('/password/reset', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])
    ->name('password.request');

// Authentication routes
Auth::routes();

// Shop
Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('/products/{product:slug}', [ShopController::class, 'show'])->name('shop.show');

// Cart (works for guests too)
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/{product}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/{product}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{product}', [CartController::class, 'remove'])->name('cart.remove');

// Logged-in area
Route::middleware('auth')->group(function () {
    // Checkout (Cash on Delivery only)
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    // My orders
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');

    // Seller area
    Route::get('/sales', [OrderController::class, 'sales'])->name('orders.sales');
    Route::post('/sales/{item}/confirm', [OrderController::class, 'confirmSale'])->name('sales.confirm');
    Route::get('/sell', [SellerProductController::class, 'index'])->name('seller.products');
    Route::get('/sell/create', [SellerProductController::class, 'create'])->name('seller.create');
    Route::post('/sell', [SellerProductController::class, 'store'])->name('seller.store');
    Route::get('/sell/{product}/edit', [SellerProductController::class, 'edit'])->name('seller.edit');
    Route::put('/sell/{product}', [SellerProductController::class, 'update'])->name('seller.update');
    Route::delete('/sell/{product}', [SellerProductController::class, 'destroy'])->name('seller.destroy');

    // Chat
    Route::get('/messages', [ChatController::class, 'index'])->name('chat.index');
    Route::post('/messages/start/{product}', [ChatController::class, 'start'])->name('chat.start');
    Route::get('/messages/{conversation}', [ChatController::class, 'show'])->name('chat.show');
    Route::post('/messages/{conversation}', [ChatController::class, 'store'])->name('chat.store');
});

// Product media (uploaded images)
Route::get('/media/products/{filename}', [\App\Http\Controllers\MediaController::class, 'product'])
    ->where('filename', '[A-Za-z0-9._-]+')
    ->name('media.product');

// Include admin route file
include('admin.php');
