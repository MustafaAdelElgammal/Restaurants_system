<?php

namespace Modules\Store\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Modules\ReceivableAndPayable\Entities\StTransHead;

class PurchaseOrderFile extends Model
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
    public $table = 'purchase_order_files';
    public function branch(){
        return $this->belongsTo(StTransHead::class,'st_trans_head_id');
    }
    
    protected static function newFactory()
    {
        return \Modules\Store\Database\factories\ReceiveItemFactory::new();
    }
}
