<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\Traits\LogsActivity;

class HotelBooking extends Model
{
    use HasFactory;
    use LogsActivity;

    /*
    protected $fillable = ['hotel_id','room_id','user_id','room_count','supplier_price','currency_id','user_price','user_currency','status','booking_date_from',
                            'booking_date_to','count_nights','payment_method','reference_num','user_name','user_email','user_phone','user_country','coupon','discount_value',
                            'special_request','platform','cancel_reason','cancel_user','destination_country','destination_region'];
                            */
    protected $fillable = [
        'hotel_id', 'user_id', 'currency_id', 'user_currency', 'status', 'booking_date_from', 'total', 'payment_status', 'currency_rate', 'refund_amout',
        'refund_status', 'cancellation_ref', 'cancellation_status', 'adults_count', 'children_count', 'supplier_status', 'hotel_ref',
        'booking_date_to', 'count_nights', 'payment_method', 'reference_num', 'user_name', 'user_email', 'user_phone', 'user_country', 'coupon', 'discount_value',
        'special_request', 'platform', 'cancel_reason', 'cancel_user', 'destination_country', 'destination_region', 'payment_ref', 'supplier_ref'
    ];
    protected static $logAttributes = ['status', 'supplier_ref', 'hotel_ref'];

    protected $table = 'hotel_booking';

    protected static function newFactory()
    {
        return \Modules\Admin\Database\factories\HotelBookingFactory::new();
    }

    public function hotel()
    {
        return $this->belongsTo(Hotel::class, 'hotel_id');
    }

    public function room()
    {
        return $this->belongsTo(HotelRooms::class, 'hotel_id');
    }

    public function bookingRooms()
    {
        return $this->hasMany(HotelBookingRoom::class, 'hotel_booking_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'user_country', 'id');
    }

    public function getCurrency()
    {
        return Currency::where('symbol', $this->user_currency)->first();
    }
}
