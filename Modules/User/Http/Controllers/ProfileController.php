<?php

namespace Modules\User\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Admin\Entities\Setting;
use Modules\Restaurant\Entities\Meal;
use Modules\Restaurant\Entities\Cart;
use Modules\Restaurant\Entities\Branch;
use Modules\Restaurant\Entities\CartMeal;
use Modules\Restaurant\Entities\MealSize;
use Modules\Restaurant\Entities\Size;
use Modules\Restaurant\Entities\Address;
use Modules\Restaurant\Entities\CartMealChoice;
use Modules\Restaurant\Entities\SubChoice;
use Modules\Restaurant\Entities\PaymentMethod;
use Modules\Restaurant\Entities\Order;
use Modules\Restaurant\Entities\OrderHistory;
use Modules\Restaurant\Entities\OrderMeal;
use Modules\Restaurant\Entities\OrderMealHistory;
use Modules\Restaurant\Entities\OrderMealChoice;
use Modules\Restaurant\Entities\OrderMealChoiceHistory;
use Modules\Admin\Entities\Region;
use Modules\Admin\Entities\Area;
use App\Models\User;
use App\Traits\WebsiteTrait;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Traits\StoreImageTrait;
use App;
use Auth;
use Modules\Website\Http\Requests\FinishOrderRequest;

class ProfileController extends Controller
{
    use WebsiteTrait;
    use StoreImageTrait;
    
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function reorder($order_id)
    {
        $user = Auth::user();
        $order = Order::with('getOrderMeals','getOrderMeals.getOrderMealChoices','getOrderMeals.getMeal','getOrderMeals.getOrderMealChoices.getSubChoice')->findOrFail($order_id);
        
        if($order->getOrderMeals != null && count($order->getOrderMeals) > 0){
            $cart = Cart::where('user_id',$user->id)->first();
            $branch = Branch::where('status',1)->where('id',$order->branch_id)->first();
            if($branch != null && $branch != ''){
                if($cart != null && $cart != ''){
                    
                }else{
                    $setting = Setting::first();
                    
                    $cart_data = [
                        'branch_id' => $order->branch_id,
                        'delivery_cost' => ($branch->delivery_cost != null && $branch->delivery_cost != '')?$branch->delivery_cost:0,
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
                        $cart->calculateTotal();
                    }
                }
            }else{
                session(['error_msg' => 'branch is unavailable now']);
            }
        }
        return redirect()->route('cart');
    }
    
    public function order_details($order_id,Request $request)
    {
        $view_folder_name = $this->getViewFolderName($request);
        $user = Auth::user();
        $order = Order::with('getUserAddress','getPaymentMethod','getOrderMeals','getOrderMeals.getOrderMealChoices','getOrderMeals.getMeal','getOrderMeals.getOrderMealChoices.getSubChoice')->findOrFail($order_id);
        // return $order; 
        return view('user::'.$view_folder_name.'.user.order_details',compact('user','order','view_folder_name'));
    }
    
    public function profile(Request $request)
    {
        $view_folder_name = $this->getViewFolderName($request);
        $user = Auth::user();
        
        return view('user::'.$view_folder_name.'.user.profile',compact('user','view_folder_name'));
    }
    public function edit_profile(Request $request)
    {
        $view_folder_name = $this->getViewFolderName($request);
        $user = Auth::user();
        
        return view('user::'.$view_folder_name.'.user.edit_profile',compact('user','view_folder_name'));
    }
    
    public function update_profile(Request $request)
    {
        $user = Auth::user();
        // dd($request->all());
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|string|email|max:255|unique:users,email,'.$user->id,
            'mobile' => 'required|max:15|unique:users,mobile,'.$user->id,
            'image' => 'nullable|file',
        ]);

        if($validator->fails()) {
            session(['error_msg' => 'data updated failed']);
            return redirect()->back()->withErrors($validator)->withInput();
        }
        
        $data = $request->except(['_token','image']);
        $data['image'] = $this->verifyAndUpdateImage($user->image,$request,"image",'public/uploads/users/source','public/uploads/users/resize200','public/uploads/users/resize800');

        $user->update($data);
        
        session(['msg'=>'profile data updated successfully']);
        return redirect()->back();
    }
    public function change_password(Request $request)
    {
        $user = Auth::user();
        $validator = Validator::make($request->all(), [
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        if($validator->fails()) {
            session(['error_msg' => 'data updated failed']);
            return redirect()->back()->withErrors($validator)->withInput();
        }
        
        if(Hash::check($request->current_password, $user->password)){
            //dd();
            $user = $user->update([
                'password' => Hash::make($request->password)
            ]);
            session(['msg' => 'data updated successfully']);
            
        }else{
            session(['error_msg' => 'current password does not match']);
        }
        
        return redirect()->back();
    }
    
    public function current_orders(Request $request)
    {
        $view_folder_name = $this->getViewFolderName($request);
        $user = Auth::user();
        $orders = Order::whereIn('status',[0,1,3])->where('user_id',$user->id)->where('created_at', '>=', now()->subMonths(3))->orderBy('id','desc')->get();
        $page_title = 'current_orders';
        //dd($orders);
        return view('user::'.$view_folder_name.'.user.orders',compact('orders','user','page_title','view_folder_name'));
    }
    
    public function previous_orders(Request $request)
    {
        $view_folder_name = $this->getViewFolderName($request);
        $user = Auth::user();
        $filter = $request->get('filter');
        $ordersHistory = [];
        $orders = [];
        if ($filter == 'last_3_months') {
            $orders = Order::whereIn('status',[2,4,5])->where('user_id',$user->id)->where('created_at', '>=', now()->subMonths(3))->orderBy('id','desc')->get();
        } 
        elseif (in_array($filter, ['2025', '2026'])) {
            $ordersHistory = OrderHistory::where('user_id',$user->id)->whereYear('created_at', $filter)->orderBy('id','desc')->get();
        } 
        else {
            $orders = Order::whereIn('status',[2,4,5])->where('user_id',$user->id)->where('created_at', '>=', now()->subMonths(3))->orderBy('id','desc')->get();
        }
        $page_title = 'previous_orders';
        //dd($orders);
        return view('user::'.$view_folder_name.'.user.orders',compact('orders','ordersHistory','user','page_title','view_folder_name'));
    }
    
}