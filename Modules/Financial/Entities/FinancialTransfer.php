<?php

namespace Modules\Financial\Entities;

use Illuminate\Database\Eloquent\Model;

class FinancialTransfer extends model
{

    protected $table = 'financial_transfer';
    protected $fillable = ['admin_id', 'financal_box_id', 'to_financal_box_id','to_admin_id','status','note','amount'];
    
    public function Admin(){
        
        return $this->belongsTo(\Modules\Admin\Entities\Admin::class, 'admin_id');
    }
    public function ToAdmin(){
        
        return $this->belongsTo(\Modules\Admin\Entities\Admin::class, 'to_admin_id');
    }
    public function FinancialBox(){
        
        return $this->belongsTo(\Modules\Financial\Entities\FinancialBox::class, 'financal_box_id');
    }
    public function ToFinancialBox(){
        
        return $this->belongsTo(\Modules\Financial\Entities\FinancialBox::class, 'to_financal_box_id');
    }

 
}
