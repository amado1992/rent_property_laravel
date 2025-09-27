<?php

use Illuminate\Support\Facades\Route;
use Modules\Provider\Http\Controllers\Api\ProviderController;
use Modules\Provider\Http\Controllers\Api\ProviderAccountController;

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

Route::prefix('v1/provider')->middleware('auth:api')->group(function () {
    Route::prefix('/providers')->group(function () {
        Route::get('/', [ProviderController::class, 'index'])
            ->middleware('permission:provider.providers.read')
            ->name('provider.providers.index');
        Route::get('/filter/all', [ProviderController::class, 'filter'])
            ->middleware('permission:provider.providers.read')
            ->name('provider.providers.filter');
        Route::post('/', [ProviderController::class, 'store'])
            ->middleware('permission:provider.providers.create')
            ->name('provider.providers.store');
        Route::get('/{id}', [ProviderController::class, 'show'])
            ->middleware('permission:provider.providers.read')
            ->name('provider.providers.show');
        Route::put('/{id}', [ProviderController::class, 'update'])
            ->middleware('permission:provider.providers.update')
            ->name('provider.providers.update');
        Route::delete('/{id}', [ProviderController::class, 'destroy'])
            ->middleware('permission:provider.providers.destroy')
            ->name('provider.providers.destroy');
        Route::get('/by/search', [ProviderController::class, 'indexBySearch'])
            ->middleware('permission:provider.providers.read')
            ->name('provider.providers.indexBySearch');

        Route::prefix('/{id}/providerAccounts')->group(function () {
            Route::get('/', [ProviderAccountController::class, 'index'])
                ->middleware('permission:provider.providers.update')
                ->name('provider.accounts.index');
            Route::get('/filter/all', [ProviderAccountController::class, 'filter'])
                ->middleware('permission:provider.providers.update')
                ->name('provider.accounts.filter');
            Route::post('/', [ProviderAccountController::class, 'store'])
                ->middleware('permission:provider.providers.update')
                ->name('provider.accounts.store');
            Route::get('/{account_id}', [ProviderAccountController::class, 'show'])
                ->middleware('permission:provider.providers.update')
                ->name('provider.accounts.show');
            Route::put('/{account_id}', [ProviderAccountController::class, 'update'])
                ->middleware('permission:provider.providers.update')
                ->name('provider.accounts.update');
            Route::delete('/{account_id}', [ProviderAccountController::class, 'destroy'])
                ->middleware('permission:provider.providers.update')
                ->name('provider.accounts.destroy');
            Route::patch('/{account_id}/changeStatus', [ProviderAccountController::class, 'changeStatus'])
                ->middleware('permission:provider.providers.update')
                ->name('provider.accounts.changeStatus');
        });
    });
});
