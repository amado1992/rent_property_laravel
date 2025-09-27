<?php

use Illuminate\Support\Facades\Route;
use Modules\Customer\Http\Controllers\Api\CustomerController;
use Modules\Customer\Http\Controllers\Api\CustomerAccountController;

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

Route::prefix('v1/customer')->middleware('auth:api')->group(function () {
    Route::prefix('/customers')->group(function () {
        Route::get('/', [CustomerController::class, 'index'])
            ->middleware('permission:customer.customers.read')
            ->name('customer.customers.index');
        Route::get('/by/search', [CustomerController::class, 'indexBySearch'])
            ->middleware('permission:customer.customers.read')
            ->name('customer.customers.indexBySearch');
        Route::get('/filter/all', [CustomerController::class, 'filter'])
            ->middleware('permission:customer.customers.read')
            ->name('customer.customers.filter');
        Route::post('/', [CustomerController::class, 'store'])
            ->middleware('permission:customer.customers.create')
            ->name('customer.customers.store');
        Route::get('/{id}', [CustomerController::class, 'show'])
            ->middleware('permission:customer.customers.read')
            ->name('customer.customers.show');
        Route::put('/{id}', [CustomerController::class, 'update'])
            ->middleware('permission:customer.customers.update')
            ->name('customer.customers.update');
        Route::delete('/{id}', [CustomerController::class, 'destroy'])
            ->middleware('permission:customer.customers.destroy')
            ->name('customer.customers.destroy');

        Route::prefix('/{id}/customerAccounts')->group(function () {
            Route::get('/', [CustomerAccountController::class, 'index'])
                ->middleware('permission:customer.customers.update')
                ->name('customer.accounts.index');
            Route::get('/filter/all', [CustomerAccountController::class, 'filter'])
                ->middleware('permission:customer.customers.update')
                ->name('customer.accounts.filter');
            Route::post('/', [CustomerAccountController::class, 'store'])
                ->middleware('permission:customer.customers.update')
                ->name('customer.accounts.store');
            Route::get('/{account_id}', [CustomerAccountController::class, 'show'])
                ->middleware('permission:customer.customers.update')
                ->name('customer.accounts.show');
            Route::put('/{account_id}', [CustomerAccountController::class, 'update'])
                ->middleware('permission:customer.customers.update')
                ->name('customer.accounts.update');
            Route::delete('/{account_id}', [CustomerAccountController::class, 'destroy'])
                ->middleware('permission:customer.customers.update')
                ->name('customer.accounts.destroy');
            Route::patch('/{account_id}/changeStatus', [CustomerAccountController::class, 'changeStatus'])
                ->middleware('permission:customer.customers.update')
                ->name('customer.accounts.changeStatus');
        });
    });
});
