<?php

namespace Modules\Restaurant\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use DB;
class Choice extends Model
{
    use SoftDeletes;
    
    protected $fillable = ['title_ar','title_en','status'];

    protected $table = 'choices';

    public function getSubChoice()
    {
        return $this->hasMany(SubChoice::class,'choice_id','id');
    }
    
    public function getMealSubChoices()
    {
          $unavaliablechoices = DB::table('unavailable_sub_choices_branches')->where('branch_id',\Cookie::get('branch_id'))->pluck('sub_choice_id');
        $sub_choices_ids = MealSubChoice::where('meal_choice_id',$this->pivot->id)->whereNotIn('sub_choice_id',$unavaliablechoices)->pluck('sub_choice_id');
// dd($sub_choices_ids);
        return SubChoice::where('status',1)->whereIn('id',$sub_choices_ids)->get();
    }
}
