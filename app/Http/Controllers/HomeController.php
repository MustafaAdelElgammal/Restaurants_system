<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Modules\Restaurant\Entities\Delivery;
use App;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
    */
    public function __construct()
    {
        //$this->middleware('auth');
    }
    
    public function setlang($lang)
    {
        $langs = ['en', 'ar'];
        if (in_array($lang, $langs)) {
            session(['lang' => $lang]);
            //dd(session()->get('lang'));
            App::setLocale($lang);
            return redirect()->back();
        }
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('home');
    }
    
    public function check_delivery_alive()
    {
        $deliverys = Delivery::where('active',1)->get();
        if($deliverys != null && count($deliverys) > 0){
            foreach($deliverys as $delivery){
                if($delivery->last_alive != null && $delivery->last_alive != ''){
                    //dd(date('Y-m-d H:i:s',strtotime('-30 minutes')),$delivery->last_alive);
                    if(date('Y-m-d H:i:s',strtotime('-30 minutes')) > $delivery->last_alive){
                        $delivery->alive = 0;
                        $delivery->save();
                    }
                }
            }
        }
        
    }
}
