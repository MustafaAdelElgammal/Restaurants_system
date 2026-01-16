<?php

namespace Modules\Restaurant\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Booking extends Model
{

    protected $fillable = ['name','phone','date','time','no_agent','seat','description'];

    protected $table = "booking";

}
