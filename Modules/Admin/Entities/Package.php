<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Package extends Model
{
    protected $table = 'packages';

    protected $fillable = [
        'name',
        'price',
        'branches_count',
        'extra_branch_price',
        'mobile_app_price',
        'pos_system_price',
        'pickup_status',
        'table_reservations_status',
        'pre_order_status',
        'order_throttling_status',
        'notifications_count',
        'custom_checkout_fields_status',
        'storage_space',
        'coupons_status',
        'sms_text_msg_status',
        'crm_status',
        'feedback_status',
        'contact_form_status',
        'systems_Integrations_status',
        'chat_support_status',
        'help_center_status',
        'customer_segmentation_status',
        'tracking_pixels_status',
        'manual_ordering_status',
        'cross_selling_status',
        'status',
        
    ];

    use HasFactory;

    
}
