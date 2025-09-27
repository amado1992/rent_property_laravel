<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\Property\Http\Controllers\PropertyController;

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

Route::prefix('v1/property')->middleware('auth:api')->group(function () {
    Route::prefix('/properties')->group(function () {
        Route::get('/', [PropertyController::class, 'index'])
            ->middleware('permission:property.properties.read')
            ->name('property.properties.index');
        Route::post('/', [PropertyController::class, 'store'])
            ->middleware('permission:property.properties.create')
            ->name('property.properties.store');
        Route::get('/filter/all', [PropertyController::class, 'filter'])
            ->middleware('permission:property.properties.read')
            ->name('property.properties.filter');
        Route::delete('/{id}', [PropertyController::class, 'destroy'])
            ->middleware('permission:property.properties.destroy')
            ->name('property.properties.destroy');
        Route::put('/{id}', [PropertyController::class, 'update'])
            ->middleware('permission:property.properties.update')
            ->name('property.properties.update');
        Route::get('/by/search', [PropertyController::class, 'indexBySearch'])
            ->middleware('permission:property.properties.read')
            ->name('property.properties.indexBySearch');
    });
});
