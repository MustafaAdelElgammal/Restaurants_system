<?php

namespace Modules\Website\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Admin\Entities\Setting;
use Modules\Restaurant\Entities\Meal;
use Modules\Restaurant\Entities\Cart;
use Modules\Restaurant\Entities\Branch;
use Modules\Restaurant\Entities\CartMeal;
use Modules\Restaurant\Entities\Size;
use Modules\Restaurant\Entities\Address;
use Modules\Restaurant\Entities\CartMealChoice;
use Modules\Restaurant\Entities\SubChoice;
use Modules\Restaurant\Entities\PaymentMethod;
use Modules\Restaurant\Entities\Order;
use Modules\Restaurant\Entities\OrderMeal;
use Modules\Restaurant\Entities\OrderMealChoice;
use Modules\Restaurant\Entities\WalletTransactions;
use Modules\Admin\Entities\Region;
use Modules\Admin\Entities\Area;
use App\Models\User;
use App\Traits\WebsiteTrait;
use App;
use Auth;
use Cookie;
use Modules\Website\Http\Requests\FinishOrderRequest;

class OrderController extends Controller
{
    use WebsiteTrait;
    
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function finish_order(FinishOrderRequest $request)
    {
        //dd($request->all());
        $user = Auth::user();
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
                $order_data['send_from'] = 'website';
                if($request->check_status != null && $request->check_status == 1 ){
                    $order_data['is_preorder'] = 2;
                }
                if($request->order_time != null && $request->order_date != null ){
                    $order_data['order_time'] = $request->order_time;
                    $order_data['order_date'] = $request->order_date;
                    $order_data['is_preorder'] = 1;
                    
                }
                //dd($order_data,$request->all());
                
                // if($cart->pickup_status == 0){
                if($cart->order_type == "delivery"){
                    
                    if($request->has('user_address_id') && $request->user_address_id != null && $request->user_address_id != ''){
                        $order_data['user_address_id'] = $request->user_address_id;
                    }else{
                        $address_data = $request->only(['area_id','street','main_phone','phone','building_number','floor_number','apartment_number','special_sign','extra_info','latitude','longitude']);
                        $address_data['user_id'] = $user->id;
                        $new_address = Address::create($address_data);
                        $order_data['user_address_id'] = $new_address->id;
                    }
                    $order_data['order_type'] = 'delivery';
                }else{
                    $order_data['order_type'] = 'pickup';
                }
                $new_order = Order::create($order_data);
                
                $setting = Setting::first();
                if($new_order->wallet_discount > 0 && $user->total_balance >= $new_order->wallet_discount && $setting->point_value != null && $setting->point_value != '' && $setting->point_value > 0){
                    $user->balance -= $new_order->wallet_discount;
                    $user->save();
                    
                    $new_order->point_discount = ($new_order->wallet_discount / $setting->point_value);
                    $new_order->save();
                    
                    $wallet_transaction = WalletTransactions::create([
                        'user_id' => $user->id,
                        'balance' => $new_order->wallet_discount,
                        'status' => 'Withdrow',
                        'order_id' => $new_order->id,
                        'points' => ($new_order->wallet_discount / $setting->point_value)
                    ]);
                }
                
                if($user->new_user == 1){
                    unset($user->total_balance);
                    unset($user->total_points);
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
                session(['msg' => __('home.your_order_has_been_sent_successfully')]);
                return redirect()->route('current_orders');
            }else{
                session(['error_msg' => (((App::getLocale() == 'en')?$branch->title_en:$branch->title_ar).' : '.$branch->availability_msg)]);
                return redirect()->back();
            }
        }else{
            session(['error_msg' => __('home.cart_not_found')]);
            return redirect()->back();
        }
    }
    
    public function checkout(Request $request)
    {
        //dd('dd');
        $cart = $this->getCart();
        $setting = Setting::first();
        
        if($setting != null && $setting->expiry_date != null && $setting->expiry_date >= date('Y-m-d',strtotime('+1 months'))){
            $user = Auth::user();
            $user->getBalance();
            
            $branch = null;
            if(Cookie::has('branch_id') && Cookie::get('branch_id') != null && Cookie::get('branch_id') != '' && Cookie::has('order_type') && Cookie::get('order_type') != null && Cookie::get('order_type') != ''){
                
                $branch = Branch::find(Cookie::get('branch_id'));
                $this->checkCartMeals($cart,$branch);
            }
            $addresses = Address::where('user_id',$user->id)->whereNotNull('area_id')->get();
             //dd($addresses);
            $payment_methods = PaymentMethod::where('status',1)->where('show_website',1)->get();
            
            $this->getCartSummary();
            $view_folder_name = $this->getViewFolderName($request);
            if(Cookie::get('area_id')){
                $area = Area::find(Cookie::get('area_id'));
            }
            return view('website::'.$view_folder_name.'.checkout',compact('user','payment_methods','addresses','area','setting'));
        }else{
            session(['error_msg' => __('home.you_can`t_create_order')]);
            
            return redirect()->route('cart');
        }
    }
    
    public function addwalletdiscount(Request $request){
        $cart = Cart::find($request->cart_id);
        
        $user = Auth::user();
        $user->getBalance();
        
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
            
            // return $cart;
            return redirect()->back();
            
        }
    }
    
}