<?php

use Modules\CompanyAnnex\Http\Controllers\CompanyAnnexController;
use Illuminate\Support\Facades\Route;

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

Route::prefix('v1/company_annex')->middleware('auth:api')->group(function () {
    Route::prefix('/company_annexes')->group(function () {
        Route::get('/', [CompanyAnnexController::class, 'index'])
            ->middleware('permission:contract.contracts.read')
            ->name('company_annex.company_annexes.index');
        Route::post('/', [CompanyAnnexController::class, 'store'])
            ->middleware('permission:contract.contracts.create')
            ->name('company_annex.company_annexes.store');
        Route::get('/filter/all', [CompanyAnnexController::class, 'filter'])
            ->middleware('permission:contract.contracts.read')
            ->name('company_annex.company_annexes.filter');
        Route::delete('/{id}', [CompanyAnnexController::class, 'destroy'])
            ->middleware('permission:contract.contracts.destroy')
            ->name('company_annex.company_annexes.destroy');
        Route::put('/{id}', [CompanyAnnexController::class, 'update'])
            ->middleware('permission:contract.contracts.update')
            ->name('company_annex.company_annexes.update');
        Route::get('/export/excel', [CompanyAnnexController::class, 'exportExcel'])
            ->middleware('permission:contract.contracts.read')
            ->name('company_annex.company_annexes.exportExcel');
        Route::get('/pdf', [CompanyAnnexController::class, 'printPdf'])
            ->middleware('permission:contract.contracts.read')
            ->name('company_annex.company_annexes.printPdf');
        Route::get('/by/search', [CompanyAnnexController::class, 'indexBySearch'])
            ->middleware('permission:contract.contracts.read')
            ->name('company_annex.company_annexes.indexBySearch');
    });
});
