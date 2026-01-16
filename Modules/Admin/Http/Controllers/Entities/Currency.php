<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Currency extends Model
{
    use HasFactory;

    protected $fillable = ['name_en', 'name_ar', 'symbol', 'default_curr', 'status'];
    
    protected static function newFactory()
    {
        return \Modules\Admin\Database\factories\CurrencyFactory::new();
    }
}
