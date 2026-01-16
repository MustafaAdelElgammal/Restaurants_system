<?php

namespace Modules\Store\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Modules\Store\Entities\Product;
use Modules\Store\Entities\ReceiveItem;
use Modules\Store\Entities\Unit;
class ReceiveItemDetail extends Model
{
    use HasFactory,LogsActivity;
 public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
        ->logOnly(['*'])
        ->logOnlyDirty() // Only log changed attributes
        ->dontSubmitEmptyLogs();
    }

    protected $guarded = [];
     public function receive_item(){
        return $this->belongsTo(ReceiveItem::class,'receive_item_id');
    }
   
     public function product(){
        return $this->belongsTo(Product::class,'product_id');
    }
    public function unit(){
        return $this->belongsTo(Unit::class,'unit_id');
    }
    
    protected static function newFactory()
    {
        return \Modules\Store\Database\factories\ReceiveItemDetailFactory::new();
    }
}
