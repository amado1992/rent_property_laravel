<?php

use Illuminate\Support\Facades\Route;
use Modules\Expense\Http\Controllers\ExpenseController;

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

Route::prefix('v1/expense')->middleware('auth:api')->group(function () {
    Route::prefix('/expenses')->group(function () {
        Route::get('/', [ExpenseController::class, 'index'])
            ->middleware('permission:expense.expenses.read')
            ->name('expense.expenses.index');
        Route::post('/', [ExpenseController::class, 'store'])
            ->middleware('permission:expense.expenses.create')
            ->name('expense.expenses.store');
        Route::get('/filter/all', [ExpenseController::class, 'filter'])
            ->middleware('permission:expense.expenses.read')
            ->name('expense.expenses.filter');
        Route::delete('/{id}', [ExpenseController::class, 'destroy'])
            ->middleware('permission:expense.expenses.destroy')
            ->name('expense.expenses.destroy');
        Route::put('/{id}', [ExpenseController::class, 'update'])
            ->middleware('permission:expense.expenses.update')
            ->name('expense.expenses.update');
        Route::get('/by/search', [ExpenseController::class, 'indexBySearch'])
            ->middleware('permission:expense.expenses.read')
            ->name('expense.expenses.indexBySearch');
        Route::get('/export/excel', [ExpenseController::class, 'exportExcel'])
            ->middleware('permission:expense.expenses.read')
            ->name('expense.expenses.exportExcel');
    });
});
