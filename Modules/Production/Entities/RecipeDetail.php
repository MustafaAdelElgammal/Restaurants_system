<?php

namespace Modules\Production\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Modules\Store\Entities\Product;
use Modules\Store\Entities\Unit;
use Illuminate\Database\Eloquent\SoftDeletes;

class RecipeDetail extends Model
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
        return $this->belongsTo(RecipeHead::class,'recipe_head_id');
    }
   
     public function product(){
        return $this->belongsTo(Product::class,'product_id');
    }
    public function unit(){
        return $this->belongsTo(Unit::class,'unit_id');
    }
    
    protected static function newFactory()
    {
        return \Modules\Production\Database\factories\RecipeDetailFactory::new();
    }
}
