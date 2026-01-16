<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SearchGooglePlace extends Model
{
    use HasFactory;

    protected $fillable = ['search_text','google_response','display_text','country_id','region_id','city_id','place_id'];
    protected $table = 'search_google_places';
    
    protected static function newFactory()
    {
        return \Modules\Admin\Database\factories\SearchHistoryFactory::new();
    }

    public function country (){
        return $this->belongsTo(Country::class, 'country_id');
    }
    public function region(){
        return $this->belongsTo(Region::class, 'region_id');
    }
    public function city(){
        return $this->belongsTo(City::class, 'city_id');
    }
}
