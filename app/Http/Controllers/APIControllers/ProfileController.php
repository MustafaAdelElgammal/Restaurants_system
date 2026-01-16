<?php

namespace App\Http\Controllers\APIControllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Modules\Restaurant\Entities\Branch;
use Modules\Admin\Entities\Area;
use Modules\Admin\Entities\Package;
use Modules\Restaurant\Entities\MenuSection;
use Modules\Restaurant\Entities\Meal;
use Modules\Restaurant\Entities\Order;
use Modules\Restaurant\Entities\Address;
use Modules\Restaurant\Entities\Cart;
use Modules\Restaurant\Entities\CartMeal;
use Modules\Restaurant\Entities\MealSize;
use Modules\Restaurant\Entities\Size;
use Modules\Restaurant\Entities\WalletTransactions;
use Modules\Admin\Entities\Setting;
use Modules\Restaurant\Entities\BranchDeliveryPlace;
use DB;
use Mail;
use App\Traits\StoreImageTrait;
use App\Traits\WebsiteTrait;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use App\Mail\ResetPassword as ResetPasswordMail;
use App\Http\Resources\User as UserResource;
use App\Http\Resources\WalletTransactions as WalletTransactionsResource;
use App\Http\Resources\HomeMeal as HomeMealResource;
use App\Http\Resources\Meal as MealResource;
use App\Http\Resources\Menu as MenuResource;
use App\Http\Resources\HomeMenu as HomeMenuResource;
use App\Http\Resources\Address as AddressResource;
use App\Http\Resources\Order as OrderResource;
use App\Http\Resources\Cart as CartResource;
use App\Http\Resources\Package as PackageResource;


class ProfileController extends Controller
{
    use WebsiteTrait;
    use StoreImageTrait;
    public function __construct(){
        $this->middleware('auth:api')->except('checkLocation','get_package');
        $this->content = array();
    }
    public function get_package(Request $request){
        try{
            $package = Package::where('status',1)->first();

            $this->content['package'] = new PackageResource($package);
            $this->content['message'] = 'success';
            $status = 200;
        }
        catch(Exception $e){
           $this->content['message'] = "server error ".$e;
           $status = 200;
        }
        return response()->json($this->content, $status);
    }
    public function get_profile(Request $request){
        try{
            $user = auth()->user();
            
            $Setting = Setting::find(1);
            $WalletTransactions = WalletTransactions::where('user_id',$user->id)->get();
            $this->content['phone'] = $Setting->phone1;
            $this->content['point_value'] = $Setting->point_value;
            $this->content['user'] = new UserResource($user);
            // $this->content['WalletTransactions'] = new WalletTransactionsResource($WalletTransactions);
            $this->content['WalletTransactions'] = WalletTransactionsResource::collection($WalletTransactions);
            $this->content['message'] = 'success';
            $status = 200;
            
        }catch(Exception $e){
           $this->content['message'] = "server error ".$e;
           $status = 200;
        }
        return response()->json($this->content, $status);
    }
    
    public function show_order($id,Request $request)
    {
        try{
            $user = auth()->user();
            $order = Order::with('getPaymentMethod','getUserAddress','getBranch','getOrderMeals','getOrderMeals.getMeal','getOrderMeals.getMealSize','getOrderMeals.getOrderMealChoices')->find($id);
            
            $this->content['order'] = new OrderResource($order);
            $this->content['message'] = 'success';
            $status = 200;
        }
        catch(Exception $e){
           $this->content['message'] = "server error ".$e;
           $status = 200;
        }
        return response()->json($this->content, $status);
    }
    
    public function my_orders(Request $request)
    {
        try{
            $user = auth()->user();
            
            if($request->has('type') && $request->type == 1){
                $orders = Order::whereIn('status',[0,1,3,7,8])->where('user_id',$user->id)->orderBy('id','desc')
                    ->with('getPaymentMethod','getUserAddress','getBranch','getOrderMeals','getOrderMeals.getMeal','getOrderMeals.getMealSize','getOrderMeals.getOrderMealChoices')
                    ->get();
            }else{
                $orders = Order::whereIn('status',[2,4,5,6])->where('user_id',$user->id)->orderBy('id','desc')
                ->with('getPaymentMethod','getUserAddress','getBranch','getOrderMeals','getOrderMeals.getMeal','getOrderMeals.getMealSize','getOrderMeals.getOrderMealChoices')
                ->get();
            }
            
            $this->content['orders'] = OrderResource::collection($orders);
            $this->content['message'] = 'success';
            $status = 200;
        }
        catch(Exception $e){
           $this->content['message'] = "server error ".$e;
           $status = 200;
        }
        return response()->json($this->content, $status);
    }
    
