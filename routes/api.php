<?php

use Illuminate\Support\Facades\Route;

Route::get('/products', [App\Domains\Products\Controllers\ProductsController::class, 'index']);
Route::post('/products', [App\Domains\Products\Controllers\ProductsController::class, 'create']);
Route::get('/products/{product}', [App\Domains\Products\Controllers\ProductsController::class, 'show']);
Route::put('/products/{product}', [App\Domains\Products\Controllers\ProductsController::class, 'update']);
Route::delete('/products/{product}', [App\Domains\Products\Controllers\ProductsController::class, 'delete']);

Route::get('/categories', [App\Domains\Categories\Controllers\CategoriesController::class, 'index']);