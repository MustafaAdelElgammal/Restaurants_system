<?php

namespace Modules\Restaurant\Entities;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use DB;
use App;

class Meal extends Model
{
    protected $fillable = ['title_ar','title_en','slug','description_ar','description_en','best_sales_image_ar','best_sales_image_en','point','type',
        'order_by','status','image','price','menu_section_id','has_sizes','show_home','best_sales','meal_type'];

    protected $table = "meals";      
    
    public function choicesCheck($selected_choices)
    {
        $errors = '';
        
        if($this->getMealChoices != null && count($this->getMealChoices) > 0){
            foreach($this->getMealChoices as $key => $meal_choice){
                $min = $meal_choice->pivot->min;
                $max = $meal_choice->pivot->max;
                if ($min == 0 && $max > 0) {

                    if (isset($selected_choices[$meal_choice->id])) {
                        if (count($selected_choices[$meal_choice->id]) > $max) {
                            $message = '( '.((App::getLocale() == 'en')?$meal_choice->title_en:$meal_choice->title_ar).' ) '.trans('home.maximum_choices_is_') . $max;
                            $errors .= $message.'<br>';
                        }
                    }
                } else if ($min > 0 && $max == 0) {

                    $message = '( '.((App::getLocale() == 'en')?$meal_choice->title_en:$meal_choice->title_ar).' ) '.trans('home.minimum_choices_is_') . $min;
                    if (isset($selected_choices[$meal_choice->id])) {
                        if (count($selected_choices[$meal_choice->id]) < $min) {
                            $errors .= $message.'<br>';
                        }
                    } else {
                        $errors .= $message.'<br>';
                    }
                } else if ($min > 0 && $max > 0) {
                    //dd($min,$max);
                    if (isset($selected_choices[$meal_choice->id])) {
                        if (count($selected_choices[$meal_choice->id]) < $min) {
                            $message = '( '.((App::getLocale() == 'en')?$meal_choice->title_en:$meal_choice->title_ar).' ) '.trans('home.minimum_choices_is_') . $min;
                            //dd($message);
                            $errors .= $message.'<br>';
                        } else if (count($selected_choices[$meal_choice->id]) > $max) {
                            $message = '( '.((App::getLocale() == 'en')?$meal_choice->title_en:$meal_choice->title_ar).' ) '.trans('home.maximum_choices_is_') . $max;
                            //dd($message);
                            $errors .= $message.'<br>';
                        }
                    } else {
                        $message = '( '.((App::getLocale() == 'en')?$meal_choice->title_en:$meal_choice->title_ar).' ) '.trans('home.minimum_choices_is_') . $min;
                        //dd($message);
                        $errors .= $message.'<br>';
                    }
                } else {
                    continue;
                }
            }
        }
        return $errors;
    }
    
    public function sizes()
    {
        return $this->belongsToMany(Size::class, 'meal_sizes', 'meal_id', 'size_id')->withPivot('id', 'price');
    }
    
    public function getMealChoices()
    {
        return $this->belongsToMany(Choice::class, 'meal_choices', 'meal_id', 'choice_id')
            ->where('choices.status',1)->orderBy('meal_choices.order_by')
            ->withPivot('id','min', 'max');
        //return $this->hasMany(MealChoice::class,'meal_id','id')->orderBy('order_by');
    }
    
    public function get_meal_choices()
    {
        return $this->hasMany(MealChoice::class,'meal_id','id')->orderBy('order_by');
    }
    
    public function getAllMealSizes() {
        return $this->hasMany(MealSize::class,'meal_id','id')->orderBy('order_by');
    }
    
    public function getMealSizes() {
        return $this->hasMany(MealSize::class,'meal_id','id')->where('status',1)->orderBy('order_by');
    }
    public function getMealSizeBranchPrice($branch_id,$size_id)
    {
        $price = $this->getMealPrices->where('branch_id',$branch_id)->where('size_id',$size_id)->first();
        $meal_size_price = ($price)?$price->price:$this->getMealSizes[0]->price;
        
        $meal_size_discount_price = 0;
        $discount_price = 0;
        $discount_price = $this->getofferPrice($branch_id,$meal_size_price);
        
        //dd($discount_price,);
        return ['meal_size_price' => round($meal_size_price,2),'discount_price' => round($discount_price,2),'meal_size_discount_price' => round(($meal_size_price - $discount_price),2)];
    }
    
