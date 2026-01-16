<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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

Route::group(['namespace' => 'App\Http\Controllers\DeliveryAPIController', 'middleware' => 'api','prefix' => 'delivery'], function () {
    Route::post('login', 'AuthController@user_login');
    Route::post('refresh_token', 'AuthController@refresh_token');
    Route::post('forget_password', 'AuthController@forget_password');
    Route::post('new_password', 'AuthController@new_password');
    
    Route::group(['middleware' => 'auth:delivery'],function(){
        Route::get('payment_methods','OrderController@payment_methods');
        Route::post('my_orders','OrderController@my_orders');
        Route::get('new_orders','OrderController@new_orders');
        Route::get('show_order/{id}','OrderController@show_order');
        Route::post('update_order','OrderController@update_order');
        
        Route::post('balance_operations','ProfileController@balance_operations');
        Route::post('edit_profile','ProfileController@edit_profile');
        Route::post('change_password','ProfileController@change_password');
        Route::post('update_location','ProfileController@update_location');
    });
});




Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});

Route::group(['namespace' => 'App\Http\Controllers\APIControllers', 'middleware' => 'api'], function () {
    
    Route::post('user/login', 'AuthController@user_login');
    Route::post('refresh_token', 'AuthController@refresh_token');

    //Route::post('check_email', 'AuthController@check_email');

    Route::post('user/register', 'AuthController@user_register');
    Route::post('user/social_login', 'AuthController@social_login');
    Route::post('user/forget_password', 'AuthController@forget_password');
    Route::post('user/new_password', 'AuthController@new_password');
    
    Route::get('branches','HomeController@branches');
    Route::get('home','HomeController@home');
    Route::get('get_package','ProfileController@get_package')->name('get_package');
    Route::post('checkLocation','ProfileController@checkLocation')->name('checkLocation');
    Route::get('menu','HomeController@menu');
    Route::get('get_slideshow','HomeController@get_slideshow');
    Route::get('get_ads','HomeController@get_ads');
    Route::get('show_meal','HomeController@show_meal');
    Route::get('get_regions','HomeController@get_regions');
    Route::get('get_areas','HomeController@get_areas');
    Route::get('about_us','HomeController@about_us');
    Route::get('get_pages','HomeController@get_pages');
    Route::get('show_page/{id}','HomeController@show_page');
    Route::post('addToCart','CartController@addToCart');
    Route::post('showCart','CartController@showCart');
    Route::post('change_status','HomeController@change_status');
    Route::post('deleteCartItem','CartController@deleteCartItem');
    Route::post('updateCartItemQuantity','CartController@updateCartItemQuantity');
    
    Route::group(['middleware' => 'auth:api'],function(){
        Route::post('edit_profile','ProfileController@edit_profile');
        Route::post('change_password','ProfileController@change_password');
        Route::post('change_branch','ProfileController@change_branch');
        Route::post('my_addresses','ProfileController@my_addresses');
        Route::post('create_address','ProfileController@create_address');
        Route::post('show_address/{id}','ProfileController@show_address');
        Route::post('update_address','ProfileController@update_address');
        Route::post('delete_address','ProfileController@delete_address');
        
        Route::get('get_profile','ProfileController@get_profile');
        Route::get('my_orders','ProfileController@my_orders');
        Route::get('show_order/{id}','ProfileController@show_order');
        
        Route::post('checkCoupon','CartController@checkCoupon');
        Route::post('checkout','CartController@checkout');
        Route::post('finishOrder','CartController@finishOrder');
        Route::post('reorder','CartController@reorder');
        Route::post('addwalletdiscount','CartController@addwalletdiscount');
    });
    
});