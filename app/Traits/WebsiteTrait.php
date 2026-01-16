<?php

namespace App\Traits;

use Illuminate\Http\Request;
use Modules\Restaurant\Entities\Cart;
use Modules\Admin\Entities\Page;
use Modules\Restaurant\Entities\Branch;
use Modules\Restaurant\Entities\CartMeal;
use Modules\Restaurant\Entities\CartMealChoice;
use Modules\Restaurant\Entities\MealSize;
use Modules\Admin\Entities\Setting;
use Modules\Restaurant\Entities\MealSubChoice;
use Modules\Admin\Entities\Area;
use Cookie;
use Auth;
use View;
use DateTime;
use Config;
use DB;

trait WebsiteTrait {
    
    public function getCartSummary()
    {
        //dd(session()->get('session_user'));
        
        $branches = Branch::where('status',1)->where('pickup_status',1)->get();
        $branch = null;
        if(Cookie::has('branch_id') && Cookie::get('branch_id') != null && Cookie::get('branch_id') != '' && Cookie::has('order_type') && Cookie::get('order_type') != null && Cookie::get('order_type') != ''){
            $branch = Branch::find(Cookie::get('branch_id'));
            if($branch != null && $branch != ''){
                $branch->checkBranchAvailability(Cookie::get('order_type'));
            }
        }
        //dd($branch,Cookie::get('order_type'));
        View::share('branch', $branch);
        View::share('branches', $branches);
        //View::share('area', $area);
    }
    
    public function getViewFolderName(Request $request)
    {
        if(Auth::check()){
            $user = Auth::user();
            $cart = Cart::where('user_id',$user->id)->withCount('getCartMeals')->first();
            if(session()->has('session_user')){
                $session_user = session()->pull('session_user');
                $cart_session = Cart::where('session_user',$session_user)->withCount('getCartMeals')->first();
                if($cart_session != null && $cart_session != ''){
                    if($cart != null && $cart != ''){
                        foreach($cart_session->getCartMeals as $cart_meal){
                            $cart_meal->update(['cart_id' => $cart->id]);
                        }
                        $cart->calculateTotal();
                        $cart_session->delete();
                        
                    }else{
                        $cart_session->update(['user_id' => $user->id]);
                        $cart = $cart_session;
                    }
                }
            }
        }elseif(session()->has('session_user')){
            $cart = Cart::where('session_user',session()->get('session_user'))->withCount('getCartMeals')->first();
        }else{
            $cart = null;
        }

        $view_folder_name = '';
        $domain_name = $request->getHost();
        $domains = Config::get('app.domains');
        if($domain_name != null && $domain_name != '' && $domains != null && count($domains) > 0){
            if(isset($domains[$domain_name])){
                if(isset($domains[$domain_name]['view_folder_name'])){
                    $view_folder_name = $domains[$domain_name]['view_folder_name'];
                    View::share('layout_view_name', $domains[$domain_name]['view_folder_name']);
                }
            }
        }
        
        View::share('cart_item_count', ($cart != null && $cart != '')?$cart->get_cart_meals_count:0);
        View::share('cart_total_price', ($cart != null && $cart != '')?$cart->total_price:0);
        View::share('cart', $cart);
        
        return $view_folder_name;
    }
    
    public function getCart()
    {
        if(Auth::check()){
            $user = Auth::user();
            $cart = Cart::where('user_id',$user->id)->withCount('getCartMeals')->first();
        }elseif(session()->has('session_user')){
            $cart = Cart::where('session_user',session()->get('session_user'))->withCount('getCartMeals')->first();
        }else{
            $cart = null;
        }
        
        return $cart;
    }
    
