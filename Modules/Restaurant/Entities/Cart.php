<?php

namespace Modules\Restaurant\Entities;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Modules\Crm\Entities\UserSegmentation;
use DB;
use App;
use Auth;

class Cart extends Model
{
    protected $fillable = [
        'user_id','session_user','branch_id','service_charge','delivery_cost','vat','primary_price','free_delivery','wallet_discount','is_preorder','order_type',
        'vat_cost','service_charge_cost','coupon','coupon_discount','offer_discount','total_price','net_price','pickup_status','order_time','order_date'
    ];

    protected $table = "cart";
    
    public function getCartMeals()
    {
        return $this->hasMany(CartMeal::class,'cart_id','id');
    }
    
    public function calculateTotal()
    {
        $cart_meals =  CartMeal::where('cart_id',$this->id)->with('getMeal')->get();
        if($this->coupon != null && $this->coupon != ''){
            $coupon = Coupon::where('coupon_code',$this->coupon)->where('available_until','>=',date('Y-m-d'))->where('status',1)->first();
            
            if($coupon != null && $coupon != ''){
                if($coupon->all_branches == 1 || ($coupon->branches_ids != null && $coupon->branches_ids != '' && in_array($this->branch_id,explode(',',$coupon->branches_ids)))){
                    if($coupon->total_order_price <= $this->primary_price){
                        if($coupon->order_status == 2 || $coupon->order_status == 0){
                            // 2->both , 0 ->delivery
                            if($coupon->free_delivery == 1){
                                $this->free_delivery == 1;
                                $this->save();
                            }else{
                                if($coupon->discount_status == 1){
                                    $this->coupon_discount = $coupon->discount;
                                    $this->coupon_cost = ($this->primary_price * ($coupon->discount/100));
                                    $this->save();
                                }else{
                                    $this->coupon_discount = $coupon->discount;
                                    $this->coupon_cost = $coupon->discount;
                                    $this->save();
                                }
                            }
                        }else{
                            $this->coupon = null;
                            $this->coupon_discount = 0;
                            $this->coupon_cost = 0;
                            $this->free_delivery = 0;
                            $this->save();
                        }
                    }else{
                        $this->coupon = null;
                        $this->coupon_discount = 0;
                        $this->coupon_cost = 0;
                        $this->free_delivery = 0;
                        $this->save();
                    }
                }else{
                    $this->coupon = null;
                    $this->coupon_discount = 0;
                    $this->coupon_cost = 0;
                    $this->free_delivery = 0;
                    $this->save();
                }
            }else{
                $this->coupon = null;
                $this->coupon_discount = 0;
                $this->coupon_cost = 0;
                $this->free_delivery = 0;
                $this->save();
            }
        }
        
        if($this->coupon != null && $this->coupon != '' && $this->free_delivery == 1 && $this->delivery_cost > 0){
            $this->delivery_cost = 0;
            $this->save();
        }
        // if($this->pickup_status == 1){
        if($this->order_type == 'pickup'){
            
            $this->delivery_cost = 0;
            $this->save();
        }
        
        if($cart_meals != null && count($cart_meals) > 0){
            $total = 0;
            foreach($cart_meals as $cart_meal){
                $total += $cart_meal->total_price;
            }
            $apply_offer = null;
            $offers = Offer::where('type','total_order_price')->where('status',1)->where('available_until','>=',date('Y-m-d'))->where('total_order_price','<=',$this->primary_price)->orderBy('total_order_price','desc')->get();
            if($offers != null && count($offers) > 0 ){
                foreach($offers as $offer){
                    $apply = true;
                    if($offer->user_segment_id != null && $offer->user_segment_id != ''){
                        $user_segmentation = UserSegmentation::find($offer->user_segment_id);
                        if($user_segmentation != null && $user_segmentation != ''){
                            $user = ((Auth::check())?Auth::user():((auth('api')->check())?auth('api')->user():null));
                            $apply = ($user != null && $user != '')?$user->checkSegmentation($user_segmentation):false;
                        }else{
                            $apply = false;
                        }
                    }
                    //dd($apply);
                    if($apply && (($this->order_type == 'pickup' && in_array($offer->order_status,[1,2])) || ($this->order_type =='delivery' && in_array($offer->order_status,[0,2])))){
                        if($offer->menu_section_ids != null && $offer->menu_section_ids != ''){
                            $menu_sections = explode(',',$offer->menu_section_ids);
                            $total_meals = 0;
                            foreach($cart_meals as $cart_meal){
                                if(in_array($cart_meal->getMeal->menu_section_id,$menu_sections)){
                                    $total_meals += $cart_meal->total_price;
                                }
                            }
                            if($total_meals >= $offer->total_order_price){
                                $apply_offer = $offer;
                                break;
                            }
                        }else{
                            $apply_offer = $offer;
                            break;
                        } 
                    }
                }
            }
            
            $this->primary_price = $total;
            //if($this->order_type == 'dine_in'){
                $this->vat_cost = ($this->vat != null && $this->vat != '' && $this->vat > 0)?($total * ($this->vat / 100)):0;
                $this->service_charge_cost = ($this->service_charge != null && $this->service_charge != '' && $this->service_charge > 0)?($total * ($this->service_charge / 100)):0;
            /*}else{
                $this->vat_cost = 0;
                $this->service_charge_cost = 0;
            }*/
            $this->total_price = $this->service_charge_cost + $this->vat_cost + $this->primary_price + $this->delivery_cost;
            if($apply_offer != null){
                
                //dd($apply_offer);
                if($apply_offer->discount_status != 2){
                    $offer_discount = 0;
                    if($apply_offer->discount_status == 1){
                        $menu_sections = explode(',',$apply_offer->menu_section_ids);
                        $total_meals = 0;
                        foreach($cart_meals as $cart_meal){
                            if(in_array($cart_meal->getMeal->menu_section_id,$menu_sections)){
                                $total_meals += $cart_meal->total_price;
                            }
                        }
                        $offer_discount = ($total_meals * ($apply_offer->discount / 100));
                    }else{
                        $offer_discount = $apply_offer->discount;
                    }
                    $this->offer_discount = $offer_discount;
                }else{
                    $this->offer_discount = $this->delivery_cost;
                }
            }else{
                $this->offer_discount = 0;
            }
            
            $this->net_price = ($this->service_charge_cost + $this->vat_cost + $this->primary_price + $this->delivery_cost) - $this->coupon_cost - $this->offer_discount;
            if($this->wallet_discount != null && $this->wallet_discount != 0 && $this->wallet_discount > 0){
                $this->net_price = $this->net_price - $this->wallet_discount; 
            }
            $this->save();
            
        }else{
            $this->delete();
        }
    }
}