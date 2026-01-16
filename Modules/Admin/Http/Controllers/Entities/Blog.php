<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Blog extends Model
{
    use HasFactory;

    protected $fillable = [
        'title_en',
        'title_ar',
        'text_en',
        'text_ar',
        'link',
        'status',
        'writer',
        'meta_keywords',
        'meta_description',
        'img',
    ];
    protected $table = 'blog';
    
    protected static function newFactory()
    {
        return \Modules\Admin\Database\factories\BlogFactory::new();
    }
}
