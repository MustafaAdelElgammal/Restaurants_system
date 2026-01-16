<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HotelRoomImages extends Model
{
    use HasFactory;
    protected $table = 'hotel_room_images';
    protected $fillable = [];
    
    protected static function newFactory()
    {
        return \Modules\Admin\Database\factories\HotelRoomImagesFactory::new();
    }
    public function hotel(){
        return $this->belongsTo(Hotel::class, 'hotel_id');
    }
    public function room(){
        return $this->belongsTo(HotelRooms::class, 'room_id');
    }
}
