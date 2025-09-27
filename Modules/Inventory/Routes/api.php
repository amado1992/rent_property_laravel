<?php

use Illuminate\Support\Facades\Route;
use Modules\Inventory\Http\Controllers\Api\InventoryController;
use Modules\Inventory\Http\Controllers\Api\MovementController;
use Modules\Inventory\Http\Controllers\Api\PdfInventoryController;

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

Route::prefix('v1/inventory')->middleware('auth:api')->group(function () {
    Route::prefix('/inventories')->group(function () {
        Route::get('/', [InventoryController::class, 'index'])
            ->middleware('permission:inventory.inventories.read')
            ->name('inventory.inventories.index');
        Route::post('/', [InventoryController::class, 'store'])
            ->middleware('permission:inventory.inventories.create')
            ->name('inventory.inventories.store');
        Route::get('/filter/all', [InventoryController::class, 'filter'])
            ->middleware('permission:inventory.inventories.read')
            ->name('inventory.inventories.filter');
        Route::delete('/{id}', [InventoryController::class, 'destroy'])
            ->middleware('permission:inventory.inventories.destroy')
            ->name('inventory.inventories.destroy');
        Route::put('/{id}', [InventoryController::class, 'update'])
            ->middleware('permission:inventory.inventories.update')
            ->name('inventory.inventories.update');
        Route::get('/export/excel', [InventoryController::class, 'allExportExcel'])
            ->middleware('permission:inventory.inventories.read')
            ->name('inventory.inventories.allExportExcel');
        Route::get('{id}/pdf', [PdfInventoryController::class, 'generateInventoryPdf'])
            ->middleware('permission:inventory.inventories.read')
            ->name('inventory.inventories.generateInventoryPdf');
    });

    Route::get('{id}/movements/filter/all', [MovementController::class, 'filter'])
        ->middleware('permission:inventory.inventories.read')
        ->name('inventory.movements.filter');
    Route::post('{id}/movements', [MovementController::class, 'adjustment'])
        ->middleware('permission:inventory.inventories.read')
        ->name('inventory.movements.adjustment');
    Route::put('movements/{id}', [MovementController::class, 'update'])
        ->middleware('permission:inventory.inventories.update')
        ->name('inventory.movements.update');
    Route::delete('movements/{id}', [MovementController::class, 'destroy'])
        ->middleware('permission:inventory.inventories.destroy')
        ->name('inventory.movements.destroy');
});
