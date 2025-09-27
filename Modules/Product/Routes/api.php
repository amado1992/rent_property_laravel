<?php

use Illuminate\Support\Facades\Route;
use Modules\Product\Http\Controllers\Api\ProductController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::prefix('v1/product')->middleware('auth:api')->group(function () {
    Route::prefix('/products')->group(function () {
        Route::get('/', [ProductController::class, 'index'])
            ->middleware('permission:product.products.read')
            ->name('product.products.index');
        Route::get('/by/search', [ProductController::class, 'indexBySearch'])
            ->middleware('permission:product.products.read')
            ->name('product.products.indexBySearch');
        Route::get('/filter/all', [ProductController::class, 'filter'])
            ->middleware('permission:product.products.read')
            ->name('product.products.filter');
        Route::post('/', [ProductController::class, 'store'])
            ->middleware('permission:product.products.create')
            ->name('product.products.store');
        Route::get('/{id}', [ProductController::class, 'show'])
            ->middleware('permission:product.products.read')
            ->name('product.products.show');
        Route::put('/{id}', [ProductController::class, 'update'])
            ->middleware('permission:product.products.update')
            ->name('product.products.update');
        Route::delete('/{id}', [ProductController::class, 'destroy'])
            ->middleware('permission:product.products.destroy')
            ->name('product.products.destroy');
    });
});
