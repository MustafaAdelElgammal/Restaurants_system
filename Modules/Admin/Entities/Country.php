<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\Traits\LogsActivity;

class Country extends Model
{
    use HasFactory;
    use LogsActivity;

    protected $fillable = [
        'name_en',
        'name_ar',
        'img',
        'status',
        'lang_code',
        'currency_code',
        'country_code',
        'country_code_2',
        'phone_code',
        'hotel_status'
    ];
    protected $table = 'countries';

    protected static function newFactory()
    {
        return \Modules\Admin\Database\factories\CountryFactory::new();
    }
    
    public function getRegions()
    {
        return $this->hasMany('Modules\Admin\Entities\Region','country_id','id');
    }
}
