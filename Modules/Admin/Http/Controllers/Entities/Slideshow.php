<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Slideshow extends Model
{
    use HasFactory;

    protected $table = 'slideshow';
    protected $fillable = ['text1','text2','link','status','lang','image'];
    
    protected static function newFactory()
    {
        return \Modules\Admin\Database\factories\SlideshowFactory::new();
    }
}
