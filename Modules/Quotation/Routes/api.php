<?php

use Illuminate\Support\Facades\Route;
use Modules\Quotation\Http\Controllers\Api\QuotationController;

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

Route::prefix('v1/quotation')->middleware('auth:api')->group(function () {
    Route::prefix('/quotations')->group(function () {
        Route::get('/', [QuotationController::class, 'index'])
            ->middleware('permission:quotation.quotations.read')
            ->name('quotation.quotations.index');
        Route::get('/by/search', [QuotationController::class, 'indexBySearch'])
            ->middleware('permission:quotation.quotations.read')
            ->name('quotation.quotations.indexBySearch');
        Route::get('/filter/all', [QuotationController::class, 'filter'])
            ->middleware('permission:quotation.quotations.read')
            ->name('quotation.quotations.filter');
        Route::post('/', [QuotationController::class, 'store'])
            ->middleware('permission:quotation.quotations.create')
            ->name('quotation.quotations.store');
        Route::get('/{id}', [QuotationController::class, 'show'])
            ->middleware('permission:quotation.quotations.read')
            ->name('quotation.quotations.show');
        Route::put('/{id}', [QuotationController::class, 'update'])
            ->middleware('permission:quotation.quotations.update')
            ->name('quotation.quotations.update');
        Route::delete('/{id}', [QuotationController::class, 'destroy'])
            ->middleware('permission:quotation.quotations.destroy')
            ->name('quotation.quotations.destroy');
        Route::post('/{id}/print', [QuotationController::class, 'print'])
            ->middleware('permission:quotation.quotations.read')
            ->name('quotation.quotations.print');
        Route::post('/{id}/printWithOtherFormat', [QuotationController::class, 'printWithOtherFormat'])
            ->middleware('permission:quotation.quotations.read')
            ->name('quotation.quotations.printWithOtherFormat');
        Route::get('/export/excel', [QuotationController::class, 'exportExcel'])
            ->middleware('permission:quotation.quotations.read')
            ->name('quotation.quotations.exportExcel');
        Route::get('/{id}/email', [QuotationController::class, 'sendByEmail'])
            ->middleware('permission:quotation.quotations.read')
            ->name('quotation.quotations.email');
        Route::patch('/{id}/purchase', [QuotationController::class, 'sendToPurchase'])
            ->middleware('permission:quotation.quotations.create')
            ->name('quotation.quotations.sendToPurchase');
        Route::patch('/{id}/invoice', [QuotationController::class, 'sendToInvoice'])
            ->middleware('permission:quotation.quotations.create')
            ->name('quotation.quotations.sendToInvoice');
        Route::patch('/{id}/invoice/forStamp', [QuotationController::class, 'sendToInvoiceForStamp'])
            ->middleware('permission:quotation.quotations.create')
            ->name('quotation.quotations.sendToInvoiceForStamp');
    });
});
