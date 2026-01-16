<?php

namespace Modules\Restaurant\Entities;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use DB;
use App;

class CartMeal extends Model
{
    protected $fillable = ['cart_id','meal_id','meal_title_ar','meal_title_en','price','quantity','comment',
        'size_id','size_title_ar','size_title_en','cart_item_id','sub_choices_price','primary_price','total_price'];

    protected $table = "cart_meals";
    
    public function getCartMealChoices()
    {
        return $this->hasMany(CartMealChoice::class,'cart_meal_id','id');
    }
    
    public function getMeal()
    {
        return $this->belongsTo(Meal::class,'meal_id','id');
    }
    public function getMealSize()
    {
        return $this->belongsTo(MealSize::class,'size_id','id');
    }
}