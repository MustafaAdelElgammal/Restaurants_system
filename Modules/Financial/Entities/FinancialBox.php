<?php

namespace Modules\Financial\Entities;

use Illuminate\Database\Eloquent\Model;

class FinancialBox extends model
{

    protected $table = 'financial_box';
    protected $fillable = ['admin_id', 'admin_name', 'status','balance','branch_id','type'];

 
    public function Admin(){
        
        return $this->belongsTo(\Modules\Admin\Entities\Admin::class, 'admin_id');
    }
    public function Branch(){
        
        return $this->belongsTo(\Modules\Restaurant\Entities\Branch::class, 'branch_id');
    }
    
    public function typeName(){
        if($this->type == 'admin'){
            return $this->belongsTo(\Modules\Financial\Entities\Admin::class, 'admin_id');
        }elseif($this->type == 'atm'){
            return $this->belongsTo(\Modules\Financial\Entities\Atm::class, 'admin_id');
        }
    }
}
