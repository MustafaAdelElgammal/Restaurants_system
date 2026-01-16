<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;

use DB;

class FormUserAnswer extends Model
{
    protected $table = 'form_user_answers';
    
    protected $fillable = [
        'form_user_id','question_id','answer_text'
    ];
    
}