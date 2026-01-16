<?php

namespace Modules\Website\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Admin\Entities\Setting;
use Modules\Restaurant\Entities\Meal;
use Modules\Restaurant\Entities\Order;
use Modules\Restaurant\Entities\MealSize;
use Modules\Restaurant\Entities\Cart;
use Modules\Admin\Entities\Area;
use Modules\Restaurant\Entities\Branch;
use Modules\Restaurant\Entities\CartMeal;
use Modules\Restaurant\Entities\Size;
use Modules\Restaurant\Entities\Coupon;
use Modules\Restaurant\Entities\CartMealChoice;
use Modules\Restaurant\Entities\SubChoice;
use Modules\Crm\Entities\UserSegmentation;
use App\Models\User;
use App\Traits\WebsiteTrait;
use App;
use Auth;
use Cookie;
use Illuminate\Support\Facades\View;
use DB;

class CartController extends Controller
{
    use WebsiteTrait;
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(Request $request)
    {
        
        $best_sales_meals_cross =[];
        $best_sales_meals_up =[];
        
        $cart = $this->getCart();
        
        if($cart != null && $cart != '' ){
            
            $meal_ids = $cart->getCartMeals->pluck('meal_id');
            
            $unavailable = [];
            $branch = null;
            if(Cookie::has('branch_id') && Cookie::get('branch_id') != null && Cookie::get('branch_id') != '' && Cookie::has('order_type') && Cookie::get('order_type') != null && Cookie::get('order_type') != ''){
                    
                $related_meals_id_cross = DB::table('meal_related')->whereIn('meal_id',$meal_ids)->where('relation_type',2)->pluck('related_meal_id');
                $related_meals_id_up = DB::table('meal_related')->whereIn('meal_id',$meal_ids)->where('relation_type',1)->pluck('related_meal_id');
                
                $branch = Branch::find(Cookie::get('branch_id'));
                //dd($cart,$branch);
                $this->checkCartMeals($cart,$branch);
                if($branch != null && $branch != ''){
                   $unavailable = DB::table('unavailable_meals_branches')->where('branch_id', $branch->id)->pluck('meal_id')->toArray(); 
                }
                if($related_meals_id_cross != null && count($related_meals_id_cross) > 0){
                    $best_sales_meals_cross = Meal::where('status', 1)->orderBy('order_by')->whereIn('id',$related_meals_id_cross);
                    if (Cookie::get('order_type') !== null) {
                        if(Cookie::get('order_type') == 'delivery'){
                            $best_sales_meals_cross->whereIn('meal_type', [0, 2]);
                        }elseif(Cookie::get('order_type') == 'pickup'){
                            $best_sales_meals_cross->whereIn('meal_type', [1, 2]);
                        }else{
                            
                        }
                    } else {
                        $best_sales_meals_cross->where('meal_type', 2);
                    }
            
                    if (!empty($unavailable)) {
                        $best_sales_meals_cross->whereNotIn('id', $unavailable);
                    }
                    $best_sales_meals_cross = $best_sales_meals_cross->with('getMealSizes','getMealPrices')->get();
                }    
                if($related_meals_id_up != null && count($related_meals_id_up) > 0){
                    $best_sales_meals_up = Meal::where('status', 1)->orderBy('order_by')->whereIn('id',$related_meals_id_up);
                    if (Cookie::get('order_type') !== null) {
                        if(Cookie::get('order_type') == 'delivery'){
                            $best_sales_meals_up->whereIn('meal_type', [0, 2]);
                        }elseif(Cookie::get('order_type') == 'pickup'){
                            $best_sales_meals_up->whereIn('meal_type', [1, 2]);
                        }else{
                            
                        }
                    } else {
                        $best_sales_meals_up->where('meal_type', 2);
                    }
            
                    if (!empty($unavailable)) {
                        $best_sales_meals_up->whereNotIn('id', $unavailable);
                    }
                    $best_sales_meals_up = $best_sales_meals_up->with('getMealSizes','getMealPrices')->get();
                }
                //dd($related_meals_id_cross,$related_meals_id_up,$best_sales_meals_cross,$best_sales_meals_up);
            }
        } 
        $this->getCartSummary();
        $view_folder_name = $this->getViewFolderName($request);
        
        $publish_coupons = Coupon::where('status',1)->where('publish',1)->where('available_until','>=',date('Y-m-d'))->pluck('coupon_code');
        
        return view('website::'.$view_folder_name.'.cart',compact('best_sales_meals_cross','best_sales_meals_up','publish_coupons'));
    }
    
