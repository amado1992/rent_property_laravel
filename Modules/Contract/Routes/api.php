<?php

use Illuminate\Support\Facades\Route;
use Modules\Contract\Http\Controllers\ContractController;
use Modules\Contract\Http\Controllers\PdfContractController;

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

Route::prefix('v1/contract')->middleware('auth:api')->group(function () {
    Route::prefix('/contracts')->group(function () {
        Route::get('/', [ContractController::class, 'index'])
            ->middleware('permission:contract.contracts.read')
            ->name('contract.contracts.index');
        Route::post('/', [ContractController::class, 'store'])
            ->middleware('permission:contract.contracts.create')
            ->name('contract.contracts.store');
        Route::get('/filter/all', [ContractController::class, 'filter'])
            ->middleware('permission:contract.contracts.read')
            ->name('contract.contracts.filter');
        Route::delete('/{id}', [ContractController::class, 'destroy'])
            ->middleware('permission:contract.contracts.destroy')
            ->name('contract.contracts.destroy');
        Route::put('/{id}', [ContractController::class, 'update'])
            ->middleware('permission:contract.contracts.update')
            ->name('contract.contracts.update');
        Route::get('/by/search', [ContractController::class, 'indexBySearch'])
            ->middleware('permission:contract.contracts.read')
            ->name('contract.contracts.indexBySearch');
        Route::get('/pdf', [PdfContractController::class, 'generateContractPdf'])
            ->middleware('permission:contract.contracts.read')
            ->name('contract.contracts.generateContractPdf');
    });
});
