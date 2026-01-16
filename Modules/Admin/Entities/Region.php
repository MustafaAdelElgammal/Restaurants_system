<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Region extends Model
{
    use HasFactory;

    protected $fillable = ['name_en', 'name_ar', 'status','country_id','popular','img', 'hotel_status','latitude','longitude'];
    
    protected static function newFactory()
    {
        return \Modules\Admin\Database\factories\RegionFactory::new();
    }

    public function country(){
        return $this->belongsTo(Country::class, 'country_id');
    }
}
