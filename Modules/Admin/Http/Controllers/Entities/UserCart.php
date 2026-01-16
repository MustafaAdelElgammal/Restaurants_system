<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UserCart extends Model
{
    use HasFactory;

    protected $table = 'user_carts';
    protected $fillable = ['user_id','type','cart_number','expired_date','holder_name','token_name'];
    
    protected static function newFactory()
    {
        return \Modules\Admin\Database\factories\SlideshowFactory::new();
    }
}
