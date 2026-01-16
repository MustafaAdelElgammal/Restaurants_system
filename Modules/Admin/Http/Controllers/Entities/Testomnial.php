<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use DB;
use DateTime;
use App\Jobs\HotelbedSearch;
use Illuminate\Database\Eloquent\SoftDeletes;

class Testomnial extends Model
{
    protected $table = 'testomnials';
    
    protected $fillable = [
        'name','name_ar','position','position_ar',
        'text','text_ar','image','status','order_by'
    ];
}
