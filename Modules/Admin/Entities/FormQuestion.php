<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;

use DB;

class FormQuestion extends Model
{
    protected $table = 'form_questions';
    
    protected $fillable = [
        'form_id','question_en','question_ar','type_answer','status','order_by','required'
    ];
    
    public function getForm()
    {
        return $this->belongsTo(Forms::class,'form_id','id');
    }
    
    public function getAnswers()
    {
        return $this->hasMany(FormQuestionAnswer::class,'form_question_id','id');
    }
}