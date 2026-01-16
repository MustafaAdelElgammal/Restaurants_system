<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class Menu extends JsonResource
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
            'title' => (($lang == 'en')?$this->title_en:$this->title_ar).'',
            'image' => ($this->image != "")?url('uploads/menus/source').'/'.$this->image:"",
            // 'meals' => HomeMeal::collection($this->getMeals)
            'meals' => HomeMeal::collection($this->checkbranchmeal($request->branch_id,$request->pickup_status))
        ];
    }
}
