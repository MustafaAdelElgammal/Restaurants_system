<?php

namespace Modules\Restaurant\Entities;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use DB;
use App;

class OrderStatusHistory extends Model
{
    protected $fillable = ['order_id','old_status','new_status','admin_id','delivery_id'];
    
    protected $table = "order_status_changes_history";
    
    public function getAdmin()
    {
        return $this->belongsTo(\Modules\Admin\Entities\Admin::class,'admin_id','id');
    }
    
    public function getDelivery()
    {
        return $this->belongsTo(\Modules\Restaurant\Entities\Delivery::class,'delivery_id','id');
    }
}