    public function delete_address(Request $request)
    {
        try{
            $user = auth()->user();
            $address = Address::find($request->id);
            $address->delete();
            $this->content['message'] = 'address deleted successfully';
            $status = 200;
        }
        catch(Exception $e){
           $this->content['message'] = "server error ".$e;
           $status = 200;
        }
        return response()->json($this->content, $status);
    }
    
    public function show_address($id,Request $request)
    {
        try{
            $user = auth()->user();
            $address = Address::find($id);
            
            $this->content['address'] = new AddressResource($address);
            $status = 200;
        }
        catch(Exception $e){
            $this->content['message'] = "server error ".$e;
            $status = 200;
        }
        return response()->json($this->content, $status);
    }
    
    public function update_address(Request $request)
    {
        try{
            $user = auth()->user();
            $address = Address::find($request->id);
            
            $validator = Validator::make($request->all(), [
                'area_id' => 'required',
                'street' => 'required',
                'main_phone' => 'required',
                'phone' => 'required',
                'building_number' => 'nullable',
                'floor_number' => 'nullable',
                'apartment_number' => 'nullable',
                'special_sign' => 'nullable',
                'extra_info' => 'nullable',
                'latitude' => 'required',
                'longitude' => 'required',
            ]);
    
            if($validator->fails()) {
                $this->content['message'] = 'data updated failed';
                $this->content['errors'] = $validator->errors()->toArray();
            }else{
                $address_data = $request->except('_token','id');
                //dd($address_data);
                $address->update($address_data);
                $this->content['message'] = 'address added successfully';
            }
            $status = 200;
        }
        catch(Exception $e){
           $this->content['message'] = "server error ".$e;
           $status = 200;
        }
        return response()->json($this->content, $status);
    }
    
    public function create_address(Request $request)
    {
        try{
            $user = auth()->user();
            
            $validator = Validator::make($request->all(), [
                'area_id' => 'required',
                'street' => 'required',
                'main_phone' => 'required',
                'phone' => 'required',
                'building_number' => 'nullable',
                'floor_number' => 'nullable',
                'apartment_number' => 'nullable',
                'special_sign' => 'nullable',
                'extra_info' => 'nullable',
                'latitude' => 'required',
                'longitude' => 'required',
            ]);
    
            if($validator->fails()) {
                $this->content['message'] = 'data updated failed';
                $this->content['errors'] = $validator->errors()->toArray();
            }else{
                $address_data = $request->except('_token');
                $address_data['user_id'] = $user->id;
                //dd($address_data);
                $address = Address::create($address_data);
                $this->content['message'] = 'address added successfully';
            }
            $status = 200;
        }
        catch(Exception $e){
           $this->content['message'] = "server error ".$e;
           $status = 200;
        }
        return response()->json($this->content, $status);
    }
    
    public function my_addresses(Request $request)
    {
        try{
            $user = auth()->user();
            $addresses = Address::where('user_id',$user->id)->orderBy('id','desc')->with('getArea')->get();
            
            $this->content['addresses'] = AddressResource::collection($addresses);
            $status = 200;
        }
        catch(Exception $e){
           $this->content['message'] = "server error ".$e;
           $status = 200;
        }
        return response()->json($this->content, $status);
    }
    
    public function change_password(Request $request)
    {
        try{
            $user = auth()->user();
            
            $validator = Validator::make($request->all(), [
                'current_password' => ['required', 'string'],
                'password' => ['required', 'string', 'min:8'],
            ]);
    
            if($validator->fails()) {
                $this->content['message'] = 'data updated failed';
                $this->content['errors'] = $validator->errors()->toArray();
            }else{
                
                if(Hash::check($request->current_password, $user->password)){
                    //dd();
                    $user = $user->update([
                        'password' => Hash::make($request->password)
                    ]);
                    $this->content['message'] = 'data updated successfully';
                    
                }else{
                    $this->content['message'] = 'current password does not match';
                }
            }
            $status = 200;
        }
        catch(Exception $e){
           $this->content['message'] = "server error ".$e;
           $status = 200;
        }
        return response()->json($this->content, $status);
    }
    
