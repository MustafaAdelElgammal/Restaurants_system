<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Modules\Admin\Entities\Country;
use Modules\Admin\Entities\Region;
use Modules\Admin\Entities\Area;
use App\Traits\AutoIncrementCode;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends Model
{
    use HasFactory,AutoIncrementCode;


    protected $guarded = [];
    
    public function status()
    {
        return $this->status ? __('admin.Active') : __('admin.Inactive');
    }
   
    public function country(){
        return $this->belongsTo(Country::class,'country_id'); 
    }
    public function region(){
        return $this->belongsTo(Region::class,'region_id'); 
    }
    public function area(){
        return $this->belongsTo(Area::class,'area_id'); 
    }

}
