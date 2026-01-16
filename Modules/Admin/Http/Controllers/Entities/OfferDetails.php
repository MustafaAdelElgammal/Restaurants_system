<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\Traits\LogsActivity;

class OfferDetails extends Model
{
    use HasFactory;
    use LogsActivity;

    protected $table='offer_details';
    protected $fillable = ['offer_id', 'offer_type_id'];
    protected static $logAttributes = ['offer_id', 'offer_type_id'];

    protected static function newFactory()
    {
        return \Modules\Admin\Database\factories\OfferDetailsFactory::new();
    }

    public function hotel(){

        $hotels =  $this->belongsTo(Hotel::class, 'offer_type_id');
        return $hotels->with('hotelRooms');


//        $hotels->getQuery()->whereNotNull('lowest_room_price');
        dd($hotels->get()) ;
    }
    public function city(){
        return $this->belongsTo(City::class, 'offer_type_id');
    }
}