    public function checkCartMeals(&$cart,$branch)
    {
        $cart_meals = CartMeal::where('cart_id',$cart->id)->with('getMeal','getCartMealChoices','getCartMealChoices.getSubChoice')->get();
        if($cart_meals != null && count($cart_meals) > 0){
            foreach($cart_meals as $key => $cart_meal){
                $checkunavaliablemeal = DB::table('unavailable_meals_branches')->where('meal_id',$cart_meal->meal_id)->where('branch_id',$branch->id)->first();
                //dd($checkunavaliablemeal,$cart_meal->getMeal->status,$cart->order_type,$cart_meal->getMeal->meal_type);
                if($checkunavaliablemeal != null || $cart_meal->getMeal->status == 0 || !(($cart->order_type == 'delivery' && in_array($cart_meal->getMeal->meal_type,[0,2])) || ($cart->order_type == 'pickup' && in_array($cart_meal->getMeal->meal_type,[1,2])) || $cart->order_type == 'dine_in')){
                    CartMeal::where('id', $cart_meal->id)->delete();
                    unset($cart_meals[$key]);
                }else{
                    if($cart_meal->size_id != null && $cart_meal->size_id != ''){
                        $meal_size = MealSize::find($cart_meal->size_id);
                        if($meal_size != null && $meal_size->status == 1){
                            $meal_size_price = $cart_meal->getMeal->getMealPrices->where('branch_id',$branch->id)->where('size_id',$meal_size->size_id)->first();
                            $discount_price = $cart_meal->getMeal->getofferPrice($branch->id,$meal_size_price->price);
                            $meal_size_discount_price = number_format(($meal_size_price->price - $discount_price),2);
                            //$meal_size_price = $cart_meal->getMeal->getMealSizePrice($meal_size->size_id);
                            
                            $cart_meal->price = ($discount_price > 0)?$meal_size_discount_price:$meal_size_price->price;
                            $cart_meal->primary_price = $cart_meal->price + $cart_meal->sub_choices_price;
                            $cart_meal->total_price = ($cart_meal->price + $cart_meal->sub_choices_price) * $cart_meal->quantity;
                            $cart_meal->save();
                        }
                        else{
                            CartMeal::where('id', $cart_meal->id)->delete();
                            unset($cart_meals[$key]);
                        }
                    }else{
                        $meal_price = $cart_meal->getMeal->getMealPrices->where('branch_id',$branch->id)->first();
                        $discount_price = $cart_meal->getMeal->getofferPrice($branch->id,$meal_price->price);
                        // $meal_discount_price = number_format(($meal_price->price - $discount_price),2);
                        $meal_discount_price = $meal_price->price - $discount_price;
                        $price = (($discount_price > 0)?$meal_discount_price:$meal_price->price);
                        // dd($price ,$cart_meal->price );
                        $cart_meal->price = $price;
                        $cart_meal->primary_price = (float)$cart_meal->price + (float)$cart_meal->sub_choices_price;
                        $cart_meal->total_price = ((float)$cart_meal->price + (float)$cart_meal->sub_choices_price) * $cart_meal->quantity;
                        $cart_meal->save();
                    }
                }
                
                if($cart_meal->getCartMealChoices != null && count($cart_meal->getCartMealChoices) > 0){
                    $cart_meal_choices = $cart_meal->getCartMealChoices->pluck('sub_choice_id')->toArray();
                    $meal_choices = MealSubChoice::join('meal_choices','meal_choices.id','=','meal_sub_choices.meal_choice_id')
                        ->where('meal_id',$cart_meal->meal_id)->pluck('sub_choice_id')->toArray();
                    
                    $not_found_choices = array_diff($cart_meal_choices,$meal_choices);
                    //dd($cart_meal_choices,$meal_choices,$not_found_choices);
                    if($cart_meal_choices != null && count($cart_meal_choices) > 0 && $not_found_choices != null && count($not_found_choices) > 0){
                        CartMeal::where('id', $cart_meal->id)->delete();
                        unset($cart_meals[$key]);
                    }else{
                        $update_choices_price = false;
                        foreach($cart_meal->getCartMealChoices as $key => $CartMealChoice){
                            $checkunavaliablechoice = DB::table('unavailable_sub_choices_branches')->where('sub_choice_id',$CartMealChoice->sub_choice_id )->where('branch_id',$branch->id)->first();
                            if($checkunavaliablemeal != null || $CartMealChoice->getSubChoice->status == 0){
                                CartMealChoice::where('cart_meal_id', $cart_meal->id)->delete();
                                unset($cart_meal->getCartMealChoices[$key]);
                            }
                            if($CartMealChoice->price != $CartMealChoice->getSubChoice->price){
                                $cart_meal->getCartMealChoices[$key]->price = $CartMealChoice->getSubChoice->price;
                                $cart_meal->getCartMealChoices[$key]->save();
                                $update_choices_price = true;
                            }
                            
                        }
                        
                        if($update_choices_price){
                            $cart_meal->sub_choices_price = $cart_meal->getCartMealChoices->sum('price');
                            
                            $cart_meal->primary_price = $cart_meal->price + $cart_meal->sub_choices_price;
                            $cart_meal->total_price = ($cart_meal->price + $cart_meal->sub_choices_price) * $cart_meal->quantity;
                            $cart_meal->save();
                        }
                    }
                }
            }
        }
        
        if(!($cart_meals != null && count($cart_meals) > 0)){
            $cart->delete();
            $cart = null;
        }else{
            $cart->calculateTotal();
        }
        //dd($cart,$cart_meals);
    }
}