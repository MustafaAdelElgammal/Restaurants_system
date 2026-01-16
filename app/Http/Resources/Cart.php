<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class Cart extends JsonResource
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
            'service_charge' => $this->service_charge.'',
            'delivery_cost' => $this->delivery_cost.'',
            'vat' => $this->vat.'',
            'primary_price' => $this->primary_price.'',
            'vat_cost' => $this->vat_cost.'',
            'service_charge_cost' =>  $this->service_charge_cost.'',
            'coupon' =>  $this->coupon.'',
            'coupon_discount' =>  $this->coupon_discount.'',
            'coupon_cost' =>  $this->coupon_cost.'',
            'offer_discount' => $this->offer_discount.'',
            'wallet_discount' => $this->wallet_discount.'',
            'net_price' => $this->net_price.'',
            'total_price' => $this->total_price.'',
            'special_requests' => $this->special_requests.'',
            'free_delivery' => $this->free_delivery.'',
            'pickup_status' => $this->pickup_status.'',
            'order_type' => $this->order_type.'',
            'cart_meals' => CartMeal::collection($this->getCartMeals),
        ];
    }
}
