<?php

namespace App\Http\Controllers\APIControllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Modules\Restaurant\Entities\Branch;
use Modules\Restaurant\Entities\MenuSection;
use Modules\Restaurant\Entities\Meal;
use Modules\Restaurant\Entities\Order;
use Modules\Restaurant\Entities\Address;
use Modules\Restaurant\Entities\Cart;
use Modules\Restaurant\Entities\CartMeal;
use Modules\Restaurant\Entities\MealSize;
use Modules\Restaurant\Entities\Size;
use Modules\Admin\Entities\Setting;
use Modules\Admin\Entities\Area;
use Modules\Restaurant\Entities\SubChoice;
use Modules\Restaurant\Entities\CartMealChoice;
use Modules\Restaurant\Entities\WalletTransactions;
use Modules\Restaurant\Entities\Coupon;
use Modules\Restaurant\Entities\PaymentMethod;
use Modules\Restaurant\Entities\OrderMeal;
use Modules\Restaurant\Entities\OrderMealChoice;
use Modules\Crm\Entities\UserSegmentation;
use App\Traits\WebsiteTrait;
use DB;
use Mail;
use App\Traits\StoreImageTrait;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use App\Mail\ResetPassword as ResetPasswordMail;
use App\Http\Resources\User as UserResource;
use App\Http\Resources\HomeMeal as HomeMealResource;
use App\Http\Resources\Meal as MealResource;
use App\Http\Resources\Menu as MenuResource;
use App\Http\Resources\HomeMenu as HomeMenuResource;
use App\Http\Resources\Address as AddressResource;
use App\Http\Resources\Order as OrderResource;
use App\Http\Resources\Cart as CartResource;
use App\Http\Resources\PaymentMethod as PaymentMethodResource;

class CartController extends Controller
{
    
    use StoreImageTrait;
    use WebsiteTrait;
    
    public function __construct(){
        $this->middleware('auth:api')->except('addToCart','showCart','deleteCartItem','updateCartItemQuantity');
        $this->content = array();
    }
    
