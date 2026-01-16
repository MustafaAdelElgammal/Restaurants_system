<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HotelRoomFacility extends Model
{
    use HasFactory;

    protected $fillable = ['hotel_id', 'room_id', 'facility_id', 'count','facility_parent_id'];
    
    protected $table = 'hotel_room_facilities';
    
    protected static function newFactory()
    {
        return \Modules\Admin\Database\factories\HotelRoomFacilityFactory::new();
    }
    
    public function getParentFacility()
    {
        return $this->belongsTo('Modules\Admin\Entities\RoomsFacilities','facility_parent_id','id');
    }
    
    public function getFacilitiesIds()
    {
        return HotelRoomFacility::where('room_id',$this->room_id)->where('facility_parent_id',$this->facility_parent_id)->pluck('facility_id');
    }

    public function getFacilitiesName($facilities_ids)
    {
        return implode(' , ',RoomsFacilities::whereIn('id',explode(',',$facilities_ids))->pluck('name')->toArray());
    }

    public function getFacilityById($facilities_ids){
        return RoomsFacilities::whereIn('id',explode(',',$facilities_ids))->get();

    }
}
