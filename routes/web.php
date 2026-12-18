<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

/* The landing page introduces the catalog before the student follows a listing request. */
Route::get('/', fn (): View => view('welcome'));

/*
 * One resource declaration gives product listings their seven standard CRUD routes.
 * Run `php artisan route:list --path=products` to see each URL and controller action.
 */
Route::resource('products', ProductController::class);
