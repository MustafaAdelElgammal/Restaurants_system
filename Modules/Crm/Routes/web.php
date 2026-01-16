<?php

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

// Route::prefix('crm')->group(function() {
//     Route::get('/', 'CrmController@index');
// });

    Route::prefix('admin')->group(function () {
        Route::middleware(['auth:admin', 'PreventBackHistory'])->group(function () {
            Route::get('CustomerProfile/{id}','CustomerController@CustomerProfile')->name('CustomerProfile');
            Route::get('Customers','CustomerController@Customers')->name('Customers');
            
            Route::resource('users_segmentations',UserSegmentationController::class);
        });

    });