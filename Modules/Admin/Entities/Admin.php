<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Spatie\Activitylog\Traits\LogsActivity;
use Modules\Financial\Entities\FinancialBox;

class Admin extends Authenticatable
{
    use HasFactory;
    use Notifiable;
    use HasRoles;
    use LogsActivity;

    protected $guard = 'admin';

    protected $fillable = ['name', 'email', 'password', 'active','branch_id'];
    protected static $logAttributes = ['name', 'email', 'password', 'active'];

    protected static function newFactory()
    {
        return \Modules\Admin\Database\factories\AdminFactory::new();
    }
    
    public function Branch(){
        
        return $this->belongsTo(\Modules\Restaurant\Entities\Branch::class, 'branch_id');
    }
    
    public function hasFinanceBox()
    {
        return FinancialBox::where('admin_id',$this->id)->where('type','admin')->where('status',1)->first();
    }
}
