<?php

namespace Modules\Admin\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use DB;
use DateTime;
use App\Jobs\HotelbedSearch;
use Illuminate\Database\Eloquent\SoftDeletes;

class Hotel extends Model
{
    use \Staudenmeir\EloquentEagerLimit\HasEagerLimit;
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'name_en',
        'name_ar',
        'gobooc_id',
        'booking_id',
        'hotelbed_id',
        'booking_url',
        'country_id',
        'city_id',
        'region_id',
        'new_country_id',
        'new_city_id',
        'new_region_id',
        'address',
        'lat',
        'lng',
        'stars',
        'place_id',
        'booking_rating',
        'property_type',
        'short_description_en',
        'short_description_ar',
        'popular',
        'status',
        'img',
        'scraped_img',
        'distance_from_center',
        'lowest_room_price',
        'get_lowest_room_price',
        'hotelbed_scrapping',
        'latitude',
        'longitude'
    ];

    protected static function newFactory()
    {
        return \Modules\Admin\Database\factories\HotelFactory::new();
    }

    public function getMarkups()
    {
        //dd($this->country_id,$this->id,$this->city_id);
        $markups_ids = MarkupDetails::whereRaw('markup_type_id = '.$this->country_id.' OR markup_type_id = '.$this->id.(($this->region_id)?(' OR markup_type_id = '.$this->region_id):''))->pluck('markup_id');
        if($markups_ids){
            ///dd($markups_ids);
            return Markup::whereIn('id',$markups_ids)->where('expire_date','>=',date('Y-m-d'))->where('status','active')->get();
        }else{
            return [];
        }
    }

    public function getOffer($total_price,$count_night)
    {
        //dd($this->country_id,$this->id,$this->city_id);
        $offers_ids = OfferDetails::whereRaw('offer_type_id = '.$this->country_id.' OR offer_type_id = '.$this->id.(($this->region_id)?(' OR offer_type_id = '.$this->region_id):''))->pluck('offer_id');
        //dd($offers_ids);
        if($offers_ids){

            return Offer::whereIn('id',$offers_ids)
                        ->where('minimum_purchase','<=',$total_price)
                        ->where('minimum_nights','<=',$count_night)
                        ->where('status','active')
                        ->where('start_date','<=',date('Y-m-d H:i:s'))
                        ->where('end_date','>=',date('Y-m-d H:i:s'))
                        ->first();
        }else{
            return [];
        }
    }

    public static function getHotelRoomsPrices(&$hotel,$currency_code,$get_type = null,$request)
    {
        //eg_ex_Portfolio();
        
        $checkIn = ($request->has('checkIn'))?date_format(date_create($request->checkIn),'Y-m-d'):null;
        $checkOut = ($request->has('checkOut'))?date_format(date_create($request->checkOut),'Y-m-d'):null;
        $rooms = $request->rooms;
        $adults = $request->adults;
        $children = $request->children;

        $to_currency = Currency::where('symbol',$currency_code)->where('status',1)->first();
        //dd($to_currency,$currency_code);
        if(!$to_currency){
            $to_currency = Currency::where('symbol','SAR')->where('status',1)->first();
        }

        $hotelbed_currency = Currency::where('symbol','USD')->where('status',1)->first();
        $dotw_currency = Currency::where('symbol','SAR')->where('status',1)->first();
        
        $startsec = round(microtime(true)*1000);

        if($hotel->hotelbed_id != null && $hotel->hotelbed_id != ''){
            $hotelbed_ids = array($hotel->hotelbed_id);
            //dd($hotelbed_ids);
            $hotelbed_hotels = hotelbed_availability($hotelbed_ids,($checkIn != null)? $checkIn:$request->check_in,($checkOut != null)?$checkOut:$request->check_out,($rooms != null)?$rooms : $request->rooms,($adults != null)?$adults:$request->adults,($children!=null)?$children:$request->children);
            //dd($hotelbed_hotels);
            if(isset($hotelbed_hotels['hotels']) && isset($hotelbed_hotels['hotels']['hotels']) && count($hotelbed_hotels['hotels']) > 0 && count($hotelbed_hotels['hotels']['hotels']) > 0){
                foreach($hotelbed_hotels['hotels']['hotels'] as $hotelbed_hotel){
                    //dd($hotelbed_hotel);

                    if(isset($hotelbed_hotel['rooms']) && count($hotelbed_hotel['rooms']) > 0){
                        if($hotel->hotelRooms != null && $hotel->hotelRooms != '' && count($hotel->hotelRooms) > 0){
                            foreach($hotel->hotelRooms as $key => $hotel_room){
                                $match_room = array_filter($hotelbed_hotel['rooms'],function($room) use($hotel_room){
                                    return (str_contains($hotel_room->name,$room['name']));
                                });
                                //dd($hotel,$match_room,$hotelbed_hotel['rooms'], $hotel->hotelRooms,$hotel_room->name);

                                if($match_room != null && $match_room != '' && count($match_room) > 0){

                                    foreach($match_room as $hotelbed_hotel_room){
                                        if(isset($hotelbed_hotel_room['rates']) && count($hotelbed_hotel_room['rates']) > 0){

                                            //$room_prices = $hotelbed_hotel_room['rates'];
                                            $room_prices = array_filter($hotelbed_hotel_room['rates'],function($room_rate){
                                                return (! $room_rate['packaging']);
                                            });
                                            $room_prices = array_values($room_prices);
                                            
                                            $prices = array_column($room_prices,'net');
                                            $index = ($room_prices != null && count($room_prices) > 0)?array_search(min($prices), $prices):0;
                                            $min_price = ($room_prices != null && count($room_prices) > 0)?min($prices):0;
                                            //dd($prices,$index,$min_price);
                                            //dd($room_prices[$index]);
                                            if($min_price > 0){
                                                $cancellationPolicies = (isset($room_prices[$index]['cancellationPolicies']))?$room_prices[$index]['cancellationPolicies']:[];
                                                $room_cancel_policies = [];
                                                if($cancellationPolicies != null && $cancellationPolicies != '' && count($cancellationPolicies) > 0){
                                                    //dd($cancellationPolicies);
                                                    foreach($cancellationPolicies as $cancellationPolicy){
                                                        $user_amount = $cancellationPolicy['amount'];

                                                        if($hotelbed_currency != null && $hotelbed_currency != ''){
                                                            if($hotelbed_currency->symbol != 'USD'){
                                                                $usd_value = ($user_amount / $hotelbed_currency->rate);
                                                                $user_amount = ($usd_value * $to_currency->rate);

                                                            }else{
                                                                $user_amount *= $to_currency->rate;
                                                            }
                                                        }else{
                                                            $user_amount *= $to_currency->rate;
                                                        }

                                                        $room_cancel_policies[] = array('user_amount' => number_format($user_amount,2,'.',''),'amount' => number_format(($cancellationPolicy['amount'] * $dotw_currency->rate),2,'.',''),
                                                                                                                    'date' => date_format(date_create($cancellationPolicy['from']),'Y-m-d H:i:s'));
                                                    }
                                                }
                                                //dd($room_cancel_policies);
                                                $hotel->hotelRooms[$key]['cancellationPolicies'] = $room_cancel_policies;
                                                $hotel->hotelRooms[$key]['rateKey'] = $room_prices[$index]['rateKey'];
                                                $hotel->hotelRooms[$key]['supplierRoomName'] = $hotelbed_hotel_room['name'];

                                                if($hotelbed_currency != null && $hotelbed_currency != ''){
                                                    if($hotelbed_currency->symbol != 'USD'){
                                                        $hotel->hotelRooms[$key]['currency'] = $to_currency->symbol;
                                                        $usd_value = ($min_price / $hotelbed_currency->rate);
                                                        $min_price = ($usd_value * $to_currency->rate);

                                                    }else{
                                                        $hotel->hotelRooms[$key]['currency'] = $to_currency->symbol;
                                                        $min_price *= $to_currency->rate;
                                                    }
                                                }else{
                                                    $hotel->hotelRooms[$key]['currency'] = $to_currency->symbol;
                                                    $min_price *= $to_currency->rate;
                                                }

                                                $hotel->hotelRooms[$key]['supplier_price'] = number_format($min_price,2,'.','');

                                                $hotel->hotelRooms[$key]['supplier_id'] = 1;
                                            }else{
                                                //dd('price less than zero');
                                                $hotel->hotelRooms[$key]['supplier_price'] = 0;
                                                $hotel->hotelRooms[$key]['cancellationPolicies'] = [];
                                                $hotel->hotelRooms[$key]['rateKey'] = "";
                                            }

                                            $our_rates = [];
                                            foreach($room_prices as $rate_key => $room_price){
                                                $cancellationPolicies = (isset($room_price['cancellationPolicies']))?$room_price['cancellationPolicies']:[];
                                                $room_cancel_policies = [];
                                                if($cancellationPolicies != null && $cancellationPolicies != '' && count($cancellationPolicies) > 0){
                                                    //dd($cancellationPolicies);
                                                    foreach($cancellationPolicies as $cancellationPolicy){
                                                        $user_amount = $cancellationPolicy['amount'];

                                                        if($hotelbed_currency != null && $hotelbed_currency != ''){
                                                            if($hotelbed_currency->symbol != 'USD'){
                                                                $usd_value = ($user_amount / $hotelbed_currency->rate);
                                                                $user_amount = ($usd_value * $to_currency->rate);

                                                            }else{
                                                                $user_amount *= $to_currency->rate;
                                                            }
                                                        }else{
                                                            $user_amount *= $to_currency->rate;
                                                        }

                                                        $room_cancel_policies[] = array('user_amount' => number_format($user_amount,2,'.',''),'amount' => number_format(($cancellationPolicy['amount'] * $dotw_currency->rate),2,'.',''),
                                                                                                                    'date' => date_format(date_create($cancellationPolicy['from']),'Y-m-d H:i:s'));
                                                    }
                                                }
                                                //dd($room_cancel_policies);
                                                $our_rates[$rate_key]['cancellationPolicies'] = $room_cancel_policies;
                                                $our_rates[$rate_key]['rateKey'] = $room_price['rateKey'];
                                                $our_rates[$rate_key]['rateType'] = str_replace(' ','-',$room_price['boardName']);
                                                $our_rates[$rate_key]['rateCode'] = $hotelbed_hotel['code'].$hotelbed_hotel_room['code'].$room_price['rateClass'].$room_price['boardCode'].$rate_key;
                                                
                                                $our_rates[$rate_key]['rateCode'] = str_replace(['&','#','|','.','~','@','^','-',' '],'',$our_rates[$rate_key]['rateCode']);
                                                
                                                $price = $room_price['net'];
                                                if($hotelbed_currency != null && $hotelbed_currency != ''){
                                                    if($hotelbed_currency->symbol != 'USD'){
                                                        $our_rates[$rate_key]['currency'] = $to_currency->symbol;
                                                        $usd_value = ($price / $hotelbed_currency->rate);
                                                        $price = ($usd_value * $to_currency->rate);

                                                    }else{
                                                        $our_rates[$rate_key]['currency'] = $to_currency->symbol;
                                                        $price *= $to_currency->rate;
                                                    }
                                                }else{
                                                    $our_rates[$rate_key]['currency'] = $to_currency->symbol;
                                                    $price *= $to_currency->rate;
                                                }

                                                $our_rates[$rate_key]['supplier_price'] = number_format($price,2,'.','');

                                                $our_rates[$rate_key]['supplier_id'] = 1;
                                            }

                                            $hotel->hotelRooms[$key]['prices'] = $our_rates;
                                        }else{
                                            //dd('no rates');
                                            $hotel->hotelRooms[$key]['supplier_price'] = 0;
                                            $hotel->hotelRooms[$key]['cancellationPolicies'] = [];
                                            $hotel->hotelRooms[$key]['rateKey'] = "";
                                            $hotel->hotelRooms[$key]['prices'] = [];
                                        }
                                    }
                                }else{
                                    //dd('no match room');
                                    $hotel->hotelRooms[$key]['supplier_price'] = 0;
                                    $hotel->hotelRooms[$key]['cancellationPolicies'] = [];
                                    $hotel->hotelRooms[$key]['rateKey'] = "";
                                    $hotel->hotelRooms[$key]['prices'] = [];
                                }
                                //dd($match_room,$hotel_room);
                            }

                        }

                    }else{

                    }

                }
            }else{
                //dd($hotel);
            }

            //dd($hotel->hotelRooms);
        }
        $finish_hotelbed_response = round(microtime(true)*1000);
        if($hotel->dotw_id != null && $hotel->dotw_id != ''){
            //dd();
            $dotw_hotels = dotw_searchHotels(array($hotel->dotw_id),($checkIn != null)? $checkIn:$request->check_in,($checkOut != null)?$checkOut:$request->check_out,($rooms != null)?$rooms : $request->rooms,($adults != null)?$adults:$request->adults,($children!=null)?$children:$request->children);
            //dd($dotw_hotels);
            if($dotw_hotels != null && $dotw_hotels != '' && count($dotw_hotels) > 0 && isset($dotw_hotels['successful']) && $dotw_hotels['successful'] == 'TRUE'){
                if(isset($dotw_hotels['hotels']) && isset($dotw_hotels['hotels']['hotel']) && $dotw_hotels['hotels']['hotel'] != null && $dotw_hotels['hotels']['hotel'] != ''){
                    if(count($dotw_hotels['hotels']['hotel']) > 0){
                        //dd($get_hotels);

                        //dd($dotw_hotel);
                        if(isset($dotw_hotels['hotels']['hotel']['rooms'])){

                            if(isset($dotw_hotels['hotels']['hotel']['rooms']['room'])){

                                if(isset($dotw_hotels['hotels']['hotel']['rooms']['room']['roomType'])){
                                    $dotw_room_types = $dotw_hotels['hotels']['hotel']['rooms']['room']['roomType'];
                                    //dd($dotw_room_types);
                                    if(count($dotw_room_types) > 0){
                                        //dd($dotw_room_types);
                                        if($hotel->hotelRooms != null && $hotel->hotelRooms != '' && count($hotel->hotelRooms) > 0){
                                            foreach($hotel->hotelRooms as $room_key => $hotel_room){

                                                $match_room = array_filter($dotw_room_types,function($room_type) use($hotel_room){
                                                    //dd($room_type);
                                                    if(isset($room_type['name']) && is_string($room_type['name'])){
                                                        return (str_contains($hotel_room->name,$room_type['name']));
                                                    }else{
                                                        return 0;
                                                    }

                                                });

                                                if($match_room != null && $match_room != '' && count($match_room) > 0){

                                                    foreach($match_room as $dotw_hotel_room){
                                                        //dd($dotw_hotel_room);
                                                        
                                                        if(isset($dotw_hotel_room['rateBases']) && isset($dotw_hotel_room['rateBases']['rateBasis'])){
                                                            $supplierRoomName = $dotw_hotel_room['name'];
                                                            $room_rateBasis = $dotw_hotel_room['rateBases']['rateBasis'];
                                                            if($room_rateBasis != null && $room_rateBasis != '' && count($room_rateBasis) > 0){
                                                                if(isset($room_rateBasis['rateType']) && isset($room_rateBasis['total'])){
                                                                    $room_rateBasis = array($room_rateBasis);
                                                                }
                                                                
                                                                $roomtypecode = $dotw_hotel_room['@attributes']['roomtypecode'];
    
                                                                $prices = array_column($room_rateBasis,'total');
                                                                if($prices != null && $prices != '' && count($prices) > 0){

                                                                    $min_price = ($room_rateBasis != null && count($room_rateBasis) > 0)?min($prices):0;
                                                                    $min_price = (float)$min_price;
                                                                    $index = array_search(min($prices), $prices);
                                                                    //dd($prices,$index,$min_price);
                                                                    if($min_price > 0){
                                                                        $cancellationPolicies = $room_rateBasis[$index]['cancellationRules'];
                                                                        $room_cancel_policies = [];
                                                                        //dd($room_rateBasis[$index]);
                                                                        $allocationDetails = $room_rateBasis[$index]['allocationDetails'];
                                                                        //dd($cancellationPolicies);
                                                                        if($cancellationPolicies != null && count($cancellationPolicies) > 0){
                                                                            if(isset($cancellationPolicies['rule'])){
                                                                                $roles = $cancellationPolicies['rule'];
                                                                                $date = null;
                                                                                $amount = null;

                                                                                if($roles != null && $roles != ''){
                                                                                    if(isset($roles[0]) && $roles[0] != null && $roles[0] != ''){
                                                                                        foreach($roles as $role){
                                                                                            if(isset($role['fromDate']) && $role['fromDate'] != null && $role['fromDate'] != ''){
                                                                                                $date = $role['fromDate'];
                                                                                            }
                                                                                            if(isset($role['charge']) && $role['charge'] != null && $role['charge'] != '' && $role['charge'] > 0){
                                                                                                $amount = $role['charge'];
                                                                                            }
                                                                                        }
                                                                                    }else{
                                                                                        if(isset($roles['fromDate']) && $roles['fromDate'] != null && $roles['fromDate'] != ''){
                                                                                            $date = $roles['fromDate'];
                                                                                        }
                                                                                        if(isset($roles['charge']) && $roles['charge'] != null && $roles['charge'] != '' && $roles['charge'] > 0){
                                                                                            $amount = $roles['charge'];
                                                                                        }
                                                                                    }
                                                                                }

                                                                                if($date != null && $date != '' && $amount != null && $amount != ''){
                                                                                    $user_amount = $amount;

                                                                                    if($dotw_currency != null && $dotw_currency != ''){
                                                                                        if($dotw_currency->symbol != 'USD'){
                                                                                            $usd_value = ($user_amount / $dotw_currency->rate);
                                                                                            $user_amount = ($usd_value * $to_currency->rate);
                                                                                        }else{
                                                                                            $user_amount *= $to_currency->rate;
                                                                                        }
                                                                                    }else{
                                                                                        $user_amount *= $to_currency->rate;
                                                                                    }
                                                                                    $room_cancel_policies[] = array('user_amount' => number_format($user_amount,2,'.',''),'amount' => number_format($amount,2,'.',''),
                                                                                                                'date' => date_format(date_create($date),'Y-m-d H:i:s'));
                                                                                }
                                                                            }
                                                                        }

                                                                        //dd($room_cancel_policies);

                                                                        if($dotw_currency != null && $dotw_currency != ''){
                                                                            if($dotw_currency->symbol != 'USD'){
                                                                                $hotel->hotelRooms[$room_key]['currency'] = $to_currency->symbol;
                                                                                $usd_value = ($min_price / $dotw_currency->rate);
                                                                                $min_price = ($usd_value * $to_currency->rate);
                                                                            }else{
                                                                                $hotel->hotelRooms[$room_key]['currency'] = $to_currency->symbol;
                                                                                $min_price *= $to_currency->rate;
                                                                            }
                                                                        }else{
                                                                            $hotel->hotelRooms[$room_key]['currency'] = $to_currency->symbol;
                                                                            $min_price *= $to_currency->rate;
                                                                        }
                                                                        if($hotel->hotelRooms[$room_key]->supplier_price > 0){
                                                                            if($hotel->hotelRooms[$room_key]->supplier_price < $min_price){
                                                                                $hotel->hotelRooms[$room_key]['supplier_price'] = number_format($min_price,2,'.','');
                                                                                $hotel->hotelRooms[$room_key]['supplier_id'] = 2;
                                                                                $hotel->hotelRooms[$room_key]['cancellationPolicies'] = $room_cancel_policies;
                                                                                $hotel->hotelRooms[$room_key]['rateKey'] = $roomtypecode.'ziz'.$allocationDetails;
                                                                                $hotel->hotelRooms[$room_key]['supplierRoomName'] = $supplierRoomName;
                                                                            }
                                                                        }else{
                                                                            $hotel->hotelRooms[$room_key]['supplier_price'] = number_format($min_price,2,'.','');
                                                                            $hotel->hotelRooms[$room_key]['supplier_id'] = 2;
                                                                            $hotel->hotelRooms[$room_key]['cancellationPolicies'] = $room_cancel_policies;
                                                                            $hotel->hotelRooms[$room_key]['rateKey'] = $roomtypecode.'ziz'.$allocationDetails;
                                                                            $hotel->hotelRooms[$room_key]['supplierRoomName'] = $supplierRoomName;
                                                                        }
                                                                    }
                                                                }else{

                                                                }
                                                                //dd($room_rateBasis);
                                                                $our_rates = [];
                                                                foreach($room_rateBasis as $rate_key => $room_rate){
                                                                    $cancellationPolicies = $room_rate['cancellationRules'];
                                                                    $room_cancel_policies = [];
                                                                    //dd($room_rate);
                                                                    $allocationDetails = $room_rate['allocationDetails'];
                                                                    //dd($cancellationPolicies);
                                                                    if($cancellationPolicies != null && count($cancellationPolicies) > 0){
                                                                        if(isset($cancellationPolicies['rule'])){
                                                                            $roles = $cancellationPolicies['rule'];
                                                                            $date = null;
                                                                            $amount = null;

                                                                            if($roles != null && $roles != ''){
                                                                                if(isset($roles[0]) && $roles[0] != null && $roles[0] != ''){
                                                                                    foreach($roles as $role){
                                                                                        if(isset($role['fromDate']) && $role['fromDate'] != null && $role['fromDate'] != ''){
                                                                                            $date = $role['fromDate'];
                                                                                        }
                                                                                        if(isset($role['charge']) && $role['charge'] != null && $role['charge'] != '' && $role['charge'] > 0){
                                                                                            $amount = $role['charge'];
                                                                                        }
                                                                                    }
                                                                                }else{
                                                                                    if(isset($roles['fromDate']) && $roles['fromDate'] != null && $roles['fromDate'] != ''){
                                                                                        $date = $roles['fromDate'];
                                                                                    }
                                                                                    if(isset($roles['charge']) && $roles['charge'] != null && $roles['charge'] != '' && $roles['charge'] > 0){
                                                                                        $amount = $roles['charge'];
                                                                                    }
                                                                                }
                                                                            }

                                                                            if($date != null && $date != '' && $amount != null && $amount != ''){
                                                                                $user_amount = $amount;

                                                                                if($dotw_currency != null && $dotw_currency != ''){
                                                                                    if($dotw_currency->symbol != 'USD'){
                                                                                        $usd_value = ($user_amount / $dotw_currency->rate);
                                                                                        $user_amount = ($usd_value * $to_currency->rate);
                                                                                    }else{
                                                                                        $user_amount *= $to_currency->rate;
                                                                                    }
                                                                                }else{
                                                                                    $user_amount *= $to_currency->rate;
                                                                                }
                                                                                $room_cancel_policies[] = array('user_amount' => number_format($user_amount,2,'.',''),'amount' => number_format($amount,2,'.',''),
                                                                                                            'date' => date_format(date_create($date),'Y-m-d H:i:s'));
                                                                            }
                                                                        }
                                                                    }

                                                                    //dd($room_cancel_policies);
                                                                    $price = $room_rate['total'];
                                                                    if($dotw_currency != null && $dotw_currency != ''){
                                                                        if($dotw_currency->symbol != 'USD'){
                                                                            $our_rates[$rate_key]['currency'] = $to_currency->symbol;
                                                                            $usd_value = ($price / $dotw_currency->rate);
                                                                            $price = ($usd_value * $to_currency->rate);
                                                                        }else{
                                                                            $our_rates[$rate_key]['currency'] = $to_currency->symbol;
                                                                            $price *= $to_currency->rate;
                                                                        }
                                                                    }else{
                                                                        $our_rates[$rate_key]['currency'] = $to_currency->symbol;
                                                                        $price *= $to_currency->rate;
                                                                    }

                                                                    $our_rates[$rate_key]['supplier_price'] = number_format($price,2,'.','');
                                                                    $our_rates[$rate_key]['supplier_id'] = 2;
                                                                    $our_rates[$rate_key]['cancellationPolicies'] = $room_cancel_policies;
                                                                    $our_rates[$rate_key]['rateKey'] = $roomtypecode.'ziz'.$allocationDetails;
                                                                    $our_rates[$rate_key]['rateType'] = (isset($room_rate['@attributes']) && isset($room_rate['@attributes']['description']))?str_replace(' ','-',$room_rate['@attributes']['description']):'';
                                                                    $our_rates[$rate_key]['rateCode'] = $dotw_hotels['hotels']['hotel']['@attributes']['hotelid'].$dotw_hotel_room['@attributes']['roomtypecode'].$room_rate['rateType'].$rate_key;
                                                                    
                                                                    $our_rates[$rate_key]['rateCode'] = str_replace(['&','#','|','.','~','@','^','-',' '],'',$our_rates[$rate_key]['rateCode']);
                                                                }
                                                                if(isset($hotel->hotelRooms[$room_key]['prices'])){
                                                                    $hotel->hotelRooms[$room_key]['prices'] = array_merge($hotel->hotelRooms[$room_key]['prices'],$our_rates);
                                                                }else{
                                                                    $hotel->hotelRooms[$room_key]['prices'] = $our_rates;
                                                                }
                                                            }
                                                        }
                                                    }
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        }

                    }
                }
            }

        }
        //dd($hotel);
        //dd($hotel->TBO_id);
        $finish_webbed_response = round(microtime(true)*1000);

        /*
        if($hotel->TBO_id != null && $hotel->TBO_id != ''){

            $tbo_hotels = tbo_searchHotels(array($hotel->TBO_id),($checkIn != null)? $checkIn:$request->check_in,($checkOut != null)?$checkOut:$request->check_out,($rooms != null)?$rooms : $request->rooms,($adults != null)?$adults:$request->adults,($children!=null)?$children:$request->children);
            if($tbo_hotels != null && $tbo_hotels != '' && isset($tbo_hotels['HotelResultList']) && isset($tbo_hotels['HotelResultList']['HotelResult'])){
                //dd($tbo_hotels);
                if(isset($tbo_hotels['HotelResultList']['HotelResult']['HotelInfo']) && isset($tbo_hotels['HotelResultList']['HotelResult']['HotelRooms'])){
                    $tbo_hotel = $tbo_hotels['HotelResultList']['HotelResult'];
                    //dd($tbo_hotel);
                    if($hotel != null && $hotel != ''){
                        if(isset($tbo_hotel['HotelRooms']) && isset($tbo_hotel['HotelRooms']['HotelRoom']) && count($tbo_hotel['HotelRooms']['HotelRoom']) > 0){
                            $tbo_hotel_rooms = $tbo_hotel['HotelRooms']['HotelRoom'];
                            //dd($tbo_hotel_rooms);
                            if(isset($tbo_hotel_rooms['RoomIndex']) && isset($tbo_hotel_rooms['RoomTypeName'])){
                                $new_hotel_rooms = array();
                                $new_hotel_rooms[] = $tbo_hotel_rooms;
                                //dd($new_hotel_rooms);
                                $tbo_hotel_rooms = $new_hotel_rooms;
                            }
                            if($hotel->hotelRooms != null && $hotel->hotelRooms != '' && count($hotel->hotelRooms) > 0){
                                foreach($hotel->hotelRooms as $room_key => $hotel_room){
                                    $match_room = array_filter($tbo_hotel_rooms,function($tbo_hotel_room) use($hotel_room){
                                        return (str_contains($hotel_room->name,$tbo_hotel_room['RoomTypeName']));
                                    });

                                    if($match_room != null && $match_room != '' && count($match_room) > 0){
                                        //dd($match_room);
                                        $our_rates = [];
                                        foreach($match_room as $rate_key => $tbo_hotel_room){
                                            $supplierRoomName = $tbo_hotel_room['RoomTypeName'];
                                            if(isset($tbo_hotel_room['RoomRate']) && isset($tbo_hotel_room['RoomRate']['@attributes'])){
                                                $min_price = (isset($tbo_hotel_room['RoomRate']['@attributes']['TotalFare']) && $tbo_hotel_room['RoomRate']['@attributes']['TotalFare'] != '' && $tbo_hotel_room['RoomRate']['@attributes']['TotalFare'] != null)?$tbo_hotel_room['RoomRate']['@attributes']['TotalFare']:0;
                                                //dd($min_price);
                                                if($min_price > 0){

                                                    if($hotelbed_currency->symbol == $tbo_hotel_room['RoomRate']['@attributes']['Currency']){
                                                        $hotel->hotelRooms[$room_key]['currency'] = $to_currency->symbol;
                                                        $min_price *= $to_currency->rate;
                                                    }else{
                                                        $tbo_currency = Currency::where('symbol',$tbo_hotel_room['RoomRate']['@attributes']['Currency'])->where('status',1)->first();

                                                        if($tbo_currency != null && $tbo_currency != ''){
                                                            if($tbo_currency->symbol != 'USD'){
                                                                $hotel->hotelRooms[$room_key]['currency'] = $to_currency->symbol;
                                                                $usd_value = ($min_price / $tbo_currency->rate);
                                                                $min_price = ($usd_value * $to_currency->rate);
                                                            }else{
                                                                $hotel->hotelRooms[$room_key]['currency'] = $to_currency->symbol;
                                                                $min_price *= $to_currency->rate;
                                                            }
                                                        }else{
                                                            $hotel->hotelRooms[$room_key]['currency'] = $to_currency->symbol;
                                                            $min_price *= $to_currency->rate;
                                                        }
                                                    }

                                                    $room_cancel_policies = [];
                                                    if(isset($tbo_hotel_room['CancelPolicies']) && isset($tbo_hotel_room['CancelPolicies']['LastCancellationDeadline'])){
                                                        $CancellationDeadline = date_format(date_create($tbo_hotel_room['CancelPolicies']['LastCancellationDeadline']),'Y-m-d');
                                                        if($CancellationDeadline > date('Y-m-d')){
                                                            if(isset($tbo_hotel_room['CancelPolicies']['CancelPolicy']) && $tbo_hotel_room['CancelPolicies']['CancelPolicy'] != null && $tbo_hotel_room['CancelPolicies']['CancelPolicy'] != '' && count($tbo_hotel_room['CancelPolicies']['CancelPolicy']) > 0 && ! isset($tbo_hotel_room['CancelPolicies']['CancelPolicy']['@attributes'])){
                                                                $CancelPolicies = $tbo_hotel_room['CancelPolicies']['CancelPolicy'];
                                                                foreach($CancelPolicies as $CancelPolicy){
                                                                    if(isset($CancelPolicy['@attributes'])){

                                                                        if($CancelPolicy['@attributes']['ChargeType'] == 'Percentage'){
                                                                            $user_amount = (($CancelPolicy['@attributes']['CancellationCharge'] / 100) * $tbo_hotel_room['RoomRate']['@attributes']['TotalFare']);
                                                                            $amount = (($CancelPolicy['@attributes']['CancellationCharge'] / 100) * $tbo_hotel_room['RoomRate']['@attributes']['TotalFare']);
                                                                        }else{
                                                                            $user_amount = $CancelPolicy['@attributes']['CancellationCharge'];
                                                                            $amount = $CancelPolicy['@attributes']['CancellationCharge'];
                                                                        }

                                                                        if($hotelbed_currency->symbol == $CancelPolicy['@attributes']['Currency']){
                                                                            $user_amount *= $to_currency->rate;
                                                                        }else{
                                                                            $tbo_currency = Currency::where('symbol',$CancelPolicy['@attributes']['Currency'])->where('status',1)->first();

                                                                            if($tbo_currency != null && $tbo_currency != ''){
                                                                                if($tbo_currency->symbol != 'USD'){
                                                                                    $usd_value = ($user_amount / $tbo_currency->rate);
                                                                                    $user_amount = ($usd_value * $to_currency->rate);
                                                                                }else{
                                                                                    $user_amount *= $to_currency->rate;
                                                                                }
                                                                            }else{
                                                                                $user_amount *= $to_currency->rate;
                                                                            }
                                                                        }

                                                                        $room_cancel_policies[] = array('user_amount' => number_format($user_amount,2,'.',''),'amount' => number_format(($amount * $dotw_currency->rate),2,'.',''),'date' => date_format(date_create($CancelPolicy['@attributes']['ToDate']),'Y-m-d H:i:s'));

                                                                    }
                                                                }
                                                            }
                                                        }
                                                    }

                                                    $rateKey = $tbo_hotels['SessionId'].'ziz'.$tbo_hotel['HotelInfo']['HotelCode'].'ziz'.$tbo_hotel_room['RoomIndex'].'ziz'.$tbo_hotel_room['RoomTypeCode'].'ziz'.$tbo_hotel_room['RatePlanCode'];
                                                    if($hotel->hotelRooms[$room_key]->supplier_price > 0){
                                                        if($hotel->hotelRooms[$room_key]->supplier_price < $min_price){
                                                            $hotel->hotelRooms[$room_key]['supplier_price'] = number_format($min_price,2,'.','');
                                                            $hotel->hotelRooms[$room_key]['supplier_id'] = 3;
                                                            $hotel->hotelRooms[$room_key]['cancellationPolicies'] = $room_cancel_policies;
                                                            $hotel->hotelRooms[$room_key]['rateKey'] = $rateKey;
                                                            $hotel->hotelRooms[$room_key]['supplierRoomName'] = $supplierRoomName;
                                                        }
                                                    }else{
                                                        $hotel->hotelRooms[$room_key]['supplier_price'] = number_format($min_price,2,'.','');
                                                        $hotel->hotelRooms[$room_key]['supplier_id'] = 3;
                                                        $hotel->hotelRooms[$room_key]['cancellationPolicies'] = $room_cancel_policies;
                                                        $hotel->hotelRooms[$room_key]['rateKey'] = $rateKey;
                                                        $hotel->hotelRooms[$room_key]['supplierRoomName'] = $supplierRoomName;
                                                    }
                                                    //dd($min_price,'sss');
                                                    $our_rates[$rate_key]['supplier_price'] = number_format($min_price,2,'.','');
                                                    $our_rates[$rate_key]['supplier_id'] = 3;
                                                    $our_rates[$rate_key]['cancellationPolicies'] = $room_cancel_policies;
                                                    $our_rates[$rate_key]['rateKey'] = $rateKey;
                                                    $our_rates[$rate_key]['rateType'] = (isset($tbo_hotel_room['Inclusion']) && $tbo_hotel_room['Inclusion'] != null && $tbo_hotel_room['Inclusion'] != '')?str_replace(' ','-',$tbo_hotel_room['Inclusion']):'';
                                                    $our_rates[$rate_key]['rateCode'] = $tbo_hotel['HotelInfo']['HotelCode'].$tbo_hotel_room['RoomIndex'].$tbo_hotel_room['RatePlanCode'].$rate_key;
                                                    $our_rates[$rate_key]['rateCode'] = str_replace(['&','#','|','.','~','@','^','-',' '],'',$our_rates[$rate_key]['rateCode']);
                                                }
                                            }


                                        }
                                        if(isset($hotel->hotelRooms[$room_key]['prices'])){
                                            $hotel->hotelRooms[$room_key]['prices'] = array_merge($hotel->hotelRooms[$room_key]['prices'],$our_rates);
                                        }else{
                                            $hotel->hotelRooms[$room_key]['prices'] = $our_rates;
                                        }

                                    }

                                }
                            }
                        }
                    }

                }
            }
        }
        */
        $finish_TBO_response = round(microtime(true)*1000);
        //dd($hotel->hotelRooms);
        if(!$get_type){
            $hotel->hotelRooms = $hotel->hotelRooms->whereNotNull('supplier_price')->where('supplier_price','>',0)->sortBy('supplier_price')->take(1)->values();
        }else{
            $hotel->hotelRooms = $hotel->hotelRooms->whereNotNull('supplier_price')->where('supplier_price','>',0)->sortBy('supplier_price')->values();
        }
        //dd($hotel->hotelRooms);

        $markups = $hotel->getMarkups();
        $general_markup = DB::table('settings')->first();

        $days_count = 1;

        $check_in = new DateTime((($checkIn != null)? $checkIn:$request->check_in));
        $check_out = new DateTime((($checkOut != null)?$checkOut:$request->check_out));
        $interval = $check_in->diff($check_out);
        $days_count = $interval->days;

        //dd($hotel->hotelRooms);
        if($hotel->hotelRooms != null && count($hotel->hotelRooms) > 0){
            foreach($hotel->hotelRooms as $key => $hotelRoom){
                //dd($hotelRoom->prices);
                $add_value = 0;
                if($markups != null && count($markups) > 0){
                    //dd($markups);
                    foreach($markups as $markup){
                        if($markup->markup_type == 'percent'){
                            $add_value += ($hotelRoom->supplier_price * ($markup->markup/100));
                        }elseif($markup->markup_type == 'value'){
                            if($to_currency->symbol == $dotw_currency->symbol){
                                $add_value += $markup->markup;
                            }else{
                                if($to_currency->symbol == 'USD'){
                                    $add_value += ($markup->markup / $dotw_currency->rate);
                                }else{
                                    $markup_value = ($markup->markup / $dotw_currency->rate);
                                $markup_value = ($markup_value * $to_currency->rate);
                                $add_value += $markup_value;
                                }
                            }
                        }
                    }
                }

                if($general_markup != null && $general_markup != ''){
                    if($general_markup->markup != null && $general_markup->markup != '' && $general_markup->markup > 0){
                        $add_value += ($hotelRoom->supplier_price * ($general_markup->markup/100));
                    }
                }
                //dd($hotel->hotelRooms[$key]->supplier_price,$add_value);
                $hotel->hotelRooms[$key]['website_price'] = ($hotel->hotelRooms[$key]->supplier_price + $add_value);
                $hotel->hotelRooms[$key]['website_price'] = number_format($hotel->hotelRooms[$key]->website_price,2,'.','');


                $minimum_purchase = 0;
                if($to_currency->symbol == $dotw_currency->symbol){
                    $minimum_purchase = $hotel->hotelRooms[$key]['website_price'];
                }else{
                    if($to_currency->symbol == 'USD'){
                        $minimum_purchase = ($hotel->hotelRooms[$key]['website_price'] * $dotw_currency->rate);
                    }else{
                        $purchase_value = ($hotel->hotelRooms[$key]['website_price'] / $to_currency->rate);
                        $purchase_value = ($purchase_value * $dotw_currency->rate);
                        $minimum_purchase = $purchase_value;
                    }
                }
                //dd($minimum_purchase);
                $offer = $hotel->getOffer($minimum_purchase,$days_count);
                //dd($minimum_purchase,$days_count,$offer);
                if($offer != null && $offer != ''){
                    $discount_value = 0;
                    if($offer->discount_type == 'percent'){
                        $discount_value += ($hotel->hotelRooms[$key]['website_price'] * ($offer->discount/100));
                    }else{
                        if($to_currency->symbol == $dotw_currency->symbol){
                            $discount_value += $offer->discount;
                        }else{
                            if($to_currency->symbol == 'USD'){
                                $discount_value += ($offer->discount / $dotw_currency->rate);
                            }else{
                                $value_discount = ($offer->discount / $dotw_currency->rate);
                                $value_discount = ($value_discount * $to_currency->rate);
                                $discount_value += $markup_value;
                            }
                        }
                    }

                    $hotel->hotelRooms[$key]['price_before_discount'] = number_format($hotel->hotelRooms[$key]['website_price'],2,'.','');
                    $hotel->hotelRooms[$key]['current_date'] = date('Y-m-d H:i:s');
                    $hotel->hotelRooms[$key]['end_date'] = $offer->end_date;

                    $hotel->hotelRooms[$key]['website_price'] = number_format(($hotel->hotelRooms[$key]['website_price'] - $discount_value),2,'.','');
                    $hotel->hotelRooms[$key]['cancellationPolicies'] = [];
                    $hotelRoom->cancellationPolicies = [];
                }else{
                    $hotel->hotelRooms[$key]['price_before_discount'] = '';
                    $hotel->hotelRooms[$key]['current_date'] = '';
                    $hotel->hotelRooms[$key]['end_date'] = '';
                }

                $new_cancellationPolicies = array();
                if($hotelRoom->cancellationPolicies != null && $hotelRoom->cancellationPolicies != '' && count($hotelRoom->cancellationPolicies) > 0){
                    //dd($hotelRoom->cancellationPolicies);
                    foreach($hotelRoom->cancellationPolicies as $policy_key => $cancelPolicy){
                        if($cancelPolicy != null && $cancelPolicy != '' && count($cancelPolicy) > 0){
                            //dd($cancelPolicy);
                            $new_cancelPolicy = [];
                            $add_amount = 0;
                            $user_add_amount = 0;
                            if($markups != null && count($markups) > 0){
                                //dd($markups);
                                foreach($markups as $markup){
                                    if($markup->markup_type == 'percent'){
                                        $add_amount += ($cancelPolicy['amount'] * ($markup->markup/100));
                                        $user_add_amount += ($cancelPolicy['user_amount'] * ($markup->markup/100));
                                    }elseif($markup->markup_type == 'value'){
                                        $add_amount += $markup->markup;

                                        if($to_currency->symbol == $dotw_currency->symbol){
                                            $user_add_amount += $markup->markup;
                                        }else{
                                            if($to_currency->symbol == 'USD'){
                                                $user_add_amount += ($markup->markup / $dotw_currency->rate);
                                            }else{
                                                $markup_value = ($markup->markup / $dotw_currency->rate);
                                                $markup_value = ($markup_value * $to_currency->rate);
                                                $user_add_amount += $markup_value;
                                            }
                                        }

                                    }
                                }
                            }

                            if($general_markup != null && $general_markup != ''){
                                if($general_markup->markup != null && $general_markup->markup != '' && $general_markup->markup > 0){
                                    $add_amount += ($cancelPolicy['amount'] * ($general_markup->markup/100));
                                    $user_add_amount += ($cancelPolicy['user_amount'] * ($general_markup->markup/100));
                                }
                            }

                            //dd($hotel->hotelRooms[$key]['cancellationPolicies'][$policy_key]['amount']);
                            $new_cancelPolicy['amount'] = number_format(($cancelPolicy['amount'] + $add_amount),2,'.','');
                            $new_cancelPolicy['user_amount'] = number_format(($cancelPolicy['user_amount'] + $user_add_amount),2,'.','');
                            $new_cancelPolicy['date'] = date('Y-m-d H:i:s',strtotime('- 2 day',strtotime($cancelPolicy['date'])));

                            $new_cancellationPolicies[] = $new_cancelPolicy;
                        }

                    }
                }

                $hotel->hotelRooms[$key]['cancellationPolicies'] = $new_cancellationPolicies;

                if($hotelRoom->prices != null && $hotelRoom->prices != '' && count($hotelRoom->prices) > 0){
                    $prices = $hotelRoom->prices;
                    foreach($prices as $key_price => $hotel_room_price){

                        $add_value = 0;
                        if($markups != null && count($markups) > 0){
                            //dd($markups);
                            foreach($markups as $markup){
                                if($markup->markup_type == 'percent'){
                                    $add_value += ($hotel_room_price['supplier_price'] * ($markup->markup/100));
                                }elseif($markup->markup_type == 'value'){
                                    if($to_currency->symbol == $dotw_currency->symbol){
                                        $add_value += $markup->markup;
                                    }else{
                                        if($to_currency->symbol == 'USD'){
                                            $add_value += ($markup->markup / $dotw_currency->rate);
                                        }else{
                                            $markup_value = ($markup->markup / $dotw_currency->rate);
                                        $markup_value = ($markup_value * $to_currency->rate);
                                        $add_value += $markup_value;
                                        }
                                    }
                                }
                            }
                        }

                        if($general_markup != null && $general_markup != ''){
                            if($general_markup->markup != null && $general_markup->markup != '' && $general_markup->markup > 0){
                                $add_value += ($hotel_room_price['supplier_price'] * ($general_markup->markup/100));
                            }
                        }
                        //dd($prices[$key_price]->supplier_price,$add_value);
                        $prices[$key_price]['website_price'] = ($prices[$key_price]['supplier_price'] + $add_value);
                        $prices[$key_price]['website_price'] = number_format($prices[$key_price]['website_price'],2,'.','');

                        $minimum_purchase = 0;
                        if($to_currency->symbol == $dotw_currency->symbol){
                            $minimum_purchase = $prices[$key_price]['website_price'];
                        }else{
                            if($to_currency->symbol == 'USD'){
                                $minimum_purchase = ($prices[$key_price]['website_price'] * $dotw_currency->rate);
                            }else{
                                $purchase_value = ($prices[$key_price]['website_price'] / $to_currency->rate);
                                $purchase_value = ($purchase_value * $dotw_currency->rate);
                                $minimum_purchase = $purchase_value;
                            }
                        }
                        //dd($minimum_purchase);
                        $offer = $hotel->getOffer($minimum_purchase,$days_count);
                        //dd($minimum_purchase,$days_count,$offer);
                        if($offer != null && $offer != ''){
                            $discount_value = 0;
                            if($offer->discount_type == 'percent'){
                                $discount_value += ($prices[$key_price]['website_price'] * ($offer->discount/100));
                            }else{
                                if($to_currency->symbol == $dotw_currency->symbol){
                                    $discount_value += $offer->discount;
                                }else{
                                    if($to_currency->symbol == 'USD'){
                                        $discount_value += ($offer->discount / $dotw_currency->rate);
                                    }else{
                                        $value_discount = ($offer->discount / $dotw_currency->rate);
                                        $value_discount = ($value_discount * $to_currency->rate);
                                        $discount_value += $markup_value;
                                    }
                                }
                            }

                            $prices[$key_price]['price_before_discount'] = number_format($prices[$key_price]['website_price'],2,'.','');
                            $prices[$key_price]['current_date'] = date('Y-m-d H:i:s');
                            $prices[$key_price]['end_date'] = $offer->end_date;

                            $prices[$key_price]['website_price'] = number_format(($prices[$key_price]['website_price'] - $discount_value),2,'.','');
                            $prices[$key_price]['cancellationPolicies'] = [];
                            $hotel_room_price['cancellationPolicies'] = [];

                        }else{
                            $prices[$key_price]['price_before_discount'] = '';
                            $prices[$key_price]['current_date'] = '';
                            $prices[$key_price]['end_date'] = '';
                        }

                        $new_cancellationPolicies = array();
                        if($hotel_room_price['cancellationPolicies'] != null && $hotel_room_price['cancellationPolicies'] != '' && count($hotel_room_price['cancellationPolicies']) > 0){
                            //dd($hotelRoom->cancellationPolicies);
                            foreach($hotel_room_price['cancellationPolicies'] as $policy_key => $cancelPolicy){
                                if($cancelPolicy != null && $cancelPolicy != '' && count($cancelPolicy) > 0){
                                    //dd($cancelPolicy);
                                    $new_cancelPolicy = [];
                                    $add_amount = 0;
                                    $user_add_amount = 0;
                                    if($markups != null && count($markups) > 0){
                                        //dd($markups);
                                        foreach($markups as $markup){
                                            if($markup->markup_type == 'percent'){
                                                $add_amount += ($cancelPolicy['amount'] * ($markup->markup/100));
                                                $user_add_amount += ($cancelPolicy['user_amount'] * ($markup->markup/100));
                                            }elseif($markup->markup_type == 'value'){
                                                $add_amount += $markup->markup;

                                                if($to_currency->symbol == $dotw_currency->symbol){
                                                    $user_add_amount += $markup->markup;
                                                }else{
                                                    if($to_currency->symbol == 'USD'){
                                                        $user_add_amount += ($markup->markup / $dotw_currency->rate);
                                                    }else{
                                                        $markup_value = ($markup->markup / $dotw_currency->rate);
                                                        $markup_value = ($markup_value * $to_currency->rate);
                                                        $user_add_amount += $markup_value;
                                                    }
                                                }

                                            }
                                        }
                                    }

                                    if($general_markup != null && $general_markup != ''){
                                        if($general_markup->markup != null && $general_markup->markup != '' && $general_markup->markup > 0){
                                            $add_amount += ($cancelPolicy['amount'] * ($general_markup->markup/100));
                                            $user_add_amount += ($cancelPolicy['user_amount'] * ($general_markup->markup/100));
                                        }
                                    }


                                    $new_cancelPolicy['amount'] = number_format(($cancelPolicy['amount'] + $add_amount),2,'.','');
                                    $new_cancelPolicy['user_amount'] = number_format(($cancelPolicy['user_amount'] + $user_add_amount),2,'.','');
                                    $new_cancelPolicy['date'] = date('Y-m-d H:i:s',strtotime('- 2 day',strtotime($cancelPolicy['date'])));

                                    $new_cancellationPolicies[] = $new_cancelPolicy;
                                }

                            }
                        }

                        $prices[$key_price]['cancellationPolicies'] = $new_cancellationPolicies;

                    }
                    //dd($prices);
                    $hotel->hotelRooms[$key]['prices'] = $prices;
                }
            }
        }
        
        $finish_all = round(microtime(true)*1000);
        
        $hotelbed_time = $finish_hotelbed_response - $startsec;
        $webbed_time = $finish_webbed_response - $finish_hotelbed_response;
        $TBO_time = $finish_TBO_response - $finish_webbed_response;
        $remain_time = $finish_all - $finish_TBO_response;
        
        //dd($hotelbed_time,$webbed_time,$TBO_time,$remain_time);
    }

    public static function getRoomsPrices(&$hotels,$currency_code,$request)
    {
        //dd($hotels->sortBy('id')->pluck('id'));
        $checkIn = ($request->has('checkIn'))?date_format(date_create($request->checkIn),'Y-m-d'):null;
        $checkOut = ($request->has('checkOut'))?date_format(date_create($request->checkOut),'Y-m-d'):null;
        $rooms = $request->rooms;
        $adults = $request->adults;
        $children = $request->children;

        $to_currency = Currency::where('symbol',$currency_code)->where('status',1)->first();
        if(!$to_currency){
            $to_currency = Currency::where('symbol','SAR')->where('status',1)->first();
        }

        $SAR_currency = Currency::where('symbol','SAR')->where('status',1)->first();

        $hotelbed_currency = Currency::where('symbol','USD')->where('status',1)->first();
        $dotw_currency = Currency::where('symbol','SAR')->where('status',1)->first();

        $null_hotelbed_id = 0;
        $not_return_hotelbed = 0;
        $no_rooms_hotlebed = 0;
        $not_match_room = 0;
        $not_rates = 0;
        $no_price = 0;
        $total_pages = (int)ceil((count($hotels) / 50));
        $hotelbed_codes = [];
        //dd($hotels);
        //$job = HotelbedSearch::dispatch(($checkIn != null)? $checkIn:$request->check_in,($checkOut != null)?$checkOut:$request->check_out,($rooms != null)?$rooms : $request->rooms,($adults != null)?$adults:$request->adults,($children!=null)?$children:$request->children,$to_currency);
        //$job->handle($hotels);
        //dd($hotels[0]);
        
        $hotelbed_ids = $hotels->whereNotNull('hotelbed_id')->pluck('hotelbed_id')->toArray();
        
        $hotelbed_hotels = hotelbed_availability($hotelbed_ids,($checkIn != null)? $checkIn:$request->check_in,($checkOut != null)?$checkOut:$request->check_out,($rooms != null)?$rooms : $request->rooms,($adults != null)?$adults:$request->adults,($children!=null)?$children:$request->children);
        //dd($hotelbed_hotels);
        if(isset($hotelbed_hotels['hotels']) && isset($hotelbed_hotels['hotels']['hotels']) && count($hotelbed_hotels['hotels']) > 0 && count($hotelbed_hotels['hotels']['hotels']) > 0){

            $hotelbed_codes = array_merge($hotelbed_codes,array_column($hotelbed_hotels['hotels']['hotels'],'code'));

            foreach($hotelbed_hotels['hotels']['hotels'] as $hotelbed_hotel){

                //dd($markups)
                $hotel = $hotels->where('hotelbed_id',$hotelbed_hotel['code'])->first();
                //dd($hotel->getMarkups(),$hotel);
                if(isset($hotelbed_hotel['rooms']) && count($hotelbed_hotel['rooms']) > 0){
                    //dd($hotel,$hotelbed_hotel['rooms']);
                    if($hotel->hotelRooms != null && $hotel->hotelRooms != '' && count($hotel->hotelRooms) > 0){
                        foreach($hotel->hotelRooms as $room_key => $hotel_room){
                            $match_room = array_filter($hotelbed_hotel['rooms'],function($room) use($hotel_room){
                                return (str_contains($hotel_room->name,$room['name']));
                            });
                            //dd($match_room,$hotelbed_hotel['rooms'],$hotel_room);
                            if($match_room != null && $match_room != '' && count($match_room) > 0){
                                //dd($match_room);
                                foreach($match_room as $hotelbed_hotel_room){
                                    if(isset($hotelbed_hotel_room['rates']) && count($hotelbed_hotel_room['rates']) > 0){

                                        $room_prices = array_filter($hotelbed_hotel_room['rates'],function($room_rate){
                                            return (! $room_rate['packaging']);
                                        });
                                        //dd($hotelbed_hotel_room,$room_prices);
                                        $min_price = ($room_prices != null && count($room_prices) > 0)?min(array_column($room_prices,'net')):0;
                                        $min_price = (float)$min_price;

                                        if($min_price > 0){

                                            $hotel->hotelRooms[$room_key]['currency'] = $to_currency->symbol;
                                            $min_price *= $to_currency->rate;
                                            
                                            if($hotel->hotelRooms[$room_key]['supplier_price'] > 0){
                                                if($hotel->hotelRooms[$room_key]['supplier_price'] < $min_price){
                                                    $hotel->hotelRooms[$room_key]['supplier_price'] = number_format($min_price,2,'.','');
                                                    $hotel->hotelRooms[$room_key]['supplier_id'] = 1;
                                                }
                                            }else{
                                                $hotel->hotelRooms[$room_key]['supplier_price'] = number_format($min_price,2,'.','');
                                                $hotel->hotelRooms[$room_key]['supplier_id'] = 1;
                                            }

                                        }else{
                                            $no_price++;
                                            $hotel->hotelRooms[$room_key]['supplier_price'] = 0;
                                            //dd($min_price);
                                            //$hotel->hotelRooms->forget($room_key);
                                        }
                                    }else{
                                        //dd('no rates');
                                        $not_rates++;
                                        $hotel->hotelRooms[$room_key]['supplier_price'] = 0;
                                        //$hotel->hotelRooms->forget($room_key);
                                    }
                                }
                            }else{
                                $not_match_room++;
                                $hotel->hotelRooms[$room_key]['supplier_price'] = 0;
                                //dd('no match room');
                                //$hotel->hotelRooms->forget($room_key);
                            }
                            //dd($match_room,$hotel_room);
                        }

                    }

                }else{
                    $no_rooms_hotlebed++;
                    //$hotel->hotelRooms = collect();
                }

            }
        }
        
        $dotw_ids = $hotels->whereNotNull('dotw_id')->pluck('dotw_id')->toArray();
        //dd($dotw_ids);
        $dotw_hotels = dotw_searchHotels($dotw_ids,($checkIn != null)? $checkIn:$request->check_in,($checkOut != null)?$checkOut:$request->check_out,($rooms != null)?$rooms : $request->rooms,($adults != null)?$adults:$request->adults,($children!=null)?$children:$request->children);
        //dd($dotw_ids,$dotw_hotels);
        if($dotw_hotels != null && $dotw_hotels != '' && count($dotw_hotels) > 0 && isset($dotw_hotels['successful']) && $dotw_hotels['successful'] == 'TRUE'){
            if(isset($dotw_hotels['hotels']) && isset($dotw_hotels['hotels']['hotel']) && $dotw_hotels['hotels']['hotel'] != null && $dotw_hotels['hotels']['hotel'] != ''){
                if(count($dotw_hotels['hotels']['hotel']) > 0){
                    //dd($get_hotels);
                    foreach($dotw_hotels['hotels']['hotel'] as $dotw_hotel){
                        //dd($dotw_hotel);
                        if(isset($dotw_hotel['rooms'])){
                            $hotel = $hotels->where('dotw_id',$dotw_hotel['@attributes']['hotelid'])->first();

                            if(isset($dotw_hotel['rooms']['room'])){

                                if(isset($dotw_hotel['rooms']['room']['roomType'])){
                                    $dotw_room_types = $dotw_hotel['rooms']['room']['roomType'];

                                    if(count($dotw_room_types) > 0){
                                        //dd($dotw_room_types);
                                        if($hotel->hotelRooms != null && $hotel->hotelRooms != '' && count($hotel->hotelRooms) > 0){
                                            foreach($hotel->hotelRooms as $room_key => $hotel_room){

                                                $match_room = array_filter($dotw_room_types,function($room_type) use($hotel_room){
                                                    //dd($room_type);
                                                    if(isset($room_type['name']) && is_string($room_type['name'])){
                                                        return (str_contains($hotel_room->name,$room_type['name']));
                                                    }else{
                                                        return 0;
                                                    }

                                                });

                                                if($match_room != null && $match_room != '' && count($match_room) > 0){
                                                    //dd($match_room,'match webbed');
                                                    foreach($match_room as $dotw_hotel_room){

                                                        if(isset($dotw_hotel_room['rateBases']) && isset($dotw_hotel_room['rateBases']['rateBasis'])){

                                                            $room_rateBasis = $dotw_hotel_room['rateBases']['rateBasis'];
                                                            if($room_rateBasis != null && $room_rateBasis != '' && count($room_rateBasis) > 0){
                                                                $all_prices = array_column($room_rateBasis,'total');
                                                                if($all_prices != null && $all_prices != '' && count($all_prices) > 0){
                                                                    $min_price = ($room_rateBasis != null && count($room_rateBasis) > 0)?min($all_prices):0;
                                                                    $min_price = (float)$min_price;
                                                                    //dd($min_price);
                                                                    if($min_price > 0){
                                                                        if($dotw_currency != null && $dotw_currency != ''){
                                                                            if($dotw_currency->symbol != 'USD'){
                                                                                $hotel->hotelRooms[$room_key]['currency'] = $to_currency->symbol;
                                                                                $usd_value = ($min_price / $dotw_currency->rate);
                                                                                $min_price = ($usd_value * $to_currency->rate);
                                                                            }else{
                                                                                $hotel->hotelRooms[$room_key]['currency'] = $to_currency->symbol;
                                                                                $min_price *= $to_currency->rate;
                                                                            }
                                                                        }else{
                                                                            $hotel->hotelRooms[$room_key]['currency'] = $to_currency->symbol;
                                                                            $min_price *= $to_currency->rate;
                                                                        }
                                                                        if($hotel->hotelRooms[$room_key]['supplier_price'] > 0){
                                                                            if($hotel->hotelRooms[$room_key]['supplier_price'] < $min_price){
                                                                                $hotel->hotelRooms[$room_key]['supplier_price'] = number_format($min_price,2,'.','');
                                                                                $hotel->hotelRooms[$room_key]['supplier_id'] = 2;
                                                                            }
                                                                        }else{
                                                                            $hotel->hotelRooms[$room_key]['supplier_price'] = number_format($min_price,2,'.','');
                                                                            $hotel->hotelRooms[$room_key]['supplier_id'] = 2;
                                                                        }
                                                                        //dd($min_price,'sss');
                                                                    }else{
                                                                        $hotel->hotelRooms[$room_key]['supplier_price'] = 0;
                                                                    }
                                                                }else{
                                                                    $hotel->hotelRooms[$room_key]['supplier_price'] = 0;
                                                                }

                                                            }else{
                                                                $hotel->hotelRooms[$room_key]['supplier_price'] = 0;
                                                            }
                                                        }else{
                                                            $hotel->hotelRooms[$room_key]['supplier_price'] = 0;
                                                        }
                                                    }
                                                }else{
                                                    $hotel->hotelRooms[$room_key]['supplier_price'] = 0;
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }

        /*
        $tbo_ids = $hotels->whereNotNull('TBO_id')->pluck('TBO_id')->toArray();

        $tbo_hotels = tbo_searchHotels($tbo_ids,($checkIn != null)? $checkIn:$request->check_in,($checkOut != null)?$checkOut:$request->check_out,($rooms != null)?$rooms : $request->rooms,($adults != null)?$adults:$request->adults,($children!=null)?$children:$request->children);
        //dd($tbo_hotels);
        if($tbo_hotels != null && $tbo_hotels != '' && isset($tbo_hotels['HotelResultList']) && isset($tbo_hotels['HotelResultList']['HotelResult'])){
            if(isset($tbo_hotels['HotelResultList']['HotelResult']['HotelInfo']) && isset($tbo_hotels['HotelResultList']['HotelResult']['HotelRooms'])){
                $tbo_hotel = $tbo_hotels['HotelResultList']['HotelResult'];
                $hotel = $hotels->where('name_en','like',$tbo_hotel['HotelInfo']['HotelName'])->first();
                if($hotel != null && $hotel != ''){
                    if(isset($tbo_hotel['HotelRooms']) && isset($tbo_hotel['HotelRooms']['HotelRoom']) && count($tbo_hotel['HotelRooms']['HotelRoom']) > 0){
                        $tbo_hotel_rooms = $tbo_hotel['HotelRooms']['HotelRoom'];
                        //dd($tbo_hotel_rooms);
                        if($hotel->hotelRooms != null && $hotel->hotelRooms != '' && count($hotel->hotelRooms) > 0){
                            foreach($hotel->hotelRooms as $room_key => $hotel_room){
                                
                                if(isset($tbo_hotel_rooms['RoomIndex']) && isset($tbo_hotel_rooms['RoomTypeName'])){
                                    if(str_contains($hotel_room->name,$tbo_hotel_rooms['RoomTypeName'])){
                                        $match_room[] = $tbo_hotel_rooms;
                                    }else{
                                        $match_room = [];
                                    }
                                }else{
                                    $match_room = array_filter($tbo_hotel_rooms,function($tbo_hotel_room) use($hotel_room){
                                        return (str_contains($hotel_room->name,$tbo_hotel_room['RoomTypeName']));
                                    });

                                }

                                if($match_room != null && $match_room != '' && count($match_room) > 0){
                                    //dd($hotel_room,$match_room);
                                    foreach($match_room as $tbo_hotel_room){
                                        if(isset($tbo_hotel_room['RoomRate']) && isset($tbo_hotel_room['RoomRate']['@attributes'])){
                                            $min_price = (isset($tbo_hotel_room['RoomRate']['@attributes']['TotalFare']) && $tbo_hotel_room['RoomRate']['@attributes']['TotalFare'] != '' && $tbo_hotel_room['RoomRate']['@attributes']['TotalFare'] != null)?$tbo_hotel_room['RoomRate']['@attributes']['TotalFare']:0;
                                            //dd($min_price);
                                            if($min_price > 0){

                                                if($hotelbed_currency->symbol == $tbo_hotel_room['RoomRate']['@attributes']['Currency']){
                                                    $hotel->hotelRooms[$room_key]['currency'] = $to_currency->symbol;
                                                    $min_price *= $to_currency->rate;
                                                }else{
                                                    $tbo_currency = Currency::where('symbol',$tbo_hotel_room['RoomRate']['@attributes']['Currency'])->where('status',1)->first();

                                                    if($tbo_currency != null && $tbo_currency != ''){
                                                        if($tbo_currency->symbol != 'USD'){
                                                            $hotel->hotelRooms[$room_key]['currency'] = $to_currency->symbol;
                                                            $usd_value = ($min_price / $tbo_currency->rate);
                                                            $min_price = ($usd_value * $to_currency->rate);
                                                        }else{
                                                            $hotel->hotelRooms[$room_key]['currency'] = $to_currency->symbol;
                                                            $min_price *= $to_currency->rate;
                                                        }
                                                    }else{
                                                        $hotel->hotelRooms[$room_key]['currency'] = $to_currency->symbol;
                                                        $min_price *= $to_currency->rate;
                                                    }
                                                }

                                                if($hotel->hotelRooms[$room_key]->supplier_price > 0){
                                                    if($hotel->hotelRooms[$room_key]->supplier_price < $min_price){
                                                        $hotel->hotelRooms[$room_key]['supplier_price'] = number_format($min_price,2,'.','');
                                                        $hotel->hotelRooms[$room_key]['supplier_id'] = 3;
                                                    }
                                                }else{
                                                    $hotel->hotelRooms[$room_key]['supplier_price'] = number_format($min_price,2,'.','');
                                                    $hotel->hotelRooms[$room_key]['supplier_id'] = 3;
                                                }
                                                //dd($min_price,'sss');
                                            }else{
                                                $hotel->hotelRooms[$room_key]['supplier_price'] = 0;
                                            }
                                        }else{
                                            $hotel->hotelRooms[$room_key]['supplier_price'] = 0;
                                        }
                                    }

                                }else{
                                    $hotel->hotelRooms[$room_key]['supplier_price'] = 0;
                                }
                            }
                        }
                    }
                }

            }else{
                foreach($tbo_hotels['HotelResultList']['HotelResult'] as $tbo_hotel){
                    $hotel = $hotels->where('name_en','like',$tbo_hotel['HotelInfo']['HotelName'])->first();
                    if($hotel != null && $hotel != ''){
                        if(isset($tbo_hotel['HotelRooms']) && isset($tbo_hotel['HotelRooms']['HotelRoom']) && count($tbo_hotel['HotelRooms']['HotelRoom']) > 0){
                            $tbo_hotel_rooms = $tbo_hotel['HotelRooms']['HotelRoom'];
                            //dd($tbo_hotel_rooms);
                            if($hotel->hotelRooms != null && $hotel->hotelRooms != '' && count($hotel->hotelRooms) > 0){
                                foreach($hotel->hotelRooms as $room_key => $hotel_room){
                                    if(isset($tbo_hotel_rooms['RoomIndex']) && isset($tbo_hotel_rooms['RoomTypeName'])){
                                        if(str_contains($hotel_room->name,$tbo_hotel_rooms['RoomTypeName'])){
                                            $match_room[] = $tbo_hotel_rooms;
                                        }else{
                                            $match_room = [];
                                        }
                                    }else{
                                        $match_room = array_filter($tbo_hotel_rooms,function($tbo_hotel_room) use($hotel_room){
                                            return (str_contains($hotel_room->name,$tbo_hotel_room['RoomTypeName']));
                                        });

                                    }
                                    
                                    if($match_room != null && $match_room != '' && count($match_room) > 0){
                                        //dd($hotel_room,$match_room);
                                        foreach($match_room as $tbo_hotel_room){
                                            if(isset($tbo_hotel_room['RoomRate']) && isset($tbo_hotel_room['RoomRate']['@attributes'])){
                                                $min_price = (isset($tbo_hotel_room['RoomRate']['@attributes']['TotalFare']) && $tbo_hotel_room['RoomRate']['@attributes']['TotalFare'] != '' && $tbo_hotel_room['RoomRate']['@attributes']['TotalFare'] != null)?$tbo_hotel_room['RoomRate']['@attributes']['TotalFare']:0;
                                                //dd($min_price);
                                                if($min_price > 0){

                                                    if($hotelbed_currency->symbol == $tbo_hotel_room['RoomRate']['@attributes']['Currency']){
                                                        $hotel->hotelRooms[$room_key]['currency'] = $to_currency->symbol;
                                                        $min_price *= $to_currency->rate;
                                                    }else{
                                                        $tbo_currency = Currency::where('symbol',$tbo_hotel_room['RoomRate']['@attributes']['Currency'])->where('status',1)->first();

                                                        if($tbo_currency != null && $tbo_currency != ''){
                                                            if($tbo_currency->symbol != 'USD'){
                                                                $hotel->hotelRooms[$room_key]['currency'] = $to_currency->symbol;
                                                                $usd_value = ($min_price / $tbo_currency->rate);
                                                                $min_price = ($usd_value * $to_currency->rate);
                                                            }else{
                                                                $hotel->hotelRooms[$room_key]['currency'] = $to_currency->symbol;
                                                                $min_price *= $to_currency->rate;
                                                            }
                                                        }else{
                                                            $hotel->hotelRooms[$room_key]['currency'] = $to_currency->symbol;
                                                            $min_price *= $to_currency->rate;
                                                        }
                                                    }

                                                    if($hotel->hotelRooms[$room_key]->supplier_price > 0){
                                                        if($hotel->hotelRooms[$room_key]->supplier_price < $min_price){
                                                            $hotel->hotelRooms[$room_key]['supplier_price'] = number_format($min_price,2,'.','');
                                                            $hotel->hotelRooms[$room_key]['supplier_id'] = 3;
                                                        }
                                                    }else{
                                                        $hotel->hotelRooms[$room_key]['supplier_price'] = number_format($min_price,2,'.','');
                                                        $hotel->hotelRooms[$room_key]['supplier_id'] = 3;
                                                    }
                                                    //dd($min_price,'sss');
                                                }
                                            }
                                        }

                                    }

                                }
                            }
                        }
                    }
                }
            }
        }
        
        //eg_ex_Portfolio();
        $egypt_express_ids = $hotels->whereNotNull('egypt_express_id')->pluck('egypt_express_id')->toArray();
        
        $egypt_express_hotels = eg_ex_SearchAvailability($egypt_express_ids,($checkIn != null)? $checkIn:$request->check_in,($checkOut != null)?$checkOut:$request->check_out,($rooms != null)?$rooms : $request->rooms,($adults != null)?$adults:$request->adults,($children!=null)?$children:$request->children);
        //dd($egypt_express_hotels);
        if($egypt_express_ids){
            
        }
        */
        $days_count = 1;

        $check_in = new DateTime((($checkIn != null)? $checkIn:$request->check_in));
        $check_out = new DateTime((($checkOut != null)?$checkOut:$request->check_out));
        $interval = $check_in->diff($check_out);
        $days_count = $interval->days;
        $general_markup = DB::table('settings')->first();
        //dd($hotels);
        //dd($hotelbed_codes);
        foreach($hotels as $key => $hotel){
            //dd($hotels[0]->hotelRooms,'ddd');
            $hotel->hotelRooms = $hotel->hotelRooms->whereNotNull('supplier_price')->where('supplier_price','>',0)->sortBy('supplier_price')->take(1)->values();
            
            if($hotel->hotelRooms != null && count($hotel->hotelRooms) > 0){
                $add_value = 0;
                
                if($general_markup != null && $general_markup != ''){
                    if($general_markup->markup != null && $general_markup->markup != '' && $general_markup->markup > 0){
                        $add_value += ($hotel->hotelRooms[0]->supplier_price * ($general_markup->markup/100));
                    }
                }
                
                if($hotel->lowest_room_price == 0 || ($hotel->updated_at != null && $hotel->updated_at != '') || ($hotel->updated_at < date('Y-m-d'))){
                    if($SAR_currency != null && $SAR_currency != ''){
                        $update_hotel = Hotel::find($hotel->id);

                        if($SAR_currency->symbol == $to_currency->symbol){
                            $update_hotel->lowest_room_price = (($hotel->hotelRooms[0]->supplier_price + $add_value) / $days_count);
                            $update_hotel->save();
                        }else{
                            if($to_currency->symbol == 'USD'){
                                $update_hotel->lowest_room_price = ((($hotel->hotelRooms[0]->supplier_price + $add_value) / $days_count) * $SAR_currency->rate);
                                $update_hotel->save();
                            }else{
                                $price = (($hotel->hotelRooms[0]->supplier_price + $add_value) / $days_count);

                                $update_hotel->lowest_room_price = (($price / $to_currency->rate) * $SAR_currency->rate);
                                $update_hotel->save();
                            }
                        }
                    }
                }
                //$hotel->hotelRooms->forget($room_key);
                $markups = $hotel->getMarkups();
                
                if($markups != null && count($markups) > 0){
                    //dd($markups);
                    foreach($markups as $markup){

                        if($markup->markup_type == 'percent'){
                            $add_value += ($hotel->hotelRooms[0]->supplier_price * ($markup->markup/100));
                        }elseif($markup->markup_type == 'value'){
                            if($to_currency->symbol == $dotw_currency->symbol){
                                $add_value += $markup->markup;
                            }else{
                                if($to_currency->symbol == 'USD'){
                                    $add_value += ($markup->markup / $dotw_currency->rate);
                                }else{
                                    $markup_value = ($markup->markup / $dotw_currency->rate);
                                $markup_value = ($markup_value * $to_currency->rate);
                                $add_value += $markup_value;
                                }
                            }

                        }
                    }
                }

                //dd($hotel->hotelRooms[0]->supplier_price,$add_value);
                $hotel->hotelRooms[0]['website_price'] = ($hotel->hotelRooms[0]->supplier_price + $add_value);
                $hotel->hotelRooms[0]['website_price'] = number_format($hotel->hotelRooms[0]->website_price,2,'.','');

                $minimum_purchase = 0;
                if($to_currency->symbol == $dotw_currency->symbol){
                    $minimum_purchase = $hotel->hotelRooms[0]['website_price'];
                }else{
                    if($to_currency->symbol == 'USD'){
                        $minimum_purchase = ($hotel->hotelRooms[0]['website_price'] * $dotw_currency->rate);
                    }else{
                        $purchase_value = ($hotel->hotelRooms[0]['website_price'] / $to_currency->rate);
                        $purchase_value = ($purchase_value * $dotw_currency->rate);
                        $minimum_purchase = $purchase_value;
                    }
                }
                //dd($minimum_purchase);
                $offer = $hotel->getOffer($minimum_purchase,$days_count);
                if($offer != null && $offer != ''){
                    $discount_value = 0;
                    if($offer->discount_type == 'percent'){
                        $discount_value += ($hotel->hotelRooms[0]['website_price'] * ($offer->discount/100));
                    }else{
                        if($to_currency->symbol == $dotw_currency->symbol){
                            $discount_value += $offer->discount;
                        }else{
                            if($to_currency->symbol == 'USD'){
                                $discount_value += ($offer->discount / $dotw_currency->rate);
                            }else{
                                $value_discount = ($offer->discount / $dotw_currency->rate);
                                $value_discount = ($value_discount * $to_currency->rate);
                                $discount_value += $markup_value;
                            }
                        }
                    }

                    $hotel->hotelRooms[0]['price_before_discount'] = number_format($hotel->hotelRooms[0]['website_price'],2,'.','');
                    $hotel->hotelRooms[0]['current_date'] = date('Y-m-d H:i:s');
                    $hotel->hotelRooms[0]['end_date'] = $offer->end_date;

                    $hotel->hotelRooms[0]['website_price'] = number_format(($hotel->hotelRooms[0]['website_price'] - $discount_value),2,'.','');

                }else{
                    $hotel->hotelRooms[0]['price_before_discount'] = '';
                    $hotel->hotelRooms[0]['current_date'] = '';
                    $hotel->hotelRooms[0]['end_date'] = '';
                }
            }else{
                $hotels->forget($key);
                //continue;
            }
        }
        //dd($null_hotelbed_id,$not_return_hotelbed,$no_rooms_hotlebed,$not_match_room,$not_rates,$no_price);

        //dd($hotels[0]);
    }

    public static function getLowestRoomPrices(&$hotels)
    {

        $checkIn = date('Y-m-d',strtotime('+60 days'));
        $checkOut = date('Y-m-d',strtotime('+63 days'));
        $to_currency = Currency::where('symbol','SAR')->where('status',1)->first();
        $SAR_currency = Currency::where('symbol','SAR')->where('status',1)->first();
        $hotelbed_currency = Currency::where('symbol','USD')->where('status',1)->first();

        $hotelbed_ids = $hotels->whereNotNull('hotelbed_id')->pluck('hotelbed_id')->toArray();
        $hotelbed_hotels = hotelbed_availability($hotelbed_ids,$checkIn,$checkOut,1,2,0);

        if(isset($hotelbed_hotels['hotels']) && isset($hotelbed_hotels['hotels']['hotels']) && count($hotelbed_hotels['hotels']) > 0 && count($hotelbed_hotels['hotels']['hotels']) > 0){

            foreach($hotelbed_hotels['hotels']['hotels'] as $hotelbed_hotel){

                //dd($markups)
                $hotel = $hotels->where('hotelbed_id',$hotelbed_hotel['code'])->first();
                //dd($hotel->getMarkups(),$hotel);
                if(isset($hotelbed_hotel['rooms']) && count($hotelbed_hotel['rooms']) > 0){
                    //dd($hotelbed_hotel['rooms']);
                    if($hotel->hotelRooms != null && $hotel->hotelRooms != '' && count($hotel->hotelRooms) > 0){
                        foreach($hotel->hotelRooms as $room_key => $hotel_room){
                            $match_room = array_filter($hotelbed_hotel['rooms'],function($room) use($hotel_room){
                                return (str_contains($hotel_room->name,$room['name']));
                            });
                            //dd($hotel,$match_room,$hotelbed_hotel['rooms'],$hotel_room);
                            if($match_room != null && $match_room != '' && count($match_room) > 0){
                                //dd($match_room);
                                foreach($match_room as $hotelbed_hotel_room){
                                    if(isset($hotelbed_hotel_room['rates']) && count($hotelbed_hotel_room['rates']) > 0){

                                        $room_prices = $hotelbed_hotel_room['rates'];
                                        //dd($hotelbed_hotel_room,$room_prices);
                                        $min_price = ($room_prices != null && count($room_prices) > 0)?min(array_column($room_prices,'net')):0;
                                        $min_price = (float)$min_price;
                                        //dd($min_price);
                                        if($min_price > 0){

                                            if($hotelbed_currency != null && $hotelbed_currency != ''){
                                                if($hotelbed_currency->symbol != 'USD'){
                                                    $hotel->hotelRooms[$room_key]['currency'] = $SAR_currency->symbol;
                                                    $usd_value = ($min_price / $hotelbed_currency->rate);
                                                    $min_price = ($usd_value * $SAR_currency->rate);
                                                }else{
                                                    $hotel->hotelRooms[$room_key]['currency'] = $SAR_currency->symbol;
                                                    $min_price *= $SAR_currency->rate;
                                                }
                                            }else{
                                                $hotel->hotelRooms[$room_key]['currency'] = $SAR_currency->symbol;
                                                $min_price *= $SAR_currency->rate;
                                            }
                                            $hotel->hotelRooms[$room_key]['supplier_price'] = number_format($min_price,2,'.','');
                                            $hotel->hotelRooms[$room_key]['supplier_id'] = 1;

                                            //dd($hotel->hotelRooms[$room_key]);
                                        }else{
                                            $hotel->hotelRooms[$room_key]['supplier_price'] = 0;
                                        }
                                    }else{
                                        $hotel->hotelRooms[$room_key]['supplier_price'] = 0;
                                    }
                                }
                            }else{
                                $hotel->hotelRooms[$room_key]['supplier_price'] = 0;
                            }

                        }

                    }

                }else{
                    //$no_rooms_hotlebed++;
                    //$hotel->hotelRooms = collect();
                }

            }
        }
        
        $dotw_ids = $hotels->whereNotNull('dotw_id')->pluck('dotw_id')->toArray();
        //dd($dotw_ids);
        $dotw_hotels = dotw_searchHotels($dotw_ids,$checkIn,$checkOut,1,2,0);
        //dd($dotw_ids,$dotw_hotels);
        if($dotw_hotels != null && $dotw_hotels != '' && count($dotw_hotels) > 0 && isset($dotw_hotels['successful']) && $dotw_hotels['successful'] == 'TRUE'){
            if(isset($dotw_hotels['hotels']) && isset($dotw_hotels['hotels']['hotel']) && $dotw_hotels['hotels']['hotel'] != null && $dotw_hotels['hotels']['hotel'] != ''){
                if(count($dotw_hotels['hotels']['hotel']) > 0){
                    //dd($get_hotels);
                    foreach($dotw_hotels['hotels']['hotel'] as $dotw_hotel){
                        //dd($dotw_hotel);
                        if(isset($dotw_hotel['rooms'])){
                            $hotel = $hotels->where('dotw_id',$dotw_hotel['@attributes']['hotelid'])->first();

                            if(isset($dotw_hotel['rooms']['room'])){

                                if(isset($dotw_hotel['rooms']['room']['roomType'])){
                                    $dotw_room_types = $dotw_hotel['rooms']['room']['roomType'];

                                    if(count($dotw_room_types) > 0){
                                        //dd($dotw_room_types);
                                        if($hotel->hotelRooms != null && $hotel->hotelRooms != '' && count($hotel->hotelRooms) > 0){
                                            foreach($hotel->hotelRooms as $room_key => $hotel_room){

                                                $match_room = array_filter($dotw_room_types,function($room_type) use($hotel_room){
                                                    //dd($room_type);
                                                    if(isset($room_type['name']) && is_string($room_type['name'])){
                                                        return (str_contains($hotel_room->name,$room_type['name']));
                                                    }else{
                                                        return 0;
                                                    }

                                                });

                                                if($match_room != null && $match_room != '' && count($match_room) > 0){
                                                    //dd($match_room,'match webbed');
                                                    foreach($match_room as $dotw_hotel_room){

                                                        if(isset($dotw_hotel_room['rateBases']) && isset($dotw_hotel_room['rateBases']['rateBasis'])){

                                                            $room_rateBasis = $dotw_hotel_room['rateBases']['rateBasis'];
                                                            if($room_rateBasis != null && $room_rateBasis != '' && count($room_rateBasis) > 0){
                                                                $all_prices = array_column($room_rateBasis,'total');
                                                                if($all_prices != null && $all_prices != '' && count($all_prices) > 0){
                                                                    $min_price = ($room_rateBasis != null && count($room_rateBasis) > 0)?min($all_prices):0;
                                                                    $min_price = (float)$min_price;
                                                                    //dd($min_price);
                                                                    if($min_price > 0){
                                                                        if($dotw_currency != null && $dotw_currency != ''){
                                                                            if($dotw_currency->symbol != 'USD'){
                                                                                $hotel->hotelRooms[$room_key]['currency'] = $to_currency->symbol;
                                                                                $usd_value = ($min_price / $dotw_currency->rate);
                                                                                $min_price = ($usd_value * $to_currency->rate);
                                                                            }else{
                                                                                $hotel->hotelRooms[$room_key]['currency'] = $to_currency->symbol;
                                                                                $min_price *= $to_currency->rate;
                                                                            }
                                                                        }else{
                                                                            $hotel->hotelRooms[$room_key]['currency'] = $to_currency->symbol;
                                                                            $min_price *= $to_currency->rate;
                                                                        }
                                                                        if($hotel->hotelRooms[$room_key]['supplier_price'] > 0){
                                                                            if($hotel->hotelRooms[$room_key]['supplier_price'] < $min_price){
                                                                                $hotel->hotelRooms[$room_key]['supplier_price'] = number_format($min_price,2,'.','');
                                                                                $hotel->hotelRooms[$room_key]['supplier_id'] = 2;
                                                                            }
                                                                        }else{
                                                                            $hotel->hotelRooms[$room_key]['supplier_price'] = number_format($min_price,2,'.','');
                                                                            $hotel->hotelRooms[$room_key]['supplier_id'] = 2;
                                                                        }
                                                                        //dd($min_price,'sss');
                                                                    }else{
                                                                        $hotel->hotelRooms[$room_key]['supplier_price'] = 0;
                                                                    }
                                                                }else{
                                                                    $hotel->hotelRooms[$room_key]['supplier_price'] = 0;
                                                                }

                                                            }else{
                                                                $hotel->hotelRooms[$room_key]['supplier_price'] = 0;
                                                            }
                                                        }else{
                                                            $hotel->hotelRooms[$room_key]['supplier_price'] = 0;
                                                        }
                                                    }
                                                }else{
                                                    $hotel->hotelRooms[$room_key]['supplier_price'] = 0;
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }
        /*
        $tbo_ids = $hotels->whereNotNull('TBO_id')->pluck('TBO_id')->toArray();

        $tbo_hotels = tbo_searchHotels($tbo_ids,$checkIn,$checkOut,1,2,0);
        //dd($tbo_hotels);
        if($tbo_hotels != null && $tbo_hotels != '' && isset($tbo_hotels['HotelResultList']) && isset($tbo_hotels['HotelResultList']['HotelResult'])){
            if(isset($tbo_hotels['HotelResultList']['HotelResult']['HotelInfo']) && isset($tbo_hotels['HotelResultList']['HotelResult']['HotelRooms'])){
                $tbo_hotel = $tbo_hotels['HotelResultList']['HotelResult'];
                $hotel = $hotels->where('name_en','like',$tbo_hotel['HotelInfo']['HotelName'])->first();
                if($hotel != null && $hotel != ''){
                    if(isset($tbo_hotel['HotelRooms']) && isset($tbo_hotel['HotelRooms']['HotelRoom']) && count($tbo_hotel['HotelRooms']['HotelRoom']) > 0){
                        $tbo_hotel_rooms = $tbo_hotel['HotelRooms']['HotelRoom'];
                        //dd($tbo_hotel_rooms);
                        if($hotel->hotelRooms != null && $hotel->hotelRooms != '' && count($hotel->hotelRooms) > 0){
                            foreach($hotel->hotelRooms as $room_key => $hotel_room){
                                
                                if(isset($tbo_hotel_rooms['RoomIndex']) && isset($tbo_hotel_rooms['RoomTypeName'])){
                                    if(str_contains($hotel_room->name,$tbo_hotel_rooms['RoomTypeName'])){
                                        $match_room[] = $tbo_hotel_rooms;
                                    }else{
                                        $match_room = [];
                                    }
                                }else{
                                    $match_room = array_filter($tbo_hotel_rooms,function($tbo_hotel_room) use($hotel_room){
                                        return (str_contains($hotel_room->name,$tbo_hotel_room['RoomTypeName']));
                                    });

                                }

                                if($match_room != null && $match_room != '' && count($match_room) > 0){
                                    //dd($hotel_room,$match_room);
                                    foreach($match_room as $tbo_hotel_room){
                                        if(isset($tbo_hotel_room['RoomRate']) && isset($tbo_hotel_room['RoomRate']['@attributes'])){
                                            $min_price = (isset($tbo_hotel_room['RoomRate']['@attributes']['TotalFare']) && $tbo_hotel_room['RoomRate']['@attributes']['TotalFare'] != '' && $tbo_hotel_room['RoomRate']['@attributes']['TotalFare'] != null)?$tbo_hotel_room['RoomRate']['@attributes']['TotalFare']:0;
                                            //dd($min_price);
                                            if($min_price > 0){

                                                if($hotelbed_currency->symbol == $tbo_hotel_room['RoomRate']['@attributes']['Currency']){
                                                    $hotel->hotelRooms[$room_key]['currency'] = $to_currency->symbol;
                                                    $min_price *= $to_currency->rate;
                                                }else{
                                                    $tbo_currency = Currency::where('symbol',$tbo_hotel_room['RoomRate']['@attributes']['Currency'])->where('status',1)->first();

                                                    if($tbo_currency != null && $tbo_currency != ''){
                                                        if($tbo_currency->symbol != 'USD'){
                                                            $hotel->hotelRooms[$room_key]['currency'] = $to_currency->symbol;
                                                            $usd_value = ($min_price / $tbo_currency->rate);
                                                            $min_price = ($usd_value * $to_currency->rate);
                                                        }else{
                                                            $hotel->hotelRooms[$room_key]['currency'] = $to_currency->symbol;
                                                            $min_price *= $to_currency->rate;
                                                        }
                                                    }else{
                                                        $hotel->hotelRooms[$room_key]['currency'] = $to_currency->symbol;
                                                        $min_price *= $to_currency->rate;
                                                    }
                                                }

                                                if($hotel->hotelRooms[$room_key]->supplier_price > 0){
                                                    if($hotel->hotelRooms[$room_key]->supplier_price < $min_price){
                                                        $hotel->hotelRooms[$room_key]['supplier_price'] = number_format($min_price,2,'.','');
                                                        $hotel->hotelRooms[$room_key]['supplier_id'] = 3;
                                                    }
                                                }else{
                                                    $hotel->hotelRooms[$room_key]['supplier_price'] = number_format($min_price,2,'.','');
                                                    $hotel->hotelRooms[$room_key]['supplier_id'] = 3;
                                                }
                                                //dd($min_price,'sss');
                                            }else{
                                                $hotel->hotelRooms[$room_key]['supplier_price'] = 0;
                                            }
                                        }else{
                                            $hotel->hotelRooms[$room_key]['supplier_price'] = 0;
                                        }
                                    }

                                }else{
                                    $hotel->hotelRooms[$room_key]['supplier_price'] = 0;
                                }
                            }
                        }
                    }
                }

            }else{
                foreach($tbo_hotels['HotelResultList']['HotelResult'] as $tbo_hotel){
                    $hotel = $hotels->where('name_en','like',$tbo_hotel['HotelInfo']['HotelName'])->first();
                    if($hotel != null && $hotel != ''){
                        if(isset($tbo_hotel['HotelRooms']) && isset($tbo_hotel['HotelRooms']['HotelRoom']) && count($tbo_hotel['HotelRooms']['HotelRoom']) > 0){
                            $tbo_hotel_rooms = $tbo_hotel['HotelRooms']['HotelRoom'];
                            //dd($tbo_hotel_rooms);
                            if($hotel->hotelRooms != null && $hotel->hotelRooms != '' && count($hotel->hotelRooms) > 0){
                                foreach($hotel->hotelRooms as $room_key => $hotel_room){
                                    if(isset($tbo_hotel_rooms['RoomIndex']) && isset($tbo_hotel_rooms['RoomTypeName'])){
                                        if(str_contains($hotel_room->name,$tbo_hotel_rooms['RoomTypeName'])){
                                            $match_room[] = $tbo_hotel_rooms;
                                        }else{
                                            $match_room = [];
                                        }
                                    }else{
                                        $match_room = array_filter($tbo_hotel_rooms,function($tbo_hotel_room) use($hotel_room){
                                            return (str_contains($hotel_room->name,$tbo_hotel_room['RoomTypeName']));
                                        });

                                    }
                                    
                                    if($match_room != null && $match_room != '' && count($match_room) > 0){
                                        //dd($hotel_room,$match_room);
                                        foreach($match_room as $tbo_hotel_room){
                                            if(isset($tbo_hotel_room['RoomRate']) && isset($tbo_hotel_room['RoomRate']['@attributes'])){
                                                $min_price = (isset($tbo_hotel_room['RoomRate']['@attributes']['TotalFare']) && $tbo_hotel_room['RoomRate']['@attributes']['TotalFare'] != '' && $tbo_hotel_room['RoomRate']['@attributes']['TotalFare'] != null)?$tbo_hotel_room['RoomRate']['@attributes']['TotalFare']:0;
                                                //dd($min_price);
                                                if($min_price > 0){

                                                    if($hotelbed_currency->symbol == $tbo_hotel_room['RoomRate']['@attributes']['Currency']){
                                                        $hotel->hotelRooms[$room_key]['currency'] = $to_currency->symbol;
                                                        $min_price *= $to_currency->rate;
                                                    }else{
                                                        $tbo_currency = Currency::where('symbol',$tbo_hotel_room['RoomRate']['@attributes']['Currency'])->where('status',1)->first();

                                                        if($tbo_currency != null && $tbo_currency != ''){
                                                            if($tbo_currency->symbol != 'USD'){
                                                                $hotel->hotelRooms[$room_key]['currency'] = $to_currency->symbol;
                                                                $usd_value = ($min_price / $tbo_currency->rate);
                                                                $min_price = ($usd_value * $to_currency->rate);
                                                            }else{
                                                                $hotel->hotelRooms[$room_key]['currency'] = $to_currency->symbol;
                                                                $min_price *= $to_currency->rate;
                                                            }
                                                        }else{
                                                            $hotel->hotelRooms[$room_key]['currency'] = $to_currency->symbol;
                                                            $min_price *= $to_currency->rate;
                                                        }
                                                    }

                                                    if($hotel->hotelRooms[$room_key]->supplier_price > 0){
                                                        if($hotel->hotelRooms[$room_key]->supplier_price < $min_price){
                                                            $hotel->hotelRooms[$room_key]['supplier_price'] = number_format($min_price,2,'.','');
                                                            $hotel->hotelRooms[$room_key]['supplier_id'] = 3;
                                                        }
                                                    }else{
                                                        $hotel->hotelRooms[$room_key]['supplier_price'] = number_format($min_price,2,'.','');
                                                        $hotel->hotelRooms[$room_key]['supplier_id'] = 3;
                                                    }
                                                    //dd($min_price,'sss');
                                                }
                                            }
                                        }

                                    }

                                }
                            }
                        }
                    }
                }
            }
        }
        */
        //dd($hotelbed_hotels,$dotw_hotels);
        $days_count = 1;
        $check_in = new DateTime($checkIn);
        $check_out = new DateTime($checkOut);
        $interval = $check_in->diff($check_out);
        $days_count = $interval->days;
        $general_markup = DB::table('settings')->first();
        
        foreach($hotels as $key => $hotel){
            $hotel->hotelRooms = $hotel->hotelRooms->whereNotNull('supplier_price')->where('supplier_price','>',0)->sortBy('supplier_price')->take(1)->values();
            $update_hotel = Hotel::find($hotel->id);
            
            if($hotel->hotelRooms != null && count($hotel->hotelRooms) > 0){
                //dd($hotel->hotelRooms);
                $add_value = 0;
                
                if($general_markup != null && $general_markup != ''){
                    if($general_markup->markup != null && $general_markup->markup != '' && $general_markup->markup > 0){
                        $add_value += ($hotel->hotelRooms[0]->supplier_price * ($general_markup->markup/100));
                    }
                }
                
                if($SAR_currency != null && $SAR_currency != ''){

                    if($SAR_currency->symbol == $to_currency->symbol){
                        $update_hotel->lowest_room_price = (($hotel->hotelRooms[0]->supplier_price + $add_value) / $days_count);
                        $update_hotel->save();
                    }else{
                        if($to_currency->symbol == 'USD'){
                            $update_hotel->lowest_room_price = ((($hotel->hotelRooms[0]->supplier_price + $add_value) / $days_count) * $SAR_currency->rate);
                            $update_hotel->save();
                        }else{
                            $price = (($hotel->hotelRooms[0]->supplier_price + $add_value) / $days_count);

                            $update_hotel->lowest_room_price = (($price / $to_currency->rate) * $SAR_currency->rate);
                            $update_hotel->save();
                        }
                    }
                    
                }
            }
            $update_hotel->update(['get_lowest_room_price' => 1]);
        }

    }

    public function hotelDescription()
    {
        return $this->hasOne(HotelDescription::class, 'hotel_id');
    }

    public function hotelImages()
    {
        return $this->hasMany(HotelImage::class, 'hotel_id')->where('status', 1);
    }

    public function hotelRooms()
    {
        return $this->hasMany(HotelRooms::class, 'hotel_id', 'id');
    }

    public function facilities()
    {
        return $this->belongsToMany(Facility::class, 'hotel_facilities', 'facility_id', 'hotel_id');
    }

    public function IsFavorite($user_email)
    {
        $check_email = User::where('email',$user_email)->first();
        if($check_email != null && $check_email != ''){
            $if_favorite = DB::table('favorites')->where('user_id',$check_email->id)->where('hotel_id',$this->id)->first();

            return ($if_favorite != null && $if_favorite != '')?1:0;
        }else{
            return 0;
        }
    }

    public function hotelAttractions()
    {
        return $this->hasMany(HotelAttraction::class, 'hotel_id');
    }

    public function hotelFacilities()
    {
        return $this->hasMany(HotelFacility::class, 'hotel_id');
    }

    public function getRoomLowestPrice()
    {
        $minPrice = HotelRooms::where('hotel_id', $this->id)->where('status', 1)->pluck('price')->toArray();
        return min($minPrice);
    }

    public function getLessRoomWithPrice(){
        $room = HotelRooms::where('price', $this->getRoomLowestPrice())->where('status', 1)->first();
        return $room;
    }

    public function setDistanceAttribute($value)
    {
        return $this->attributes['distance'] = SQRT(POW(69.1 * ($this['lat'] - 24.900110), 2) + POW(69.1 * (67.099760 -$this['lng']) * COS(latitude / 57.3), 2));
    }

    public function country(){
        return $this->belongsTo(Country::class, 'country_id');
    }
}
