<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
//use Modules\Admin\Entities\Country;
//use App\Http\Resources\Country as CountryResource;

class DeliveryBalanceOperation extends JsonResource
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
        
        //$country = Country::select('id','name_'.$lang.' as name','img','lang_code','currency_code','phone_code','country_code')->where('id',$this->country_id)->where('status',1)->first();

        return [
            'id' => $this->id.'',
            'amount' => $this->amount,
            'causer' => $this->causer.'',
            'status' => $this->status.'',
            'causer_title' => $this->getCauserName().'',
            'balance' => $this->balance."",
        ];
    }
}
