<?php

namespace App\Http\Controllers\APIControllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Modules\Restaurant\Entities\Branch;
use Modules\Restaurant\Entities\MenuSection;
use Modules\Restaurant\Entities\Meal;
use Modules\Restaurant\Entities\Cart;
use Modules\Admin\Entities\Region;
use Modules\Admin\Entities\Area;
use Modules\Restaurant\Entities\Ad;
use Modules\Admin\Entities\Slideshow;
use Modules\Admin\Entities\Page;
use Modules\Admin\Entities\Configuration;
use Modules\Admin\Entities\Setting;
use DB;
use Mail;
use App\Mail\ResetPassword as ResetPasswordMail;
use Modules\Restaurant\Entities\PaymentMethod;
use App\Http\Resources\PaymentMethod as PaymentMethodResource;
use App\Http\Resources\User as UserResource;
use App\Http\Resources\Setting as SettingResource;
use App\Http\Resources\HomeMeal as HomeMealResource;
use App\Http\Resources\Meal as MealResource;
use App\Http\Resources\Menu as MenuResource;
use App\Http\Resources\HomeMenu as HomeMenuResource;
use App\Http\Resources\Page as PageResource;
use App\Http\Resources\Ads as Ads;
use App\Http\Resources\Cart as CartResource;
use App\Http\Resources\Slideshow as SlideshowResource;

class HomeController extends Controller
{
    public function __construct(){
        //$this->middleware('auth:api')->only('new_password');
        $this->content = array();
    }
    
    public function change_status(Request $request){
        try{
            
            $Setting = Setting::find(1);
            $cart= null;
            if(Auth::check()){
                $user = auth()->user();
                $cart = Cart::where('user_id',$user->id)->with('getCartMeals','getCartMeals.getMeal')->first();
            }elseif($request->device_id){
                $cart = Cart::where('session_user',$request->device_id)->with('getCartMeals','getCartMeals.getMeal')->first();
                
            }else{
                
            }    
            if($cart != null && $cart != ' '){
                    // $cart->pickup_status = $request->pickup_status;
                    $cart->order_type = $request->order_type;
                    $cart->save();
                    
                    $cart->calculateTotal();
                    $this->content['cart'] = new CartResource($cart);
            }
            // $this->content['pickup_status'] = $request->pickup_status;
            $this->content['order_type'] = $request->order_type;
            $this->content['pickup_time'] = $Setting->pickup_time;
            $this->content['message'] = 'success';
            $status = 200;
        }
        catch(Exception $e){
           $this->content['message'] = "server error ".$e;
           $status = 200;
        }
        return response()->json($this->content, $status);
    }
    
    public function about_us(Request $request)
    {
        try{
            if($request->header('lang') == 'ar'){
                $lang = 'ar';
            }else{
                $lang = 'en';
            }
            $configration = Configuration::select('main_address','opening_hours_branches','opening_hours_delivery','about_us')->where('lang',$lang)->first();
            $setting = Setting::select('hotline','phone1','contact_email','facebook','youtube','twitter','instgram','tiktok','delivery_time','minimum_charge','service_charge','vat','phone2','phone3')->first();
            
            $this->content['about'] = $configration->toArray();
            $this->content['setting'] = new SettingResource($setting);
            
            $status = 200;
        }
        catch(Exception $e){
           $this->content['message'] = "server error ".$e;
           $status = 200;
        }
        return response()->json($this->content, $status);
    }
    
    public function get_pages(Request $request)
    {
        try{
            if($request->header('lang') == 'ar'){
                $lang = 'ar';
            }else{
                $lang = 'en';
            }
            
            $pages = Page::select('id',('title_'.$lang))->where('status',1)->get();
            
            $this->content['pages'] = $pages->toArray();
            $status = 200;
        }
        catch(Exception $e){
           $this->content['message'] = "server error ".$e;
           $status = 200;
        }
        return response()->json($this->content, $status);
    }
    
    public function show_page(Request $request,$id)
    {
        try{
            if($request->header('lang') == 'ar'){
                $lang = 'ar';
            }else{
                $lang = 'en';
            }
            
            $page = Page::findOrFail($id);
            
            $this->content['pages'] = new PageResource($page);
            $status = 200;
        }
        catch(Exception $e){
           $this->content['message'] = "server error ".$e;
           $status = 200;
        }
        return response()->json($this->content, $status);
    }
    