    public function reorder(Request $request)
    {
        try{
            if($request->header('lang') == 'ar'){
                $lang = 'ar';
            }else{
                $lang = 'en';
            }
            $area = Area::find($request->area_id);
            $user = auth()->user();
            $order = Order::with('getOrderMeals','getOrderMeals.getOrderMealChoices','getOrderMeals.getMeal','getOrderMeals.getOrderMealChoices.getSubChoice')->findOrFail($request->order_id);
        
            if($order->getOrderMeals != null && count($order->getOrderMeals) > 0){
                $cart = Cart::where('user_id',$user->id)->first();
                $branch = Branch::where('status',1)->where('id',$order->branch_id)->first();
                if($branch != null && $branch != ''){
                    if($cart != null && $cart != ''){
                        
                    }else{
                        $setting = Setting::first();
                        
                        $cart_data = [
                            'branch_id' => $order->branch_id,
                            'delivery_cost' => ($area->delivery_cost != null && $area->delivery_cost != '')?$area->delivery_cost:0,
                            'vat' => ($setting->vat != null && $setting->vat != '')?$setting->vat:0,
                            'service_charge' => ($setting->service_charge != null && $setting->service_charge != '')?$setting->service_charge:0,
                        ];
                        $cart_data['user_id'] = $user->id;
                        $cart = Cart::create($cart_data);
                    }
                    
                    $cart->coupon = null;
                    $cart->free_delivery = 0;
                    $cart->coupon_discount = 0;
                    $cart->coupon_cost = 0;
                    $cart->save();
                        
                    foreach($order->getOrderMeals as $order_meal){
                        $meal = $order_meal->getMeal;
                        if($meal != null && $meal != '' && $meal->status == 1){
                            $cart_item_id = $order_meal->cart_item_id;
                            $cart_meals = CartMeal::where('cart_id',$cart->id)->get();
                            if(in_array($cart_item_id,$cart_meals->pluck('cart_item_id')->toArray())){
                                $cart_meal_index = array_search($cart_item_id,$cart_meals->pluck('cart_item_id')->toArray());
                                $cart_meals[$cart_meal_index]->quantity += $order_meal->quantity;
                                $cart_meals[$cart_meal_index]->total_price = (($cart_meals[$cart_meal_index]->price + $cart_meals[$cart_meal_index]->sub_choices_price) * $cart_meals[$cart_meal_index]->quantity);
                                $cart_meals[$cart_meal_index]->save();
                            }else{
                                $cart_meal_data = [
                                    'cart_id' => $cart->id,
                                    'meal_id' => $meal->id,
                                    'meal_title_ar' => $meal->title_ar,
                                    'meal_title_en' => $meal->title_en,
                                    'quantity' => $order_meal->quantity,
                                    'cart_item_id' => $cart_item_id,
                                ];
                                if($order_meal->size_id != null && $order_meal->size_id != ''){
                                    $meal_size = MealSize::find($order_meal->size_id);
                                    $size = Size::find($meal_size->size_id);
                                    $meal_size_price = $meal_size->getMealSizePrice($order->branch_id);
                                    
                                    $cart_meal_data['price'] = ($meal_size_price['discount_price'] > 0)?$meal_size_price['meal_size_discount_price']:$meal_size_price['meal_size_price'];
                                    $cart_meal_data['size_id'] = $order_meal->size_id;
                                    $cart_meal_data['size_title_ar'] = $size->title_ar;
                                    $cart_meal_data['size_title_en'] = $size->title_en;
                                }else{
                                    $meal_price = $meal->getMealPrice($order->branch_id);
                                    $cart_meal_data['price'] = (($meal_price['discount_price'] > 0)?$meal_price['meal_discount_price']:$meal_price['meal_price']);
                                }
                                $cart_meal = CartMeal::create($cart_meal_data);
                                $selected_choices = $order_meal->getOrderMealChoices;
                                $sub_choices_price = 0;
                                if($selected_choices != null && count($selected_choices) > 0){
                                    foreach($selected_choices as $selected_choice){
                                        $sub_choice = SubChoice::find($selected_choice->sub_choice_id);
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
                                $cart_meal->update([
                                    'sub_choices_price' => $sub_choices_price,
                                    'primary_price' => ($cart_meal_data['price'] + $sub_choices_price),
                                    'total_price' => (($cart_meal_data['price'] + $sub_choices_price) * $cart_meal_data['quantity']),
                                ]);
                            }
                            
                        }
                    }
                    $cart->calculateTotal();
                    $this->content['message'] = 'meals added to cart';
                }else{
                    $this->content['message'] = 'branch is unavailable now';
                }
                
            }else{
                $this->content['message'] = 'order does not have meals';
            }
        
            $status = 200;
        }
        catch(Exception $e){
           $this->content['message'] = "server error ".$e;
           $status = 200;
        }
        return response()->json($this->content, $status);
    }
    
    public function checkout(Request $request)
    {
        try{
            if($request->header('lang') == 'ar'){
                $lang = 'ar';
            }else{
                $lang = 'en';
            }
            $user = auth()->user();
            $user->getBalance();
            $area = '';
            if($request->area_id){
                $area = Area::find($request->area_id);
            }
            
            $setting = Setting::first();
            if($setting != null && $setting->expiry_date != null && $setting->expiry_date >= date('Y-m-d',strtotime('+1 months'))){
                $branch = Branch::find($request->branch_id);
                // check pickup_status
                $area_ids = Area::where('branch_id',$branch->id)->where('status',1)->pluck('id');
                $addresses = Address::where('user_id',$user->id)->whereIn('area_id',$area_ids)->with('getArea')->get();
                $payment_methods = PaymentMethod::where('status',1)->get();
                
                $branch->checkBranchAvailability($request->order_type);
                //dd($branch);
                if($branch->availability){
                    $cart = Cart::where('user_id',$user->id)->with('getCartMeals','getCartMeals.getMeal')->first();
                    if($cart != null && $cart != '' && $cart->getCartMeals != null && count($cart->getCartMeals) > 0){
                        $this->checkCartMeals($cart,$branch);
                        
                        // if($cart->pickup_status == 1){
                        if($cart->order_type == 'pickup'){
                            
                            $this->content['branche'] = $branch;
                        }
    
                        $this->content['cart'] = new CartResource($cart);
                        $this->content['message'] = 'success';
                    }else{
                        $this->content['cart'] = null;
                        $this->content['message'] = 'cart is empty';
                    }
                }else{
                    $this->content['cart'] = null;
                    $this->content['message'] = ((App::getLocale() == 'en') ? $branch->title_en : $branch->title_ar.' : '.$branch->availability_msg);
                }
                $this->content['total_points'] = ((int)$user->total_points).'';
                $this->content['total_balance'] = number_format($user->total_balance,2);
                $this->content['addresses'] = AddressResource::collection($addresses);
                $this->content['pre_order'] = $setting->pre_order;
                $this->content['date_time_order'] = $setting->date_time_order;
                $this->content['pre_order_text'] = $setting->pre_order_text.'';
                $this->content['pre_order_text_ar'] = $setting->pre_order_text_ar.'';
                $this->content['pre_order_text_status'] = $setting->pre_order_text_status;
                $this->content['pickup_status'] = $setting->pickup_status;
                $this->content['delivery_status'] = $setting->delivery_status;
                $this->content['dine_in_status'] = $setting->dine_in_status;
                $this->content['payment_methods'] = PaymentMethodResource::collection($payment_methods);
                $status = 200;
            }else{
                $this->content['cart'] = null;
                $this->content['message'] = 'you can`t create order';
                $this->content['addresses'] = [];
                $this->content['payment_methods'] = [];
                $status = 200;
            }
        }
        catch(Exception $e){
           $this->content['message'] = "server error ".$e;
           $status = 200;
        }
        return response()->json($this->content, $status);
    }
    
    public function finishOrder(Request $request)
    {
        try{
            if($request->header('lang') == 'ar'){
                $lang = 'ar';
            }else{
                $lang = 'en';
            }
            $user = auth()->user();
            $user->getBalance();
            
            $cart = Cart::where('user_id',$user->id)->where('id',$request->cart_id)->first();
            //dd($cart);
            if($cart != null && $cart != '' && $cart->getCartMeals != null && count($cart->getCartMeals) > 0){
                $branch = Branch::findOrFail($cart->branch_id);
                $branch->checkBranchAvailability($cart->order_type);
                if($branch->availability){
                    $this->checkCartMeals($cart,$branch);
                    
                    $order_data = collect($cart->toArray())->except(['id','session_user','special_requests','created_at','updated_at','vat','service_charge'])->toArray();
                    $order_data['payment_method_id'] = $request->payment_method_id;
                    $order_data['comment'] = $request->special_requests;
                    $order_data['status'] = 0;
                    $order_data['send_from'] = $request->send_from;
                    $order_data['order_type'] = $cart->order_type;
                    
                    if($cart->order_type == 'delivery'){
                        $order_data['user_address_id'] = $request->user_address_id;
                    }
                    $order_data['is_preorder'] = $request->is_preorder; 
                    
                    if($request->is_preorder == 1){
                        $order_data['order_time'] = $request->order_time;
                        $order_data['order_date'] = $request->order_date;
                    }
                    
                    $new_order = Order::create($order_data);
                    
                    $setting = Setting::first();
                    if($new_order->wallet_discount > 0 && $user->total_balance >= $new_order->wallet_discount && $setting->point_value != null && $setting->point_value != '' && $setting->point_value > 0){
                        $new_order->point_discount = ($new_order->wallet_discount / $setting->point_value);
                        $new_order->save();
                        
                        $wallet_transaction = WalletTransactions::create([
                            'user_id' => $user->id,
                            'balance' => $new_order->wallet_discount,
                            'status' => 'Withdrow',
                            'order_id' => $new_order->id,
                            'points' => ($new_order->wallet_discount / $setting->point_value)
                        ]);
                        
                        unset($user->total_balance);
                        unset($user->total_points);
                        
                        $user->balance -= $new_order->wallet_discount;
                        $user->save();
                    }
                     
                    if($user->new_user == 1){
                        $user->new_user = 0;
                        $user->save();
                    }
                    
                    $cart_items = $cart->getCartMeals;
                    //dd($cart_items);
                    foreach($cart_items as $cart_item){
                        $order_meal_data = collect($cart_item->toArray())->except(['id','cart_id','created_at','updated_at','meal_title_ar','meal_title_en','size_title_ar','size_title_en'])->toArray();
                        $order_meal_data['order_id'] = $new_order->id;
                        
                        $order_meal = OrderMeal::create($order_meal_data);
                        $cart_meal_choices = $cart_item->getCartMealChoices;
                        if($cart_meal_choices != null && count($cart_meal_choices) > 0){
                            foreach($cart_meal_choices as $cart_meal_choice){
                                $order_meal_choice_data = collect($cart_meal_choice->toArray())->only(['sub_choice_id','price'])->toArray();
                                $order_meal_choice_data['order_meal_id'] = $order_meal->id;
                                $order_meal_choice = OrderMealChoice::create($order_meal_choice_data);
                            }
                        }
                    }
                    Cart::where('user_id',$user->id)->where('id',$request->cart_id)->delete();
                    $this->content['message'] = __('home.your_order_has_been_sent_successfully',[],$lang);
                }else{
                    $this->content['message'] = (((App::getLocale() == 'en')?$branch->title_en:$branch->title_ar).' : '.$branch->availability_msg);
                }
                
            }else{
                $this->content['message'] = __('home.cart_not_found',[],$lang);
            }
            
            $status = 200;
        }
        catch(Exception $e){
           $this->content['message'] = "server error ".$e;
           $status = 200;
        }
        return response()->json($this->content, $status);
    }
    
    public function checkCoupon(Request $request)
    {
        try{
            if($request->header('lang') == 'ar'){
                $lang = 'ar';
            }else{
                $lang = 'en';
            }
        
            $user = auth()->user();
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
                                    if($coupon->free_delivery == 1){
                                        $cart->coupon = $request->promo_code;
                                        $cart->free_delivery == 1;
                                        $cart->save();
                                        
                                    }else{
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
                                    }
                                    
                                    $cart->calculateTotal();
                                    
                                    $this->content['message'] = __('home.coupon_applied_successfully',[],$lang);
                                }else{
                                    $this->content['message'] = __('home.promo_code_not_found',[],$lang);
                                }
                            }else{
                                $this->content['message'] = __('home.you_used_coupon_before',[],$lang);
                            }
                        }else{
                            $this->content['message'] = __('home.total_order_less_than_coupon_total_price',[],$lang);
                        }
                    }else{
                        $this->content['message'] = __('home.promo_code_not_for_selected_branch',[],$lang);
                    }
                }else{
                    $this->content['message'] = __('home.promo_code_not_found_or_expired',[],$lang);
                }
            }else{
                $this->content['message'] = __('home.cart_not_found',[],$lang);
            }
        
            $status = 200;
        }
        catch(Exception $e){
           $this->content['message'] = "server error ".$e;
           $status = 200;
        }
        return response()->json($this->content, $status);
    }
    
    public function updateCartItemQuantity(Request $request)
    {
        try{
            // $user = auth()->user();
            $cart = Cart::findOrFail($request->cart_id);
            $cart_meal = CartMeal::where('cart_id',$cart->id)->where('id',$request->item_id)->first();
            $area = '';
            if($request->area_id ){
                $area = Area::find($request->area_id);
            }
            $branch = Branch::find($request->branch_id);
        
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
            $meal_ids = CartMeal::where('cart_id',$cart->id)->pluck('meal_id');
                $related_meals_id_cross = DB::table('meal_related')->whereIn('meal_id',$meal_ids)->where('relation_type',2)->pluck('related_meal_id');
                $related_meals_id_up = DB::table('meal_related')->whereIn('meal_id',$meal_ids)->where('relation_type',1)->pluck('related_meal_id');
                //return pickup_status
                if($related_meals_id_cross != null){
                    
                    $best_sales_meals_cross = Meal::where('status',1)->whereIn('id',$related_meals_id_cross)->orderBy('order_by')
                                            ->whereHas('getMealPrices',function($query)use($branch){
                                                    $query->where('branch_id',$branch->id);
                                                })->get();
                    $this->content['cross_selling_meal'] = HomeMealResource::collection($best_sales_meals_cross);
                }
                if($related_meals_id_up != null){
                    $best_sales_meals_up = Meal::where('status',1)->whereIn('id',$related_meals_id_up)->orderBy('order_by')
                                            ->whereHas('getMealPrices',function($query)use($branch){
                                                    $query->where('branch_id',$branch->id);
                                                })->get();
                    $this->content['up_selling_meal'] = HomeMealResource::collection($best_sales_meals_up);
                }
            
            $this->content['cart'] = new CartResource($cart);
            $this->content['message'] = "success";
            $setting = Setting::first();
            $this->content['minimum_charge'] = $setting->minimum_charge;
            $this->content['delivery_time'] = ($area) ? $area->delivery_time : 'NO';
            $status = 200;
        }
        catch(Exception $e){
           $this->content['message'] = "server error ".$e;
           $status = 200;
        }
        return response()->json($this->content, $status);
    }
    
    public function deleteCartItem(Request $request)
    {
        try{
            // $user = auth()->user();
            $cart = Cart::findOrFail($request->cart_id);
            $cart_meal = CartMeal::where('cart_id',$cart->id)->where('id',$request->item_id)->delete();
            $area = '';
            if($request->area_id ){
                $area = Area::find($request->area_id);
            }
            // $branch = Branch::find($area->branch_id);
            $branch = Branch::find($request->branch_id);

            
            $cart->coupon = null;
            $cart->free_delivery = 0;
            $cart->coupon_discount = 0;
            $cart->coupon_cost = 0;
            $cart->save();
            
            $cart_meals = CartMeal::where('cart_id',$cart->id)->count();
            if($cart_meals > 0){
                $cart->calculateTotal();
                
                
                $meal_ids = CartMeal::where('cart_id',$cart->id)->pluck('meal_id');
                $related_meals_id_cross = DB::table('meal_related')->whereIn('meal_id',$meal_ids)->where('relation_type',2)->pluck('related_meal_id');
                $related_meals_id_up = DB::table('meal_related')->whereIn('meal_id',$meal_ids)->where('relation_type',1)->pluck('related_meal_id');
                if($related_meals_id_cross != null){
                    
                    $best_sales_meals_cross = Meal::where('status',1)->whereIn('id',$related_meals_id_cross)->orderBy('order_by')
                                            ->whereHas('getMealPrices',function($query)use($branch){
                                                    $query->where('branch_id',$branch->id);
                                                })->get();
                    $this->content['cross_selling_meal'] = HomeMealResource::collection($best_sales_meals_cross);
                }
                if($related_meals_id_up != null){
                    $best_sales_meals_up = Meal::where('status',1)->whereIn('id',$related_meals_id_up)->orderBy('order_by')
                                            ->whereHas('getMealPrices',function($query)use($branch){
                                                    $query->where('branch_id',$branch->id);
                                                })->get();
                    $this->content['up_selling_meal'] = HomeMealResource::collection($best_sales_meals_up);
                }
                
                $this->content['cart'] = new CartResource($cart);
                $setting = Setting::first();
                $this->content['minimum_charge'] = $setting->minimum_charge;
                $this->content['message'] = 'item deleted successfully';
            }else{
                $cart->delete();
                $this->content['cart'] = null;
                $this->content['message'] = 'cart is empty';
            }
            $this->content['delivery_time'] = ($area) ? $area->delivery_time : 'NO';

        
            $status = 200;
        }
        catch(Exception $e){
           $this->content['message'] = "server error ".$e;
           $status = 200;
        }
        return response()->json($this->content, $status);
    }
    
    public function showCart(Request $request)
    {
        try{
            $cart= null;
            $user = auth('api')->user();
            //dd($user);
            if($user){
                $cart = Cart::where('user_id',$user->id)/*->with('getCartMeals','getCartMeals.getMeal')*/->latest()->first();
                
                if($request->device_id != null && $request->device_id != ''){
                    $cart_session = Cart::where('session_user',$request->device_id)->withCount('getCartMeals')->first();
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
            }
            elseif($request->device_id != null){
                $cart = Cart::where('session_user',$request->device_id)->with('getCartMeals','getCartMeals.getMeal')->latest()->first();
            }else{
                
            }
            // return $cart ;
            $branch = Branch::find($request->branch_id);
            if($branch != null && $branch != ''){
                $branch->checkBranchAvailability($request->order_type);
                //dd($branch);
                if($branch->availability){
                    $area = '';
                    if($request->area_id ){
                        $area = Area::find($request->area_id);
                    }
                    
                    $related_meals_id_cross =[];
                    $related_meals_id_up =[];
                    if($cart != null && $cart != '' && $cart->getCartMeals != null && count($cart->getCartMeals) > 0){
                        
                        $this->checkCartMeals($cart,$branch);
                        
                        $meal_ids = CartMeal::where('cart_id',$cart->id)->pluck('meal_id');
                        
                        $related_meals_id_cross = DB::table('meal_related')->whereIn('meal_id',$meal_ids)->where('relation_type',2)->pluck('related_meal_id');
                        $related_meals_id_up = DB::table('meal_related')->whereIn('meal_id',$meal_ids)->where('relation_type',1)->pluck('related_meal_id');
                
                        $unavailable = DB::table('unavailable_meals_branches')->where('branch_id', $branch->id)->pluck('meal_id')->toArray(); 
                        
                        if($related_meals_id_cross != null && count($related_meals_id_cross) > 0){
                            $best_sales_meals_cross = Meal::where('status', 1)->orderBy('order_by')->whereIn('id',$related_meals_id_cross);
                            if ($request->order_type != null && $request->order_type != '') {
                                if($request->order_type == 'delivery'){
                                    $best_sales_meals_cross->whereIn('meal_type', [0, 2]);
                                }elseif($request->order_type == 'pickup'){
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
                            
                            $this->content['cross_selling_meal'] = HomeMealResource::collection($best_sales_meals_cross);
                        }else{
                            $this->content['cross_selling_meal'] = array();
                        }
                        
                        if($related_meals_id_up != null && count($related_meals_id_up) > 0){
                            $best_sales_meals_up = Meal::where('status', 1)->orderBy('order_by')->whereIn('id',$related_meals_id_up);
                            if ($request->order_type != null && $request->order_type != '') {
                                if($request->order_type == 'delivery'){
                                    $best_sales_meals_up->whereIn('meal_type', [0, 2]);
                                }elseif($request->order_type == 'pickup'){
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
                            
                            $this->content['up_selling_meal'] = HomeMealResource::collection($best_sales_meals_up);
                        }else{
                            $this->content['up_selling_meal'] = array();
                        }
                        $publish_coupons = Coupon::where('status',1)->where('publish',1)->where('available_until','>=',date('Y-m-d'))->pluck('coupon_code');
                        $this->content['publish_coupons'] = $publish_coupons->toArray();
                        $this->content['cart'] = new CartResource($cart);
                        
                        $this->content['message'] = 'success';
                        $setting = Setting::first();
                        $this->content['minimum_charge'] = $setting->minimum_charge;
                    }else{
                        $this->content['cross_selling_meal'] = array();
                        $this->content['up_selling_meal'] = array();
                        $this->content['cart'] = null;
                        $this->content['message'] = 'cart is empty';
                    }
                    $this->content['delivery_time'] = ($area) ? $area->delivery_time : 'NO';
                }else{
                    $this->content['cross_selling_meal'] = array();
                    $this->content['up_selling_meal'] = array();
                    $this->content['cart'] = null;
                    $this->content['message'] = ((App::getLocale() == 'en') ? $branch->title_en : $branch->title_ar.' : '.$branch->availability_msg);
                }
            }else{
                $this->content['cross_selling_meal'] = array();
                $this->content['up_selling_meal'] = array();
                $this->content['cart'] = null;
                $this->content['message'] = 'branch not found';
            }
            $status = 200;
        }
        catch(Exception $e){
           $this->content['message'] = "server error ".$e;
           $status = 200;
        }
        return response()->json($this->content, $status);
    }
    public function addwalletdiscount(Request $request){
        try{
            $user = auth()->user();
            $user->getBalance();
            $cart = Cart::findOrFail($request->cart_id);
            
            if(!empty($cart) && $user->total_balance > 0 && !($cart->wallet_discount != null && $cart->wallet_discount != '' && $cart->wallet_discount > 0)){
                if(($cart->coupon_cost != null && $cart->coupon_cost != '' && $cart->coupon_cost > 0) || ($cart->offer_discount != null && $cart->offer_discount != '' && $cart->offer_discount > 0) || ($cart->wallet_discount != null && $cart->wallet_discount != '' && $cart->wallet_discount > 0)){
                    $order_total = $cart->net_price;
                }else{
                    $order_total = $cart->total_price;
                }
                if($user->total_balance > $order_total){
                    $wallet_discount = $order_total;
                }else{
                    $wallet_discount = $user->total_balance;
                }
                
                $cart->wallet_discount = $wallet_discount;
                $cart->save();
            
                $cart->calculateTotal();
                
                $this->content['message'] = 'success';

            }
            $status = 200;

        }
        catch(Exception $e){
           $this->content['message'] = "server error ".$e;
           $status = 200;
        }
        return response()->json($this->content, $status);
    }
    
    public function addToCart(Request $request)
    {
        try{
            $branch = Branch::find($request->branch_id);
            //dd(Cookie::get('order_type'),$branch);
            if($branch != null && $branch != ''){
                $branch->checkBranchAvailability($request->order_type);
                //dd($branch);
                if($branch->availability){
                    $selected_choices = $request->choices;
                    $meal = Meal::with('getMealChoices')->find($request->meal_id);
                    if($meal != null && $meal != ''){
                        $errors = $meal->choicesCheck($selected_choices);
                        if ($errors != '' && $errors != null) {
                            $this->content['message'] = $errors;
                        }else{
                            $user = auth('api')->user();
                            $user_id = null;
                            $session_user = null;
                            if($user != null && $user != ''){
                                $user_id = $user->id;
                            }
                            if($request->device_id != null && $request->device_id != ''){
                                $session_user = $request->device_id;
                            }
                            if($user_id != null && $user_id != ''){
                                $cart = Cart::where('user_id',$user_id)->first();
                                if($session_user != null && $session_user != ''){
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
                                if($request->order_type == 'delivery' && $request->area_id != null && $request->area_id != ''){
                                    $area = Area::find($request->area_id);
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
                            
                            if($user_id != null && $user_id != ''){
                                $new_cart = Cart::where('user_id',$user_id)->withCount('getCartMeals')->first();
                                $new_cart->calculateTotal();
                            }elseif($session_user != null && $session_user != ''){
                                $new_cart = Cart::where('session_user',$session_user)->withCount('getCartMeals')->first();
                                $new_cart->calculateTotal();
                            }else{
                                $new_cart = null;
                            }
                            
                            
                            $this->content['message'] = 'Meal Added successfully';
                        }
                    }else{
                        $this->content['message'] = 'Meal Not Found';
                    }
                }else{
                    $this->content['message'] = ((App::getLocale() == 'en') ? $branch->title_en : $branch->title_ar.' : '.$branch->availability_msg);
                }
            }else{
                $this->content['message'] = 'branch not found';
            }
            $status = 200;
        }
        catch(Exception $e){
           $this->content['message'] = "server error ".$e;
           $status = 200;
        }
        return response()->json($this->content, $status);
    }
    
}