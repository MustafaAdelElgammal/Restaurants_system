<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class MealSize extends JsonResource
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
        $meal_size_price = $this->getMealSizePrice($request->branch_id);
        //$country = Country::select('id','name_'.$lang.' as name','img','lang_code','currency_code','phone_code','country_code')->where('id',$this->country_id)->where('status',1)->first();
        //dd($meal_size_price);
        return [
            'id' => $this->id.'',
            'size_id' => $this->size_id.'',
            'size_title' => (($lang == 'en')?$this->getSize->title_en:$this->getSize->title_ar).'',
            
            'price' => $meal_size_price['meal_size_price'].'',
            'discount_price' => ($meal_size_price['discount_price'] > 0)?$meal_size_price['meal_size_discount_price']:'',
        ];
    }
}
