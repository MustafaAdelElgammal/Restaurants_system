<?php

namespace Modules\Store\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Modules\Erp\Entities\Company;
use Modules\Store\Entities\Brand;
use Modules\Store\Entities\ProductCategory;
use Modules\Store\Entities\ProductSubCategory;
use App\Traits\AutoIncrementCode;
use Illuminate\Database\Eloquent\SoftDeletes;

class SubSubCategory extends Model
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
        return $this->hasMany(Product::class,'product_sub_category_id');
    }
    public function company(){
        return $this->belongsTo(Company::class,'company_id');
    }
    public function brand(){
        return $this->belongsTo(Brand::class,'brand_id');
    }
    public function category(){
        return $this->belongsTo(ProductCategory::class,'category_id');
    }
    public function product_sub_category(){
        return $this->belongsTo(ProductSubCategory::class,'product_sub_category_id');
    }
    public function brands(){
        return $this->belongsToMany(Brand::class,'brand_categories','product_category_id','brand_id');
    }
    protected static function newFactory()
    {
        return \Modules\Store\Database\factories\CategoryFactory::new();
    }
}
