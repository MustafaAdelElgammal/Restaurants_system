<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class Order extends JsonResource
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
            'id' => $this->id.'',
            'branch' => ($this->getBranch)?array('id' => $this->getBranch->id,'title' => (($lang == 'en')?$this->getBranch->title_en:$this->getBranch->title_ar),'lat' => $this->getBranch->lat,'lng' => $this->getBranch->lng):null,
            'payment_method' => ($this->getPaymentMethod)?array('id' => $this->getPaymentMethod->id,'title' => (($lang == 'en')?$this->getPaymentMethod->title_en:$this->getPaymentMethod->title_ar)):null,
            'address' => ($this->getUserAddress)? new Address($this->getUserAddress):null,
            'distance' => $this->calcDistance(),
            'status' => __('home.'.\Modules\Restaurant\Entities\Order::$status[$this->status],[],$lang),
            'status_code' => $this->status,
            'payment_status' => $this->payment_status.'',
            'user' => ($this->getUser)?array('id' => $this->getUser->id.'','name' => $this->getUser->name):null,
            'referenceNumber' => $this->referenceNumber.'',
            'primary_price' => $this->primary_price.'',
            'service_charge_cost' => $this->service_charge_cost.'',
            'vat_cost' => $this->vat_cost.'',
            'delivery_cost' =>$this->delivery_cost.'',
            'coupon' => $this->coupon.'',
            'coupon_cost' => $this->coupon_cost.'',
            'offer_discount' => $this->offer_discount.'',
            'order_type' => $this->order_type.'',
            'net_price' => $this->net_price.'',
            'created_at' => $this->created_at.'',
            'meals' => OrderMeal::collection($this->getOrderMeals)
        ];
    }
}
