<?php

namespace Modules\Restaurant\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Address extends Model
{
    use SoftDeletes;
    
    protected $fillable = [
        'area_id','sub_region','street','phone','building_number','main_phone',
        'floor_number','apartment_number','special_sign','extra_info','user_id','latitude','longitude'
    ];

    protected $table = 'addresses';
    
    
    public function getArea()
    {
        return $this->belongsTo('Modules\Admin\Entities\Area','area_id','id');
    }
}
