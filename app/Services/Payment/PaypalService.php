<?php

namespace App\Services\Payment;

use Illuminate\Support\Facades\Http;
use App\Models\Order;
use App\Models\Cart;
use App\Models\Setting;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class PaybalService
{
    protected $baseUrl = "https://accept.paymob.com/api";
    protected $client_id;
    protected $client_secret;
    protected $base_url;

    public function __construct()
    {
        $this->client_id = config('services.PayPal.client_id');
        $this->client_secret = config('services.PayPal.client_secret');
        $this->base_url = config('services.PayPal.base_url');
    }
    public function paypal_update_token()
    {
        $auth = $this->paypalGenerateAccessToken();
        $setting = Setting::first();
        
        if(isset($auth['access_token']) && $auth['access_token'] != null && $auth['access_token'] != ''){
            $access_token = $auth['access_token'];
            
            $setting->paypal_access_token = $access_token;
            $setting->save();
        }
    }
    public function paypalGenerateAccessToken()
    {
        $auth = base64_encode((Config('services.PayPal.client_id').':'.Config('services.PayPal.client_secret')));
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => Config('services.PayPal.base_url').'/v1/oauth2/token',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => 'grant_type=client_credentials',
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/x-www-form-urlencoded',
                'Authorization: Basic '.$auth,
          ),
        ));
        
        $response = curl_exec($curl);
        
        curl_close($curl);
        
        $result = json_decode($response,true);
        // dd($result);
        return $result;
    }
    
    public function paypal_check_status()
    {
        $orders = Order::where('payment_id',18)->whereNotNull('reference_number')->where('status','Pending')->get();
        //dd($orders);
        if($orders != null && count($orders) > 0){
            foreach($orders as $order){
                $curl = curl_init();

                curl_setopt_array($curl, array(
                  CURLOPT_URL => Config('services.PayPal.base_url').'/v2/checkout/orders/'.$order->reference_number,
                  CURLOPT_RETURNTRANSFER => true,
                  CURLOPT_ENCODING => '',
                  CURLOPT_MAXREDIRS => 10,
                  CURLOPT_TIMEOUT => 0,
                  CURLOPT_FOLLOWLOCATION => true,
                  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                  CURLOPT_CUSTOMREQUEST => 'GET',
                  CURLOPT_HTTPHEADER => array(
                    'Authorization: Bearer '.$setting->paypal_access_token
                  ),
                ));
                
                $response = curl_exec($curl);
                
                curl_close($curl);
                
                $result = json_decode($response,true);
                if(isset($result['id']) && isset($result['status'])){
                    if($result['status'] == 'COMPLETED'){
                        $order->status = 'Paid';
                        $order->save();
                    }else{
                        
                    }
                }else{
                    
                }
                //dd($result);
            }
        }
    }
    
    public function paypal_callback(Request $request)
    {
        // dd($request->all(),Auth::user());
        $user = Auth::user();
        Cart::where('user_id',$user->id)->delete();

        if($request->has('token') && $request->token != null && $request->token != ''){
            $order = Order::where('payment_id',18)->where('user_id',$user->id)->where('reference_number',$request->token)->first();
            // dd($order);
            if($order != null && $order != ''){
                
                $access_token = $setting->paypal_access_token;
                
                $curl = curl_init();
                curl_setopt_array($curl, array(
                  CURLOPT_URL => Config('services.PayPal.base_url').'/v2/checkout/orders/'.$order->reference_number.'/capture',
                  CURLOPT_RETURNTRANSFER => true,
                  CURLOPT_ENCODING => '',
                  CURLOPT_MAXREDIRS => 10,
                  CURLOPT_TIMEOUT => 5,
                  CURLOPT_FOLLOWLOCATION => true,
                  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                  CURLOPT_CUSTOMREQUEST => 'POST',
                  CURLOPT_HTTPHEADER => array(
                    'Content-Type: application/json',
                    'Prefer: return=representation',
                    'Authorization: Bearer '.$access_token
                  ),
                ));
                
                $response = curl_exec($curl);
                
                curl_close($curl);
                
                $result = json_decode($response,true);
                if(isset($result['id']) && isset($result['status'])){
                    if($result['status'] == 'COMPLETED'){
                        $order->status = 'Paid';
                        $order->save();
                        
                    }
                }

            }
        }
        
        return redirect()->route('myOrders');
    }
    
    
    public function paypalCreateOrder($cart,$cart_items,$access_token)
    {

        $data = array('intent' => "CAPTURE",'payment_source' => array('paypal' => array('experience_context' => array('return_url' => url('paypal_callback'),'cancel_url' => url('paypal_cancel')))));
        
        $data['purchase_units'][0] = array(
            "amount" => array(
                "currency_code" => "USD",
                "value" => transPriceToDollar(transOnlyPrice((($cart->net_price != null && $cart->net_price != '' && $cart->net_price > 0)?$cart->net_price:$cart->total_price))).'',
                "breakdown" => array(
                    "item_total" => array(
                        "currency_code" => "USD",
                        "value" => transPriceToDollar(transOnlyPrice(($cart->primary_price + $cart->extra_services_price))).""
                    )
                )
            ),
        );
        
        if($cart->coupon != null && $cart->coupon != '' && $cart->coupon_cost != null && $cart->coupon_cost > 0){
            $data['purchase_units'][0]['amount']['breakdown']["discount"] = array(
                "currency_code" => "USD",
                "value" => transPriceToDollar(transOnlyPrice($cart->coupon_cost)).""
            );
        }
        if($cart_items != null && count($cart_items) > 0){
            $items = [];
            foreach($cart_items as $cart_item){
                $item = array(
                    "name" => $cart_item->item_title_en,
                    "unit_amount" => array(
                        "currency_code" => "USD",
                        "value" => transPriceToDollar(transOnlyPrice($cart_item->price)).''
                    ),
                    "quantity" => "1",
                );
                $items[] = $item;
                
                if($cart_item->getOptions != null && count($cart_item->getOptions) > 0){
                    foreach($cart_item->getOptions as $item_option){
                        $item = array(
                            "name" => $item_option->option_title_en,
                            "unit_amount" => array(
                                "currency_code" => "USD",
                                "value" => transPriceToDollar(transOnlyPrice($item_option->price)).''
                            ),
                            "quantity" => "1",
                        );
                        
                        $items[] = $item;
                    }
                }
            }
            $data['purchase_units'][0]["items"] = $items;
        }
        
        $curl = curl_init();
        
        curl_setopt_array($curl, array(
            CURLOPT_URL => Config('services.PayPal.base_url').'/v2/checkout/orders',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 5,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                'Prefer: return=representation',
                'Authorization: Bearer '.$access_token,
            ),
        ));
        
        $response = curl_exec($curl);
        
        curl_close($curl);
        
        $result = json_decode($response,true);
        // dd($data,json_encode($data),$result);
        return $result;
    }
    
    
}
