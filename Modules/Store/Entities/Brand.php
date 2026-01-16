<?php

namespace Modules\Store\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Modules\Admin\Entities\Company;
use Modules\Store\Entities\ProductCategory;
use App\Traits\AutoIncrementCode;
use Illuminate\Database\Eloquent\SoftDeletes;

class Brand extends Model
{
    use HasFactory,AutoIncrementCode,SoftDeletes,LogsActivity;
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
     public function products(){
            return $this->hasMany(Product::class,'brand_id');
    }
     public function company(){
            return $this->belongsTo(Company::class,'company_id');
    }
    
    public function product_categories(){
        return $this->belongsToMany(ProductCategory::class,'brand_categories','brand_id','product_category_id');
    }
    
    protected static function newFactory()
    {
        return \Modules\Store\Database\factories\BrandFactory::new();
    }
}
