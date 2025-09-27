<?php

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Route;
use Modules\Remission\Http\Controllers\Api\RemissionController;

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

Route::prefix('v1/remission')->middleware('auth:api')->group(function () {
    Route::prefix('/remissions')->group(function () {
        Route::get('/filter/all', [RemissionController::class, 'filter'])
            ->middleware('permission:remission.remissions.read')
            ->name('remission.remissions.filter');
        Route::post('/', [RemissionController::class, 'store'])
            ->middleware('permission:remission.remissions.create')
            ->name('remission.remissions.store');
        Route::get('/{id}', [RemissionController::class, 'show'])
            ->middleware('permission:remission.remissions.read')
            ->name('remission.remissions.show');
        Route::put('/{id}', [RemissionController::class, 'update'])
            ->middleware('permission:remission.remissions.update')
            ->name('remission.remissions.update');
        Route::delete('/{id}', [RemissionController::class, 'destroy'])
            ->middleware('permission:remission.remissions.destroy')
            ->name('remission.remissions.destroy');
        Route::post('/{id}/print', [RemissionController::class, 'print'])
            ->middleware('permission:remission.remissions.read')
            ->name('remission.remissions.print');
    });
});
