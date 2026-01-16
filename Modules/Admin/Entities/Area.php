<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Restaurant\Entities\Branch; 

class Area extends Model
{
    use SoftDeletes;

    protected $fillable = ['name_en', 'name_ar', 'status','branch_id','polygon','lat','lng','delivery_time','delivery_cost'];
    
    protected $casts = [
        'polygon' => 'array',
    ];
    
    public function Branch(){
        return $this->belongsTo(Branch::class, 'branch_id');
    }
}
