<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class City extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = ['name_en', 'name_ar', 'status','region_id', 'hotel_status','longitude','latitude', 'popular', 'image'];
    
    protected static function newFactory()
    {
        return \Modules\Admin\Database\factories\CityFactory::new();
    }
    public function region(){
        return $this->belongsTo(Region::class, 'region_id');
    }
}
