<?php

namespace Modules\Financial\Entities;

use Illuminate\Database\Eloquent\Model;

class Expenses extends model
{

    protected $table = 'expense';
    protected $fillable = ['admin_id', 'expense_type_id', 'amount','note','branch_id','image','type'];

 
    public function Admin(){
        
        return $this->belongsTo(\Modules\Admin\Entities\Admin::class, 'admin_id');
    }
    public function Branch(){
        
        return $this->belongsTo(\Modules\Restaurant\Entities\Branch::class, 'branch_id');
    }
    public function ExpenseType(){
        
        return $this->belongsTo(\Modules\Financial\Entities\ExpenseType::class, 'expense_type_id');
    }
}
