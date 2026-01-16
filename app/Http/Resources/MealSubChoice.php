<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class MealSubChoice extends JsonResource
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
            'price' => $this->price.''
        ];
    }
}
