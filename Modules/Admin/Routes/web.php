<?php

use Modules\Admin\Http\Controllers\ListController;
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
/*Route::group(
    [
        'prefix' => LaravelLocalization::setLocale(),
        'middleware' => [ 'localeSessionRedirect', 'localizationRedirect', 'localeViewPath' ]
    ], function() {*/
    
    
    Route::get('update_fcm_token','SystemNotificationsController@update_fcm_token')->name('update_fcm_token');
    
    Route::get('sendNotification','SystemNotificationsController@sendNotification')->name('sendNotification');
    Route::get('send_users_notifications','SystemNotificationsController@send_users_notifications')->name('send_users_notifications');
    
    Route::get('sendSms','SmsNotificationsController@sendSms')->name('sendSms');
    Route::get('send_users_sms','SmsNotificationsController@send_users_sms')->name('send_users_sms');
    Route::get('getPendingOrderNotifications','AdminController@getPendingOrderNotifications')->name('getPendingOrderNotifications');
    
    Route::prefix('admin')->group(function () {
        Route::middleware(['auth:admin', 'PreventBackHistory'])->group(function () {
            Route::get('/', 'AdminController@dashboard')->name('dashBoard');
            
            Route::get('admin_profile','AdminController@admin_profile')->name('admin_profile');
            Route::post('admin_financial_transfer','AdminController@admin_financial_transfer')->name('admin_financial_transfer');
            Route::post('admin_update_transfer/{id}','AdminController@admin_update_transfer')->name('admin_update_transfer');
            Route::post('admin_profile_update','AdminController@admin_profile_update')->name('admin_profile_update');
            Route::post('admin_change_password','AdminController@admin_change_password')->name('admin_change_password');
            
            Route::post('change_status_all','AdminController@change_status_all')->name('admin.change_status_all');
            Route::resource('about_structure',AboutStructureController::class);
            Route::resource('companies', CompanyController::class)->names('admin.companies');
            Route::post('companies-remove-image', 'CompanyController@remove_image')->name('admin.companies.remove_image');
            Route::delete('company/delete', 'CompanyController@deleteall')->name('admin.company.delete');
            Route::put('company/publish-or-unpublish', 'CompanyController@publish_or_unpublish')->name('admin.company.publish_or_unpublish');
            Route::resource('admins', AdminController::class);
            Route::resource('users', UserController::class);
            Route::resource('blog_categories', BlogCategoryController::class);
            Route::resource('blogs', BlogController::class);
            Route::resource('testomnials', TestomnialController::class);
            Route::resource('faqs', FaqController::class);
            //Route::post('country/regions', 'CountryController@getRegions');
            Route::resource('regions', RegionController::class);
            Route::post('region/cities', 'RegionController@getCities');
            Route::resource('areas', AreaController::class);
            Route::resource('settings', SettingController::class);
            Route::resource('configurations', ConfigurationController::class);
            Route::resource('pages', PageController::class);
            Route::resource('JobTitle', JobTitleController::class);
            Route::resource('JobApplication', JobApplicationController::class);
            Route::resource('SystemNotifications', SystemNotificationsController::class);
            Route::resource('SmsNotifications', SmsNotificationsController::class);
            Route::resource('Forms', FormController::class);
            Route::resource('FormQuestion', FormQuestionController::class);
            Route::resource('FormUserAnswer', FormUserAnswerController::class);
            Route::post('form_question_delete_answer','FormQuestionController@delete_answer')->name('admin.form_question_delete_answer');

            
            Route::resource('contactus', ContactusController::class);
            Route::resource('slideshow', SlideshowController::class);
            
            Route::resource('roles', RolesController::class);
            Route::resource('permissions', PermissionsController::class);
            
            Route::get('getCitiesList', [ListController::class, 'getCitiesList'])->name('getCitiesList');
            //Route::get('getCountriesList', [ListController::class, 'getCountriesList'])->name('getCountriesList');
            //Route::get('getActivityLogs', [ListController::class, 'getActivityLogs'])->name('getActivityLogs');
            //Route::get('getActivityLogById/{id}', [ListController::class, 'getActivityLogById'])->name('getActivityLogById');

        });

    });
//});

Route::get('admin/login', 'AdminauthController@login')->middleware('PreventBackHistory')->name('admin.get.login');
Route::post('admin/login', 'AdminauthController@postLogin')->name('admin.post.login');

