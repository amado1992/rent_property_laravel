<?php

use Illuminate\Support\Facades\Route;
use Modules\Order\Http\Controllers\OrderController;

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

Route::prefix('v1/order')->middleware('auth:api')->group(function () {
    Route::prefix('/orders')->group(function () {
        Route::get('/', [OrderController::class, 'index'])
            ->middleware('permission:order.orders.read')
            ->name('order.orders.index');
        Route::post('/', [OrderController::class, 'store'])
            ->middleware('permission:order.orders.create')
            ->name('order.orders.store');
        Route::get('/filter/all', [OrderController::class, 'filter'])
            ->middleware('permission:order.orders.read')
            ->name('order.orders.filter');
        Route::delete('/{id}', [OrderController::class, 'destroy'])
            ->middleware('permission:order.orders.destroy')
            ->name('order.orders.destroy');
        Route::put('/{id}', [OrderController::class, 'update'])
            ->middleware('permission:order.orders.update')
            ->name('order.orders.update');
        Route::get('/export/excel', [OrderController::class, 'allExportExcel'])
            ->middleware('permission:order.orders.read')
            ->name('order.orders.allExportExcel');
        Route::get('/report/topBranchOffices', [OrderController::class, 'topBranchOffices'])
            ->middleware('permission:order.orders.read')
            ->name('order.orders.topBranchOffices');
        Route::get('/report/topProducts', [OrderController::class, 'topProducts'])
            ->middleware('permission:order.orders.read')
            ->name('order.orders.topProducts');
        Route::get('/report/totals', [OrderController::class, 'totals'])
            ->middleware('permission:order.orders.read')
            ->name('order.orders.totals');
    });
});
