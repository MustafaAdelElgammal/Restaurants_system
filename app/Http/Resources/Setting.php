<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class Setting extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        
        return [
            'hotline' => ($this->hotline != null && $this->hotline != '')?url('uploads/configuration/source/'.$this->hotline):'',
            'phone1' => $this->phone1.'',
            'contact_email' => $this->contact_email.'',
            'facebook','youtube' => $this->facebook.'',
            'twitter' => $this->twitter.'',
            'instgram' => $this->instgram.'',
            'tiktok' => $this->tiktok.'',
            'delivery_time' => $this->delivery_time.'',
            'minimum_charge' => $this->minimum_charge.'',
            'service_charge' => $this->service_charge.'',
            'vat' => $this->vat.'',
            'phone2' => $this->phone2.'',
            'pickup_status' => $this->pickup_status.'',
            'delivery_status' => $this->delivery_status.'',
            'dine_in_status' => $this->dine_in_status.'',
            'phone3' => $this->phone3.''
        ];
    }
}
