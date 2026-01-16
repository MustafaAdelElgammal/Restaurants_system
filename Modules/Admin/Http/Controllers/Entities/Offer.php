<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\Traits\LogsActivity;

class Offer extends Model
{
    use HasFactory;
    use LogsActivity;

    protected $fillable = [];

    protected static function newFactory()
    {
        return \Modules\Admin\Database\factories\OfferFactory::new();
    }
    public function offerDetails(){
        return $this->hasMany(OfferDetails::class, 'offer_id');
    }
}
