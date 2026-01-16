<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class Address extends JsonResource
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
            //'region' => ($this->getRegion)?array('id' => $this->getRegion->id,'name' => (($lang == 'en')?$this->getRegion->name_en:$this->getRegion->name_ar)):null,
            'area' => ($this->getArea)?array('id' => $this->getArea->id,'name' => (($lang == 'en')?$this->getArea->name_en:$this->getArea->name_ar)):null,
            'sub_region' => $this->sub_region.'',
            'street' => $this->street.'',
            'special_sign' => $this->special_sign.'',
            'building_number' => $this->building_number.'',
            'floor_number' => $this->floor_number.'',
            'main_phone' => $this->main_phone.'',
            'phone' => $this->phone.'',
            'apartment_number' => $this->apartment_number.'',
            'extra_info' => $this->extra_info.'',
            'latitude' => $this->latitude.'',
            'longitude' => $this->longitude.'',
        ];
    }
}
