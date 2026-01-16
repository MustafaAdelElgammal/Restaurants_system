<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class MealChoice extends JsonResource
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
            'min' => $this->pivot->min.'',
            'max' => $this->pivot->max.'',
            'choice_title' => (($lang == 'en')?$this->title_en:$this->title_ar).'',
            'sub_choices' => MealSubChoice::collection($this->getMealSubChoices())
        ];
    }
}
