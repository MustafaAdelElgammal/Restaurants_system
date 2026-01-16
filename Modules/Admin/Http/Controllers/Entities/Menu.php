<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Menu extends Model
{
    use HasFactory;

    protected $table = 'menus';
    protected $fillable = ['name','status'];
    
    protected static function newFactory()
    {
        return \Modules\Admin\Database\factories\MenuFactory::new();
    }
}