    public function getMealSizePrice($size_id)
    {
        //dd(\Cookie::get('branch_id'));
        if(\Cookie::get('branch_id') !== null){
            $price = $this->getMealPrices->where('branch_id',\Cookie::get('branch_id'))->where('size_id',$size_id)->first();
            $meal_size_price = ($price)?$price->price:$this->getMealSizes[0]->price;
        }elseif($this->getMealPrices != null && count($this->getMealPrices) > 0){
            $branches = Branch::where('status',1)->get();
            if($branches != null && count($branches) == 1){
                $price = $this->getMealPrices->where('branch_id',$branches[0]->id)->where('size_id',$size_id)->first();
                $meal_size_price = ($price)?$price->price:$this->getMealSizes[0]->price;
            }else{
                $meal_size_price = $this->getMealSizes[0]->price;
            }
        }else{
            $meal_size_price = $this->getMealSizes[0]->price;
        }
        
        $meal_size_discount_price = 0;
        $discount_price = 0;
        if(\Cookie::get('branch_id') !== null){
            $discount_price = $this->getofferPrice(\Cookie::get('branch_id'),$meal_size_price);
        }else{
            if($branches != null && count($branches) == 1){
                $discount_price = $this->getofferPrice($branches[0]->id,$meal_size_price);
            }
        }
        //dd($discount_price,);
        return ['meal_size_price' => round($meal_size_price,2),'discount_price' => round($discount_price,2),'meal_size_discount_price' => round(($meal_size_price - $discount_price),2)];
    }
    
    public function getofferPrice($branch_id,$price)
    {
        $offers = Offer::whereIn('type',['specific_menu_sections','specific_meals'])->where('status',1)->where('available_until','>=',date('Y-m-d'))->get();
        $discount_price = 0;
        
        if($offers != null && count($offers) > 0){
            foreach($offers as $offer){
                if($offer->all_branches == 1 || ($branch_id != null && $offer->all_branches == 0 && $offer->branches_ids != null && $offer->branches_ids != '' && in_array($branch_id,explode(',',$offer->branches_ids)))){
                    if($offer->type == 'specific_menu_sections'){
                        if(in_array($this->menu_section_id,explode(',',$offer->menu_section_ids))){
                            if($offer->discount_status == 1){
                                $discount_price += ($price * ($offer->discount/100));
                            }else{
                                $discount_price += $offer->discount;
                            }
                        }
                    }else{
                        if(in_array($this->id,explode(',',$offer->meals_ids))){
                            if($offer->discount_status == 1){
                                $discount_price += ($price * ($offer->discount/100));
                            }else{
                                $discount_price += $offer->discount;
                            }
                        }
                    }
                }
            }
        }
        
        return $discount_price;
    }
    
    public function getMealBranchPrice($branch_id)
    {
        if($this->has_sizes == 1 && $this->getMealSizes != null && count($this->getMealSizes) > 0){
            $price = $this->getMealPrices->where('branch_id',$branch_id)->where('size_id',$this->getMealSizes[0]->size_id)->first();
            $meal_price = ($price)?$price->price:$this->getMealSizes[0]->price;
        }else{
            $price = $this->getMealPrices->where('branch_id',$branch_id)->first();
            $meal_price = ($price)?$price->price:$this->price;
        }
        //dd($branch_id,$meal_price);
        $meal_discount_price = 0;
        $discount_price = 0;
        $discount_price = $this->getofferPrice($branch_id,$meal_price);
        
        //dd($discount_price,);
        return ['meal_price' => round($meal_price,2),'discount_price' => round($discount_price,2),'meal_discount_price' => round(($meal_price - $discount_price),2)];
    }
    
