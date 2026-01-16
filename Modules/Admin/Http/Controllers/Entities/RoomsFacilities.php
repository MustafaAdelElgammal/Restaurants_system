<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RoomsFacilities extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'icon', 'has_sub', 'parent_id','status'];
    protected $table = 'rooms_facilities';

    protected static function newFactory()
    {
        return \Modules\Admin\Database\factories\RoomsFacilitiesFactory::new();
    }

    public function parentFacility(){
        return $this->belongsTo(RoomsFacilities::class, 'parent_id');
    }
}
