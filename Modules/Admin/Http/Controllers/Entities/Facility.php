<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Facility extends Model
{
    use HasFactory;

    protected $fillable = ['name','name_ar','icon','svg_icon', 'has_sub', 'parent_id','status','hotelbed_id'];
    protected $table = 'facilities';

    public function parentFacility(){
        return $this->belongsTo(Facility::class, 'parent_id');
    }
    protected static function newFactory()
    {
        return \Modules\Admin\Database\factories\FacilityFactory::new();
    }

    public function hotels()
    {
        return $this->belongsToMany(Hotel::class);
    }
}
