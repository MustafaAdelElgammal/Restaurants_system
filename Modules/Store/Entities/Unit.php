<?php

namespace Modules\Store\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Modules\Store\Entities\Employee;
use Modules\Erp\Entities\Branch;
use Modules\Erp\Entities\Company;
use App\Traits\AutoIncrementCode;
use Modules\ReceivableAndPayable\Entities\StTransDetail;
use Illuminate\Database\Eloquent\SoftDeletes;

class Unit extends Model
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
  
    public function branch(){
        return $this->belongsTo(Branch::class,'branch_id'); 
    }
    public function company(){
        return $this->belongsTo(Company::class,'company_id'); 
    }
     public function st_trans_details()
    {
        return $this->hasMany(StTransDetail::class, 'unit_id');
    }
    
    protected static function newFactory()
    {
        return \Modules\Store\Database\factories\UnitFactory::new();
    }
}
