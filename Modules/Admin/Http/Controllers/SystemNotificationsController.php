<?php

namespace Modules\Admin\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Image;
use Auth;
use DB;
use Webp;
use File;
use Modules\Restaurant\Entities\Meal;
use Modules\Admin\Entities\SystemNotifications;
use Modules\Admin\Entities\Setting;
use Modules\Admin\Entities\SendingNotifications;
use App\Traits\StoreImageTrait;
use App\Traits\NotificationsTrait;
use App\Models\User;
use Tymon\JWTAuth\Facades\JWTAuth;
use GuzzleHttp\Client;
use Firebase\JWT\JWT;



class SystemNotificationsController extends Controller
{
    use StoreImageTrait, NotificationsTrait;
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
     
    public function update_fcm_token()
	{
		$credentialsPath = storage_path('app/baitelmashweyat-44e88-firebase-adminsdk-s1pjd-83d43f2074.json');
        $credentials = json_decode(file_get_contents($credentialsPath), true);
    
        $now = time();
        $token = [
            'iss' => $credentials['client_email'],
            'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
            'aud' => $credentials['token_uri'],
            'iat' => $now,
            'exp' => $now + 3600,
        ];
    
        $jwt = JWT::encode($token, $credentials['private_key'], 'RS256');
    
        $client = new Client();
        $response = $client->post($credentials['token_uri'], [
            'form_params' => [
                'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                'assertion' => $jwt,
            ],
        ]);
    
        $data = json_decode($response->getBody(), true);
		$setting = Setting::first();
		$setting->update(['fcm_token' => $data['access_token']]);
		//dd($data);
		return 'done';
		
	}
    public function sendNotification(Request $request){
        
        $users = User::where('status',1)->whereNotNull('device_token')->get();
        $SystemNotification= SystemNotifications::where('send_status',0)->first();
        if($SystemNotification){
            
            foreach($users as $user){
                
                $SendingNotifications = SendingNotifications::create([
                    'user_id'=>$user->id,
                    'status'=> 0,
                    'user_token'=> $user->device_token,
                    'system_notification_id'=>$SystemNotification->id,
                    'title'=>$SystemNotification->title,
                    'text'=>$SystemNotification->text,
                    ]);
                
            }
            
            $SystemNotification->send_status = 1;
            $SystemNotification->save();
        }
        return 'done';
    } 
    public function send_users_notifications()
    {
        $sending_notifications = SendingNotifications::where('status',0)->take(3000)->get();
        foreach($sending_notifications as $sending_notification){
            $sending_notification->status = 1;
            $sending_notification->save();
        }
        
        foreach($sending_notifications as $sending_notification){
			$notification=[
                'body'=>$sending_notification->text,
                'title' => $sending_notification->title,
            ];
// 			$android = array(
// 				'notification' => [
// 					'body'=>$sending_notification->text,
// 					'title' => $sending_notification->title,
// 				]
// 			);
			$android = [
					'body'=>$sending_notification->text,
					'title' => $sending_notification->title,
					'type' => ($sending_notification->SystemNotifications->meal_id != null && $sending_notification->SystemNotifications->meal_id != '')?"4":"5",
				    'action_id' => ($sending_notification->SystemNotifications->meal_id != null && $sending_notification->SystemNotifications->meal_id != '')?($sending_notification->SystemNotifications->meal_id.''):''
			];
            $data=[
                'body'=>$sending_notification->text,
                'title' => $sending_notification->title,
				'type' => ($sending_notification->SystemNotifications->meal_id != null && $sending_notification->SystemNotifications->meal_id != '')?"4":"5",
				'action_id' => ($sending_notification->SystemNotifications->meal_id != null && $sending_notification->SystemNotifications->meal_id != '')?($sending_notification->SystemNotifications->meal_id.''):''
            ];
            
			if($sending_notification->SystemNotifications->image != null && $sending_notification->SystemNotifications->image != ''){
				$notification['image'] = url('public/uploads/SystemNotifications/source') .'/'. $sending_notification->SystemNotifications->image;
				// $android['notification']['image'] = url('public/uploads/SystemNotifications/source') .'/'. $sending_notification->SystemNotifications->image;
				$android['image'] = url('public/uploads/SystemNotifications/source') .'/'. $sending_notification->SystemNotifications->image;
				$data['image'] = url('public/uploads/SystemNotifications/source') .'/'. $sending_notification->SystemNotifications->image;
			}
			
            if($sending_notification->user_token != null && $sending_notification->user_token != ''){
                $response = $this->sendFCM($sending_notification->user_token,$notification,$data,$android);
                //  dd($sending_notification,$data,$notification,$response,$android);
            }else{
                $sending_notification->delete();
            }
        }
    }
    public function index()
    {
        if(Auth::guard('admin')->user()->can('SystemNotifications_show')){
            $sending_notifications = SendingNotifications::where('status',1)->count();
            $package = app('package');
            if($package && $sending_notifications > $package->notifications_count ){
                session()->put('notification_limit_exceeded', true);
            }
            $SystemNotifications = SystemNotifications::orderBy('id','desc')->get();
            return view('admin::SystemNotifications.index',compact('SystemNotifications'));
        }else{
            return view('errors.401');
        }
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        if(Auth::guard('admin')->user()->can('SystemNotifications_create')){
            $sending_notifications = SendingNotifications::where('status',1)->count();
            $package = app('package');
            if($package && $sending_notifications > $package->notifications_count ){
                session()->put('notification_limit_exceeded', true);
            }
            $meals = Meal::where('status',1)->get();
            return view('admin::SystemNotifications.create',compact('meals'));
        }else{
            return view('errors.401');
        }
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        $data = $request->except('_token','image');
        $data['image'] = $this->verifyAndStoreImage($request,"image",'public/uploads/SystemNotifications/source','public/uploads/SystemNotifications/resize200','public/uploads/SystemNotifications/resize800');
        
        $SystemNotifications = SystemNotifications::create($data);
        
        return redirect()->route('SystemNotifications.index');
    }


    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('admin::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        if(Auth::guard('admin')->user()->can('SystemNotifications_edit')){
            $sending_notifications = SendingNotifications::where('status',1)->count();
            $package = app('package');
            if($package && $sending_notifications > $package->notifications_count ){
                session()->put('notification_limit_exceeded', true);
            }
            $SystemNotification = SystemNotifications::find($id);
            $meals = Meal::where('status',1)->get();

            return view('admin::SystemNotifications.edit',compact('SystemNotification','meals'));    
        }else{
            return view('errors.401');
        }
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        //
        $SystemNotification = SystemNotifications::find($id);
        $data = $request->except('_token','image');
        $data['image'] = $this->verifyAndUpdateImage($SystemNotification->image,$request,"image",'public/uploads/SystemNotifications/source','public/uploads/SystemNotifications/resize200','public/uploads/SystemNotifications/resize800');
        $SystemNotification->update($data);
        return redirect()->route('SystemNotifications.index');

    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        try{
            $slide = SystemNotifications::find($id);
            $path = public_path('uploads/SystemNotifications/source/' . $slide->image);                           
            $resize200_path = public_path('uploads/SystemNotifications/resize200/' . $slide->image);                  
            $resize88_path = public_path('uploads/SystemNotifications/resize800/' . $slide->image);                                       
            if(file_exists($path)){
                File::delete($path);
                File::delete($resize200_path);
                File::delete($resize88_path);
            }

            if($slide->delete()){
                return redirect()->back();
            }

        }catch(\Exception $e){
            dd($e->getMessage());
        }

    }
}
