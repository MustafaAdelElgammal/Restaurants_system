<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;

use DB;

class Form extends Model
{
    protected $table = 'forms';
    
    protected $fillable = [
        'link','meta_keywords','meta_description','title_en','title_ar','image','status','text_en','text_ar','youtube_link'
    ];
    
    public function getQuestions()
    {
        return $this->hasMany(FormQuestion::class,'form_id','id')->where('status',1);
    }
    
}