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

class ProdTransHead extends Model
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
    public function product(){
        return $this->belongsTo(Product::class,'product_id');
    }
    public function unit(){
        return $this->belongsTo(Unit::class,'unit_id');
    }
  
    public function prod_trans_details(){
        return $this->hasMany(ProdTransDetail::class,'prod_trans_head_id');
    }
    
    protected static function newFactory()
    {
        return \Modules\Production\Database\factories\ProdTransHeadFactory::new();
    }
}
