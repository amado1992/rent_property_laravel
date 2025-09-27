<?php
use Illuminate\Support\Facades\Route;
use Modules\Unit\Http\Controllers\UnitController;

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

Route::prefix('v1/unit')->middleware('auth:api')->group(function () {
    Route::prefix('/units')->group(function () {
        Route::get('/', [UnitController::class, 'index'])
            ->middleware('permission:unit.units.read')
            ->name('unit.units.index');
        Route::post('/', [UnitController::class, 'store'])
            ->middleware('permission:unit.units.create')
            ->name('unit.units.store');
        Route::get('/filter/all', [UnitController::class, 'filter'])
            ->middleware('permission:unit.units.read')
            ->name('unit.units.filter');
        Route::delete('/{id}', [UnitController::class, 'destroy'])
            ->middleware('permission:unit.units.destroy')
            ->name('unit.units.destroy');
        Route::put('/{id}', [UnitController::class, 'update'])
            ->middleware('permission:unit.units.update')
            ->name('unit.units.update');
    });
});
