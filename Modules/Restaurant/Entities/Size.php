<?php

namespace Modules\Restaurant\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Size extends Model
{
    use SoftDeletes;
    
    protected $fillable = ['title_ar','title_en','order_by','status'];

    protected $table = "sizes";
    
     public function mealSizes()
    {
        return $this->hasMany(MealSize::class, 'size_id');
    }
    public function getMealCount(){
        return MealSize::where('size_id',$this->id)->count();
    }
    
}
