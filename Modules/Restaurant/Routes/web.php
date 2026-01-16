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

//use Modules\Restaurant\Http\Controllers\OfferController;

Route::prefix('restaurant')->group(function() {
    Route::get('/', 'RestaurantController@index');
});
/*Route::group(
    [
        'prefix' => LaravelLocalization::setLocale(),
        'middleware' => [ 'localeSessionRedirect', 'localizationRedirect', 'localeViewPath' ]
    ], function() {*/
        Route::get('transfer_to_history','OrderController@transfer_to_history');
    Route::prefix('admin')->group(function () {
        
        
        Route::middleware(['auth:admin', 'PreventBackHistory'])->group(function () {
            Route::resource('branches',BranchController::class);
            Route::get('branches_active_all','BranchController@branches_active_all')->name('branches.active_all');
            Route::post('branches_delivery_cost_all','BranchController@branches_delivery_cost_all')->name('branches.delivery_cost_all');
            Route::post('branches_busy_all','BranchController@branches_busy_all')->name('branches.busy_all');
            Route::post('meal_choice_delete','MealController@meal_choice_delete')->name('admin.meal_choice_delete');
            
            Route::get('clients_reviews','ClientReviewController@index')->name('clients_reviews.index');
            Route::get('client_review_show/{id}','ClientReviewController@show')->name('clients_reviews.show');
            
            Route::get('delivery_location','OrderController@delivery_location')->name('admin.deliveryLocation');
            Route::get('delivery_balance_operations','DeliveryController@delivery_balance_operations')->name('admin.deliveryBalanceOperations');
            Route::get('delivery_routes','OrderController@delivery_routes')->name('admin.deliveryRoutes');
            Route::post('delivery_balance_withdrawal','DeliveryController@delivery_balance_withdrawal')->name('admin.deliveryBalanceWithdrawal');
            Route::resource('services',ServiceController::class);
            Route::resource('menu_sections', MenuSectionController::class);
            Route::resource('choices', ChoiceController::class);
            Route::resource('SubChoice', SubChoiceController::class);
            Route::resource('sizes', SizeController::class);
            Route::resource('meals', MealController::class);
            Route::resource('delivery',DeliveryController::class);
            Route::resource('meal_sizes', MealSizeController::class);
            Route::resource('Bundle', BundleController::class);
            Route::resource('Booking', BookingController::class);
            Route::resource('Table', TableController::class);
            
            Route::resource('ads', AdController::class);
            Route::resource('payment_methods', PaymentMethodController::class);
            Route::resource('offers', OfferController::class);
            Route::resource('coupons', CouponController::class);
            
            Route::get('orders','OrderController@index')->name('admin.orders');
            Route::get('orders/create','OrderController@create')->name('admin.orders.create');
            Route::post('orders/store','OrderController@store')->name('admin.orders.store');
            Route::post('orders/meal_details','OrderController@meal_details')->name('admin.orders.mealDetails');
            Route::post('orders/add_meal','OrderController@add_meal')->name('admin.orders.addMeal');
            Route::post('orders/get_cart','OrderController@get_cart')->name('admin.orders.getCart');
            Route::post('orders/save_cart','OrderController@save_cart')->name('admin.orders.saveCart');
            Route::post('orders/delete_cart_item','OrderController@delete_cart_item')->name('admin.orders.deleteCartItem');
            Route::post('orders/search_users','OrderController@search_users')->name('admin.orders.searchUsers');
            Route::post('orders/wallet_discount','OrderController@wallet_discount')->name('admin.orders.walletDiscount');
            Route::post('orders/print_invoice/{order_id}','OrderController@print_invoice')->name('admin.orders.printInvoice');

            Route::get('meals_report','OrderController@meals_report')->name('admin.meals_report');
            Route::get('delivery_report','OrderController@delivery_report')->name('admin.delivery_report');
            Route::get('orders/{order_id}','OrderController@show')->name('admin.orders.show');
            Route::post('update_order_status/{order_id}','OrderController@update_order_status')->name('admin.orders.updateStatus');
        });

    });
//});
