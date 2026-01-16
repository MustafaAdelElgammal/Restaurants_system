<?php

namespace Modules\Restaurant\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DeliveryTrack extends Model
{
    use SoftDeletes;
    
    protected $fillable = ['delivery_id','latitude','longitude'];
    protected $table = 'delivery_track';
    
}
