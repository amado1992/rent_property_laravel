<?php
use Illuminate\Support\Facades\Route;
use Modules\Proprietary\Http\Controllers\ProprietaryController;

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

Route::prefix('v1/proprietary')->middleware('auth:api')->group(function () {
    Route::prefix('/proprietors')->group(function () {
        Route::get('/', [ProprietaryController::class, 'index'])
            ->middleware('permission:proprietary.proprietors.read')
            ->name('proprietary.proprietors.index');
        Route::post('/', [ProprietaryController::class, 'store'])
            ->middleware('permission:proprietary.proprietors.create')
            ->name('proprietary.proprietors.store');
        Route::get('/filter/all', [ProprietaryController::class, 'filter'])
            ->middleware('permission:proprietary.proprietors.read')
            ->name('proprietary.proprietors.filter');
        Route::delete('/{id}', [ProprietaryController::class, 'destroy'])
            ->middleware('permission:proprietary.proprietors.destroy')
            ->name('proprietary.proprietors.destroy');
        Route::put('/{id}', [ProprietaryController::class, 'update'])
            ->middleware('permission:proprietary.proprietors.update')
            ->name('proprietary.proprietors.update');
        Route::get('/by/search', [ProprietaryController::class, 'indexBySearch'])
            ->middleware('permission:proprietary.proprietors.read')
            ->name('proprietary.proprietors.indexBySearch');
    });
});
