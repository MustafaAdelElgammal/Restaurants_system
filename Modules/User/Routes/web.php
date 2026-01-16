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



Route::post('getarea','UserAddressController@getarea')->name('getarea');
Route::group(['middleware' => ['web','auth']], function () {
    // Route::get('checkout','OrderController@checkout')->name('checkout');
    // Route::post('finish_order','OrderController@finish_order')->name('finishOrder');
    Route::get('current_orders','ProfileController@current_orders')->name('current_orders');
    Route::get('previous_orders','ProfileController@previous_orders')->name('previous_orders');
    Route::get('wallet','WalletController@wallet')->name('wallet'); 
    Route::get('order_details/{order_id}','ProfileController@order_details')->name('order_details');
    Route::post('reorder/{order_id}','ProfileController@reorder')->name('reorder');
    
    Route::get('profile','ProfileController@profile')->name('profile');
    Route::get('edit_profile','ProfileController@edit_profile')->name('edit_profile');
    Route::resource('addresses','UserAddressController');
    
    Route::post('update_profile','ProfileController@update_profile')->name('update_profile');
    Route::post('change_password','ProfileController@change_password')->name('change_password');
});
