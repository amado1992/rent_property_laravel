<?php

use Illuminate\Support\Facades\Route;
use Modules\Configuration\Http\Controllers\Api\ConfigurationController;
use Modules\Configuration\Http\Controllers\Api\AccountConfigurationController;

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

Route::prefix('v1/configuration')->middleware('auth:api')->group(function () {
    Route::prefix('/configurations')->group(function () {
        Route::get('/', [ConfigurationController::class, 'show'])
            ->middleware('permission:configuration.configurations.read')
            ->name('configuration.configurations.show');
        Route::put('/', [ConfigurationController::class, 'update'])
            ->middleware('permission:configuration.configurations.update')
            ->name('configuration.configurations.update');
    });

    Route::prefix('/accountConfigurations')->group(function () {
        Route::get('/', [AccountConfigurationController::class, 'index'])
            ->middleware('permission:configuration.configurations.read')
            ->name('configuration.configurations.indexAccount');
        Route::get('/filter/all', [AccountConfigurationController::class, 'filter'])
            ->middleware('permission:configuration.configurations.read')
            ->name('configuration.configurations.filterAccount');
        Route::post('/', [AccountConfigurationController::class, 'store'])
            ->middleware('permission:configuration.configurations.create')
            ->name('configuration.configurations.storeAccount');
        Route::get('/{id}', [AccountConfigurationController::class, 'show'])
            ->middleware('permission:configuration.configurations.read')
            ->name('configuration.configurations.showAccount');
        Route::put('/{id}', [AccountConfigurationController::class, 'update'])
            ->middleware('permission:configuration.configurations.update')
            ->name('configuration.configurations.updateAccount');
        Route::delete('/{id}', [AccountConfigurationController::class, 'destroy'])
            ->middleware('permission:configuration.configurations.destroy')
            ->name('configuration.configurations.destroyAccount');
        Route::patch('/{id}/changeStatus', [AccountConfigurationController::class, 'changeStatus'])
            ->middleware('permission:configuration.configurations.update')
            ->name('configuration.configurations.changeStatusAccount');
    });
});
