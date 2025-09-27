<?php


use Illuminate\Support\Facades\Route;
use Modules\Purchase\Http\Controllers\Api\PurchaseController;
use Modules\Purchase\Http\Controllers\Api\ReceptionController;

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

Route::prefix('v1/purchase')->middleware('auth:api')->group(function () {
    Route::prefix('/purchases')->group(function () {
        Route::get('/', [PurchaseController::class, 'index'])
            ->middleware('permission:purchase.purchases.read')
            ->name('purchase.purchases.index');
        Route::get('/filter/all', [PurchaseController::class, 'filter'])
            ->middleware('permission:purchase.purchases.read')
            ->name('purchase.purchases.filter');
        Route::post('/', [PurchaseController::class, 'store'])
            ->middleware('permission:purchase.purchases.create')
            ->name('purchase.purchases.store');
        Route::get('/{id}', [PurchaseController::class, 'show'])
            ->middleware('permission:purchase.purchases.read')
            ->name('purchase.purchases.show');
        Route::put('/{id}', [PurchaseController::class, 'update'])
            ->middleware('permission:purchase.purchases.update')
            ->name('purchase.purchases.update');
        Route::delete('/{id}', [PurchaseController::class, 'destroy'])
            ->middleware('permission:purchase.purchases.destroy')
            ->name('purchase.purchases.destroy');
        Route::post('/{id}/print', [PurchaseController::class, 'print'])
            ->middleware('permission:purchase.purchases.read')
            ->name('purchase.purchases.print');
        Route::get('/export/excel', [PurchaseController::class, 'exportExcel'])
            ->middleware('permission:purchase.purchases.read')
            ->name('purchase.purchases.exportExcel');
        Route::patch('/{id}', [PurchaseController::class, 'sendToReception'])
            ->middleware('permission:purchase.purchases.create')
            ->name('purchase.purchases.sendToReception');
        Route::patch('/{id}/pay', [PurchaseController::class, 'pay'])
            ->middleware('permission:purchase.purchases.update')
            ->name('purchase.purchases.pay');
        Route::patch('/{id}/cancel', [PurchaseController::class, 'cancel'])
            ->middleware('permission:purchase.purchases.update')
            ->name('purchase.purchases.cancel');
    });

    Route::prefix('/receptions')->group(function () {
        Route::get('/', [ReceptionController::class, 'index'])
            ->middleware('permission:purchase.receptions.read')
            ->name('purchase.receptions.index');
        Route::get('/filter/all', [ReceptionController::class, 'filter'])
            ->middleware('permission:purchase.receptions.read')
            ->name('purchase.receptions.filter');
        Route::get('/{id}', [ReceptionController::class, 'show'])
            ->middleware('permission:purchase.receptions.read')
            ->name('purchase.receptions.show');
        Route::put('/{id}', [ReceptionController::class, 'update'])
            ->middleware('permission:purchase.receptions.update')
            ->name('purchase.receptions.update');
        Route::post('/{id}/print', [ReceptionController::class, 'print'])
            ->middleware('permission:purchase.receptions.read')
            ->name('purchase.receptions.print');
        Route::patch('/{id}', [ReceptionController::class, 'markAsReceived'])
            ->middleware('permission:purchase.receptions.update')
            ->name('purchase.receptions.markAsReceived');
    });

    Route::prefix('/payable')->group(function () {
        Route::get('/filter/all', [PurchaseController::class, 'filter'])
            ->middleware('permission:purchase.payable.read')
            ->name('purchase.payable.filter');
        Route::patch('/{id}/pay', [PurchaseController::class, 'pay'])
            ->middleware('permission:purchase.payable.update')
            ->name('purchase.payable.pay');
    });
});