    public function getMealPrice($branch_id)
    {
        $branches_count = Branch::where('status',1)->count();
        $now = date('H:i:s');
        $branches = Branch::where('status',1)->where('open_time', '<=', $now)->where('close_time', '>=', $now)->get();
        
        if($this->has_sizes == 1 && $this->getMealSizes != null && count($this->getMealSizes) > 0){
            if($branches != null && count($branches) == 1){
                $price = $this->getMealPrices->where('branch_id',$branch_id)->where('size_id',$this->getMealSizes[0]->size_id)->first();
                $meal_price = ($price)?$price->price:$this->getMealSizes[0]->price;
            }else{
                $meal_price = $this->getMealSizes[0]->price;
            }
        }else{
            if($branches != null && count($branches) == 1){
                $price = $this->getMealPrices->where('branch_id',$branch_id)->first();
                $meal_price = ($price)?$price->price:$this->price;
            }else{
                $meal_price = $this->price;
            }
        }
        //dd($branch_id,$meal_price);
        $meal_discount_price = 0;
        $discount_price = 0;
        $discount_price = $this->getofferPrice($branch_id,$meal_price);
        
        //dd($discount_price,);
        return ['meal_price' => round($meal_price,2),'discount_price' => round($discount_price,2),'meal_discount_price' => round(($meal_price - $discount_price),2)];
    }
    
    public function getMealPriceAttribute()
    {      
        $branches = Branch::where('status',1)->get();
        
        if($this->has_sizes == 1 && $this->getMealSizes != null && count($this->getMealSizes) > 0){
            //dd(\Cookie::get('branch_id'));
            if(\Cookie::get('branch_id') !== null){
                $price = $this->getMealPrices->where('branch_id',\Cookie::get('branch_id'))->where('size_id',$this->getMealSizes[0]->size_id)->first();
                $meal_price = ($price)?$price->price:$this->getMealSizes[0]->price;
            }elseif($this->getMealPrices != null && count($this->getMealPrices) > 0){
                if($branches != null && count($branches) == 1){
                    $price = $this->getMealPrices->where('branch_id',$branches[0]->id)->where('size_id',$this->getMealSizes[0]->size_id)->first();
                    $meal_price = ($price)?$price->price:$this->getMealSizes[0]->price;
                }else{
                    $meal_price = $this->getMealSizes[0]->price;
                }
            }else{
                $meal_price = $this->getMealSizes[0]->price;
            }
        }else{
            //dd(\Cookie::get('branch_id'));
            if(\Cookie::get('branch_id') !== null){
                $price = $this->getMealPrices->where('branch_id',\Cookie::get('branch_id'))->first();
                $meal_price = ($price)?$price->price:$this->price;
            }elseif($this->getMealPrices != null && count($this->getMealPrices) > 0){
                if($branches != null && count($branches) == 1){
                    $price = $this->getMealPrices->where('branch_id',$branches[0]->id)->first();
                    $meal_price = ($price)?$price->price:$this->price;
                }else{
                    $meal_price = $this->price;
                }
            }else{
                $meal_price = $this->price;
            }
        }
        $meal_discount_price = 0;
        $discount_price = 0;
        if(\Cookie::get('branch_id') !== null){
            $discount_price = $this->getofferPrice(\Cookie::get('branch_id'),$meal_price);
        }else{
            if($branches != null && count($branches) == 1){
                $discount_price = $this->getofferPrice($branches[0]->id,$meal_price);
            }
        }
        return ['meal_price' => round($meal_price,2),'discount_price' => round($discount_price,2),'meal_discount_price' => round(($meal_price - $discount_price),2)];
    }
    
    public function getMealPrices() {
        return $this->hasMany(MealPrice::class,'meal_id','id');
    }
    
    public function menu_section() {
        return $this->belongsTo(MenuSection::class,'menu_section_id','id');
    }

    public function choices() {
        return $this->belongsToMany(Choice::class, 'meal_choices', 'meal_id', 'choice_id')
            ->select('meal_choices.id as meal_choice_id', 'meal_choices.choice_id', "meal_choices.min", "meal_choices.max");
    }
    public function unavailableBranches()
    {
        return $this->belongsToMany(Branch::class, 'unavailable_meals_branches', 'meal_id', 'branch_id');
    }
    
    public function getRelatedMealsIDs()
    {
        return DB::table('meal_related')->where('meal_id',$this->id)->pluck('related_meal_id')->toArray();
    }

}
