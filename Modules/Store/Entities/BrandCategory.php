<?php

namespace Modules\Store\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class BrandCategory extends Model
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
    public function brand(){
        return $this->belongsTo(Brand::class,'brand_id');
    }
    public function category(){
        return $this->belongsTo(Category::class,'category_id');
    }
    protected static function newFactory()
    {
        return \Modules\Store\Database\factories\BrandCategoryFactory::new();
    }
}
