<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HotelAttractionCategory extends Model
{
    use HasFactory;

    protected $table = 'hotel_attractions_categories';
    protected $fillable = ['name_en', 'name_ar', 'icon'];
    
    protected static function newFactory()
    {
        return \Modules\Admin\Database\factories\HotelAttractionCategoryFactory::new();
    }
}
