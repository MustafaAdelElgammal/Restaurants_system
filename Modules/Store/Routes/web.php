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

Route::prefix('store')->group(function() {
    Route::get('/', 'StoreController@index');
});
Route::group(['prefix'=>'admin','as'=>'admin.'],function(){

//store
   Route::resource('stores', 'StoreController');
   Route::delete('store/delete', 'StoreController@deleteall')->name('store.delete');
   Route::put('store/publish-or-unpublish', 'StoreController@publish_or_unpublish')->name('store.publish_or_unpublish');
    //unit
   Route::resource('units', 'UnitController');
   Route::delete('unit/delete', 'UnitController@deleteall')->name('unit.delete');
   Route::put('unit/publish-or-unpublish', 'UnitController@publish_or_unpublish')->name('unit.publish_or_unpublish');
   Route::get('unit/get_units', 'UnitController@get_units')->name('unit.get_units');
    //receive_items
     Route::resource('receive_items', 'ReceiveItemController');
   Route::delete('receive_item/delete', 'ReceiveItemController@deleteall')->name('receive_item.delete');
   Route::get('receive_item/checkInvoiceNumberHead', 'ReceiveItemController@checkInvoiceNumberHead')->name('receive_item.checkInvoiceNumberHead');
   Route::post('receive_item/confirmPurchaseOrder', 'ReceiveItemController@confirmPurchaseOrder')->name('receive_item.confirmPurchaseOrder');
   Route::put('update_receive_item_details_row', 'ReceiveItemController@update_receive_item_details_row')->name('update_receive_item_details_row');
   Route::delete('delete_receive_item_details_row', 'ReceiveItemController@delete_receive_item_details_row')->name('delete_receive_item_details_row');
   Route::put('receive_item/publish-or-unpublish', 'ReceiveItemController@publish_or_unpublish')->name('receive_item.publish_or_unpublish');
   Route::get('receive_item/print/{id}', 'ReceiveItemController@print_transaction')->name('receive_item.print');
      Route::get('calc_all_product_balance', 'ReceiveItemController@calc_all_product_balance')->name('product.calc_all_product_balance');
         Route::get('receive_item/get_latest_mov_num', 'ReceiveItemController@getLatestMovNum')->name('receive_item.get_latest_mov_num');
Route::get('get-parties', 'ReceiveItemController@getParties')
    ->name('get.parties');
         //product_category
   Route::resource('product_categories', 'ProductCategoryController');
   Route::resource('product_sub_categories', 'ProductSubCategoryController');
   Route::delete('product_category/delete', 'ProductCategoryController@deleteall')->name('product_category.delete');
   Route::put('product_category/publish-or-unpublish', 'ProductCategoryController@publish_or_unpublish')->name('product_category.publish_or_unpublish');
   
   
   Route::resource('sub_sub_categories', 'SubSubCategoryController');
   Route::delete('sub_sub_category/delete', 'SubSubCategoryController@deleteall')->name('sub_sub_category.delete');
   Route::put('sub_sub_category/publish-or-unpublish', 'SubSubCategoryController@publish_or_unpublish')->name('sub_sub_category.publish_or_unpublish');
     //brand
   Route::resource('brands', 'BrandController');
   Route::delete('brand/delete', 'BrandController@deleteall')->name('brand.delete');
   Route::post('brands-remove-logo', 'BrandController@remove_logo')->name('brands.remove_logo');
   Route::put('brand/publish-or-unpublish', 'BrandController@publish_or_unpublish')->name('brand.publish_or_unpublish');
     //product
   Route::resource('products', 'ProductController');
   Route::delete('product/delete', 'ProductController@deleteall')->name('product.delete');
   Route::post('products-remove-image', 'ProductController@remove_image')->name('products.remove_image');
   Route::put('product/publish-or-unpublish', 'ProductController@publish_or_unpublish')->name('product.publish_or_unpublish');
   Route::get('product/set_product_store_current_balance', 'ProductController@setProductStoreCurrentBalance')->name('product.set_product_store_current_balance');
   
   Route::get('ProductSubCategory/getProductCategories', 'ProductSubCategoryController@getProductCategories')->name('ProductSubCategory.getProductCategories');
   Route::get('SubSubCategory/getProductSubCategories', 'SubSubCategoryController@getProductSubCategories')->name('ProductSubCategory.getProductSubCategories');
   
   Route::post('generate_barcode', 'ProductController@generateBarcode')->name('products.generate_barcode');
    //reprts route
   
    Route::get('product/product_movement_statments', 'ReportController@product_movement_statments')->name('product.product_movement_statments');
    Route::get('product/storage_limit_reports', 'ReportController@storage_limit_reports')->name('product.storage_limit_reports');
    Route::get('product/store_balances', 'ReportController@store_balances')->name('product.store_balances');
    
    
    Route::get('store/get_stores', 'StoreController@get_stores')->name('store.get_stores');
    Route::get('store/get_product_stores', 'StoreController@get_product_stores')->name('store.get_product_stores');
    
    
    
    Route::post('ReceiveItem/getProductCategory', 'ReceiveItemController@getProductCategory')->name('ReceiveItem.getProductCategory');
    Route::post('ReceiveItem/getProductSubCategory', 'ReceiveItemController@getProductSubCategory')->name('ReceiveItem.getProductSubCategory');
    Route::post('ReceiveItem/getSubSubCategory', 'ReceiveItemController@getSubSubCategory')->name('ReceiveItem.getSubSubCategory');
    Route::post('ReceiveItem/getProduct', 'ReceiveItemController@getProduct')->name('ReceiveItem.getProduct');

});