<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CartMeal extends JsonResource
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
        if($this->getCartMealChoices != null && count($this->getCartMealChoices) > 0){
            foreach($this->getCartMealChoices as $cart_meal_choice){
                $choices[] = ($lang == 'en')?$cart_meal_choice->sub_choice_title_en:$cart_meal_choice->sub_choice_title_ar;
            }
        }
        return [
            'id' => $this->id.'',
            'meal_id' => $this->meal_id.'',
            'meal_title' => (($lang == 'en')?$this->meal_title_en:$this->meal_title_ar).'',
            'meal_image' => ($this->getMeal->image != "")?url('uploads/meals/source').'/'.$this->getMeal->image:"",
            'price' => $this->price.'',
            'quantity' => $this->quantity.'',
            'comment' => $this->comment.'',
            'size_id' => $this->size_id.'',
            'size_title' => (($lang == 'en')?$this->size_title_en:$this->size_title_ar).'',
            'cart_item_id' => $this->cart_item_id.'',
            'sub_choices_price' => $this->sub_choices_price.'',
            'primary_price' => $this->primary_price.'',
            'total_price' => $this->total_price.'',
            'choices' => $choices
        ];
    }
}
