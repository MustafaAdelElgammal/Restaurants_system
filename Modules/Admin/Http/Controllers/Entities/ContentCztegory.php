<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ContentCategory extends Model
{
    use HasFactory;

    protected $table = 'content_category';
    protected $fillable = ['title', 'order', 'status'];
    
    protected static function newFactory()
    {
        return \Modules\Admin\Database\factories\ContentCztegoryFactory::new();
    }
}