    public function get_areas(Request $request)
    {
        try{
            $lang = $request->header('lang') == 'ar' ? 'ar' : 'en';
    
            $areas = Area::select('id','name_'.$lang.' as name','branch_id','lat','lng',DB::raw('ST_AsText(polygon) as polygon_wkt'))->where('status', 1);
    
            if($request->branch_id) {
                $areas->where('branch_id', $request->branch_id);
            }
    
            $areas = $areas->get()->map(function($area){
                $areaArr = $area->toArray();
    
                if($area->polygon_wkt) {
                    $polygon = $area->polygon_wkt;
                    $polygon = str_replace(['MULTIPOLYGON(((', 'POLYGON((', ')))', '))'], '', $polygon);
                    $polygon = explode('),(', $polygon);
    
                    $areaArr['polygon'] = array_map(function($poly){
                        return array_map(function($pair){
                            [$lng, $lat] = array_map('floatval', explode(' ', $pair));
                            return [$lat, $lng]; // for Leaflet/mobile
                        }, explode(',', $poly));
                    }, $polygon);
                } else {
                    $areaArr['polygon'] = [];
                }
    
                return $areaArr; 
            });
    
            $this->content['areas'] = $areas;
            $this->content['status'] = true;
            $status = 200;
    
        } catch(Exception $e){
            $this->content['message'] = "Server error: ".$e->getMessage();
            $this->content['status'] = false;
            $status = 500;
        }
    
        return response()->json($this->content, $status);
    }
    
        
    
    public function get_ads(Request $request)
    {
        try{
            if($request->header('lang') == 'ar'){
                $lang = 'ar';
            }else{
                $lang = 'en';
            }
        
            $ads = Ad::where('lang_code',$lang)->where('platform','application')->where('status',1)->get();
            
            $this->content['ads'] = Ads::collection($ads);
            $status = 200;
        }
        catch(Exception $e){
           $this->content['message'] = "server error ".$e;
           $status = 200;
        }
        return response()->json($this->content, $status);
    }
    public function get_slideshow(Request $request)
    {
        try{
            if($request->header('lang') == 'ar'){
                $lang = 'ar';
            }else{
                $lang = 'en';
            }
        
            $Slideshow = Slideshow::where('lang_code',$lang)->where('platform','application')->where('status',1)->get();
            $this->content['Slideshow'] =  SlideshowResource::collection($Slideshow);
            $status = 200;
        }
        catch(Exception $e){
           $this->content['message'] = "server error ".$e;
           $status = 200;
        }
        return response()->json($this->content, $status);
    }
    
    public function show_meal(Request $request)
    {
        try{
            $checkunavaliablemeal = DB::table('unavailable_meals_branches')->where('meal_id',$request->meal_id)->where('branch_id',$request->branch_id)->pluck('meal_id');
    

            $meal = Meal::with('getMealSizes','getMealPrices','getMealChoices')->whereNotIn('id',$checkunavaliablemeal)->find($request->meal_id);
            if($meal != null && $meal != ''){
                
                $this->content['meal'] = new MealResource($meal);
                $this->content['message'] = 'success';
            }else{
                $this->content['meal'] = null;
                $this->content['message'] = 'meal not found';
            }
            
            $status = 200;
        }
        catch(Exception $e){
           $this->content['message'] = "server error ".$e;
           $status = 200;
        }
        return response()->json($this->content, $status);
    }
    
    public function menu(Request $request)
    {
        try{
            $menus = MenuSection::where('status',1)->orderBy('order_by')->with('getMeals')->get();
            
            //dd($menus);
            $this->content['menus'] = MenuResource::collection($menus);
            $this->content['message'] = 'success';
            $status = 200;
        }
        catch(Exception $e){
           $this->content['message'] = "server error ".$e;
           $status = 200;
        }
        return response()->json($this->content, $status);
    }
    
    public function home(Request $request)
    {
        try{
            if($request->header('lang') == 'ar'){
                $lang = 'ar';
            }else{
                $lang = 'en';
            }
            
            $home_menus = MenuSection::where('status',1)->where('show_home',1)->orderBy('order_by')->with('getHomeMeals')->get();
            $best_sales_meals = Meal::where('status',1)->where('best_sales',1)->orderBy('order_by')->get();
            $Slideshow = Slideshow::where('lang_code',$lang)->where('platform','application')->where('status',1)->get();
            $ads = Ad::where('lang_code',$lang)->where('platform','application')->where('status',1)->get();
            $Setting = Setting::find(1);
            $this->content['phone'] = $Setting->phone1;
            $this->content['home_menus'] = HomeMenuResource::collection($home_menus);
            $this->content['best_sales_meals'] = HomeMealResource::collection($best_sales_meals);
            $this->content['ads'] = Ads::collection($ads);
            $this->content['Slideshow'] =  SlideshowResource::collection($Slideshow);
            
            $this->content['message'] = 'success';
            $status = 200;
        }
        catch(Exception $e){
           $this->content['message'] = "server error ".$e;
           $status = 200;
        }
        return response()->json($this->content, $status);
    }
    
    public function branches(Request $request)
    {
        try{
            if($request->header('lang') == 'ar'){
                $lang = 'ar';
            }else{
                $lang = 'en';
            }
        
            $branches = Branch::where('status',1)->select('id','title_'.$lang.' as title','slug','open_time' ,'close_time')->get();
            
            $this->content['branches'] = $branches->toArray();
            $this->content['message'] = 'success';
            $status = 200;
        }
        catch(Exception $e){
           $this->content['message'] = "server error ".$e;
           $status = 200;
        }
        return response()->json($this->content, $status);
    }
    
}