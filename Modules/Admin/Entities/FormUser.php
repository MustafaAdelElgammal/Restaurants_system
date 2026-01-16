<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Restaurant\Entities\Branch; 

use DB;

class FormUser extends Model
{
    protected $table = 'form_users';
    
    protected $fillable = [
        'form_id','branch_id','order_id','name','phone','visit_date','visit_time'
    ];
    
    public function getForm()
    {
        return $this->belongsTo(Forms::class,'form_id','id');
    }
    
    public function getBranch()
    {
        return $this->belongsTo(Branch::class,'branch_id','id');
    }
    public function getOrder()
    {
        return $this->belongsTo(Order::class,'order_id','id');
    }
    
    
}
