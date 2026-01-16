<?php

namespace Modules\Restaurant\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Admin\Entities\Region;
use Modules\Admin\Entities\Area;
use Modules\Admin\Entities\Setting;
use Illuminate\Database\Eloquent\SoftDeletes;
use DateTime;

class Branch extends Model
{
    use SoftDeletes;
    
    protected $fillable = ['title_ar','title_en','slug','address_en','address_ar','delivery_cost','lat','lng','delivery_status','dine_in_status','status','busy_hours','busy_end_at','open_time','close_time','pickup_status','pickup_busy_hours'];

    protected $table = "branches";

    public function getDeliveryPlaces()
    {
        return $this->hasMany(BranchDeliveryPlace::class,'branch_id','id');
    }
    
    public function unavailableMeals()
    {
        return $this->belongsToMany(Meal::class, 'unavailable_meals_branches', 'branch_id', 'meal_id');
    }
    
    public function checkBranchAvailability($order_type)
    {
        if($this->status == 1){
            $setting = Setting::first();
            
            if($this->checkIsOpen($setting)){
                if($order_type == 'delivery' && $this->delivery_status == 1){
                    $this->availability = true;
                    $this->availability_msg = __('home.branch_available');
                }elseif($order_type == 'pickup' && $this->pickup_status == 1){
                    $this->availability = true;
                    $this->availability_msg = __('home.branch_available');
                }else{
                    $this->availability = false;
                    if($order_type == 'delivery'){
                        $this->availability_msg = __('home.branch_not_available_for_delivery');
                    }else{
                        $this->availability_msg = __('home.branch_not_available_for_pickup');
                    }
                }
            }else{
                $this->availability = false;
                $this->availability_msg = __('home.branch_is_close');
            }
        }elseif($this->status == 2){
            $this->availability = false;
            if($this->busy_end_at != null && $this->busy_end_at != ''){
                $this->availability_msg = __('home.branch_busy_now_will_be_available',['busy_end_at' => $this->busy_end_at]);
            }else{
                $this->availability_msg = __('home.branch_busy_now');
            }
        }else{
            $this->availability = false;
            $this->availability_msg = __('home.branch_not_active');
        }
    }
    
    public function checkIsOpen($setting) {
        if($this->open_time != null && $this->open_time != '' && $this->close_time != null && $this->close_time != ''){
            $currentTime = new DateTime();
            $startTime = new DateTime($this->open_time);
            $endTime = new DateTime($this->close_time);

            if ($startTime > $endTime) {
                $endTime->modify('+1 day');
            }
            if ($currentTime >= $startTime && $currentTime <= $endTime || $currentTime->modify('+1 day') >= $startTime && $currentTime <= $endTime) {
                return true;
            }
        }else{
            $day = date("D");
            if ($setting->open_time != null && $setting->open_time != '' && $setting->close_time != null && $setting->close_time != '') {
    
                $currentTime = new DateTime();
                $startTime = new DateTime($setting->open_time);
                $endTime = new DateTime($setting->close_time);
    
                if ($startTime > $endTime) {
                    $endTime->modify('+1 day');
                }
                if ($currentTime >= $startTime && $currentTime <= $endTime || $currentTime->modify('+1 day') >= $startTime && $currentTime <= $endTime) {
                    return true;
                }
            }
        }
        return false;
    }
}
