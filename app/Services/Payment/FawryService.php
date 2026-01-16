<?php

namespace App\Services\Payment;
use App\Models\Order;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class FawryService
{
    protected $merchantCode;
    protected $securityKey;
    protected $baseUrl;

    public function __construct()
    {
        $this->merchantCode = config('services.Fawry.merchant_code');
        $this->securityKey  = config('services.Fawry.security_key');
        $this->baseUrl      = config('services.Fawry.base_url');
    }

    /**
     * Generate signature
     */
    protected function generateSignature($merchantRefNum)
    {
        return hash('sha256', $this->merchantCode . $merchantRefNum  . $this->securityKey);
    }
    protected function getPaymentStatus($order)
    {
        $curl = curl_init();
    
        curl_setopt_array($curl, array(
        //   CURLOPT_URL => 'https://atfawry.com/ECommerceWeb/Fawry/payments/status/v2?merchantCode='.$this->merchantCode.'&merchantRefNumber='.$order->merchant_order_id.'&signature='.$this->generateSignature($order->merchant_order_id),
          CURLOPT_URL => 'https://atfawry.fawrystaging.com/ECommerceWeb/Fawry/payments/status/v2?merchantCode='.$this->merchantCode.'&merchantRefNumber='.$order->merchant_order_id.'&signature='.$this->generateSignature($order->merchant_order_id),
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 50,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'GET',
        ));
        $response = curl_exec($curl);
        $result = json_decode($response,true);
        $err = curl_error($curl);
        curl_close($curl);
        if ($err) {
            return ['error' => $err];
        }
    
        return $result;
    
    }

    public function fawry_check_status()
    {
        $pending_orders = Order::where('payment_id',14)->whereNotNull('merchant_order_id')->whereIn('status',['Pending','UNPAID'])->get();
        
        if($pending_orders != null && count($pending_orders) > 0){
            foreach($pending_orders as $order){
        
                $signature = $this->generateSignature($order->merchant_order_id); //Stage
                $result = $this->getPaymentStatus($order);

                if (isset($result['error'])) {
                        $order -> status = 'Pending';
                } else {
                    
                    //dd($result);
                    if(isset($result['merchantRefNumber']) && $result['merchantRefNumber'] != null && $result['merchantRefNumber'] != '' &&
                      isset($result['fawryRefNumber']) && $result['fawryRefNumber'] != null && $result['fawryRefNumber'] != '' &&
                       isset($result['orderStatus']) && $result['orderStatus'] != null && $result['orderStatus'] != ''){
                        
                        // if($result['merchantRefNumber'] == $order->merchant_order_id && $result['fawryRefNumber'] == $order->reference_number){
                        if($result['merchantRefNumber'] == $order->merchant_order_id ){
                            if($result['orderStatus'] == 'PAID'){
                                $order -> status = 'Paid';
                                $order->reference_number = $result['fawryRefNumber'];
                                
                            }elseif($result['orderStatus'] == 'UNPAID'){
                                    
                                //  $order -> status = 'Pending';
                                $order->reference_number = $result['fawryRefNumber'];
                                $order -> status = $result['orderStatus'];
                            }else{
                                // $order -> status = 'Failed';
                                $order -> status = $result['orderStatus'];
                            }
                        }else{
                            $order -> status = 'Pending';
                        }
                    }elseif(isset($result['code']) && $result['code'] == 9938){
                        $order -> status = 'Failed';
                        
                    }else{
                        $order -> status = 'Pending';
                    }
                }
                $order -> save();
            }
        }
    }
    public function fawry_payment_callback(Request $request)
    {
        // dd($request->all());
        if($request->merchantRefNumber != null && $request->merchantRefNumber != ''){
            $user = Auth::user();
            $cart = Cart::where('user_id',$user->id)->delete();
            
            $order = Order::where('merchant_order_id',$request->merchantRefNumber)->first();
            if($order != null && $order != ''){
                if($request->referenceNumber != null && $request->referenceNumber != ''){
                    $order->reference_number = $request->referenceNumber;
                    $order->save();
                    
                }
                
                    $order->payment_method = $request->paymentMethod;
                    $order->save();
                    
                    $signature = $this->generateSignature($order->merchant_order_id); //Stage

                     $result = $this->getPaymentStatus($order);

                    if (isset($result['error'])) {
                        $order -> status = 'Pending';
                    } else {
                        
                        //dd($result);
                        if(isset($result['merchantRefNumber']) && $result['merchantRefNumber'] != null && $result['merchantRefNumber'] != '' &&
                            isset($result['fawryRefNumber']) && $result['fawryRefNumber'] != null && $result['fawryRefNumber'] != '' &&
                           isset($result['orderStatus']) && $result['orderStatus'] != null && $result['orderStatus'] != ''){
                            
                            // if($result['merchantRefNumber'] == $order->merchant_order_id && $result['fawryRefNumber'] == $order->reference_number){
                            if($result['merchantRefNumber'] == $order->merchant_order_id ){
                                if($result['orderStatus'] == 'PAID'){
                                    $order -> status = 'Paid';
                                    

                                }elseif($result['orderStatus'] == 'UNPAID'){
                                    
                                    // $order -> status = 'Pending';
                                    
                                    $order->reference_number = $result['fawryRefNumber'];
                                    $order -> status = $result['orderStatus'];
                                    
                                }else{
                                    $order -> status = $result['orderStatus'];
                                }
                                
                            }else{
                                $order -> status = 'Pending';
                            }
                        }else{
                            $order -> status = 'Pending';
                        }
                    }
                    $order -> save();
                
                
            }
        }
        
        return redirect()->route('myOrders');
    }
}
