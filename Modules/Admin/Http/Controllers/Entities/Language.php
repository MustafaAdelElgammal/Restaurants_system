<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Language extends Model
{
    use HasFactory;

    protected $fillable = ['name_en', 'name_ar', 'status'];
    
    protected static function newFactory()
    {
        return \Modules\Admin\Database\factories\LanguageFactory::new();
    }
}
