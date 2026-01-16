<?php

namespace Modules\Store\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\SoftDeletes;

class UsedOrderPurchase extends Model
{
    use HasFactory,SoftDeletes,LogsActivity;
 public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
        ->logOnly(['*'])
        ->logOnlyDirty() // Only log changed attributes
        ->dontSubmitEmptyLogs();
    }

    protected $guarded = [];
    protected $table = "st_trans_used";
    
    protected static function newFactory()
    {
        return \Modules\Store\Database\factories\UsedOrderPurchaseFactory::new();
    }
}
