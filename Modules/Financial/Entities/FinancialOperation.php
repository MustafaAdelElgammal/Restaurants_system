<?php

namespace Modules\Financial\Entities;

use Illuminate\Database\Eloquent\Model;

class FinancialOperation extends model
{

    protected $table = 'financial_operation';
    protected $fillable = ['operation_id', 'operation_type', 'type','payment_type','value','balance','admin_id','financal_box_id'];

    public function Admin(){
        
        return $this->belongsTo(\Modules\Admin\Entities\Admin::class, 'admin_id');
    }
    public function FinancialBox(){
        
        return $this->belongsTo(\Modules\Financial\Entities\FinancialBox::class, 'financal_box_id');
    }
    
     public function OperationType(){
        if($this->operation_type == 'order'){
            return $this->belongsTo(\Modules\Restaurant\Entities\Order::class, 'operation_id');
        }elseif($this->operation_type == 'transfer'){
            return $this->belongsTo(\Modules\Financial\Entities\FinancialTransfer::class, 'operation_id');
        }elseif($this->operation_type == 'expenses'){
            return $this->belongsTo(\Modules\Financial\Entities\Expenses::class, 'operation_id');
        }elseif($this->operation_type == 'box'){
            return $this->belongsTo(\Modules\Financial\Entities\FinancialBox::class, 'operation_id');

        }else{
            
        }
    }
}
