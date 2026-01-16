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

Route::prefix('production')->group(function() {
    Route::get('/', 'ProductionController@index');
});
Route::group(['prefix'=>'admin','as'=>'admin.'],function(){

    Route::resource('recipe_heads', 'RecipeHeadController');
    Route::get('recipe_head/checkInvoiceNumberHead', 'RecipeHeadController@checkInvoiceNumberHead')->name('recipe_head.checkInvoiceNumberHead');
    Route::get('recipe_head/get-Product-by-type', 'RecipeHeadController@getProductByType')->name('recipe_head.getProductBytype');
    Route::delete('recipe_head/delete', 'RecipeHeadController@deleteall')->name('recipe_head.delete');
    Route::put('recipe_head/publish-or-unpublish', 'RecipeHeadController@publish_or_unpublish')->name('recipe_head.publish_or_unpublish');
    Route::put('prod_trans_head/get_recipe_details', 'ProdTransHeadController@publish_or_unpublish')->name('recipe_head.get_recipe_details');
    
    Route::resource('prod_trans_heads', 'ProdTransHeadController');
     Route::get('prod_trans_head/checkInvoiceNumberHead', 'ProdTransHeadController@checkInvoiceNumberHead')->name('prod_trans_head.checkInvoiceNumberHead');
    Route::delete('prod_trans_head/delete', 'ProdTransHeadController@deleteall')->name('prod_trans_head.delete');
    Route::get('prod_trans_head/get-recipe-details', 'ProdTransHeadController@getRecipeDetails')->name('prod_trans_head.get_recipe_details');
        Route::put('prod_trans_head/publish-or-unpublish', 'ProdTransHeadController@publish_or_unpublish')->name('prod_trans_head.publish_or_unpublish');
        Route::get('receive_prod_trans_heads/product_budget_report', 'ReceiveProdTransHeadController@product_budget_report')->name('receive_prod_trans_heads.product_budget_report');
    Route::resource('receive_prod_trans_heads', 'ReceiveProdTransHeadController');
    Route::post('receive_prod_trans_heads/getproductTrans', 'ReceiveProdTransHeadController@getproductTrans')->name('receive_prod_trans_heads.getproductTrans');

    
});