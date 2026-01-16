<?php

namespace Modules\Restaurant\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Auth;
use Modules\Restaurant\Entities\Meal;
use Modules\Restaurant\Entities\Cart;
use Modules\Restaurant\Entities\CartMeal;
use Modules\Restaurant\Entities\MealSize;
use Modules\Restaurant\Entities\MenuSection;
use Modules\Restaurant\Entities\Offer;
use Modules\Restaurant\Entities\Address;
use Modules\Restaurant\Entities\SubChoice;
use Modules\Restaurant\Entities\CartMealChoice;
use Modules\Restaurant\Entities\Size;
use Modules\Restaurant\Entities\OrderMealChoice;
use Modules\Restaurant\Entities\OrderMealChoiceHistory;
use Modules\Restaurant\Entities\Branch;
use Modules\Restaurant\Entities\Delivery;
use Modules\Restaurant\Entities\OrderHistory;
use Modules\Restaurant\Entities\Order;
use Modules\Restaurant\Entities\OrderMeal;
use Modules\Restaurant\Entities\OrderMealHistory;
use Modules\Restaurant\Entities\Coupon;
use Modules\Restaurant\Entities\DeliveryTrack;
use Modules\Restaurant\Entities\Table;
use Modules\Restaurant\Entities\PaymentMethod;
use Modules\Restaurant\Entities\WalletTransactions;
use Modules\Restaurant\Entities\OrderStatus;
use Modules\Restaurant\Entities\OrderStatusHistory;
use Modules\Admin\Entities\Setting;
use Modules\Admin\Entities\Area;

use Modules\Financial\Entities\FinancialOperation;
use App\DataTables\OrderDataTable;
use Illuminate\Support\Facades\Hash;
use DB;
use App\Models\User;
use App\DataTables\OrderMealDataTable;
use Modules\Restaurant\Http\Requests\CreateOfferRequest;
use Webp;
use File;
use App\Traits\StoreImageTrait;
use App\Traits\WebsiteTrait;

class OrderController extends Controller
{
    use StoreImageTrait;
    use WebsiteTrait;
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
     
