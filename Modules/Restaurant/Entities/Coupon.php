<?php

namespace Modules\Restaurant\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Coupon extends Model
{
    use SoftDeletes;
    
    protected $fillable = ['branches_ids','all_branches','coupon_code','publish','available_until','order_status','user_segment_id','discount','discount_status','total_order_price','free_delivery','status','max_used_per_user'];
    protected $table = 'coupons';
    
    public function getBranchesTitles($lang)
    {
        if($lang == 'en'){
            return implode(' , ',Branch::whereIn('id',explode(',',$this->branches_ids))->pluck('title_en')->toArray());
        }else{
            return implode(' , ',Branch::whereIn('id',explode(',',$this->branches_ids))->pluck('title_ar')->toArray());
        }
    }
}
