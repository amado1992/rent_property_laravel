<?php

use Illuminate\Support\Facades\Route;
use Modules\Common\Http\Controllers\Api\TemporaryFileController;
use Modules\Common\Http\Controllers\Api\BranchOfficeController;
use Modules\Common\Http\Controllers\Api\CatalogueController;
use Modules\Common\Http\Controllers\Api\PostalCodeController;
use Modules\Common\Http\Controllers\Api\TypeLeaseController;
use Modules\Common\Http\Controllers\Api\TypePropertyController;
use Modules\Common\Http\Controllers\Api\TypeUnitController;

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

Route::prefix('v1/common')->middleware('auth:api')->group(function () {
    Route::prefix('/temporaryFiles')->group(function () {
        Route::post('/uploads', [TemporaryFileController::class, 'store'])
            ->name('common.temporaryFiles.store');
        Route::post('/uploadMultiple', [TemporaryFileController::class, 'uploadMultiple'])
            ->name('common.temporaryFiles.store');
        Route::get('/{id}', [TemporaryFileController::class, 'show'])
            ->name('common.temporaryFiles.show');
        Route::delete('/{id}', [TemporaryFileController::class, 'destroy'])
            ->name('common.temporaryFiles.destroy');
    });

    Route::prefix('/postalCode/ubications')->group(function () {
        Route::post('/', [PostalCodeController::class, 'ubications'])
            ->name('common.postal_code.ubications');
    });

    Route::prefix('/branchOffices')->group(function () {
        Route::get('/', [BranchOfficeController::class, 'index'])
            ->middleware('permission:common.branchOffices.read')
            ->name('common.branchOffices.index');
        Route::get('/filter/all', [BranchOfficeController::class, 'filter'])
            ->middleware('permission:common.branchOffices.read')
            ->name('common.branchOffices.filter');
        Route::post('/', [BranchOfficeController::class, 'store'])
            ->middleware('permission:common.branchOffices.create')
            ->name('common.branchOffices.store');
        Route::get('/{id}', [BranchOfficeController::class, 'show'])
            ->middleware('permission:common.branchOffices.read')
            ->name('common.branchOffices.show');
        Route::put('/{id}', [BranchOfficeController::class, 'update'])
            ->middleware('permission:common.branchOffices.update')
            ->name('common.branchOffices.update');
        Route::delete('/{id}', [BranchOfficeController::class, 'destroy'])
            ->middleware('permission:common.branchOffices.destroy')
            ->name('common.branchOffices.destroy');
    });

    Route::prefix('/catalogs')->group(function () {
        Route::get('/', [CatalogueController::class, 'index'])
            ->middleware('permission:common.catalogs.read')
            ->name('common.catalogs.index');
        Route::get('/filter/all', [CatalogueController::class, 'filter'])
            ->middleware('permission:common.catalogs.read')
            ->name('common.catalogs.filter');
        Route::post('/', [CatalogueController::class, 'store'])
            ->middleware('permission:common.catalogs.create')
            ->name('common.catalogs.store');
        Route::get('/{id}', [CatalogueController::class, 'show'])
            ->middleware('permission:common.catalogs.read')
            ->name('common.catalogs.show');
        Route::put('/{id}', [CatalogueController::class, 'update'])
            ->middleware('permission:common.catalogs.update')
            ->name('common.catalogs.update');
        Route::delete('/{id}', [CatalogueController::class, 'destroy'])
            ->middleware('permission:common.catalogs.destroy')
            ->name('common.catalogs.destroy');
    });
});

Route::prefix('v1/typeProprietary')->middleware('auth:api')->group(function () {
    Route::prefix('/typesProprietary')->group(function () {
        Route::get('/by/search', [TypePropertyController::class, 'indexBySearch'])
            ->middleware('permission:proprietary.proprietors.read')
            ->name('proprietary.proprietors.indexBySearch');
    });
});

Route::prefix('v1/typeUnit')->middleware('auth:api')->group(function () {
    Route::prefix('/typesUnit')->group(function () {
        Route::get('/by/search', [TypeUnitController::class, 'indexBySearch'])
            ->middleware('permission:proprietary.proprietors.read')
            ->name('unit.units.indexBySearch');
    });
});

Route::prefix('v1/typeLease')->middleware('auth:api')->group(function () {
    Route::prefix('/typesLease')->group(function () {
        Route::get('/by/search', [TypeLeaseController::class, 'indexBySearch'])
            ->middleware('permission:contract.contracts.read')
            ->name('contract.contracts.indexBySearch');
    });
});

Route::prefix('/bills')->group(function () {
    Route::get('/', [BillController::class, 'index'])
        ->middleware('permission:common.bills.read')
        ->name('common.bills.index');
    Route::get('/filter/all', [BillController::class, 'filter'])
        ->middleware('permission:common.bills.read')
        ->name('common.bills.filter');
    Route::post('/', [BillController::class, 'store'])
        ->middleware('permission:common.bills.create')
        ->name('common.bills.store');
    Route::get('/{id}', [BillController::class, 'show'])
        ->middleware('permission:common.bills.read')
        ->name('common.bills.show');
    Route::put('/{id}', [BillController::class, 'update'])
        ->middleware('permission:common.bills.update')
        ->name('common.bills.update');
    Route::delete('/{id}', [BillController::class, 'destroy'])
        ->middleware('permission:common.bills.destroy')
        ->name('common.bills.destroy');
});
