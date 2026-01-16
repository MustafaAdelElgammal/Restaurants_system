<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'default_lang',
        'lat',
        'long',
        'email',
        'telphone',
        'mobile',
        'facebook',
        'linkedin',
        'youtube',
        'google_link',
        'instgram',
        'snapchat',
        'twitter',
        'address',
        'address_ar',
        'markup'
        ];
    
    protected static function newFactory()
    {
        return \Modules\Admin\Database\factories\SettingFactory::new();
    }
}
