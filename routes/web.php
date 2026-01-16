<?php

use Illuminate\Support\Facades\Route;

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

Route::middleware(['web'])->group(function(){
    Route::get('language/{lang}', [\App\Http\Controllers\HomeController::class,'setlang'])->name('setLocalization');
    Route::get('check_delivery_alive', [\App\Http\Controllers\HomeController::class,'check_delivery_alive']);
});