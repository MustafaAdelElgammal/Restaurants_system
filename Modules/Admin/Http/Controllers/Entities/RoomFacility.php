<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RoomFacility extends Model
{
    use HasFactory;

    protected $fillable = [];
    protected $table = 'rooms_facilities';
    
    protected static function newFactory()
    {
        return \Modules\Admin\Database\factories\RoomFacilityFactory::new();
    }
}
