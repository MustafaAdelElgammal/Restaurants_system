<?php

namespace Modules\Financial\Entities;

use Illuminate\Database\Eloquent\Model;

class Atm extends model
{

    protected $table = 'atm';
    protected $fillable = ['bank', 'code', 'status','branch_id'];

 
    public function Branch(){
        
        return $this->belongsTo(\Modules\Restaurant\Entities\Branch::class, 'branch_id');
    }
}
