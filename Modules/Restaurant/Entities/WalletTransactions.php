<?php

namespace Modules\Restaurant\Entities;

use Illuminate\Database\Eloquent\Model;

class WalletTransactions extends Model
{
    protected $fillable = [
        'user_id','balance','status','points','order_id'
    ];
    
    public function getUser()
    {
        return $this->belongsTo(\App\Models\User::class,'user_id','id');
    }
    
}
