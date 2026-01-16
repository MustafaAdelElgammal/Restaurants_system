<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;

use DB;

class FormQuestionAnswer extends Model
{
    protected $table = 'form_question_answers';
    
    protected $fillable = [
        'form_question_id','answer_en','answer_ar'
    ];
    
}
