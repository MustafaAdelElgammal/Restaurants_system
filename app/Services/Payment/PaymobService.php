<?php

namespace App\Services\Payment;

use Illuminate\Support\Facades\Http;
use App\Models\Order;
use App\Models\Cart;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class PaymobService
{
    protected $baseUrl = "https://accept.paymob.com/api";
    protected $apiKey;
    protected $integrationId;
    protected $iframeId;

    public function __construct()
    {
        $this->apiKey = config('services.paymob.api_key');
        $this->integrationId = config('services.paymob.integration_id');
        $this->iframeId = config('services.paymob.iframe_id');
        $this->secretKey = config('services.paymob.secretKey');
    }

    public function checkStatus($order_id)
    {
        $curl = curl_init();
	    $data = [];
        $data['api_key']=$this->apiKey;
        curl_setopt_array($curl, array(
            CURLOPT_URL => "https://accept.paymob.com/api/auth/tokens",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_HTTPHEADER => array(
                "content-type: application/json"
            ),
        ));
        
        $response = curl_exec($curl);
        $err = curl_error($curl);
        
        curl_close($curl);
        
        if ($err) {
            return "cURL Error #:" . $err;
        } else {
            $res = json_decode($response);
            //dd($res);
            $user = Auth::user();
            //dd($address);
            $token = $res->token;
            
            $curl = curl_init();
            
            curl_setopt_array($curl, array(
              CURLOPT_URL => 'https://accept.paymob.com/api/ecommerce/orders/transaction_inquiry',
              CURLOPT_RETURNTRANSFER => true,
              CURLOPT_ENCODING => '',
              CURLOPT_MAXREDIRS => 10,
              CURLOPT_TIMEOUT => 10,
              CURLOPT_FOLLOWLOCATION => true,
              CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
              CURLOPT_CUSTOMREQUEST => 'POST',
              CURLOPT_POSTFIELDS =>'{
              "order_id": "'.$order_id.'"
            }',
              CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                'Accept: application/json',
                'Authorization: Bearer '.$token
              ),
            ));
            
            $response = curl_exec($curl);
            
            curl_close($curl);
            return json_decode($response,true);
            //dd($res);
        }
        return [];   
    }
    
    public function paymob_card_callback(Request $request)
    {
        //dd($request->all(),Auth::user());
        if($request->merchant_order_id != null && $request->merchant_order_id != ''){
            $merchant_order = explode('-',$request->merchant_order_id);
            $user = Auth::user();
            Cart::where('user_id',$user->id)->delete();
            $order = Order::where('user_id',$user->id)->where('merchant_order_id',$request->merchant_order_id)->first();
            if($order != null && $order != ''){
                $order->reference_number = $request->order;
                $order->payment_method = ($request->source_data_type.' '.$request->source_data_sub_type);
                $order->save();
                
                $this->sendEmailAfterRegister($order,$user);
                
                $response = $this->checkStatus($order->reference_number);
                if($response != null && count($response) > 0){
                    if(isset($response['success']) && isset($response['pending']) && $response['success'] && !$response['pending']){
                        $order->status = 'Paid';
                        $order->save();
                        // set logic here
                    }
                }
            }
        }
        
        return redirect()->route('myOrders');
    }
    
    
    protected function paymobKey($price,$order_id,$order, $integrationId,$secretKey,$user){

        $order_items = OrderItem::where('order_id',$order->id)->pluck('item_title_ar')->toArray();
        
        $curl = curl_init();

        curl_setopt_array($curl, array(
          CURLOPT_URL => 'https://accept.paymob.com/v1/intention/',
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS =>'{
            "amount": '.$price.', 
            "currency": "EGP",
            "payment_methods": [
                '.$integrationId.'
            ], 
            "items":[
                {
                    "name": "new order '.$order_id.'",
                    "amount": '.$price.',
                    "description": "order Items = '.implode(', ',$order_items).'",
                    "quantity": 1
                }
            ],  
            "billing_data": {
                "apartment": "dumy",
                "first_name": "'.$user->name.'", 
                "last_name": "'.$user->name.'",
                "street": "dumy",
                "building": "dumy",
                "phone_number": "'.$user->phone.'",
                "city": "dumy",
                "country": "dumy",
                "email": "'.$user->email.'",
                "floor": "dumy",
                "state": "dumy"
            },
            "extras": {
                "ee": 22
            },
            "special_reference": "'.$order_id.'",
            "notification_url": "https://webhook.site/f60597f3-97b9-4992-90e1-6f98a63fc32d",
            "redirection_url": "'.route('paymobCardCallback').'"
            
        }',
          CURLOPT_HTTPHEADER => array(
            'Authorization: Token '.$this->secretKey,
            'Content-Type: application/json'
          ),
        ));
        
        $response = curl_exec($curl);
        
        curl_close($curl);
        $res = json_decode($response);
        // return $res;
        // dd($res);
        return $client_secret = $res->client_secret;
    }
    
}
