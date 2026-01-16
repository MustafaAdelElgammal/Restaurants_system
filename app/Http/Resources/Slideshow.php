<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class Slideshow extends JsonResource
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
            'title' => $this->title,
            'text' => $this->text,
            'image' => ($this->image != "")?url('uploads/slideshow/source').'/'.$this->image:"",
            'meal_id' => $this->meal_id.'',
            'order_by' => $this->order_by
        ];
    }
}
