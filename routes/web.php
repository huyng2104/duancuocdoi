<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductVariantController;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\Route;

// Home
Route::get('/', function () {
    return view('home');
});

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    // Products
    Route::resource('products', ProductController::class);

    // Product Variants - Nested Resource with model binding
    Route::resource('products.variants', ProductVariantController::class)
        ->scoped(['product' => 'id', 'variant' => 'id']);
});
