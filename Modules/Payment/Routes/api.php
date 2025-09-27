<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\Payment\Http\Controllers\PaymentController;
use Modules\Payment\Http\Controllers\PdfPaymentReceiptController;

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

Route::prefix('v1/payment')->middleware('auth:api')->group(function () {
    Route::prefix('/payments')->group(function () {
        Route::get('/', [PaymentController::class, 'index'])
            ->middleware('permission:payment.payments.read')
            ->name('payment.payments.index');
        Route::post('/', [PaymentController::class, 'store'])
            ->middleware('permission:payment.payments.create')
            ->name('payment.payments.store');
        Route::get('/filter/all', [PaymentController::class, 'filter'])
            ->middleware('permission:payment.payments.read')
            ->name('payment.payments.filter');
        Route::delete('/{id}', [PaymentController::class, 'destroy'])
            ->middleware('permission:payment.payments.destroy')
            ->name('payment.payments.destroy');
        Route::put('/{id}', [PaymentController::class, 'update'])
            ->middleware('permission:payment.payments.update')
            ->name('payment.payments.update');
        Route::get('/by/search', [PaymentController::class, 'indexBySearch'])
            ->middleware('permission:payment.payments.read')
            ->name('payment.payments.indexBySearch');
        Route::get('/pdf', [PdfPaymentReceiptController::class, 'generatePdfPaymentReceipt'])
            ->middleware('permission:payment.payments.read')
            ->name('payment.payments.generatePdfPaymentReceipt');
        Route::get('/export/excel', [PaymentController::class, 'exportExcel'])
            ->middleware('permission:payment.payments.read')
            ->name('payment.payments.exportExcel');
        Route::get('/contract/export/excel', [PaymentController::class, 'exportExcelContract'])
            ->middleware('permission:payment.payments.read')
            ->name('payment.payments.exportExcelContract');
    });
});
