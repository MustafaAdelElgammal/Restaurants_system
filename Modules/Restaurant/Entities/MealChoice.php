<?php

namespace Modules\Restaurant\Entities;

use Illuminate\Database\Eloquent\Model;
use DB;

class MealChoice extends Model
{
    protected $fillable = ['meal_id','choice_id','min','max','order_by'];
    
    protected $table = "meal_choices";

    public function getChoice()
    {
        return $this->belongsTo(Choice::class,'choice_id','id');
    }

    public function getMealSubChoice()
    {
         $unavaliablechoices = DB::table('unavailable_sub_choices_branches')->where('branch_id',\Cookie::get('branch_id'))->pluck('sub_choice_id');

        return $this->hasMany(MealSubChoice::class,'meal_choice_id','id')->whereNotIn('sub_choice_id',$unavaliablechoices);
    }

    public function sub_choices() {
        return $this->belongsToMany(SubChoice::class, 'meal_sub_choices', 'meal_choice_id', 'sub_choice_id')
            ->select('meal_sub_choices.sub_choice_id');
    }
}
