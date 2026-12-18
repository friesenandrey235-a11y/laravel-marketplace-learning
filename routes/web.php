<?php

use App\Http\Controllers\AuthenticatedSessionController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RegisteredUserController;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

/* The landing page introduces the catalog before the student follows a listing request. */
Route::get('/', fn (): View => view('welcome'));

/*
 * Guests can create an account or sign in. The guest middleware keeps an authenticated
 * seller from seeing these forms again.
 */
Route::middleware('guest')->group(function (): void {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->middleware('throttle:5,1');
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:5,1');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/items/{product}', [CartController::class, 'store'])->name('cart.store');
Route::patch('/cart/items/{product}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/items/{product}', [CartController::class, 'destroy'])->name('cart.destroy');
Route::post('/cart/checkout', [CartController::class, 'checkout'])
    ->middleware('auth')
    ->name('cart.checkout');

Route::middleware('auth')->group(function (): void {
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::get('/seller/orders', [OrderController::class, 'sellerIndex'])->name('seller.orders.index');
    Route::get('/seller/orders/{order}', [OrderController::class, 'sellerShow'])->name('seller.orders.show');
    Route::patch('/seller/orders/{order}/status', [OrderController::class, 'updateStatus'])
        ->name('seller.orders.update-status');
});

/*
 * Browsing is public. Creating and changing a listing requires a signed-in seller;
 * ProductPolicy then checks that the seller owns the specific row being changed.
 * Run php artisan route:list --path=products to inspect these routes.
 */
Route::resource('products', ProductController::class)
    ->only(['create', 'store', 'edit', 'update', 'destroy'])
    ->middleware('auth');
Route::resource('products', ProductController::class)->only(['index', 'show']);
