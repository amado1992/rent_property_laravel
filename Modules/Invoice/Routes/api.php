<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\Invoice\Http\Controllers\InvoiceController;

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

Route::prefix('v1/invoice')->middleware('auth:api')->group(function () {
    Route::prefix('/invoices')->group(function () {
        Route::get('/', [InvoiceController::class, 'index'])
            ->middleware('permission:invoice.invoices.read')
            ->name('invoice.invoices.index');
        Route::post('/', [InvoiceController::class, 'store'])
            ->middleware('permission:invoice.invoices.create')
            ->name('invoice.invoices.store');
        Route::get('/filter/all', [InvoiceController::class, 'filter'])
            ->middleware('permission:invoice.invoices.read')
            ->name('invoice.invoices.filter');
        Route::delete('/{id}', [InvoiceController::class, 'destroy'])
            ->middleware('permission:invoice.invoices.destroy')
            ->name('invoice.invoices.destroy');
        Route::put('/{id}', [InvoiceController::class, 'update'])
            ->middleware('permission:invoice.invoices.update')
            ->name('invoice.invoices.update');
        Route::get('/by/search', [InvoiceController::class, 'indexBySearch'])
            ->middleware('permission:invoice.invoices.read')
            ->name('invoice.invoices.indexBySearch');
    });
});
