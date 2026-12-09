<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/products');
Route::resource('products', ProductController::class);
Route::post('/products/{product}/sell', [ProductController::class, 'sell'])
    ->name('products.sell');
