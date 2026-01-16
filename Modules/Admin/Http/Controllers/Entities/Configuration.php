<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\Traits\LogsActivity;

class Configuration extends Model
{
    use HasFactory;
    use LogsActivity;

    protected $fillable = [
        'name','address','address2',
        'email','email_sales','email_ads',
        'sales_phone','phone','header_code',
        'footer_code','meta_desc','meta_key',
        'about','live_youtube','logo','imageall','icon',
    ];
    
    protected static function newFactory()
    {
        return \Modules\Admin\Database\factories\ConfigurationFactory::new();
    }
}
