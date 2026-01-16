<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HotelFacility extends Model
{
    use HasFactory;

    protected $fillable = ['hotel_id', 'facility_id','facility_parent_id', 'count'];
    protected $table = 'hotel_facilities';

    public function facility(){
        return$this->belongsTo(Facility::class, 'facility_id');
    }
    protected static function newFactory()
    {
        return \Modules\Admin\Database\factories\HotelFacilityFactory::new();
    }

    public function getParentFacility()
    {
        return $this->belongsTo('Modules\Admin\Entities\Facility','facility_parent_id','id');
    }

    public function getFacilitiesIds()
    {
        return HotelFacility::where('hotel_id',$this->hotel_id)->where('facility_parent_id',$this->facility_parent_id)->pluck('facility_id');
    }

    public function getFacilitiesName($facilities_ids)
    {
        return implode(' , ',Facility::whereIn('id',explode(',',$facilities_ids))->pluck('name')->toArray());
    }
}
