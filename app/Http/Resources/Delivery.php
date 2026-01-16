<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
//use Modules\Admin\Entities\Country;
//use App\Http\Resources\Country as CountryResource;

class Delivery extends JsonResource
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
            'branch' => ($lang == 'en')?$this->getBranch->title_en:$this->getBranch->title_ar,
            'name' => $this->name.'',
            'email' => $this->email.'',
            'phone' => $this->phone.'',
            'image' => ($this->image != "")?url('uploads/delivery/source').'/'.$this->image:"",
            //'country' => ($country != null && $country != '')? new CountryResource($country):null,
            'address' => $this->address.'',
        ];
    }
}
