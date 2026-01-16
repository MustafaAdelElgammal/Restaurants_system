<?php

namespace Modules\Restaurant\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SubChoice extends Model
{
    use SoftDeletes;
    
    protected $fillable = ['title_ar','title_en','status','choice_id','price'];
    
    protected $table = 'sub_choices';

    public function getChoice()
    {
        return $this->belongsTo(Choice::class,'choice_id','id');
    }

}
