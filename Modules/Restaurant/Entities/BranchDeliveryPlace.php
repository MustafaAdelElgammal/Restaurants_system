<?php

namespace Modules\Restaurant\Entities;

use Illuminate\Database\Eloquent\Model;

class BranchDeliveryPlace extends Model
{

    protected $fillable = ['branch_id','area_id','delivery_cost'];
    protected $table = "branch_delivery_places";
    
    public function getBranch()
    {
        return $this->belongsTo(Branch::class,'branch_id','id');
    }
    // public function getRegion()
    // {
    //     return $this->belongsTo(\Modules\Admin\Entities\Region::class,'region_id','id');
    // }
    public function getArea()
    {
        return $this->belongsTo(\Modules\Admin\Entities\Area::class,'area_id','id');
    }
}
