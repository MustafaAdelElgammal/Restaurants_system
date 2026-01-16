<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HotelImage extends Model
{
    use HasFactory;

    protected $fillable = ['hotel_id', 'image', 'source_link', 'bb_link'];

    protected $table = 'hotel_images';
    protected static function newFactory()
    {
        return \Modules\Admin\Database\factories\HotelImageFactory::new();
    }

    public function hotel(){
        return $this->belongsTo(Hotel::class, 'hotel_id');
    }
}
