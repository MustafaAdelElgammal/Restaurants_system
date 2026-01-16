<?php

namespace Modules\Restaurant\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Admin\Entities\Admin;

class DeliveryBalanceOperation extends Model
{
    use SoftDeletes;
    
    protected $fillable = [
        'delivery_id',
        'amount',
        'causer',
        'status',
        'causer_id',
        'balance',
    ];
    protected $table = 'delivery_balance_operations';
    
    public function getDelivery()
    {
        return $this->belongsTo(Delivery::class,'delivery_id','id');
    }
    
    public function getCauserName()
    {
        $title = '';
        if($this->causer == 'withdrawal'){
            $admin = Admin::find($this->causer_id);
            if($admin != null && $admin != ''){
                $title = $admin->name;
            }
        }else{
            $title = 'Order '.$this->causer_id;
        }
        
        return $title;
    }
    
}
