<?php

namespace Modules\Restaurant\Entities;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use DB;
use App;

class OrderHistory extends Model
{
    protected $fillable = [
        'user_id','branch_id','user_address_id','payment_method_id','status','payment_status','referenceNumber','pickup_status','wallet_discount',
        'delivery_cost','primary_price','refusing_reason','acceptance_date','comment','send_from','deliverd_to_delivery_time','order_type',
        'vat_cost','service_charge_cost','coupon','coupon_cost','offer_discount','total_price','paymentMethod','was_deliverd_time','point_discount','earned_points',
        'net_price','refund_time','accepted_admin_id','refunded_admin_id','merchantRefNumber','delivery_id','delivery_period','is_preorder','order_time','order_date'
    ];
    
    public static $status = [
        0 => 'pending',
        1 => 'accept',
        2 => 'reject', // مرفوض
        3 => 'being_delivered', //يجرى تسليمها لمندوب التوصيل
        4 => 'was_deliverd',// تم التوصيل
        5 => 'cancelled', //الغاء
        6 => 'refund', // مرتجع
        7 => 'in_delivery',// جارى التوصيل
        8 => 'deliverd_to_delivery' //تم التسليم لمندوب التوصيل
    ];
    protected $table = "orders_history";
    
    public function getOrderMeals()
    {
        return $this->hasMany(OrderMealHistory::class,'order_id','id');
    }
    
    public function getAdmin()
    {
        return $this->belongsTo(\Modules\Admin\Entities\Admin::class,'accepted_admin_id','id');
    }
    
    public function calcDistance()
    {
        if($this->getBranch != null && $this->getBranch != '' && $this->getUserAddress != null && $this->getUserAddress != '' &&
           $this->getBranch->lat != null && $this->getBranch->lat != '' && $this->getBranch->lng != null && $this->getBranch->lng != '' &&
           $this->getUserAddress->latitude != null && $this->getUserAddress->latitude != '' && $this->getUserAddress->longitude != null && $this->getUserAddress->longitude != ''){
            
            // convert from degrees to radians
            $earthRadius = 6371000;
            $latFrom = deg2rad($this->getBranch->lat);
            $lonFrom = deg2rad($this->getBranch->lng);
            $latTo = deg2rad($this->getUserAddress->latitude);
            $lonTo = deg2rad($this->getUserAddress->longitude);
        
            $latDelta = $latTo - $latFrom;
            $lonDelta = $lonTo - $lonFrom;
        
            $angle = 2 * asin(sqrt(pow(sin($latDelta / 2), 2) + cos($latFrom) * cos($latTo) * pow(sin($lonDelta / 2), 2)));
            return number_format((($angle * $earthRadius) / 1000),2).' KM';
        }else{
            return 'unkwonen';
        }
    }
    
    public function getOrderStatus()
    {
        return $this->hasMany(OrderStatusHistory::class,'order_id','id');
    }
    
    public function getBranch()
    {
        return $this->belongsTo(Branch::class,'branch_id','id');
    }
    
    public function getDelivery()
    {
        return $this->belongsTo(Delivery::class,'delivery_id','id');
    }
    
    public function getUser()
    {
        return $this->belongsTo(\App\Models\User::class,'user_id','id');
    }
    
    public function getUserAddress()
    {
        return $this->belongsTo(Address::class,'user_address_id','id');
    }
    
    public function getPaymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class,'payment_method_id','id');
    }
    
}