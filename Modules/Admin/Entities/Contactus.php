<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Contactus extends Model
{
    use HasFactory;

    protected $fillable = ['name','phone','email','subject','region_name','message'];
    protected $table = 'contact_us';

    protected static function newFactory()
    {
        return \Modules\Admin\Database\factories\ContactusFactory::new();
    }
}
