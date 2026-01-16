<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PaymentMethod extends JsonResource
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
            'title' => (($lang == 'en')?$this->title_en:$this->title_ar).'',
            'image' => ($this->image != null && $this->image != '')?url('uploads/payment_methods/resize200/'.$this->image):'',
            'show_android' => $this->show_android.'',
            'show_apple' => $this->show_apple.'',
        ];
    }
}