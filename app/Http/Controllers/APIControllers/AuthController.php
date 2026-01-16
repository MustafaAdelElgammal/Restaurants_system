<?php

namespace App\Http\Controllers\APIControllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Restaurant\Entities\Cart;
use App\Models\User;
use DB;
use Mail;
use App\Mail\ResetPassword as ResetPasswordMail;
use App\Http\Resources\User as UserResource;
use App\Traits\NotificationsTrait;

class AuthController extends Controller
{
    use NotificationsTrait;
    
    public function __construct(){
        //$this->middleware('auth:api')->only('new_password');
        $this->content = array();
    }
    
    public function new_password(Request $request)
    {
        try{
            $user = User::where('email',$request -> email)->first();
            if($user){
                $user->update(['password' => bcrypt($request -> new_password),'device_token' => $request->device_token]);
                
                $token = auth('api')->login($user);
                $this->content['access_token'] = $token;
                $this->content['token_type'] = 'bearer';
                
                $this->content['user'] = new UserResource($user);
                $this->content['message'] = 'password updated successfully';
                $status = 200;
            }
            else{
                $this->content['message'] = "Email not found";
                $this->content['access_token'] = '';
                $this->content['token_type'] = '';
                $this->content['user'] = '';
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
            $user = User::where('email',$request -> email)->first();
            if($user){
                $code = rand(11111,99999);
                
                Mail::to($user->email)->send(new ResetPasswordMail($code));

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
    
    public function social_login(Request $request)
    {
        try{
            $chars = array(0,1,2,3,4,5,6,7,8,9,'A','B','C','D','E','F','G');
            $password = '';
            $max = count($chars)-1;
            for($i=0;$i<8;$i++){
                $password .= (!($i % 5) && $i ? '-' : '').$chars[rand(0, $max)];
            }
            //dd($userSocial);
            $findUser=User::where('email',$request->email)->first();
    
            if($findUser){

                $findUser->update([
                    'device_token' => $request->device_token,
                    'social' => $request->social,
                    'social_id' => $request->social_id,
                ]);
                
                $token = auth('api')->login($findUser);
                $this->content['access_token'] = $token;
                $this->content['token_type'] = 'bearer';
                $this->content['user'] = new UserResource($findUser);
            }else{
                $user_data = $request->all();
                $user_data['active'] = 1;
                
                $user_data['password'] = bcrypt($password);
                //dd($user_data);
                $user = User::create($user_data);
                
                $token = auth('api')->login($user);
                $this->content['access_token'] = $token;
                $this->content['token_type'] = 'bearer';
                $this->content['user'] = new UserResource($user);
            }
            $this->content['message'] = 'success';
            $status = 200;
        }
        catch(Exception $e){
           $this->content['message'] = "server error";
           $status = 200;
        }
        return response()->json($this->content, $status);
    }
    
    public function check_email(Request $request)
    {
        try{
            $user = User::where('email',$request -> email)->first();
            if($user){
                $this->content['message'] = 'Email Found';
                $this->content['status'] = false;
                $status = 200;
            }else{
                $this->content['message'] = "Email Not Found";
                $this->content['status'] = true;
                $status = 200;
            }
        }catch(Exception $e){
           $this->content['message'] = "server error ".$e;
           $status = 200;
        }
        return response()->json($this->content, $status);
    }
    
    public function refresh_token(Request $request)
    {
        try{
            $user = User::where('email',$request -> email)->first();
            if($user){
                $user->update(['device_token' => $request->device_token]);
                $token = auth('api')->login($user);
                $this->content['access_token'] = $token;
                $this->content['token_type'] = 'bearer';
                
                if($request->has('ref') && $request->ref != null && $request->ref != ''){
                    if($user->booking_affiliate_code != $request->ref){
                        $setting = Setting::first();
                        $affiliate = AffiliateUser::where('affiliate_code', $request->ref)->first();
                        if($affiliate != null){
                            $date = date('Y-m-d');
                            $user->booking_affiliate_code = $affiliate->affiliate_code;
                            $user->affiliate_code_registration_date = $date ;
                            $date = date_create($date);
                            $expirationDate = date_add($date, date_interval_create_from_date_string($setting->affiliate_duration ." days"));
                            $user->affiliate_code_expire_date = $expirationDate;
                            $user->save();
                        }
                    }
                }
                
                $this->content['user'] = new UserResource($user);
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
    
    public function user_register(Request $request)
    {
        try{
            $ifuser = User::where('email',$request -> email)->/*orWhere('phone',$request -> phone)->*/first();
            if($ifuser){
                $this->content['message'] = 'email is used';
                $status = 200;
            }
            else{
                
                $user_data = $request->except('password');
                $user_data['active'] = 1;
                $user_data['device_id'] = $request->device_id;
                $user_data['password'] = bcrypt($request -> password);
                
                $user = User::create($user_data);
                $cart= null;
                if($user->device_id){
                    $cart = Cart::where('session_user',$user->device_id)->first();
                    if($cart!= null){
                        $cart->user_id = $user->id;
                        $cart->session_user = null;
                        $cart->save();
                    }
                }

                $token = auth('api')->login($user);
                $this->content['access_token'] = $token;
                $this->content['token_type'] = 'bearer';
                $this->content['user'] = new UserResource($user);
                $this->content['message'] = 'register success';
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
            if(Auth::attempt( ['email' => $request -> email, 'password' => $request -> password ] ) ){
                
                $user = Auth::user();
                // $user = auth('api')->user();

                $user->update(['device_token' => $request->device_token,'device_type' => $request->device_type,'device_id' => $request->device_id]);
                
                //$this->subscribeToTopic($request->device_token,$request);
                
                $cart= null;
                if($request->device_id){
                    $cart = Cart::where('session_user',$user->device_id)->first();
                    if($cart != null){
                        $cart->user_id = $user->id;
                        $cart->session_user = null;
                        $cart->save();
                    }
                }

                $token = auth('api')->login($user);
                
                $this->content['access_token'] = $token;
                $this->content['token_type'] = 'bearer';
                
                $this->content['user'] = new UserResource($user);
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
    
    protected function respondWithToken($token)
    {
        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            //'expires_in' => auth()->factory()->getTTL() * 60
        ]);
    }
}