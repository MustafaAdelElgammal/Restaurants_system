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

Auth::routes();

/*Route::group(['prefix' => LaravelLocalization::setLocale()], function()
{*/
Route::group(['middleware' => ['web']], function () {
    Route::get('about_us', 'WebsiteController@about_us')->name('about_us');
    Route::get('search', 'WebsiteController@search')->name('search');
    Route::get('booking', 'WebsiteController@booking')->name('booking');
    Route::post('post_booking', 'WebsiteController@post_booking')->name('post_booking');
    Route::get('contact_us', 'WebsiteController@contact_us')->name('contact_us');
    Route::post('postContactUs', 'WebsiteController@postContactUs')->name('postContactUs');
    Route::post('checkLocation', 'WebsiteController@checkLocation')->name('checkLocation');
    Route::get('our_branches', 'WebsiteController@our_branches')->name('our_branches');
    Route::get('show_page/{id}/{title_en}', 'WebsiteController@show_page')->name('show_page');
    
    Route::get('/', 'WebsiteController@index')->name('home');
    Route::get('menu', 'WebsiteController@menu')->name('menu');
    Route::get('packages', 'WebsiteController@packages')->name('packages');
    Route::get('show_meal/{meal_id}', 'WebsiteController@show_meal')->name('show_meal');
    Route::get('cart', 'CartController@index')->name('cart');
    Route::get('changeLang/{lang}', 'WebsiteController@changeLang')->name('localization');
    
    Route::post('changeBranch', 'WebsiteController@changeBranch')->name('changeBranch');
    Route::post('getMealDetails', 'WebsiteController@getMealDetails')->name('getMealDetails');
    Route::post('addToCart', 'CartController@addToCart')->name('addToCart');
    Route::post('cart/update_quantity','CartController@update_quantity')->name('cartUpdateQuantity');
    Route::post('cart/delete_item','CartController@delete_item')->name('cartDeleteItem');
    
    Route::get('client_reviews', 'WebsiteController@client_reviews')->name('client_reviews');
    Route::get('blogs', 'WebsiteController@blogs')->name('blogs');
    Route::get('faqs', 'WebsiteController@faqs')->name('faqs');
    Route::get('hiring', 'WebsiteController@hiring')->name('hiring');
    Route::post('post_hiring', 'WebsiteController@post_hiring')->name('post_hiring');
    Route::post('post_client_reviews', 'WebsiteController@post_client_reviews')->name('post_client_reviews');
    Route::get('category_blogs/{id}','WebsiteController@category_blogs')->name('categoryBlogs');
    Route::get('show_blog/{id}/{link}','WebsiteController@show_blog')->name('showBlog');
    Route::get('showForm/{id}/{link}','WebsiteController@showForm')->name('showForm');
    Route::get('QrMenu/{branch_id}/{branch_name}','WebsiteController@QrMenu')->name('QrMenu');
    Route::post('postForm','WebsiteController@postForm')->name('postForm');
    
});
//});

Route::group(['middleware' => ['web','auth']], function () {
    Route::post('cart/couponApply','CartController@coupon_apply')->name('cartCouponApply');
    Route::get('checkout','OrderController@checkout')->name('checkout');
    Route::post('finish_order','OrderController@finish_order')->name('finishOrder');
    Route::post('addwalletdiscount','OrderController@addwalletdiscount')->name('addwalletdiscount');
    // Route::get('current_orders','ProfileController@current_orders')->name('current_orders');
    // Route::get('previous_orders','ProfileController@previous_orders')->name('previous_orders');
    // Route::get('order_details/{order_id}','ProfileController@order_details')->name('order_details');
    // Route::post('reorder/{order_id}','ProfileController@reorder')->name('reorder');
    
    // Route::get('profile','ProfileController@profile')->name('profile');
    // Route::get('edit_profile','ProfileController@edit_profile')->name('edit_profile');
    // Route::resource('addresses','UserAddressController');
    
    // Route::post('update_profile','ProfileController@update_profile')->name('update_profile');
    // Route::post('change_password','ProfileController@change_password')->name('change_password');
});
