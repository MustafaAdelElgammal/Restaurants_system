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
use Modules\Admin\Entities\SmsNotifications;
use Modules\Admin\Entities\SendingSms;      
use App\Models\User;
use Illuminate\Support\Str;

use App\Traits\StoreImageTrait;
use App\Traits\NotificationsTrait;

class SmsNotificationsController extends Controller
{
    use StoreImageTrait ,NotificationsTrait;
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
     
    public function send_users_sms(){
        $SendingSms = SendingSms::where('status',0)->take(3000)->get();
        foreach($SendingSms as $sms){
            $sms->status = 1;
            $sms->save();
        }
        
        foreach($SendingSms as $sms){
			$notification=[
                'body'=>$sms->text,
                'title' => $sms->title,
            ];
			$android = array(
				'notification' => [
					'body'=>$sms->text,
					'title' => $sms->title,
				]
			);
            $data=[
                'body'=>$sms->text,
                'title' => $sms->title,
			];
            
			if($sms->getUser->mobile != null ){
                $response = $this->send_sms($sms->getUser->mobile,$sms->text);
			}
        
        }
    } 
     public function sendSms(Request $request){
        
        $users = User::where('status',1)->whereNotNull('mobile')->get();
        $SmsNotifications= SmsNotifications::where('send_status',0)->first();
        if($SmsNotifications){
            
            foreach($users as $user){
                
                $SendingSms = SendingSms::create([
                    'user_id'=>$user->id,
                    'status'=> 0,
                    'phone'=> $user->mobile,
                    'sms_notification_id'=>$SmsNotifications->id,
                    'text'=>$SmsNotifications->text,
                    ]);
                
            }
            $SmsNotifications->send_status = 1;
            $SmsNotifications->save();
        }
        return 'done';
    }
     
    public function index()
    {
        if(Auth::guard('admin')->user()->can('SmsNotifications_show')){
            $package = app('package');
            if($package->sms_text_msg_status == 0){
                return redirect()->back();
            }
            $SmsNotifications = SmsNotifications::orderBy('id','desc')->get();
            return view('admin::SmsNotifications.index',compact('SmsNotifications'));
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
        if(Auth::guard('admin')->user()->can('SmsNotifications_create')){
            $package = app('package');
            if($package->sms_text_msg_status == 0){
                return redirect()->back();
            }
            return view('admin::SmsNotifications.create');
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
        $data = $request->all();

        $SmsNotifications = SmsNotifications::create($data);
        
        return redirect()->route('SmsNotifications.index');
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
        if(Auth::guard('admin')->user()->can('SmsNotifications_edit')){
            $package = app('package');
            if($package->sms_text_msg_status == 0){
                return redirect()->back();
            }
            $SmsNotification = SmsNotifications::find($id);

            return view('admin::SmsNotifications.edit',compact('SystemNotification'));    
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
        $SmsNotification = SmsNotifications::find($id);
        $data = $request->all();
        $SmsNotification->update($data);
        return redirect()->route('SmsNotifications.index');

    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        try{
            $sms = SmsNotifications::find($id);
            $sms>delete();

        }catch(\Exception $e){
            dd($e->getMessage());
        }

    }
    
    
}
