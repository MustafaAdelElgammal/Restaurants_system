<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class SmsNotifications extends Model
{
    protected $table = 'sms_notifications';
    
    protected $fillable = [
        'text','send_status','type'
    ];
}