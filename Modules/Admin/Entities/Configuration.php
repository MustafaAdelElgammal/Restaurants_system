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
        'name','main_address','logo','icon',
        'header_code','lang','home_image','home_video',
        'footer_code','meta_desc','meta_key',
        'opening_hours_branches', 'opening_hours_delivery','about_us'
    ];
    
    protected static function newFactory()
    {
        return \Modules\Admin\Database\factories\ConfigurationFactory::new();
    }
}
