<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use LogsActivity;

class Voucher extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'expire_date', 'discount', 'discount_type',
        'maximum_discount', 'minimum_nights', 'minimum_purchase',
        'user_limits_count', 'type', 'status'];
    protected $table = 'vouchers';

    protected static $logAttributes = [
        'name',
        'code',
        'expire_date', 'discount', 'discount_type',
        'maximum_discount', 'minimum_nights', 'minimum_purchase',
        'user_limits_count', 'type', 'status'];

    protected static function newFactory()
    {
        return \Modules\Admin\Database\factories\VoucherFactory::new();
    }
    
    public function voucherDetails(){
        return $this->hasMany(VoucherDetails::class, 'voucher_id');
    }
}
