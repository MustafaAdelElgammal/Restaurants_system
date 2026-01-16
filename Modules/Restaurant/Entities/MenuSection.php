<?php

namespace Modules\Restaurant\Entities;

use Illuminate\Database\Eloquent\Model;
use DB;
use Modules\Restaurant\Entities\Meal;


class MenuSection extends Model
{

    protected $fillable = ['title_ar','title_en','status','show_home','order_by','image','slug'];
    
    protected $table = "menu_sections";

    public function getMeals()
    {
        return $this->hasMany(Meal::class,'menu_section_id','id')->where('status',1)->orderBy('order_by')->with('getMealSizes','getMealPrices');
    }
    public function checkbranchmeal($branch_id,$pickup_status){
        $checkunavaliablemeal = DB::table('unavailable_meals_branches')->where('branch_id',$branch_id)->pluck('meal_id');

    //   return $meals = Meal::where('menu_section_id' , $this->id)->whereNotIn('id',$checkunavaliablemeal)->where('status',1)
    //                 ->orderBy('order_by')->with('getMealSizes','getMealPrices')->get();
        $meals = Meal::where('menu_section_id' , $this->id)->whereNotIn('id',$checkunavaliablemeal)->where('status',1)
                    ->orderBy('order_by')->with('getMealSizes','getMealPrices');
        if($pickup_status != null){
            $meals->whereIn('meal_type',[$pickup_status, 2]);
        }else{
            $meals->where('meal_type',2);
        }         
                    
        return $meals = $meals->get();            
    }
    
    public function getHomeMeals()
    {
        return $this->hasMany(Meal::class,'menu_section_id','id')->where('status',1)->where('show_home',1)->orderBy('order_by')->with('getMealSizes','getMealPrices');
    }
}
