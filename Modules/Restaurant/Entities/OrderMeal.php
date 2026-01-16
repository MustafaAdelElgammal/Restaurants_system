<?php

namespace Modules\Restaurant\Entities;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use DB;
use App;

class OrderMeal extends Model
{
    protected $fillable = [
        'cart_item_id','order_id','meal_id','price',
        'size_id','quantity','primary_price','total_price',
        'sub_choices_price','comment'
    ];

    protected $table = "order_meals";
    
    public function getOrderMealChoices()
    {
        return $this->hasMany(OrderMealChoice::class,'order_meal_id','id');
    }
    
    public function getMeal()
    {
        return $this->belongsTo(Meal::class,'meal_id','id');
    }
    
    public function getOrder()
    {
        return $this->belongsTo(Order::class,'order_id','id');
    }
    
    public function getMealSize()
    {
        return $this->belongsTo(MealSize::class,'size_id','id');
    }
}