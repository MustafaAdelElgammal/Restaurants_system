<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HotelAttraction extends Model
{
    use HasFactory;

    protected $fillable = ['hotel_id', 'name', 'attraction_category_id','lat', 'lng', 'distance', 'other_info'];
    protected  $table = 'hotel_attractions';
    
    protected static function newFactory()
    {
        return \Modules\Admin\Database\factories\HotelAttractionFactory::new();
    }
    
    public function getAttractionCategory()
    {
        return $this->belongsTo('Modules\Admin\Entities\HotelAttractionCategory','attraction_category_id','id');
    }
    public function getAttractionsList($ids){
        $IDs =  explode(',', $ids);

        $attractions = HotelAttraction::whereIn('id',$IDs)->get();
        return $attractions;
    }
    
}
