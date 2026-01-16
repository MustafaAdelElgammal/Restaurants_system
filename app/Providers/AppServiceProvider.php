<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App;
use View;
use Modules\Admin\Entities\Configuration;
use Modules\Admin\Entities\Setting;
use Modules\Admin\Entities\Package;
use Modules\Admin\Entities\Page;
use Modules\Restaurant\Entities\Order;
use Modules\Restaurant\Entities\Branch;
use Modules\Admin\Entities\Area;



class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        App::singleton('package', function () {
            return  Package::where('status',1)->first();
        });
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //Paginator::useBootstrap();
        view()->composer('*', function ($view){
            $setting = Setting::first();
            $lang = $setting->default_lang;
            $pages = Page::where('status',1)->get();
            $package = Package::where('status',1)->first();
            
            if(session()->has('lang')){
                $lang = session()->get('lang');
            }
            //dd($lang,session()->get('lang'));
            $configration = Configuration::where('lang',$lang)->first();
            App::setlocale($lang);
            View::share('language', $lang);
            View::share('setting', $setting);
            View::share('package', $package);
            View::share('configration', $configration);
            View::share('pages', $pages);
        });
    }
}
