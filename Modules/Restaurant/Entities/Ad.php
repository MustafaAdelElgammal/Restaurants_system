<?php

namespace Modules\Restaurant\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ad extends Model
{
    use SoftDeletes;
    
    protected $fillable = ['title','meal_id','image','status','order_by','lang_code','platform'];

    protected $table = 'ads';
}
