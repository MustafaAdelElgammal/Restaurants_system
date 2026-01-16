<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OrderMeal extends JsonResource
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
        $choices = [];
        if(count($this->getOrderMealChoices) > 0){
            foreach($this->getOrderMealChoices as $sub_choice){
                $choices[] = ($lang == 'en')?$sub_choice->getSubChoice->title_en:$sub_choice->getSubChoice->title_ar;
            }
        }
        
        return [
            'id' => $this->id.'',
            'meal_title' => ($this->getMeal)?(($lang == 'en')?$this->getMeal->title_en:$this->getMeal->title_ar):'',
            'meal_image' => ($this->getMeal->image != "")?url('uploads/meals/source').'/'.$this->getMeal->image:"",
            'size_title' => ($this->size_id != null && $this->size_id != '')?(($lang == 'en')?$this->getMealSize->getSize->title_en:$this->getMealSize->getSize->title_ar):'',
            'price' => $this->price.'',
            'quantity' => $this->quantity.'',
            'sub_choices_price' => $this->sub_choices_price.'',
            'primary_price' => $this->primary_price.'',
            'total_price' => $this->total_price.'',
            'comment' => $this->comment.'',
            'choices' => $choices
        ];
    }
}