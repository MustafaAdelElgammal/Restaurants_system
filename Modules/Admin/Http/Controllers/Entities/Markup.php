<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\Traits\LogsActivity;

class Markup extends Model
{
    use HasFactory;
    use LogsActivity;

    protected $fillable = ['name', 'type', 'markup_type', 'markup', 'expire_date', 'status'];
    protected $table = 'markups';
    protected static $logAttributes = ['name', 'type', 'markup_type', 'markup', 'expire_date', 'status'];

    protected static function newFactory()
    {
        return \Modules\Admin\Database\factories\MarkupFactory::new();
    }
}
