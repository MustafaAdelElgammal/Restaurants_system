<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class Package extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        if($request->header('lang') == 'ar'){
            $lang = 'ar';
        }else{
            $lang = 'en';
        }
        return [
            'name' => $this->name.'',
            'price' => $this->price.'',
            'branches_count' => $this->branches_count.'',
            'extra_branch_price' => $this->extra_branch_price.'',
            'mobile_app_price' => $this->mobile_app_price.'',
            'pos_system_price' =>$this->pos_system_price.'',
            'pickup_status' => $this->pickup_status.'',
            'table_reservations_status' => $this->table_reservations_status.'',
            'pre_order_status' => $this->pre_order_status.'',
            'order_throttling_status' => $this->order_throttling_status.'',
            'notifications_count' => $this->notifications_count.'',
            'custom_checkout_fields_status' => $this->custom_checkout_fields_status.'',
            'storage_space' => $this->storage_space.'',
            'coupons_status' => $this->coupons_status.'',
            'sms_text_msg_status' => $this->sms_text_msg_status.'',
            'crm_status' => $this->crm_status.'',
            'feedback_status' => $this->feedback_status.'',
            'contact_form_status' => $this->contact_form_status.'',
            'systems_Integrations_status' =>$this->systems_Integrations_status.'',
            'chat_support_status' => $this->chat_support_status.'',
            'help_center_status' => $this->help_center_status.'',
            'customer_segmentation_status' => $this->customer_segmentation_status.'',
            'tracking_pixels_status' => $this->tracking_pixels_status.'',
            'manual_ordering_status' => $this->manual_ordering_status.'',
            'cross_selling_status' => $this->cross_selling_status.'',
            'status' => $this->status.'',
            
        ];
    }
}
