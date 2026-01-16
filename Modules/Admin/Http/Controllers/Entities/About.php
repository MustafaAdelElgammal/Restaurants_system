<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class About extends Model
{
    use HasFactory;

    protected $table="about";
    protected $fillable = [
        'title_en',
        'title_ar',
        'short_desc_en',
        'short_desc_ar',
        'desc_en',
        'desc_ar',
        'vision_en',
        'vision_ar',
        'objectives_en',
        'objectives_ar',
        'message_en',
        'message_ar',
        'message_img',
        'objectives_img',
        'vision_img',
        'image',
    ];
    
    protected static function newFactory()
    {
        return \Modules\Admin\Database\factories\AboutFactory::new();
    }
}
