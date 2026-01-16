<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class SendingNotifications extends Model
{
    protected $table = 'sending_notifications';
    
    protected $fillable = [
        'user_id','user_token','title' ,'text' ,'system_notification_id','status'
    ];
    
    public function SystemNotifications(){
        return $this->belongsTo(SystemNotifications::class, 'system_notification_id');
    }
}