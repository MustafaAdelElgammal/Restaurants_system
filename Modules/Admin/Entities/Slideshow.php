<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Slideshow extends Model
{
    use SoftDeletes;
    
    protected $fillable = ['meal_id','image','status','order_by','lang_code','platform','title','text','image2','button_title','button_link'];

    protected $table = 'slideshow';

}
