<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AboutStructure extends Model
{
    protected $table = 'about_structure';
    protected $fillable = [
        'title','text','title_ar','text_ar','image','status','order_by'
    ];
}