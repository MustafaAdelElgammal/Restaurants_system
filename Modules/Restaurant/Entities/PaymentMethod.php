<?php

namespace Modules\Restaurant\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PaymentMethod extends Model
{
    use SoftDeletes;
    
    protected $fillable = ['title_ar','title_en','order_by','status','show_website','show_android','show_apple','image'];

    protected $table = "payment_methods";

}
