<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class SystemNotifications extends Model
{
    protected $table = 'system_notifications';
    
    protected $fillable = [
        'title','text','send_status','meal_id','image'
    ];
}