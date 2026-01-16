<?php

namespace App\Http\Controllers\DeliveryAPIController;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Restaurant\Entities\Order;
use Modules\Restaurant\Entities\OrderStatus;
use Modules\Restaurant\Entities\DeliveryBalanceOperation;
use DB;
use Mail;
use App\Traits\StoreImageTrait;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use App\Mail\ResetPassword as ResetPasswordMail;
use App\Http\Resources\Order as OrderResource;
use Modules\Restaurant\Entities\PaymentMethod;
use App\Http\Resources\PaymentMethod as PaymentMethodResource;

class OrderController extends Controller
{
    
    use StoreImageTrait;
    
    public function __construct(){
        $this->middleware('auth:delivery');
        $this->content = array();
    }
    
    public function payment_methods(Request $request)
    {
        try{
            if($request->header('lang') == 'ar'){
                $lang = 'ar';
            }else{
                $lang = 'en';
            }
            $payment_methods = PaymentMethod::where('status',1)->get();
            
            $this->content['payment_methods'] = PaymentMethodResource::collection($payment_methods);
            $status = 200;
        }
        catch(Exception $e){
           $this->content['message'] = "server error ".$e;
           $status = 200;
        }
        return response()->json($this->content, $status);
        
    }
    
    public function update_order(Request $request)
    {
        try{
            $delivery = auth()->user();
            $order = Order::where('id',$request->order_id)->where('delivery_id',$delivery->id)->with('getBranch','getPaymentMethod','getUserAddress','getUser','getOrderMeals','getOrderMeals.getMeal','getOrderMeals.getMealSize','getOrderMeals.getOrderMealChoices')->first();
            if($order != null && $order != ''){
                if($order->status != $request->status){
                    if($request->status == 4 && $order->status == 7){
                        
                        $order->was_deliverd_time = date('Y-m-d H:i:s');
                        if($order->deliverd_to_delivery_time != null && $order->deliverd_to_delivery_time != ''){
                            $date1 = strtotime($order->deliverd_to_delivery_time); 
                            $date2 = strtotime($order->was_deliverd_time); 
                             
                            $diff = abs($date2 - $date1); 
                            $years = floor($diff / (365*60*60*24)); 
                            $months = floor(($diff - $years * 365*60*60*24) / (30*60*60*24)); 
                            $days = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24)/ (60*60*24));
                         
                            $hours = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24 - $days*60*60*24) / (60*60)); 
                            $minutes = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24 - $days*60*60*24 - $hours*60*60)/ 60);
                            //dd($diff,$minutes);
                            $order->delivery_period = $minutes;
                        }
                        
                        $balance_operation = DeliveryBalanceOperation::create([
                            'delivery_id' => $delivery->id ,
                            'amount' => $order->net_price,
                            'causer' => 'order',
                            'status' => 'income',
                            'causer_id' => $order->id,
                            'balance' => $delivery->balance,
                        ]);
                        $delivery->balance += $order->net_price;
                        $delivery->save();
                        
                    }
                    
                    $order_status_change = OrderStatus::create([
                        'order_id' => $order->id,
                        'old_status' => $order->status,
                        'new_status' => $request->status,
                        'delivery_id' => $delivery->id,
                        //'admin_id' => Auth::guard('admin')->user()->id,
                    ]);
                    
                    if($request->status == 5){
                        $order->refusing_reason = $request->refusing_reason;
                        $order->photo = $this->verifyAndUpdateFile($order->photo,$request,'photo','public/uploads/orders/refused');
                    }
                    if($request->status == 8 && $order->status == 3){
                        $order->deliverd_to_delivery_time = date('Y-m-d H:i:s');
                    }
                    $order->status = $request->status;
                    $order->save();
                }
                    
                
                $this->content['order'] = new OrderResource($order);
                $this->content['message'] = 'success';
            }else{
                $this->content['order'] = null;
                $this->content['message'] = 'order not found';
            }
            $status = 200;
        }
        catch(Exception $e){
           $this->content['message'] = "server error ".$e;
           $status = 200;
        }
        return response()->json($this->content, $status);
    }
    
    public function show_order($id,Request $request)
    {
        try{
            $delivery = auth()->user();
            $order = Order::with('getPaymentMethod','getUserAddress','getBranch','getOrderMeals','getUser','getOrderMeals.getMeal','getOrderMeals.getMealSize','getOrderMeals.getOrderMealChoices')
                ->where('delivery_id',$delivery->id)->where('id',$id)->first();
            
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
    
    public function new_orders()
    {
        try{
            $delivery = auth()->user();
            
            $orders = Order::where('delivery_id',$delivery->id)->where('status',[3,7,8])
                ->orderBy('id','desc')
                ->with('getPaymentMethod','getUserAddress','getBranch','getOrderMeals','getUser','getOrderMeals.getMeal','getOrderMeals.getMealSize','getOrderMeals.getOrderMealChoices')
                ->get();
            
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
    
    public function my_orders(Request $request)
    {
        try{
            $delivery = auth()->guard('delivery')->user();
            
            $ordersQuery = Order::where('delivery_id',$delivery->id);
            
            if($request->date_from != '' && $request->date_from != null){
                $ordersQuery->where('created_at','>=',$request->date_from);
            }
            
            if($request->date_to != '' && $request->date_to != null){
                $date_to = date('Y-m-d',strtotime($request->date_to.' +1 days'));
                $ordersQuery->where('created_at','<',$date_to);
            }
            
            if($request->status != '' && $request->status != null){
                $ordersQuery->where('status',$request->status);
            }
            
            if($request->payment_method_id != '' && $request->payment_method_id != null){
                $ordersQuery->where('payment_method_id',$request->payment_method_id);
            }
            $orders = $ordersQuery->orderBy('id','desc')
                ->with('getPaymentMethod','getUserAddress','getBranch','getOrderMeals','getUser','getOrderMeals.getMeal','getOrderMeals.getMealSize','getOrderMeals.getOrderMealChoices')
                ->forPage($request->page)->get();
            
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
    
}