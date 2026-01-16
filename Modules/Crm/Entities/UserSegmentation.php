<?php

namespace Modules\Crm\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserSegmentation extends Model
{
    use SoftDeletes;
    
    protected $fillable = ['title','type','type_value','days_count'];

    protected $table = 'users_segmentations';
}
