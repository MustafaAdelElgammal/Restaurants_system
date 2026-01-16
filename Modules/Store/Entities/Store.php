<?php

namespace Modules\Store\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Modules\Site\Entities\Country;
use Modules\Site\Entities\Region;
use Modules\Site\Entities\Area;
use Modules\Store\Entities\Employee;
use Modules\Restaurant\Entities\Branch;
use Modules\Admin\Entities\Company;
use Modules\Store\Entities\ReceiveItem;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Traits\AutoIncrementCode;
use Illuminate\Database\Eloquent\SoftDeletes;


class Store extends Model
{
    use HasFactory,AutoIncrementCode,SoftDeletes,LogsActivity;
 public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
        ->logOnly(['*'])
        ->logOnlyDirty() // Only log changed attributes
        ->dontSubmitEmptyLogs();
    }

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
      
    public function employee(){
        return $this->belongsTo(Employee::class,'employee_id'); 
    }
    public function branch(){
        return $this->belongsTo(Branch::class,'branch_id'); 
    }
    public function company(){
        return $this->belongsTo(Company::class,'company_id'); 
    }
     public function recive_items(): MorphMany
    {
        return $this->morphMany(ReceiveItem::class, 'vendor_or_store');
    }
    
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class);
    }
    protected static function newFactory()
    {
        return \Modules\Store\Database\factories\StoreFactory::new();
    }
}
