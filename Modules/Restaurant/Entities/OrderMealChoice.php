<?php

namespace Modules\Restaurant\Entities;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use DB;
use App;

class OrderMealChoice extends Model
{
    protected $fillable = ['order_meal_id','sub_choice_id','sub_choice_title_en','sub_choice_title_ar','price'];

    protected $table = "order_meal_choices";
    
    public function getSubChoice()
    {
        return $this->belongsTo(SubChoice::class,'sub_choice_id','id');
    }
}