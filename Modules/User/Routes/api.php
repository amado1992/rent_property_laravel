<?php

use Illuminate\Support\Facades\Route;
use Modules\User\Http\Controllers\Api\Auth\LoginController;
use Modules\User\Http\Controllers\Api\UserController;
use Modules\User\Http\Controllers\Api\RoleController;
use Modules\User\Http\Controllers\Api\AccountSettingController;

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

Route::prefix('v1')->group(function () {
    Route::post('/auth/login', [LoginController::class, 'login'])
        ->name('user.auth.login');
    Route::post('/auth/login/refresh', [LoginController::class, 'refresh'])
        ->name('user.auth.login.refresh');
});

Route::prefix('v1')->middleware('auth:api')->group(function () {
    Route::get('/auth/logout', [LoginController::class, 'logout'])
        ->name('user.auth.logout');
    Route::get('/auth/get_logged_user', [LoginController::class, 'loggedUser'])
        ->name('user.auth.loggedUser');
});

Route::prefix('v1/user')->middleware('auth:api')->group(function () {
    Route::prefix('/users')->group(function () {
        Route::get('/', [UserController::class, 'index'])
            ->middleware('permission:user.users.read')
            ->name('user.users.index');
        Route::get('/filter/all', [UserController::class, 'filter'])
            ->middleware('permission:user.users.read')
            ->name('user.users.filter');
        Route::post('/', [UserController::class, 'store'])
            ->middleware('permission:user.users.create')
            ->name('user.users.store');
        Route::get('/{id}', [UserController::class, 'show'])
            ->middleware('permission:user.users.read')
            ->name('user.users.show');
        Route::put('/{id}', [UserController::class, 'update'])
            ->middleware('permission:user.users.update')
            ->name('user.users.update');
        Route::delete('/{id}', [UserController::class, 'destroy'])
            ->middleware('permission:user.users.destroy')
            ->name('user.users.destroy');
        Route::patch('/{id}/status', [UserController::class, 'status'])
            ->middleware('permission:user.users.update')
            ->name('user.users.status');
        Route::get('/usersByRole/all', [UserController::class, 'usersByRole'])
            ->middleware('permission:user.users.read')
            ->name('user.users.usersByRole');

        Route::patch('/account/language', [AccountSettingController::class, 'language'])
            ->name('user.account.language');
        Route::patch('/account/password', [AccountSettingController::class, 'changePassword'])
            ->name('user.account.changePassword');
        Route::put('/account/change', [AccountSettingController::class, 'update'])
            ->name('user.account.update');
    });

    Route::prefix('/roles')->group(function () {
        Route::get('/', [RoleController::class, 'index'])
            ->middleware('permission:user.roles.read')
            ->name('user.roles.index');
        Route::get('/filter/all', [RoleController::class, 'filter'])
            ->middleware('permission:user.roles.read')
            ->name('user.roles.filter');
        Route::post('/', [RoleController::class, 'store'])
            ->middleware('permission:user.roles.create')
            ->name('user.roles.store');
        Route::get('/{id}', [RoleController::class, 'show'])
            ->middleware('permission:user.roles.read')
            ->name('user.roles.show');
        Route::put('/{id}', [RoleController::class, 'update'])
            ->middleware('permission:user.roles.update')
            ->name('user.roles.update');
        Route::delete('/{id}', [RoleController::class, 'destroy'])
            ->middleware('permission:user.roles.destroy')
            ->name('user.roles.destroy');
    });
});
