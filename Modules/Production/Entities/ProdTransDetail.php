<?php

namespace Modules\Production\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Modules\Erp\Entities\Branch;
use Modules\Erp\Entities\Company;
use Modules\ReceivableAndPayable\Entities\Client;
use Modules\Erp\Entities\AccCurrency;
use Modules\ReceivableAndPayable\Entities\StTransDetail;
use Modules\Store\Entities\Product;
use Modules\Store\Entities\Unit;
use Modules\Erp\Entities\AccTransactionHead;
use Modules\Site\Entities\PaymentMethod;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProdTransDetail extends Model
{
    use HasFactory,SoftDeletes,LogsActivity;
 public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
        ->logOnly(['*'])
        ->logOnlyDirty() // Only log changed attributes
        ->dontSubmitEmptyLogs();
    }

    protected $guarded= [];
    
    public function recipe_head(){
        return $this->belongsTo(StTransHead::class,'recipe_head_id');
    }
   
     public function product(){
        return $this->belongsTo(Product::class,'product_id');
    }
    public function unit(){
        return $this->belongsTo(Unit::class,'unit_id');
    }
    
    
    protected static function newFactory()
    {
        return \Modules\Production\Database\factories\ProdTransDetailFactory::new();
    }
}
