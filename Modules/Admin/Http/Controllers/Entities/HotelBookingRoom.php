<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HotelBookingRoom extends Model
{
    use HasFactory;

    protected $fillable = ['room_id','room_count','supplier_price','user_price','hotel_booking_id','total_price','supplier_id',
                            'cancellationPolicies','supplier_rateKey','refund_amout','rate_type'];
    
    protected $table = 'hotel_booking_rooms';
    
    protected static function newFactory()
    {
        return \Modules\Admin\Database\factories\HotelBookingRoomFactory::new();
    }
    
    public function room()
    {
        return $this->belongsTo('Modules\Admin\Entities\HotelRooms','room_id','id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }
}
