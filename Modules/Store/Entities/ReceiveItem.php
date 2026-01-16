<?php

namespace Modules\Store\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Modules\Erp\Entities\Company;
use Modules\Erp\Entities\Branch;

class ReceiveItem extends Model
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
      public function status()
    {
        return $this->status ? __('admin.Active') : __('admin.Inactive');
    }
    public function branch(){
        return $this->belongsTo(Branch::class,'branch_id');
    }
    public function company(){
        return $this->belongsTo(Company::class,'company_id');
    }
  
    public function vendor_or_store(): MorphTo
    {
        return $this->morphTo();
    }      
     public function store(){
        return $this->belongsTo(Store::class,'store_id');
    }
    public function receive_item_details(){
        return $this->hasMany(ReceiveItemDetail::class,'receive_item_id');
    }
    
    protected static function newFactory()
    {
        return \Modules\Store\Database\factories\ReceiveItemFactory::new();
    }
}
