<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Page extends Model
{
    use SoftDeletes;
    
    protected $fillable = ['title_en','image','status','title_ar','text_ar','text_en'];

    protected $table = 'pages';

}
