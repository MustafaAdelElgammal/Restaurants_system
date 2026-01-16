<?php

namespace Modules\Restaurant\Entities;

use Illuminate\Database\Eloquent\Model;

class MealSize extends Model
{
    protected $fillable = ['meal_id','size_id','price','status','order_by'];
    
    protected $table = "meal_sizes";

    public function getMeal()
    {
        return $this->belongsTo(Meal::class,'meal_id','id');
    }

    public function getSize()
    {
        return $this->belongsTo(Size::class,'size_id','id');
    }
    
    public function getMealSizesPrices() {
        return $this->hasMany(MealPrice::class,'size_id','size_id')->where('meal_id',$this->meal_id);
    }
    
    public function getMealSizePrice($branch_id)
    {
        //dd(\Cookie::get('branch_id'));
        
        $branches = Branch::where('status',1)->get();
        if($branches != null && count($branches) == 1){
            $price = $this->getMealSizesPrices->where('branch_id',$branch_id)->first();
            $meal_size_price = ($price)?$price->price:$this->price;
        }else{
            $meal_size_price = $this->price;
        }
        
        $meal_size_discount_price = 0;
        $discount_price = 0;
        $discount_price = $this->getMeal->getofferPrice($branch_id,$meal_size_price);
        
        //dd($discount_price,);
        return ['meal_size_price' => number_format($meal_size_price,2),'discount_price' => number_format($discount_price,2),'meal_size_discount_price' => number_format(($meal_size_price - $discount_price),2)];
    }
}