    public function __transfer_to_history(){
        $orders = Order::where('trans',0)->where('created_at', '<', now()->subMonths(3))->get();
        foreach($orders as $order){
            DB::table('order_history')->insertUsing(
[
        'user_id','branch_id','user_address_id','payment_method_id','status','payment_status','referenceNumber','pickup_status','wallet_discount',
        'delivery_cost','primary_price','refusing_reason','acceptance_date','comment','send_from','deliverd_to_delivery_time','order_type','trans',
        'vat_cost','service_charge_cost','coupon','coupon_cost','offer_discount','total_price','paymentMethod','was_deliverd_time','point_discount','earned_points',
        'net_price','refund_time','accepted_admin_id','refunded_admin_id','merchantRefNumber','delivery_id','delivery_period','is_preorder','order_time','order_date'
    ],                DB::table('orders')->select([
        'user_id','branch_id','user_address_id','payment_method_id','status','payment_status','referenceNumber','pickup_status','wallet_discount',
        'delivery_cost','primary_price','refusing_reason','acceptance_date','comment','send_from','deliverd_to_delivery_time','order_type','trans',
        'vat_cost','service_charge_cost','coupon','coupon_cost','offer_discount','total_price','paymentMethod','was_deliverd_time','point_discount','earned_points',
        'net_price','refund_time','accepted_admin_id','refunded_admin_id','merchantRefNumber','delivery_id','delivery_period','is_preorder','order_time','order_date'
    ])   
            );
            
            foreach($order->getOrderMeals as $meal){
                
                
                if($meal->getOrderMealChoices){
                    foreach($meal->getOrderMealChoices as $choice){
                        
                    }
                }
                
            }
        }
    } 
    
    
    public function transfer_to_history() {
    
    $orders = Order::where('trans', 0)
                   ->where('created_at', '<', now()->subMonths(3))
                   ->with(['getOrderMeals.getOrderMealChoices']) 
                   ->get();

    if ($orders->isEmpty()) return "No orders to transfer.";

    DB::transaction(function () use ($orders) {
        foreach ($orders as $order) {
            $newOrderHistoryId = DB::table('orders_history')->insertGetId([
                'user_id'=>$order->user_id
                ,'branch_id'=>$order->branch_id
                ,'user_address_id'=>$order->user_address_id
                ,'payment_method_id'=>$order->payment_method_id
                ,'status'=>$order->status
                ,'payment_status'=>$order->payment_status
                ,'referenceNumber'=>$order->referenceNumber
                ,'pickup_status'=>$order->pickup_status
                ,'wallet_discount'=>$order->wallet_discount
                ,'delivery_cost'=>$order->delivery_cost
                ,'primary_price'=>$order->primary_price
                ,'refusing_reason'=>$order->refusing_reason
                ,'acceptance_date'=>$order->acceptance_date
                ,'comment'=>$order->comment
                ,'send_from'=>$order->send_from
                ,'deliverd_to_delivery_time'=>$order->deliverd_to_delivery_time
                ,'order_type'=>$order->order_type
                ,'vat_cost'=>$order->vat_cost
                ,'service_charge_cost'=>$order->service_charge_cost
                ,'coupon'=>$order->coupon
                ,'coupon_cost'=>$order->coupon_cost
                ,'offer_discount'=>$order->offer_discount
                ,'total_price'=>$order->total_price
                ,'paymentMethod'=>$order->paymentMethod
                ,'was_deliverd_time'=>$order->was_deliverd_time
                ,'point_discount'=>$order->point_discount
                ,'earned_points'=>$order->earned_points
                ,'net_price'=>$order->net_price
                ,'refund_time'=>$order->refund_time
                ,'accepted_admin_id'=>$order->accepted_admin_id
                ,'refunded_admin_id'=>$order->refunded_admin_id
                ,'merchantRefNumber'=>$order->merchantRefNumber
                ,'delivery_id'=>$order->delivery_id
                ,'delivery_period'=>$order->delivery_period
                ,'is_preorder'=>$order->is_preorder
                ,'order_time'=>$order->order_time
                ,'order_date'=>$order->order_date
                ,'created_at'=>$order->created_at
                ,'updated_at'=>$order->updated_at
                
            ]);

            foreach ($order->getOrderMeals as $meal) {
                $newMealHistoryId = DB::table('order_meals_history')->insertGetId([
                            'cart_item_id'=>$meal->cart_item_id
                            ,'order_id'=>$meal->order_id
                            ,'meal_id'=>$meal->meal_id
                            ,'price'=>$meal->price
                            ,'size_id'=>$meal->size_id
                            ,'quantity'=>$meal->quantity
                            ,'primary_price'=>$meal->primary_price
                            ,'total_price'=>$meal->total_price
                            ,'sub_choices_price'=>$meal->sub_choices_price
                            ,'comment'=>$meal->comment
                            ,'created_at'=>$meal->created_at
                            ,'updated_at'=>$meal->updated_at
                            
                        ]);

            
                if ($meal->getOrderMealChoices->isNotEmpty()) {
                    foreach ($meal->getOrderMealChoices as $choice) {
                        DB::table('order_meal_choices_history')->insert([
                            'order_meal_id'=>$choice->order_meal_id
                            ,'sub_choice_id'=>$choice->sub_choice_id
                            ,'price'=>$choice->price
                            ,'created_at'=>$choice->created_at
                            ,'updated_at'=>$choice->updated_at
                            
                            ]);
                    }
                }
            }

            $order->update(['trans' => 1]); 
        }
    });

    return "Transfer Completed Successfully";
}
    public function meal_details(Request $request)
    {
        $branch = Branch::findOrFail($request->branch_id);
        $meal = Meal::with('getMealSizes','getMealPrices','getMealChoices')->findOrFail($request->meal_id);
        $html = view('restaurant::orders.meal_details',compact('meal','branch'))->render();
        return response()->json(['html' => $html]);
    }
    
