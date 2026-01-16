<?php

namespace Modules\Restaurant\Entities;

use Illuminate\Database\Eloquent\Model;

class MealPrice extends Model
{
    protected $fillable = ['branch_id','meal_id','size_id','price'];
    
    protected $table = "meals_prices";
    
    public function getBranch()
    {
        return $this->belongsTo(Branch::class,'branch_id','id');
    }
    
    public function getMeal()
    {
        return $this->belongsTo(Meal::class,'meal_id','id');
    }

    public function getSize()
    {
        return $this->belongsTo(Size::class,'size_id','id');
    }

}
