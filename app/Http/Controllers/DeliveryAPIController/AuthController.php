<?php

namespace App\Http\Controllers\DeliveryAPIController;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Restaurant\Entities\Delivery;
use DB;
use Mail;
use App\Mail\ResetPassword as ResetPasswordMail;
use App\Http\Resources\Delivery as DeliveryResource;

class AuthController extends Controller
{
    public function __construct(){
        //$this->middleware('auth:api')->only('new_password');
        $this->content = array();
    }
    
    public function new_password(Request $request)
    {
        try{
            $delivery = Delivery::where('email',$request->email)->first();
            if($delivery){
                $delivery->update(['password' => bcrypt($request->new_password),'device_token' => $request->device_token]);
                
                $token = auth('api')->login($delivery);
                $this->content['access_token'] = $token;
                $this->content['token_type'] = 'bearer';
                
                $this->content['delivery'] = new DeliveryResource($delivery);
                $this->content['message'] = 'password updated successfully';
                $status = 200;
            }
            else{
                $this->content['message'] = "Email not found";
                $this->content['access_token'] = '';
                $this->content['token_type'] = '';
                $this->content['delivery'] = '';
                $status = 200;
            }
        }
        catch(Exception $e){
           $this->content['message'] = "server error ".$e;
           $status = 200;
        }
        return response()->json($this->content, $status);
    }
    
    public function forget_password(Request $request)
    {
        try{
            $delivery = Delivery::where('email',$request -> email)->first();
            if($delivery){
                $code = rand(11111,99999);
                
                Mail::to($delivery->email)->send(new ResetPasswordMail($code));

                $this->content['message'] = 'Check Your email please now.';
                $this->content['code'] = $code.'';
                $status = 200;
            }
            else{
                $this->content['message'] = "Email not found";
                $this->content['code'] = '';
                $status = 200;
            }
        }
        catch(Exception $e){
           $this->content['message'] = "server error ".$e;
           $status = 200;
        }
        return response()->json($this->content, $status);
    }
    
    public function refresh_token(Request $request)
    {
        try{
            $delivery = Delivery::where('email',$request -> email)->first();
            if($delivery){
                $delivery->update(['device_token' => $request->device_token]);
                $token = auth('api')->login($delivery);
                $this->content['access_token'] = $token;
                $this->content['token_type'] = 'bearer';
                
                $this->content['delivery'] = new DeliveryResource($delivery);
                $this->content['message'] = 'refresh token';
                $status = 200;
            }
            else{
                $this->content['message'] = "Unauthorised";
                $status = 200;
            }
        }
        catch(Exception $e){
           $this->content['message'] = "server error ".$e;
           $status = 200;
        }
        return response()->json($this->content, $status);
    }
    
    public function user_login(Request $request)
    {
        //dd('dddd');
        try{
            if(Auth::guard('delivery')->attempt( ['email' => $request -> email, 'password' => $request -> password ] ) ){
                
                $delivery = Auth::guard('delivery')->user();
                $delivery->update(['device_token' => $request->device_token]);
                $token = auth('api')->login($delivery);
                
                $this->content['access_token'] = $token;
                $this->content['token_type'] = 'bearer';
                
                $this->content['delivery'] = new DeliveryResource($delivery);
                $this->content['message'] = 'login success';
                $status = 200;
                //dd('ddd');
            }
            else{
                $this->content['message'] = "Unauthorised";
                $status = 200;
            }
        }
        catch(Exception $e){
           $this->content['message'] = "server error ".$e;
           $status = 200;
        }
        return response()->json($this->content, $status);
    }
    
}