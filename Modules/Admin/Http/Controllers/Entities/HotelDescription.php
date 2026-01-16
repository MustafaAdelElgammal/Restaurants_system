<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HotelDescription extends Model
{
    use HasFactory;

    protected $fillable = [];
    protected $table= 'hotel_description';
    protected static function newFactory()
    {
        return \Modules\Admin\Database\factories\HotelDescriptionFactory::new();
    }
}