    public function edit_profile(Request $request)
    {
        try{
            $user = auth()->user();
            
            $validator = Validator::make($request->all(), [
                'name' => 'required',
                'email' => 'required|string|email|max:255|unique:users,email,'.$user->id,
                'mobile' => 'required|max:15|unique:users,mobile,'.$user->id,
                'image' => 'nullable|file',
            ]);
    
            if($validator->fails()) {
                $this->content['message'] = 'data updated failed';
                $this->content['errors'] = $validator->errors()->toArray();
            }else{
                
                $data = $request->except(['image']);
                $data['image'] = $this->verifyAndUpdateImage($user->image,$request,"image",'public/uploads/users/source','public/uploads/users/resize200','public/uploads/users/resize800');
        
                $user->update($data);
                $this->content['message'] = 'profile data updated successfully';
            }
            $this->content['user'] = new UserResource($user);
            $status = 200;
        }
        catch(Exception $e){
           $this->content['message'] = "server error ".$e;
           $status = 200;
        }
        return response()->json($this->content, $status);
    }
    
    public function checkLocation(Request $request)
    {
        $rules = array(
            'lat' => 'required',
            'lng' => 'required',
        );
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()){
            $errors = $validator->errors()->toArray();
            // return _api_json('', ['message' => $errors], 200);
            return response()->json([
                            'status' => false,
                            'message' => $errors,
                            'data' => $data,
                        ]);
        }else{
            
            try {
                //dd($user,$request->all());
                $lat = $request->input('lat');
                $lng = $request->input('lng');
                $area = \DB::table('areas')->where('status',1)
                            ->whereRaw('ST_Contains(polygon, ST_GeomFromText(?, 4326))', ["POINT($lng $lat)"])->first();
                            
                $data = array();
                if($area != null && $area != ''){
                    
                    $area_id = $area->id;
                    $Branch = Branch::find($area->branch_id);
                    
                    // $delivery_place = BranchDeliveryPlace::where('area_id',$area_id)->first();
                    // dd( $area, $delivery_place);
                    if($area){
                        
                        $data["current_area"] = $area->id.'';
                        $data["current_area_name_en"] = $area->name_en.'';
                        $data["current_area_name_ar"] = $area->name_ar.'';
                        $data["current_delivery_time"] = $area->delivery_time.'';
                        $data["current_delivery_cost"] = $area->delivery_cost.'';
                        $data["current_resturant_branch"] = $area->branch_id.'';
                        if($Branch){
                            $data["current_resturant_branch_ar"] = $Branch->title_ar.'';
                            $data["current_resturant_branch_en"] = $Branch->title_en.'';
                            $data["current_resturant_branch_open_time"] = $Branch->open_time.'';
                            $data["current_resturant_branch_close_time"] = $Branch->close_time.'';
                        }
                        $data["delivery_status"] = '1';
                        
                        $user = auth('api')->user();
                        $cart=null;
                        if($user){
            
                            // $user = auth()->user();
                            $cart = Cart::where('user_id',$user->id)->with('getCartMeals','getCartMeals.getMeal')->latest()->first();
                        }
                        elseif($request->device_id != null){
                            $cart = Cart::where('session_user',$request->device_id)->with('getCartMeals','getCartMeals.getMeal')->latest()->first();
                            
                        }else{
                            
                        }
                        if($cart != null && $cart != ''){
                            $cart->branch_id = $Branch->id;
                            // $cart->pickup_status = 0;
                            $cart->order_type = "delivery";
                            $cart->delivery_cost = ($area->delivery_cost != null && $area->delivery_cost != '')?$area->delivery_cost:0;
                            $cart->coupon = null;
                            $cart->free_delivery = 0;
                            $cart->coupon_discount = 0;
                            $cart->coupon_cost = 0;
                            $cart->save();
                            
                            $this->checkCartMeals($cart,$Branch);
                        }

                        return response()->json([
                            'status' => true,
                            'message' => 'Success',
                            'data' => $data,
                        ]);
                        // return _api_json(null, $data, 200);
                    }else{
                        $data["current_area"] = '';
                        $data["current_area_name_en"] = '';
                        $data["current_area_name_ar"] = '';
                    
                        $data["current_resturant_branch"] = '';
                        $data["current_resturant_branch_en"] = '';
                        $data["current_resturant_branch_ar"] = '';
                        $data["delivery_status"] = '0';
                        return response()->json([
                            'status' => true,
                            'message' => 'Delivery is not available for this Area',
                            'data' => $data,
                        ]);
                        // return _api_json(null, $data, 200);
                    }
                }else{
                    $data["current_area"] = '';
                    $data["current_area_name_en"] = '';
                    $data["current_area_name_ar"] = '';
                    
                    $data["current_resturant_branch"] = '';
                    $data["current_resturant_branch_en"] = '';
                    $data["current_resturant_branch_ar"] = '';
                    $data["delivery_status"] = '0';
                    // $data["message"] = 'Delivery is not available for this Area';
                    // return _api_json(null, $data, 200);
                    return response()->json([
                            'status' => true,
                            'message' => 'Delivery is not available for this Area',
                            'data' => $data,
                        ]);
                }
                
            } catch (\Exception $ex) {
                DB::rollback();
                // return _api_json('', ['message' => ], 200);
                return response()->json([
                            'status' => false,
                            'message' => $ex->getMessage() . '' . $ex->getLine(),
                            'data' => $data,
                        ]);
            }
        }
    }
    public function change_branch(Request $request){
        try{
            
            if(Auth::check()){
                $user = Auth::user();  
                $cart = Cart::where('user_id',$user->id)->first();
            }else{
                $cart = null;
            }
            $branch = Branch::find($request->branch_id);
            if($cart != null && $cart != ''){
                $cart->branch_id = $request->branch_id;
                $cart->delivery_cost = ($branch->delivery_cost != null && $branch->delivery_cost != '')?$branch->delivery_cost:0;
                $cart->coupon = null;
                $cart->order_type = "pickup";
                $cart->free_delivery = 0;
                $cart->coupon_discount = 0;
                $cart->coupon_cost = 0;
                $cart->save();
                
                $this->checkCartMeals($cart,$branch);
                
                // $cart_meals = CartMeal::where('cart_id',$cart->id)->with('getMeal')->get();
                // if($cart_meals != null && count($cart_meals) > 0){
                //     foreach($cart_meals as $cart_meal){
                //         $checkunavaliablemeal = DB::table('unavailable_meals_branches')->where('meal_id',$cart_meal->meal_id)->where('branch_id',$request->branch_id)->pluck('meal_id');
    
                //         CartMeal::where('meal_id', $cart_meal->meal_id)->whereIn('meal_id', $checkunavaliablemeal)->delete();
                        
                //         if($cart_meal->size_id != null && $cart_meal->size_id != ''){
                //             $meal_size = MealSize::find($cart_meal->size_id);
                //             $meal_size_price = $cart_meal->getMeal->getMealPrices->where('branch_id',$request->branch_id)->where('size_id',$meal_size->size_id)->first();
                //             $discount_price = $cart_meal->getMeal->getofferPrice($request->branch_id,$meal_size_price->price);
                //             $meal_size_discount_price = number_format(($meal_size_price->price - $discount_price),2);
                //             //$meal_size_price = $cart_meal->getMeal->getMealSizePrice($meal_size->size_id);
                            
                //             $cart_meal->price = ($discount_price > 0)?$meal_size_discount_price:$meal_size_price->price;
                //             $cart_meal->primary_price = $cart_meal->price + $cart_meal->sub_choices_price;
                //             $cart_meal->total_price = ($cart_meal->price + $cart_meal->sub_choices_price) * $cart_meal->quantity;
                //             $cart_meal->save();
                //         }else{
                //             $meal_price = $cart_meal->getMeal->getMealPrices->where('branch_id',$request->branch_id)->first();
                //             $discount_price = $cart_meal->getMeal->getofferPrice($request->branch_id,$meal_price->price);
                //             $meal_discount_price = number_format(($meal_price->price - $discount_price),2);
                //             $price = (($discount_price > 0)?$meal_discount_price:$meal_price->price);
                            
                //             $cart_meal->price = $price;
                //             $cart_meal->primary_price = $cart_meal->price + $cart_meal->sub_choices_price;
                //             $cart_meal->total_price = ($cart_meal->price + $cart_meal->sub_choices_price) * $cart_meal->quantity;
                //             $cart_meal->save();
                //         }
                //     }
                // }
                
                // $cart->calculateTotal();
            }
            $this->content['message'] = 'success';
            $this->content['branch_id'] = $request->branch_id;
            $this->content['cart'] = new CartResource($cart);
            $status = 200;
        }
        catch(Exception $e){
           $this->content['message'] = "server error ".$e;
           $status = 200;
        }
        return response()->json($this->content, $status);
        
    }
}