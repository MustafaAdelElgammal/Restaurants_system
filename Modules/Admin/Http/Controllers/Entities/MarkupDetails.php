<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\Traits\LogsActivity;

class MarkupDetails extends Model
{
    use HasFactory;
    use LogsActivity;

    protected $table='markup_details';
    protected $fillable = ['markup_id', 'markup_type_id'];
    protected static $logAttributes = ['markup_id', 'markup_type_id'];

    protected static function newFactory()
    {
        return \Modules\Admin\Database\factories\MarkupDetailsFactory::new();
    }
}
