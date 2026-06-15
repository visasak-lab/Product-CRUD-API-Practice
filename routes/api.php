<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;

// Category API
Route::apiResource('categories', CategoryController::class);

// Product API
Route::apiResource('products', ProductController::class);
