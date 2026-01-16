<?php

namespace App\Http\Controllers\DeliveryAPIController;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Restaurant\Entities\Order;
use Modules\Restaurant\Entities\OrderStatus;
use Modules\Restaurant\Entities\DeliveryTrack;
use Modules\Restaurant\Entities\DeliveryBalanceOperation;
use DB;
use Mail;
use App\Traits\StoreImageTrait;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use App\Mail\ResetPassword as ResetPasswordMail;
use App\Http\Resources\Order as OrderResource;
use App\Http\Resources\Delivery as DeliveryResource;
use App\Http\Resources\DeliveryBalanceOperation as DeliveryBalanceOperationResource;

class ProfileController extends Controller
{
    use StoreImageTrait;
    public function __construct(){
        $this->middleware('auth:delivery');
        $this->content = array();
    }
    
    public function balance_operations(Request $request)
    {
        //dd('ffff');
        try{
            $delivery = auth()->user();
            //dd($delivery);
            $balanceOperationsQuery = DeliveryBalanceOperation::where('delivery_id',$delivery->id)->with('getDelivery');
        
            if($request->has('status') && $request->status != null && $request->status != ''){
                $balanceOperationsQuery->where('status',$request->status);
            }
            
            if($request->has('date_from') && $request->date_from != null && $request->date_from != ''){
                $balanceOperationsQuery->where('created_at','>=',$request->date_from);
            }
            
            if($request->has('date_to') && $request->date_to != null && $request->date_to != ''){
                $balanceOperationsQuery->where('created_at','<',date('Y-m-d',strtotime($request->date_to.' +1 days')));
            }
            
            $balance_operations = $balanceOperationsQuery->get();
            $this->content['balance'] = $delivery->balance;
            $this->content['balance_operations'] = DeliveryBalanceOperationResource::collection($balance_operations);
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
            $delivery = auth()->user();
            
            $validator = Validator::make($request->all(), [
                'current_password' => ['required', 'string'],
                'password' => ['required', 'string', 'min:8'],
            ]);
    
            if($validator->fails()) {
                $this->content['message'] = 'data updated failed';
                $this->content['errors'] = $validator->errors()->toArray();
            }else{
                
                if(Hash::check($request->current_password, $delivery->password)){
                    //dd();
                    $delivery = $delivery->update([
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
            $delivery = auth()->user();
            
            $validator = Validator::make($request->all(), [
                'name' => 'required|string',
                'email' => 'required|string|email|max:255|unique:delivery,email,'.$delivery->id,
                'phone' => 'required|max:15|unique:delivery,phone,'.$delivery->id,
                'image' => 'nullable|file',
                'address' => 'nullable|string',
            ]);
    
            if($validator->fails()) {
                $this->content['message'] = 'data updated failed';
                $this->content['errors'] = $validator->errors()->toArray();
            }else{
                
                $data = $request->except(['image']);
                $data['image'] = $this->verifyAndUpdateImage($delivery->image,$request,"image",'public/uploads/delivery/source','public/uploads/delivery/resize200','public/uploads/delivery/resize800');
        
                $delivery->update($data);
                
                $this->content['message'] = 'profile data updated successfully';
                $this->content['delivery'] = new DeliveryResource($delivery);
            }
            
            $status = 200;
        }
        catch(Exception $e){
           $this->content['message'] = "server error ".$e;
           $status = 200;
        }
        return response()->json($this->content, $status);
    }
    
    public function update_location(Request $request)
    {
        try{
            $delivery = auth()->user();
            $delivery->update(['latitude' => $request->latitude,'longitude' => $request->longitude,'last_alive' => date('Y-m-d H:i:s'),'alive' => 1]);
            
            $data = $request->all();
            $data['delivery_id'] = $delivery->id;
            $delivery_track = DeliveryTrack::create($data);
            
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