<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use DB;
use Request;

class HotelRooms extends Model
{
    use \Staudenmeir\EloquentEagerLimit\HasEagerLimit;
    use HasFactory;

    protected $fillable = ['booking_room_id', 'hotel_id', 'name', 'name_ar', 'price', 'size', 'parking', 'wifi', 'view', 'type', 'bath', 'status', 'supplier',
        'max_persons', 'min_persons', 'max_adults', 'min_adults', 'max_children', 'min_children', 'refundable','hotelbed_code','dotw_code','TBO_code'];
    protected $table = 'hotel_rooms';

    protected static function newFactory()
    {
        return \Modules\Admin\Database\factories\HotelRoomsFactory::new();
    }

    public function subFacilities()
    {
        return $this->hasMany(RoomsFacilities::class, 'parent_id');
    }

    public function facilities()
    {
        return $this->belongsToMany(RoomsFacilities::class, 'hotel_room_facilities', 'room_id', 'facility_id');
    }

    public function getFacilitiesTitlesSearch()
    {
        $main_facilities_ids = RoomsFacilities::where('status', 1)->where('show_search', 1)->where('has_sub', 1)->where('parent_id', 0)->pluck('id');
        $roomFacilities = HotelRoomFacility::select('facility_parent_id', DB::raw('GROUP_CONCAT(facility_id) as facilities'))
            ->where('room_id', $this->id)
            ->whereIn('facility_parent_id', $main_facilities_ids)
            ->groupBy('facility_parent_id')->get();
        $text = '';
        foreach ($roomFacilities as $key => $facility) {
            $text .= $facility->getFacilitiesName($facility->facilities);
            if ($key != (count($roomFacilities) - 1)) {
                $text .= ' / ';
            }
        }
        return $text;
    }

    public function getFacilitiesSearch()
    {
        $main_facilities_ids = RoomsFacilities::where('status', 1)->where('show_search', 1)->where('has_sub', 1)->where('parent_id', 0)->pluck('id');

        $roomFacilities = [];
        if ($main_facilities_ids != null && count($main_facilities_ids) > 0) {
            $roomFacilities = HotelRoomFacility::select('facility_parent_id', DB::raw('GROUP_CONCAT(facility_id) as sub_facilities'))
                ->where('room_id', $this->id)
                ->whereIn('facility_parent_id', $main_facilities_ids)
                ->groupBy('facility_parent_id')->get();
        }
        return $roomFacilities;
    }

    public function roomImages()
    {
        return $this->hasMany(RoomImage::class, 'room_id');
    }

    public function hotel()
    {
        return $this->belongsTo(Hotel::class, 'hotel_id');
    }

    public function getMainFacilities()
    {
        $main_facility = RoomsFacilities::where('name', 'like', '%main rooms facilit%')->where('status', 1)->where('has_sub', 1)->where('parent_id', 0)->first();

        $roomFacilities = [];

        if ($main_facility != null && $main_facility != '') {
            $roomFacilities = HotelRoomFacility::select('facility_parent_id', DB::raw('GROUP_CONCAT(facility_id) as sub_facilities'))
                ->where('room_id', $this->id)
                ->where('facility_parent_id', $main_facility->id)
                ->groupBy('facility_parent_id')->first();
        }

        return $roomFacilities;
    }

    public function getRoomFacilities()
    {
        $roomFacilities = HotelRoomFacility::join('rooms_facilities', 'rooms_facilities.id', '=', 'hotel_room_facilities.facility_parent_id')
            ->select('hotel_room_facilities.facility_parent_id', DB::raw('GROUP_CONCAT(hotel_room_facilities.facility_id) as sub_facilities'))
            ->where('hotel_room_facilities.room_id', $this->id)
            ->where('rooms_facilities.show_search', 0)
            ->groupBy('hotel_room_facilities.facility_parent_id')->get();

        return $roomFacilities;
    }

    public function count($rooms, $adults, $children)
    {
        $total_person = ($adults + $children);
        $count1 = floor(($total_person / $this->max_persons));
        $remain_person = ($total_person - ($count1 * $this->max_persons));
        $count2 = ceil(($remain_person / $this->max_persons));
        return $count2;
    }

    public function supplier(){
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

}