    public function coupon_apply(Request $request)
    {
        // dd($request->all());
        $cart = Cart::findOrFail($request->cart_id);
        $coupon = Coupon::where('coupon_code',$request->promo_code)->where('available_until','>=',date('Y-m-d'))->where('status',1)->first();
        if($cart != null && $cart != ''){
            if($coupon != null && $coupon != ''){
                if($coupon->all_branches == 1 || ($coupon->branches_ids != null && $coupon->branches_ids != '' && in_array($cart->branch_id,explode(',',$coupon->branches_ids)))){
                    if($coupon->total_order_price <= $cart->primary_price){
                        $check_used = Order::where('user_id',Auth::user()->id)->where('coupon_cost','>',0)->where('coupon',$coupon->coupon_code)->count();
                        //dd($check_used,$coupon->max_used_per_user);
                        if($check_used < $coupon->max_used_per_user){
                            $apply_coupon = true;
                            if($coupon->user_segment_id != null && $coupon->user_segment_id != ''){
                                $user_segmentation = UserSegmentation::find($coupon->user_segment_id);
                                if($user_segmentation != null && $user_segmentation != '' && Auth::check()){
                                    $user = Auth::user();
                                    $apply_coupon = $user->checkSegmentation($user_segmentation);
                                }else{
                                    $apply_coupon = false;
                                }
                            }
                            //dd($apply_coupon);
                            if($apply_coupon && (($cart->order_type == 'delivery' && in_array($coupon->order_status, [2,0])) || ($cart->order_type == 'pickup' && in_array($coupon->order_status, [2,1])))){
                                // 2->both , 0 ->delivery
                                if($coupon->free_delivery == 1 && $cart->order_type == 'delivery' && in_array($coupon->order_status, [2,0])){
                                    $cart->coupon = $request->promo_code;
                                    $cart->free_delivery == 1;
                                    $cart->save();
                                }elseif($coupon->free_delivery != 1){
                                    if($coupon->discount_status == 1){
                                        $cart->coupon = $request->promo_code;
                                        $cart->coupon_discount = $coupon->discount;
                                        $cart->coupon_cost = ($cart->primary_price * ($coupon->discount/100));
                                        $cart->save();
                                    }else{
                                        $cart->coupon = $request->promo_code;
                                        $cart->coupon_discount = $coupon->discount;
                                        $cart->coupon_cost = $coupon->discount;
                                        $cart->save();
                                    }
                                }else{}
                                
                                $cart->calculateTotal();
                            }else{
                                session(['error_msg' => __('home.promo_code_not_found')]);
                            }
                        }else{
                            session(['error_msg' => __('home.you_used_coupon_before')]);
                        }
                    }else{
                        session(['error_msg' => __('home.total_order_less_than_coupon_total_price')]);
                    }
                }else{
                    session(['error_msg' => __('home.promo_code_not_for_selected_branch')]);
                }
            }else{
                session(['error_msg' => __('home.promo_code_not_found_or_expired')]);
            }
        }else{
            session(['error_msg' => __('home.cart_not_found')]);
        }
        
        return redirect()->back();
    }
    
    public function delete_item(Request $request)
    {
        $cart = Cart::findOrFail($request->cart_id);
        $cart_meal = CartMeal::where('cart_id',$cart->id)->where('id',$request->item_id)->delete();
        
        $cart->coupon = null;
        $cart->free_delivery = 0;
        $cart->coupon_discount = 0;
        $cart->coupon_cost = 0;
        $cart->save();
        
        $cart_meals = CartMeal::where('cart_id',$cart->id)->count();
        if($cart_meals > 0){
            $cart->calculateTotal();
        }else{
            $cart->delete();
        }
    }
    
