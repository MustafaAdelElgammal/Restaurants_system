<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use LogsActivity;

class VoucherDetails extends Model
{
    use HasFactory;
    protected $table = 'voucher_details';
    protected $fillable = ['voucher_id', 'voucher_type_id'];
    
    protected static $logAttributes = ['voucher_id', 'voucher_type_id'];
    protected static function newFactory()
    {
        return \Modules\Admin\Database\factories\VoucherDetailsFactory::new();
    }
}
