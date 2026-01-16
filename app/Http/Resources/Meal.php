<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class Meal extends JsonResource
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
        $meal_price = $this->getMealPrice($request->branch_id);
        //$country = Country::select('id','name_'.$lang.' as name','img','lang_code','currency_code','phone_code','country_code')->where('id',$this->country_id)->where('status',1)->first();
        //dd($meal_price);
        return [
            'id' => $this->id.'',
            'title' => (($lang == 'en')?$this->title_en:$this->title_ar).'',
            'description' => (($lang == 'en')?$this->description_en:$this->description_ar).'',
            'image' => ($this->image != "")?url('uploads/meals/source').'/'.$this->image:"",
            //'country' => ($country != null && $country != '')? new CountryResource($country):null,
            'sizes' => ($this->has_sizes == 1 && $this->getMealSizes != null && count($this->getMealSizes) > 0)?MealSize::collection($this->getMealSizes):[],
            'price' => $meal_price['meal_price'].'',
            'discount_price' => ($meal_price['discount_price'] > 0)?$meal_price['meal_discount_price']:'',
            'choices' => ($this->getMealChoices != null && count($this->getMealChoices) > 0)?MealChoice::collection($this->getMealChoices):[],
        ];
    }
}