    public function update_quantity(Request $request)
    {
        $cart = Cart::findOrFail($request->cart_id);
        $cart_meal = CartMeal::where('cart_id',$cart->id)->where('id',$request->item_id)->first();
        
        $cart->coupon = null;
        $cart->free_delivery = 0;
        $cart->coupon_discount = 0;
        $cart->coupon_cost = 0;
        $cart->save();
        
        if($cart_meal != null && $cart_meal != ''){
            $cart_meal->quantity = $request->new_quantity;
            $cart_meal->total_price = $request->new_quantity * $cart_meal->primary_price;
            $cart_meal->save();
        }
        $cart->calculateTotal();
    }
    
    public function addToCart(Request $request)
    {
        //dd($request->all());  
        $branch = Branch::find($request->branch_id);
        //dd(Cookie::get('order_type'),$branch);
        if($branch != null && $branch != ''){
            $branch->checkBranchAvailability(Cookie::get('order_type'));
            //dd($branch);
            if($branch->availability){
                $selected_choices = $request->choices;
                $meal = Meal::with('getMealChoices')->find($request->meal_id);
                if($meal != null && $meal != ''){
                    $errors = $meal->choicesCheck($selected_choices);
                    if ($errors != '' && $errors != null) {
                        if($request->ajax()){
                            return response()->json(['type' => 'error','message' => $errors]);
                        }else{
                            session(['error_msg' => $errors]);
                            return redirect()->back();
                        }
                    }else{
                        $user_id = null;
                        $session_user = null;
                        if(Auth::check()){
                            $user_id = Auth::user()->id;
                        }
                        if(session()->has('session_user')){
                            $session_user = session()->get('session_user');
                        }else{
                            $session_user = rand(11111,99999);
                            session(['session_user' => $session_user]);
                        }
                        if($user_id != null && $user_id != ''){
                            $cart = Cart::where('user_id',$user_id)->first();
                        }else{
                            $cart = Cart::where('session_user',$session_user)->first();
                        }
                        
                        if($cart != null && $cart != ''){
                            
                        }else{
                            $setting = Setting::first();
                            
                            $cart_data = [
                                'branch_id' => $request->branch_id,
                                // 'delivery_cost' => ($branch->delivery_cost != null && $branch->delivery_cost != '')?$branch->delivery_cost:0,
                                'vat' => ($setting->vat != null && $setting->vat != '')?$setting->vat:0,
                                'service_charge' => ($setting->service_charge != null && $setting->service_charge != '')?$setting->service_charge:0,
                                'order_type' => $request->order_type,
                            ];
                            if($user_id != null && $user_id != ''){
                                $cart_data['user_id'] = $user_id;
                            }else{
                                $cart_data['session_user'] = $session_user;
                            }
                            if(Cookie::get('area_id') !== null ){
                                $area = Area::find(Cookie::get('area_id'));
                                $cart_data['delivery_cost'] = ($area->delivery_cost != null && $area->delivery_cost != '')?$area->delivery_cost:0;
                            }else{
                                $cart_data['delivery_cost'] = 0;
                            }
                            
                            $cart = Cart::create($cart_data);
                        }
                        
                        $cart->coupon = null;
                        $cart->free_delivery = 0;
                        $cart->coupon_discount = 0;
                        $cart->coupon_cost = 0;
                        $cart->save();
                
                        $cart_meals = CartMeal::where('cart_id',$cart->id)->get();
                        $cart_item_id = $request->meal_id.''.(($request->size_id != null && $request->size_id != '')?$request->size_id:'');
                        if($selected_choices != null && count($selected_choices) > 0){
                            foreach($selected_choices as $selected_choice){
                                $cart_item_id .= implode('',$selected_choice);
                            }
                        }
                        //dd($cart_item_id);
                        if(in_array($cart_item_id,$cart_meals->pluck('cart_item_id')->toArray())){
                            $cart_meal_index = array_search($cart_item_id,$cart_meals->pluck('cart_item_id')->toArray());
                            $cart_meals[$cart_meal_index]->quantity += $request->quantity;
                            $cart_meals[$cart_meal_index]->total_price = (($cart_meals[$cart_meal_index]->price + $cart_meals[$cart_meal_index]->sub_choices_price) * $cart_meals[$cart_meal_index]->quantity);
                            $cart_meals[$cart_meal_index]->save();
                        }else{
                            $cart_meal_data = [
                                'cart_id' => $cart->id,
                                'meal_id' => $meal->id,
                                'meal_title_ar' => $meal->title_ar,
                                'meal_title_en' => $meal->title_en,
                                'quantity' => $request->quantity,
                                'cart_item_id' => $cart_item_id,
                            ];
                            if($request->size_id != null && $request->size_id != ''){
                                $meal_size = MealSize::find($request->size_id);
                                $size = Size::find($meal_size->size_id);
                                $meal_size_price = $meal->getMealSizePrice($meal_size->size_id);
                                
                                $cart_meal_data['price'] = ($meal_size_price['discount_price'] > 0)?$meal_size_price['meal_size_discount_price']:$meal_size_price['meal_size_price'];
                                $cart_meal_data['size_id'] = $request->size_id;
                                $cart_meal_data['size_title_ar'] = $size->title_ar;
                                $cart_meal_data['size_title_en'] = $size->title_en;
                            }else{
                                $cart_meal_data['price'] = (($meal->meal_price['discount_price'] > 0)?$meal->meal_price['meal_discount_price']:$meal->meal_price['meal_price']);
                            }
                            $cart_meal = CartMeal::create($cart_meal_data);
                            $sub_choices_price = 0;
                            if($selected_choices != null && count($selected_choices) > 0){
                                foreach($selected_choices as $selected_choice){
                                    if($selected_choice != null && count($selected_choice) > 0){
                                        foreach($selected_choice as $sub_choice){
                                            $sub_choice = SubChoice::find($sub_choice);
                                            if($sub_choice != null && $sub_choice != ''){
                                                $sub_choices_price += $sub_choice->price;
                                                $cart_meal_choice = CartMealChoice::create([
                                                    'cart_meal_id' => $cart_meal->id,
                                                    'sub_choice_id' => $sub_choice->id,
                                                    'sub_choice_title_en' => $sub_choice->title_en,
                                                    'sub_choice_title_ar' => $sub_choice->title_ar,
                                                    'price' => $sub_choice->price
                                                ]);
                                            }
                                        }
                                    }
                                }
                            }
                            $cart_meal->update([
                                'sub_choices_price' => $sub_choices_price,
                                'primary_price' => ($cart_meal_data['price'] + $sub_choices_price),
                                'total_price' => (($cart_meal_data['price'] + $sub_choices_price) * $cart_meal_data['quantity']),
                            ]);
                            
                        }
                        $cart->calculateTotal();
                        
                        if(Auth::check()){
                            $user = Auth::user();
                            
                            $new_cart = Cart::where('user_id',$user->id)->withCount('getCartMeals')->first();
                        }elseif(session()->has('session_user')){
                            $new_cart = Cart::where('session_user',session()->get('session_user'))->withCount('getCartMeals')->first();
                        }else{
                            $new_cart = null;
                        }
                        
                        if($request->ajax()){
                            return response()->json(['type' => 'success','message' => 'Meal Added successfully','cart_item_count' => ($new_cart != null && $new_cart != '')?$new_cart->get_cart_meals_count:0,'cart_total_price' => ($new_cart != null && $new_cart != '')?$new_cart->total_price:0]);
                        }else{
                            return redirect()->back();
                        }
                        
                    }
                }else{
                    if($request->ajax()){
                        return response()->json(['type' => 'error','message' => __('home.Meal Not Found')]);
                    }else{
                        // return response()->json(['type' => 'error','errors' => 'Meal Not Found']);
                        session(['error_msg' => __('home.Meal Not Found')]);
                        return redirect()->back();
                    }
                }
            }else{
                if($request->ajax()){
                    return response()->json(['type' => 'error','message' => (((App::getLocale() == 'en') ? $branch->title_en : $branch->title_ar).' : '.$branch->availability_msg)]);
                }else{
                    session(['error_msg' => ((App::getLocale() == 'en') ? $branch->title_en : $branch->title_ar.' : '.$branch->availability_msg)]);
                    return redirect()->back();
                }
            }
        }else{
            if($request->ajax()){
                return response()->json(['type' => 'error','message' => __('home.branch_not_found')]);
            }else{
                session(['error_msg' => __('home.branch_not_found')]);
                return redirect()->back();
            }
        }
        //dd($errors);
    }
    
    

}