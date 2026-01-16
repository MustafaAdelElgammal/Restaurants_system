<?php

namespace Modules\Restaurant\Entities;

use Illuminate\Database\Eloquent\Model;

class MealSubChoice extends Model
{
    protected $fillable = ['meal_choice_id','sub_choice_id'];
    
    protected $table = "meal_sub_choices";

    public function getSubChoice()
    {
        return $this->belongsTo(SubChoice::class,'sub_choice_id','id');
    }
}
