<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Supplier extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'search_count', 'status'];
    protected $table = 'suppliers';
    protected static function newFactory()
    {
        return \Modules\Admin\Database\factories\SupplierFactory::new();
    }
}
