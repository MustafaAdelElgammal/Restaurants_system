<?php
use Modules\Financial\Http\Controllers\ListController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::prefix('financial')->group(function() {
    Route::get('/', 'FinancialController@index');
});


 Route::prefix('admin')->group(function () {
        Route::middleware(['PreventBackHistory'])->group(function () {
            Route::get('FinancialBoxTransfer/{id}','FinancialBoxController@FinancialBoxTransfer')->name('FinancialBox.FinancialBoxTransfer');
            Route::get('FinancialBoxOperation/{id}','FinancialBoxController@FinancialBoxOperation')->name('FinancialBox.FinancialBoxOperation');
            Route::post('addbalance','FinancialBoxController@addbalance')->name('FinancialBox.addbalance');
            
        });
        Route::middleware(['auth:admin', 'PreventBackHistory'])->group(function () {
            Route::resource('Atm',AtmController::class);
            Route::resource('FinancialBox',FinancialBoxController::class);
            Route::resource('FinancialOperation',FinancialOperationController::class); 
            Route::resource('ExpenseType',ExpenseTypeController::class);
            Route::resource('Expenses',ExpensesController::class);
            Route::resource('FinancialTransfer',FinancialTransferController::class);
  
        });

    });
