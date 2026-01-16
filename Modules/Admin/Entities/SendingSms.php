<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class SendingSms extends Model
{
    protected $table = 'sending_sms';
    
    protected $fillable = [
        'user_id','phone','text','sms_notification_id','status'
    ];
    public function getUser()
    {
        return $this->belongsTo(\App\Models\User::class,'user_id','id');
    }
    
    
}