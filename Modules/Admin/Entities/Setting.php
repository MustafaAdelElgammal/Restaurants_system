<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Setting extends Model
{
    protected $fillable = [
        'default_lang',
        'hotline',
        'phone1',
        'phone2',
        'phone3',
        'email',
        'contact_email',
        'admin_email',
        'android_url',
        'android_app_ver',
        'ios_url',
        'google_link',
        'ios_app_ver',
        'facebook',
        'youtube',
        'twitter',
        'instgram',
        'tiktok',
        'sms_user_name',
        'sms_password',
        'sms_sender',
        'career_email',
        'delivery_time',
        'minimum_charge',
        'service_charge',
        'vat',
        'subscription_date',
        'expiry_date',
        'point_value',
        'pickup_time',
        'pre_order',
        'date_time_order',
        'pre_order_text',
        'pre_order_text_ar',
        'pre_order_text_status',
        'fcm_token',
        'open_time',
        'close_time',
        'pickup_status',
        'delivery_status',
        'dine_in_status',
        'client_id',
    ];

    use HasFactory;

    protected static function newFactory()
    {
        return \Modules\Admin\Database\factories\SettingFactory::new();
    }
}