    public function delete_cart_item(Request $request)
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
    
    public function add_meal(Request $request)
    {
        //dd($request->all());
        $selected_choices = $request->choices;
        $meal = Meal::with('getMealChoices')->find($request->meal_id);
        if($meal != null && $meal != ''){
            $errors = $meal->choicesCheck($selected_choices);
            if ($errors != '' && $errors != null) {
                //session(['error_msg' => $errors]);
                return response()->json(['error_msg' => $errors],500);
            }else{
                $session_user = null;
                
                if(session()->has('session_user')){
                    $session_user = session()->get('session_user');
                }else{
                    $session_user = rand(11111,99999);
                    session(['session_user' => $session_user]);
                }
                if($request->order_type == 'dine_in' && $request->table_id != null && $request->table_id != ''){
                    $cart = Cart::where('session_user',$session_user)->where('table_id',$request->table_id)->where('saved',1)->first();
                    
                    if(! ($cart != null)){
                        $cart = Cart::where('session_user',$session_user)->where('saved',0)->first();
                    }
                }else{
                    $cart = Cart::where('session_user',$session_user)->where('saved',0)->first();
                }
                
                if($cart != null && $cart != ''){
                    
                }else{
                    $setting = Setting::first();
                    $branch = Branch::find($request->branch_id);
                    $cart_data = [
                        'branch_id' => $request->branch_id,
                        'order_type' => $request->order_type,
                        'vat' => ($setting->vat != null && $setting->vat != '')?$setting->vat:0,
                        'service_charge' => ($setting->service_charge != null && $setting->service_charge != '')?$setting->service_charge:0,
                    ];
                    $cart_data['session_user'] = $session_user;
                    if($request->order_type == 'delivery'){
                        if($request->has('area_id') && $request->area_id != null && $request->area_id != ''){
                            $area = Area::find($request->area_id);
                            $cart_data['delivery_cost'] = ($area->delivery_cost != null && $area->delivery_cost != '')?$area->delivery_cost:0;
                        }elseif($request->has('user_address') && $request->user_address != null && $request->user_address != ''){
                            $user_address = Address::with('getArea')->find($request->user_address);
                            $cart_data['delivery_cost'] = ($user_address->getArea != null && $user_address->getArea->delivery_cost != null && $user_address->getArea->delivery_cost != '')?$user_address->getArea->delivery_cost:0;
                        }else{
                            $cart_data['delivery_cost'] = ($branch->delivery_cost != null && $branch->delivery_cost != '')?$branch->delivery_cost:0;
                        }
                    }else{
                        $cart_data['delivery_cost'] = 0;
                    }
                    if($request->order_type == 'dine_in'){
                        $cart_data['table_id'] = $request->table_id;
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
                
                $new_cart = Cart::where('session_user',session()->get('session_user'))->where('saved',0)->withCount('getCartMeals')->first();
                
                return response()->json(['message' => 'Meal Added successfully'],200);
            }
        }else{
            return response()->json(['error_msg' => __('home.Meal Not Found')]);
        }
    }
    
    public function delivery_location(Request $request)
    {
        if(Auth::guard('admin')->user()->can('delivery_location_show')){
            $branches = Branch::all();
            $selected_branch = null;
            $deliverys = [];
            $in_delivery_orders = [];
            if($request->branch_id != null && $request->branch_id != ''){
                $selected_branch = Branch::find($request->branch_id);
                
                $deliverys = Delivery::where('active',1)->where('branch_id',$selected_branch->id)->select('id','name','latitude','longitude','phone','alive')->get();
                foreach($deliverys as $key => $delivery){
                    $deliverys[$key]['InDeliveryOrders'] = $delivery->getInDeliveryOrders();
                }
                $in_delivery_orders = Order::whereIn('delivery_id',$deliverys->pluck('id'))->whereIn('status',[3,8,7])->with('getDelivery','getBranch','getUser')->get();
            }
            return view('restaurant::orders.delivery_location',compact('branches','selected_branch','deliverys','in_delivery_orders'));
        }else{
            return view('errors.401');
        }
    }
    
    public function delivery_routes(Request $request)
    {
        if(Auth::guard('admin')->user()->can('delivery_routes_show')){
            $branches = Branch::all();
            $selected_branch = null;
            if($request->branch_id != null && $request->branch_id != ''){
                $selected_branch = Branch::find($request->branch_id);
            }
            $deliverys = Delivery::where('active',1)->select('id','name','latitude','longitude','phone','alive','branch_id')->get();
            $deliveryss = $deliverys->groupBy('branch_id');

            $selected_delivery = null;
            $delivery_track = null;
            $orders = [];   
            if($request->delivery_id != null && $request->delivery_id != ''){
                $selected_delivery = Delivery::where('active',1)->where('id',$request->delivery_id)->select('id','name','latitude','longitude','phone','alive','branch_id')->first();
                if($request->date != null && $request->date != ''){
                     $delivery_track = DeliveryTrack::where('delivery_id',$selected_delivery->id)->where('created_at','like','%'.$request->date.'%')->select('latitude','longitude','created_at')->orderBy('id')->get();
                }
                 $orders = Order::where('delivery_id',$selected_delivery->id)->where('created_at','like','%'.$request->date.'%')->with('getDelivery','getBranch','getUser')->get();
            }
            return view('restaurant::orders.delivery_routes',compact('orders','branches','deliverys','deliveryss','selected_delivery','delivery_track','selected_branch'));
        }else{
            return view('errors.401');
        }
    }
    
    public function delivery_report(Request $request)
    {
        if(Auth::guard('admin')->user()->can('delivery_report_show')){
            $branches = Branch::all();
            
            $ordersQuery = Order::whereNotNull('delivery_id')->select('delivery_id','status',DB::raw('count(status) as status_count'),DB::raw('sum(net_price) as total_orders,AVG(delivery_period) as avg_delivery_period'));
            if($request->date_from != '' && $request->date_from != null && $request->date_to != '' && $request->date_to != null){
                $date_to = date('Y-m-d',strtotime($request->date_to.' +1 days'));
                $ordersQuery->whereBetween('created_at',[$request->date_from,$date_to]);
            }else{
                $ordersQuery->where('created_at','like','%'.date('Y-m-d').'%');
            }
            
            if($request->branch_id != '' && $request->branch_id != null){
                $ordersQuery->where('branch_id',$request->branch_id);
            }
            $orders = $ordersQuery->groupBy('delivery_id','status')->with('getDelivery')->get()->groupBy('delivery_id');
            //dd($orders);
            return view('restaurant::orders.delivery_report',compact('orders','branches'));
        }else{
            return view('errors.401');
        }
    }
    
    public function meals_report(OrderMealDataTable $dataTable)
    {
        if(Auth::guard('admin')->user()->can('meals_report_show')){
            $branches = Branch::all();
            $menus = MenuSection::all();
            
            return $dataTable->render('restaurant::orders.meals_report',compact('branches','menus'));
        }else{
            return view('errors.401');
        }
    }
    
    public function index(OrderDataTable $dataTable)
    {
        if(Auth::guard('admin')->user()->can('orders_show')){
            $branches = Branch::all();
            $payment_methods = PaymentMethod::all();
            $coupons = Coupon::all();
            $status = Order::$status;
            $delivery = Delivery::all();
            
            return $dataTable->render('restaurant::orders.index',compact('branches','payment_methods','coupons','status','delivery'));
        }else{
            return view('errors.401');
        }
    }
    
    public function wallet_discount(Request $request)
    {
        $cart = null;
        if(session()->has('session_user')){
            $cart = Cart::where('session_user',session()->get('session_user'))->where('saved',0)->withCount('getCartMeals')->first();
        }
        
        if($cart != null){
            
            $user = User::find($request->user_id);
            $user->getBalance();
            
            if($request->wallet_discount_status && $user->total_balance > 0 && !($cart->wallet_discount != null && $cart->wallet_discount != '' && $cart->wallet_discount > 0)){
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
            }else{
                $cart->wallet_discount = 0;
                $cart->save();
            
                $cart->calculateTotal();
            }
        }
    }
    
    public function search_users(Request $request)
    {
        $user = User::where('mobile',$request->phone_number)->first();
        $user->getBalance();
        $areas = Area::where('status',1)->where('branch_id',$request->branch_id)->get();
        $user_addresses = [];
        if($user != null && $user != ''){
            $user_addresses = Address::where('user_id',$user->id)->with('getArea')->get();
        }
        
        $html = view('restaurant::orders.user_addresses',compact('user','user_addresses','areas'))->render();
        
        return response()->json(['find_user' => true,'html' => $html]);
        
    }
    
    public function save_cart(Request $request)
    {
        $cart = Cart::find($request->cart_id);
        
        if($cart != null && $cart != ''){
            $cart->saved = 1;
            $cart->save();
        }
    }
    
    public function get_cart(Request $request)
    {
        $cart = null;
        $order_type = $request->order_type;
        $current_branch = Branch::findOrFail($request->branch_id);
        if(session()->has('session_user')){
            if($order_type == 'dine_in' && $request->table_id != null && $request->table_id != ''){
                $cart = Cart::where('session_user',session()->get('session_user'))->where('table_id',$request->table_id)->where('saved',1)->withCount('getCartMeals')->first();
            }
            
            if(! ($cart != null)){
                $cart = Cart::where('session_user',session()->get('session_user'))->where('saved',0)->withCount('getCartMeals')->first();
            }
        }
        
        if($cart != null){
            //dd($cart,$request->all());
            $cart->table_id = ($request->table_id != null && $request->table_id != '')?$request->table_id:null;
            $cart->save();
            
            if(! ($request->order_type != null && $request->order_type != '')){
                $order_type = $cart->order_type;
            }
            if($current_branch->id != $cart->branch_id){
                $cart->branch_id = $current_branch->id;
                $cart->order_type = $request->order_type;
                $cart->save();
                
                $this->checkCartMeals($cart,$current_branch);
            }
            
            if($request->order_type != null && $request->order_type != '' && $cart->order_type != $request->order_type){
                $cart->order_type = $request->order_type;
                $cart->save();
                
                $cart->calculateTotal();
            }
            
            if($cart->order_type == 'delivery'){
                if($request->has('area_id') && $request->area_id != null && $request->area_id != ''){
                    $area = Area::find($request->area_id);
                    $delivery_cost = ($area->delivery_cost != null && $area->delivery_cost != '')?$area->delivery_cost:0;
                }elseif($request->has('user_address') && $request->user_address != null && $request->user_address != ''){
                    $user_address = Address::with('getArea')->find($request->user_address);
                    $delivery_cost = ($user_address->getArea != null && $user_address->getArea->delivery_cost != null && $user_address->getArea->delivery_cost != '')?$user_address->getArea->delivery_cost:0;
                }else{
                    $delivery_cost = ($current_branch->delivery_cost != null && $current_branch->delivery_cost != '')?$current_branch->delivery_cost:0;
                }
            }else{
                $delivery_cost = 0;
            }
            
            if($delivery_cost != $cart->delivery_cost){
                $cart->delivery_cost = $delivery_cost;
                $cart->save();
                
                $cart->calculateTotal();
            }
        }
        
        return response()->json(['html' => view('restaurant::orders.cart',compact('cart','order_type'))->render()]);
    }
    
    public function create(Request $request)
    {
        $current_branch = null;
        if($request->has('branch_id') && $request->branch_id != null && $request->branch_id != ''){
            $current_branch = Branch::findOrFail($request->branch_id);
        }
        $branches = Branch::all();
        $menu_sections = [];
        $meals = [];
        $cart = null;
        $tables = [];
        
        $order = Order::with('getUser','getUserAddress','getPaymentMethod','getOrderMeals','getOrderMeals.getOrderMealChoices','getOrderMeals.getMeal','getOrderMeals.getOrderMealChoices.getSubChoice')->findOrFail(14);
        
        if($current_branch != null && Auth::guard('admin')->user()->hasFinanceBox()){
            $checkunavaliablemeal = DB::table('unavailable_meals_branches')->where('branch_id',$current_branch->id)->pluck('meal_id');
            $menu_sections = MenuSection::select('id','title_en','title_ar')->where('status',1)->orderBy('order_by')->get();
            $meals = Meal::where('status',1)->whereNotIn('id',$checkunavaliablemeal)->orderBy('order_by')->with('getMealSizes','getMealPrices')->get();
            $tables = Table::where('branch_id',$current_branch->id)->where('status',1)->get();
            
            foreach($meals as $key => $meal){
                $meals[$key]['mealPrice'] = $meal->getMealBranchPrice($current_branch->id);
            }
            $meals = $meals->groupBy('menu_section_id');
            
            if(session()->has('session_user')){
                $cart = Cart::where('session_user',session()->get('session_user'))->where('saved',0)->withCount('getCartMeals')->first();
            }
        }
        return view('restaurant::orders.create',compact('menu_sections','meals','current_branch','branches','cart','order','tables'));
    }
    
    public function store(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        //dd($request->all());
        $cart = Cart::where('id',$request->cart_id)->first();
        //dd($cart);
        if($cart != null && $cart != '' && $cart->getCartMeals != null && count($cart->getCartMeals) > 0){
            $order_data = collect($cart->toArray())->except(['id','session_user','special_requests','created_at','updated_at','vat','service_charge'])->toArray();
            
            if($request->order_type == 'delivery'){
                if($request->user_id != null && $request->user_id != ''){
                    if($request->user_address_id != null && $request->user_address_id != ''){
                        // complete order
                        $order_data['user_id'] = $request->user_id;
                        $order_data['user_address_id'] = $request->user_address_id;
                    }elseif($request->area_id != null && $request->area_id != '' && $request->street != null && $request->street != ''){
                        // new address
                        $address_data = $request->only(['area_id','street','phone','building_number','floor_number','apartment_number','special_sign']);
                        $address_data['user_id'] = $request->user_id;
                        $address_data['main_phone'] = $request->phone_number;
                        $new_address = Address::create($address_data);
                        
                        $order_data['user_address_id'] = $new_address->id;
                        $order_data['user_id'] = $request->user_id;
                        
                    }else{
                        // return error
                        return response()->json(['error_msg' => trans('admin.please_select_address_add_new_address')],500);
                    }
                }else{
                    if($request->phone_number != null && $request->phone_number != '' && $request->user_name != null && $request->user_name != ''){
                        if($request->area_id != null && $request->area_id != '' && $request->street != null && $request->street != ''){
                            // new user and new address
                            $new_user = new User;
                            $new_user->name = $request->user_name;
                            $new_user->mobile = $request->phone_number;
                            $new_user->password = Hash::make('123456789');
                            $new_user->save();
                            
                            $address_data = $request->only(['area_id','street','phone','building_number','floor_number','apartment_number','special_sign']);
                            $address_data['user_id'] = $new_user->id;
                            $address_data['main_phone'] = $request->phone_number;
                            $new_address = Address::create($address_data);
                            
                            $order_data['user_address_id'] = $new_address->id;
                            $order_data['user_id'] = $new_user->id;
                        }else{
                            // return error
                            return response()->json(['error_msg' => trans('admin.please_add_address')],500);
                        }
                    }else{
                        // return error
                        return response()->json(['error_msg' => trans('admin.please_insert_phone_number_user_name')],500);
                    }
                }
            }
            
            $order_data['payment_method_id'] = $request->payment_method_id;
            $order_data['comment'] = $request->special_requests;
            $order_data['status'] = 1;
            $order_data['accepted_admin_id'] = $admin->id;
            $order_data['send_from'] = 'admin';
            $order_data['is_preorder'] = 0;
            $order_data['order_type'] = $request->order_type;
            
            $new_order = Order::create($order_data);
            
            if($new_order->user_id != null && $new_order->user_id != ''){
                $setting = Setting::first();
                $user = User::find($new_order->user_id);

                if($new_order->wallet_discount > 0 && $user->balance >= $new_order->wallet_discount && $setting->point_value != null && $setting->point_value != '' && $setting->point_value > 0){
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
                    $user->new_user = 0;
                    $user->save();
                }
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
            
            Cart::where('id',$request->cart_id)->delete();
            
            $financial_box = $admin->hasFinanceBox();
            if($new_order->payment_method_id == 1 && $financial_box != null){
                $financial_box->balance += $new_order->net_price;
                $financial_box->save();
                
                $new_financial_operation = FinancialOperation::create([
                    'operation_id' => $new_order->id,
                    'operation_type' => 'order',
                    'type' => 'income',
                    'payment_type' => 'cash',
                    'value' => $new_order->net_price,
                    'balance' => $financial_box->balance,
                    'admin_id' => $admin->id,
                    'financal_box_id' => $financial_box->id
                ]);
            }
            
        }else{
            
        }
        return response()->json(['message' => 'success','order_id' => $new_order->id],200);
        //return redirect()->route('admin.orders');
    }
    
    public function print_invoice($order_id)
    {
        $order = Order::with('getUser','getUserAddress','getPaymentMethod','getOrderMeals','getOrderMeals.getOrderMealChoices','getOrderMeals.getMeal','getOrderMeals.getOrderMealChoices.getSubChoice')->findOrFail($order_id);
        if($order != null){
            $html = view('restaurant::orders.invoice',compact('order'))->render();
            
            return response()->json(['html' => $html]);
        }else{
            
        }
    }
    
    public function show($order_id)
    {
        if(Auth::guard('admin')->user()->can('orders_edit')){
            
            $order = Order::with('getOrderStatus','getUser','getUserAddress','getPaymentMethod','getOrderMeals','getOrderMeals.getOrderMealChoices','getOrderMeals.getMeal','getOrderMeals.getOrderMealChoices.getSubChoice')->findOrFail($order_id);
            $status = Order::$status;
            $delivery = Delivery::where('active',1)->where('branch_id',$order->branch_id)->get();
            return view('restaurant::orders.show',compact('order','status','delivery'));
        }else{
            return view('errors.401');
        }
    }
    
    public function update_order_status($order_id,Request $request)
    {
        $order = Order::findOrFail($order_id);
        
        if($order->status != $request->status){
            $order_status_change = OrderStatus::create([
                'order_id' => $order->id,
                'old_status' => $order->status,
                'new_status' => $request->status,
                'admin_id' => Auth::guard('admin')->user()->id,
            ]);
        }
        
        /*if($request->status == 1){
            $order->accepted_admin_id = Auth::guard('admin')->user()->id;
        }*/
        if($request->status == 2){
            $order->refusing_reason = $request->refusing_reason;
        }
        if($request->status == 3){
            $order->delivery_id = $request->delivery_id;
        }
        if($order->status == 7 && $request->status == 4){
            $setting = Setting::first();
            
            if($setting->point_perc != null && $setting->point_perc != '' && $setting->point_perc > 0 && $setting->point_value != null && $setting->point_value != '' && $setting->point_value > 0){
                $user = User::find($order->user_id);
                if($user != null && $user != ''){
                    $balance =  ($order->net_price * $setting->point_perc);
                    $user->balance += $balance;
                    $user->save();
                    
                    $order->earned_points = ($balance / $setting->point_value);
                    $order->save();
                    
                    $wallet_transaction = WalletTransactions::create([
                        'user_id' => $user->id,
                        'balance' => $balance,
                        'status' => 'won',
                        'order_id' => $order->id,
                        'points' => ($balance / $setting->point_value)
                    ]);
                }
            }
        }
        
        $order->status = $request->status;
        $order->save();
        
        return redirect()->route('admin.orders');
    }
}