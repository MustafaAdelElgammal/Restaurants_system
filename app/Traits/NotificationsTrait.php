<?php

namespace App\Traits;

use Illuminate\Http\Request;
use Auth;
use View;
use Config;
use Illuminate\Support\Str;
use GuzzleHttp\Client;
use Modules\Admin\Entities\Setting;
use Kreait\Firebase\Factory;

trait NotificationsTrait {
    
    public function subscribeToTopic($token,Request $request)
    {
        $topic = $request->getHost();
        //dd($domain_name);
        $factory = (new Factory)->withServiceAccount(storage_path('app/baitelmashweyat-44e88-firebase-adminsdk-s1pjd-83d43f2074.json'));
        $messaging = $factory->createMessaging();
        
        $result = $messaging->subscribeToTopic($topic, $token);
        dd($result);
    }
    
    public function sendFCM($token,$notification,$data,$android)
    {
		try{
			$client = new Client();
			$setting = Setting::first();
			$request_data = [
				'message' => [
					'token' => $token,
					'notification' => $notification,
				// 	'android' => $android,
					'data' => $data,
					'android' => [
                        'priority' => 'high',
                        'ttl' => '86400s', // 24 hours
                        'notification' => [
                            'sound' => 'default',
                            'channel_id' => 'default_channel', // Your notification channel
                        ]
                    ],
					"apns" => [
						"payload" => [
							"aps" => [
								"category" => "CUSTOM_CATEGORY"
							]
						]
					]
				],
			];
// 			dd($request_data);
			$response = $client->post('https://fcm.googleapis.com/v1/projects/baitelmashweyat-44e88/messages:send', [
				'headers' => [
					'Authorization' => 'Bearer ' . $setting->fcm_token,
					'Content-Type' => 'application/json',
				],
				'json' => $request_data,
			]);
// 			dd($response);
			return $response; 
		}catch(\Exception $e){
			//dd($e,$token,$data);
		}
    }
    
    public function send_sms($phone , $text){
        $url= 'https://app.community-ads.com/SendSMSAPI/api/SMSSender/SendSMSWithDLR';
        
         $phones = is_array($phone) ? $phone : [$phone];

        foreach ($phones as $singlePhone) {
            $uuid = Str::uuid();
            //dd($uuid);
            $data =array(
                'UserName' => 'DeliveryAPI',
                'Password' => 'TJ}]@^?_^t',
                'SMSText' => $text,
                'SMSLang' => 'e',
                'SMSSender' => (str_starts_with($singlePhone, '010'))?'DeliveryApp':'Delivery',
                'SMSReceiver' => '2'.$singlePhone,
                'SMSID' => $uuid
            );
            $postdata = json_encode($data);      
            $ch = curl_init($url); 
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $postdata);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); 
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
            $result = curl_exec($ch);
            curl_close($ch);
            
        }
        return 'done';
    } 
    
    
}    