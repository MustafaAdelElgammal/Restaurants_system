@extends('website::layouts.'.$layout_view_name)

@section('meta')
<meta name="robots" content="noindex">
<meta name="description" content="{{ $configration->meta_desc }}" />
<meta name="keywords" content="{{ $configration->meta_key }}">
<meta property="og:url" content="{{ route('checkout') }}" />
<meta property="og:type" content="article" />
<meta property="og:title" content="{{ $configration->name }}" />
<meta property="og:description" content="{{$configration->meta_desc}}" />
<meta property="og:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}" />
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $configration->name }}">
<meta name="twitter:description" content="{{$configration->meta_desc}}">
<meta name="twitter:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}">
<link rel="canonical" href="{{route('checkout')}}" />
@endsection

@section('style')
<style>
    .select2.select2-container {
        width: 100% !important;
    }
</style>
@endsection

@section('title')
{{ trans('home.checkout') }}
@endsection

@section('content')


<div class="breadcrumb-area ">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <ul class="breadcrumb w-100 d-flex">
                    <li><a href="{{url('/')}}">{{trans('home.Home')}}  {{\Cookie::get('order_type')}}</a></li>
                    <li class="active">{{trans('home.Checkout')}} 
                    </li>
                </ul>

            </div>
            
        </div>
    </div>
</div>
<!-- End Breadcrumb -->
<!-- Cart page   ============================================= -->
<section class="cart_page py-70">
    <div class="container">
        @if($cart != null && $cart != '' && $cart->getCartMeals != null && count($cart->getCartMeals) > 0)
        <form action="{{ route('finishOrder') }}" method="POST">
            @csrf
            <input type="hidden" value="{{ $cart->id }}" name="cart_id" />
            <div class="row">
                <div class="col-lg-9 px-8">
                    <div class="order_details">
                        <div class="row mb-4">
                            <div class="col-7">
                                <div class="d-flex align-items-center">
                                    <div class="section_title pr-2">{{trans('home.Cart')}} </div>
                                    <span class="order_items_count d-inline-flex justify-content-center align-items-center ">
                                        {{$cart_item_count}}
                                    </span>
                                </div>
                            </div>
                            <div class="col-3 d-flex align-items-center cart_item justify-content-center">{{trans('home.QTY')}}</div>
                            <div class="col-2 d-flex align-items-center cart_item justify-content-center">{{trans('home.Total')}}</div>
                        </div>
                        @foreach($cart->getCartMeals as $cart_meal)
                        <div class="row mb-3">
                            <div class="col-md-7">
                                <div class="item_data d-flex  mb-md-0 mb-3">
                                    <button class="btn delete-item" data-itemid="{{ $cart_meal->id }}" data-cartid="{{ $cart->id }}" type="button"><i class="fa fa-trash" aria-hidden="true"></i></button>
                                    <a href="{{ route('show_meal',$cart_meal->meal_id) }}">
                                        @if($cart_meal->getMeal->image)
                                            <img src="{{ url('uploads/meals/source') }}/{{ $cart_meal->getMeal->image }}" alt="...">
                                        @else
                                            <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}" alt="">
                                        @endif
                                    </a>
                                    <div class="mt-3">
                                        <h2 class="mb-2"><a href="{{ route('show_meal',$cart_meal->meal_id) }}">{{(App::getLocale() == 'en')?$cart_meal->meal_title_en:$cart_meal->meal_title_ar}}</a></h2>
                                        <p> @if($cart_meal->getCartMealChoices != null && count($cart_meal->getCartMealChoices) > 0)
                                            @foreach($cart_meal->getCartMealChoices as $cart_meal_choice)
                                            <span>{{ (App::getLocale() == 'en')?$cart_meal_choice->sub_choice_title_en:$cart_meal_choice->sub_choice_title_ar }}</span>
                                            @endforeach
                                            @endif
                                        </p>
                                        <p>
                                            @if($cart_meal->size_id != null && $cart_meal->size_id != '' )
                                            <td class="product-price"><span class="amount">{{ (App::getLocale() == 'en')?$cart_meal->getMealSize->getSize->title_en :$cart_meal->getMealSize->getSize->title_ar }}</span></td>
                                            @else
                                            <td>-</td>
                                            @endif
                                        </p>
                                    </div>

                                </div>
                            </div>
                            <div class="col-md-3 col-6 d-flex align-items-center cart_item_qty justify-content-center">
                                <div class="num-block skin-1">
                                    <div class="num-in d-flex">
                                        <div class="cart_item_price ">{{ $cart_meal->quantity }}</div>
                                    </div>
                                </div>
                            </div>
                            <div
                                class="col-md-2 col-6 d-flex align-items-center cart_item_price justify-content-center">
                                {{ $cart_meal->total_price }} {{ __('home.EGP') }}
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div class="checkbox-form">
                    {{--@if(\Cookie::get('pickup_status') != null && \Cookie::get('pickup_status') == 0)--}}
                    @if(\Cookie::get('order_type') != null && \Cookie::get('order_type') == "delivery")

                        @if($addresses != null && count($addresses) > 0)

                        <div class="add_address_wrapper mt-3">

                            <div class=" mb-3">
                                <div class="form-group">
                                    <label for="city" class="form-label restorant_lbl">{{ __('home.select_from_your_addresses') }}</label>
                                    @foreach($addresses as $address)
                                    <div class="w-100 fs-4 m-3">
                                        <label for="user_address_{{ $address->id }}">
                                            <input type="radio" value="{{ $address->id }}" name="user_address_id" id="user_address_{{ $address->id }}" />
                                            {{ (App::getLocale() == 'en')?$address->getArea->name_en:$address->getArea->name_ar }} -
    
                                            @if($address->street != null && $address->street != '')
                                            {{ $address->street }}
                                            @endif
                                            @if($address->special_sign != null && $address->special_sign != '')
                                            {{ $address->special_sign }}
                                            @endif
                                            @if($address->building_number != null && $address->building_number != '')
                                            {{ $address->building_number }}
                                            @endif
                                            @if($address->floor_number != null && $address->floor_number != '')
                                            {{ $address->floor_number }}
                                            @endif
                                        </label>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            <button class="btn btn_select_modal main_btn w-25" type="button" id="add_address_btn">{{ __('home.add_new_address') }}</button>
                        </div>
                        @endif
                        <div class="add_address_wrapper mt-4" id="add_address_div" style="display:{{ ($addresses != null && count($addresses) > 0)?'none':'flex' }}">
                            <div>
                                
                                <div class="row mb-3 ship-box-info">
                                    
                                <div class="col-12 mb-4">
                                    <h4>{{trans('home.Select Delivery Location')}}</h4>

                                    <!-- Button to open modal -->
                                    <button type="button" class="btn  main_btn w-auto px-3" id="open-map-btn">
                                        {{trans('home.Select on Map')}}
                                    </button>

                                    <!-- Show result or selected branch -->
                                    <div class="mt-3">
                                        <p id="selectedBranch">
                                            @if(\Cookie::get('branch_id') && $branch)
                                            {{ (App::getLocale() == 'en') ? $branch->title_en : $branch->title_ar }}
                                            @else
                                            {{trans('home.No branch selected')}}
                                            @endif
                                        </p>
                                        <div id="result" class="alert mt-2 d-none"></div>
                                        @if(\Cookie::get('area_id'))
                                        <input type="hidden" name="area_id" id="area_id" value="{{ $area->id }}">
                                        <p>{{ (App::getLocale() == 'en') ? $area->name_en : $area->name_ar}}</p>
                                        @endif
                                    </div>
                                </div>

                                <!--<div class="col-md-6 mb-4">-->
                                <!--    <label for="sub_region" class="restorant_lbl">{{ __('home.sub_region') }} <span style="color:red;font-size: 20px;">*</span></label>-->
                                <!--    <input type="text" name="sub_region" id="sub_region" class="form-control restorant_input" placeholder="{{ __('home.sub_region') }}" />-->
                                <!--</div>-->

                                <div class="col-md-6 mb-4">
                                    <label for="street" class="restorant_lbl">{{ __('home.street') }} <span style="color:red;font-size: 20px;">*</span></label>
                                    <input type="text" name="street" id="street" class="form-control restorant_input" placeholder="{{ __('home.street') }}" />
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label for="main_phone" class="restorant_lbl">{{ __('home.phone') }} 1 <span style="color:red;font-size: 20px;">*</span></label>
                                    <input type="text" name="main_phone" value="{{ $user->mobile }}" id="main_phone" class="form-control restorant_input" placeholder="{{ __('home.phone') }} 1" />
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label for="phone" class="restorant_lbl">{{ __('home.phone') }} 2 <span style="color:red;font-size: 20px;">*</span></label>
                                    <input type="text" name="phone" id="phone" class="form-control restorant_input" placeholder="{{ __('home.phone') }} 2" />
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label for="building_number" class="restorant_lbl">{{ __('home.building_number') }}</label>
                                    <input type="text" name="building_number" id="building_number" class="form-control restorant_input" placeholder="{{ __('home.building_number') }}" />
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label for="floor_number" class="restorant_lbl">{{ __('home.floor_number') }}</label>
                                    <input type="text" name="floor_number" id="floor_number" class="form-control restorant_input" placeholder="{{ __('home.floor_number') }}" />
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label for="apartment_number" class="restorant_lbl">{{ __('home.apartment_number') }}</label>
                                    <input type="text" name="apartment_number" id="apartment_number" class="form-control restorant_input" placeholder="{{ __('home.apartment_number') }}" />
                                </div>

                                <div class="col-12 mb-4">
                                    <label for="special_sign" class="restorant_lbl">{{ __('home.special_sign') }}</label>
                                    <textarea class="form-control restorant_input restorant_txt" rows="3" name="special_sign" id="special_sign"></textarea>
                                </div>
                                 <input type="hidden" id="lat" name="latitude" value="{{ session('user_lat') }}" readonly placeholder="{{ trans('home.latitude') }}" required class="form-control lat">
                        
                                <input type="hidden" id="lng" name="longitude" value="{{ session('user_lng') }}" readonly placeholder="{{ trans('home.longitude') }}" required class="form-control lng">

                            </div>
                        </div>

                    </div>
                    @endif
                    <div class="order_special_requests mb-3">
                        <h2 class="section_title mb-2">{{trans('home.SPECIAL REQUESTS')}}</h2>
                        <textarea id="checkout-mess" cols="30" rows="3" class="form-control restorant_input restorant_txt" name="special_sign" id="special_sign"
                            placeholder="Notes about your order, e.g. special notes for delivery."></textarea>
                    </div>
                </div>

            </div>

                <div class="col-lg-3 px-8 mt-lg-0 mt-4">
                    {{--
                    @if($package->coupons_status == 1)
                        @if(!($cart->coupon != null && $cart->coupon != ''))
        
                        <div class="add_address_options mb-3">
                            {{trans('home.Promo code')}}
                            
                            <form class="d-flex" method="POST" action="{{ route('cartCouponApply') }}">
                                @csrf
                                <input type="hidden" value="{{ $cart->id }}" name="cart_id" />
                                <div class="d-flex my-3 w-100">
        
                                    <input class="form-control restorant_input  select_modal w-75"
                                        name="promo_code"
                                        type="text"
                                        placeholder="{{ trans('home.promo_code') }}">
                                    <button class="btn main_btn btn_select_modal" type="submit">{{ __('home.apply') }}</button>
                                </div>
                            </form>
                        </div>
                        @endif
                    @endif
                    --}}
                    <div class="order_sammary">
    
                        <div class="d-flex justify-content-between  mb-3">
                            <div>{{trans('home.primary_price')}}:</div>
                            <div>{{ $cart->primary_price }} {{ __('home.EGP') }}</div>
                        </div>
                        {{--@if($cart->pickup_status == 0)--}}
                        @if($cart->order_type == "delivery")
                        <div class="d-flex justify-content-between mb-3">
                            <div>{{trans('home.delivery_cost')}} :</div>
                            <div>{{ $cart->delivery_cost }} {{ __('home.EGP') }}</div>
                        </div>
                        @else
                        <div class="d-flex justify-content-between mb-3">
                            <div>{{trans('home.pickup')}} :</div>
                            <div> {{ __('home.pickup from branch') }}</div>
                        </div>
                        @endif
                        <div class="d-flex justify-content-between mb-3">
                            <div>{{trans('home.vat_cost')}} :</div>
                            <div>{{ $cart->vat_cost }} {{ __('home.EGP') }}</div>
                        </div>
    
                        <div class="d-flex justify-content-between mb-3">
                            <div>{{trans('home.service_charge_cost')}} :</div>
                            <div>{{ $cart->service_charge_cost }} {{ __('home.EGP') }}</div>
                        </div>
                        @if($cart->coupon_cost != null && $cart->coupon_cost != '' && $cart->coupon_cost > 0)
                        <div class="d-flex justify-content-between mb-3">
                            <div>{{trans('home.coupon_cost')}} :</div>
                            <div>{{ $cart->coupon_cost }} {{ __('home.EGP') }}</div>
                        </div>
                        @endif
                        @if($cart->offer_discount != null && $cart->offer_discount != '' && $cart->offer_discount > 0)
                        <div class="d-flex justify-content-between mb-3">
                            <div>{{trans('home.offer_discount')}} :</div>
                            <div>{{ $cart->offer_discount }} {{ __('home.EGP') }}</div>
                        </div>
                        @endif
                        @if($cart->wallet_discount != null && $cart->wallet_discount != '' && $cart->wallet_discount > 0)
                        <div class="d-flex justify-content-between mb-3">
                            <div>{{trans('home.wallet_discount')}} :</div>
                            <div>{{ $cart->wallet_discount }} {{ __('home.EGP') }}</div>
                        </div>
                        @endif
    
                        <div class="d-flex justify-content-between  total_price_sammary">
    
                            <div class="item_type">
                                {{trans('home.total_price')}}
                                <span>{{ __('home.including_vat') }}</span>
                            </div>
                            @if(($cart->coupon_cost != null && $cart->coupon_cost != '' && $cart->coupon_cost > 0) || ($cart->offer_discount != null && $cart->offer_discount != '' && $cart->offer_discount > 0) || ($cart->wallet_discount != null && $cart->wallet_discount != '' && $cart->wallet_discount > 0))
                            <div class="item_value">{{ $cart->net_price }} {{ __('home.EGP') }}</div>
                            @else
                            <div class="item_value">{{ $cart->total_price }} {{ __('home.EGP') }}</div>
                            @endif
                        </div>
                    </div>
                    
                    <div class="add_address_options mb-3">
                        {{trans('home.payment method')}}:
                        
                        <div class="mt-3">
                            @foreach($payment_methods as $payment_method)
                            <label class="radio-card" for="payment_method{{ $payment_method->id }}">
    
                                <input class="form-check-input" type="radio" value="{{ $payment_method->id }}" required name="payment_method_id" id="payment_method{{ $payment_method->id }}">
                                <span class="custom-radio"></span>
    
                                <span class="radio-label" for="payment_method{{ $payment_method->id }}">
                                    @if($payment_method->image != null && $payment_method->image != '')
                                    <img src="{{ url('uploads/payment_methods/source') }}/{{ $payment_method->image }}" width="30" />
                                    @endif
                                    {{ (App::getlocale() == 'en')?$payment_method->title_en:$payment_method->title_ar }}
                                </span>
                            </label>
                            @endforeach
    
                        </div>
                    </div>
                    
                    @php
                        if(($cart->coupon_cost != null && $cart->coupon_cost != '' && $cart->coupon_cost > 0) || ($cart->offer_discount != null && $cart->offer_discount != '' && $cart->offer_discount > 0) || ($cart->wallet_discount != null && $cart->wallet_discount != '' && $cart->wallet_discount > 0)){
                            $order_total = $cart->net_price;
                        }else{
                            $order_total = $cart->total_price;
                        }
                    @endphp
                    
                    @if($user->total_balance > 0 && !($cart->wallet_discount != null && $cart->wallet_discount != '' && $cart->wallet_discount > 0))
                    
                    <div class="d-flex align-items-center mt-3">
                        <input class="form-check-input" type="checkbox" name="wallet_discount" value="{{ $user->total_balance }}" id="use_wallet_discount">
                        <label class="form-check-label d-flex justify-content-between px-2 rest_txt" for="use_wallet_discount">
                            @if($user->total_balance > $order_total)
                            {{ trans('home.use_your_points') }} ({{ (int)($order_total / $setting->point_value) }} {{ trans('home.point') }}) {{ trans('home.get_discount') }} ({{ number_format($order_total,2) }} {{ __('home.EGP') }})
                            @else
                            {{ trans('home.use_your_points') }} ({{ (int)$user->total_points }} {{ trans('home.point') }}) {{ trans('home.get_discount') }} ({{ number_format($user->total_balance,2) }} {{ __('home.EGP') }})
                            @endif
                        </label>
                    </div>
                    
                    @endif
    
                    @php
                    if($branch){
                        $open = \Carbon\Carbon::parse($branch->open_time);
                        $close = \Carbon\Carbon::parse($branch->close_time);
                        $selectedDate = \Carbon\Carbon::today();
                        $now = \Carbon\Carbon::now();
        
                        if ($selectedDate->isToday()) {
                        $start = $now->greaterThan($open) ? $now->copy()->ceilMinute(30) : $open;
                        } else {
                        $start = $open->copy();
                        }
        
                        $end = $close->copy();
                    }else{
                        
                    }
                    @endphp
    
                    <div class="mt-3">
                        <button type="button" id="normalOrderBtn" class="btn main_btn mb-2 w-auto">
                            {{ trans('home.Order Now') }}
                        </button>
                        @if($package->pre_order_status == 1)
                            @if($setting-> pre_order == 1)
                                <button type="button" id="preOrderBtn" class="btn main_outline_btn w-auto mb-2">
                                    {{ trans('home.Pre Order') }}
                                </button>
                                @if($setting->pre_order_text_status == 1 && $setting->pre_order_text != null)
                                <button type="button" id="preOrderBtn1" class="btn main_outline_btn w-auto mb-2">
                                    {{ trans('home.Pre Order text') }}
                                </button>
                                @endif
                            @endif
                        @endif
                    </div>
    
                     @if($branch)
                        <div id="preorderDateWrapper" class="mt-3" style="display: none;">
                            @if($setting->date_time_order == 1)
        
                            <label for="preorder_date" class="form-label">{{ trans('home.select date') }}</label>
                            <input type="date" id="preorder_date" name="order_date" class="form-control">
                            <label for="order_time" class="form-label">{{trans('home.select time')}}</label>
                            <select name="order_time" id="order_time" class="form-select">
                                @for ($time = $start->copy(); $time <= $end; $time->addMinutes(30))
                                <option value="{{ $time->format('H:i') }}">
                                    {{ $time->format('h:i A') }}
                                </option>
                                @endfor
                            </select>
        
                            <small class="text-muted d-block mt-1">
                                {{trans('home.avaliable between')}}
                                <strong>{{ $open->format('h:i A') }}</strong>
                                {{trans('home.and')}}
        
                                <strong>{{ $close->format('h:i A') }}</strong>
                            </small>
        
                            @endif
                        </div>
                    @endif
                    <div id="preorderDateWrapper1" class="mt-3" style="display: none;">
                        @if($setting->pre_order_text_status == 1 && $setting->pre_order_text != null)
                        <input type="checkbox" name="check_status" id="check_status" value="1" class="form-check-input">
                        <label for="preorder_date" class="form-label">{{ (App::getLocale() == 'en')?$setting->pre_order_text:$setting->pre_order_text_ar }}</label>
                        @endif
                    </div>
                    @if ($branch != null && $branch != ' ')
                        @if($branch->availability)
                            @if($cart->total_price >= $setting->minimum_charge)
                            <div class="mt-3" id="finishWrapper" style="display:block;">
                                <button type="submit" class="btn main_btn">{{ trans('home.Finish Order') }}</button>
                            </div>
                            @else
                            <div class="mt-3" id="finishWrapper" style="display:block;">
                                <p>{{ trans('home.order_minimum_charge') }} {{ $setting->minimum_charge }}</p>
                            </div>
                            @endif
                        @else
                            <div class="mt-3" id="finishWrapper" style="display:block;">
                                <p>({{ App::getLocale() == 'en' ? $branch->title_en : $branch->title_ar }} : {{ $branch->availability_msg }})</p>
                            </div>
                        @endif
                    @else
                        <div class="mt-3" id="finishWrapper" style="display:block;">
                            <p>{{ trans('home.branch_not_found') }}</p>
                        </div>
                    @endif
                    <a href="{{route('menu')}}" class="btn main_outline_btn mt-4">{{trans('home.Add More Items +')}}</a>
                    @if(\Cookie::get('area_id') && \Cookie::get('area_id') != null && $area)
    
                    <div class="add_address_options my-3 text-center delivery_time">
                        {{trans('home.Estimated delivery time')}}
                        <div class="mt-3">{{ $area->delivery_time }}</div>
                    </div>
                    @endif
                </div>
            </div>
        </form>
    
        @else
        <div class="row">
            <div class="col-md-12">
                <img src="{{ url('Design1/images/empty_cart.png') }}" width="100%" />
            </div>
        </div>
        @endif
    </div>
</section>


@endsection

@section('script')

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const preBtn = document.getElementById('preOrderBtn');
        const preBtn1 = document.getElementById('preOrderBtn1');
        const normalBtn = document.getElementById('normalOrderBtn');
        const preorderDateWrapper = document.getElementById('preorderDateWrapper');
        const preorderDateWrapper1 = document.getElementById('preorderDateWrapper1');
        const preorderDateInput = document.getElementById('preorder_date');
        const finishWrapper = document.getElementById('finishWrapper');

        const today = new Date();
        const tomorrow = new Date(today);
        tomorrow.setDate(today.getDate());
        preorderDateInput.min = tomorrow.toISOString().split('T')[0];

        preBtn.addEventListener('click', function() {
            preorderDateWrapper.style.display = 'block';
            preorderDateWrapper1.style.display = 'none';
            // finishWrapper.style.display = 'block';

            preBtn.classList.add('main_btn');
            preBtn.classList.remove('main_outline_btn');
            preBtn1.classList.add('main_outline_btn');
            preBtn1.classList.remove('main_btn');
            normalBtn.classList.remove('main_btn');
            normalBtn.classList.add('main_outline_btn');
        });

        normalBtn.addEventListener('click', function() {
            preorderDateWrapper.style.display = 'none';
            preorderDateWrapper1.style.display = 'none';
            // finishWrapper.style.display = 'block';

            normalBtn.classList.add('main_btn');
            normalBtn.classList.remove('main_outline_btn');
            preBtn.classList.remove('main_btn');
            preBtn.classList.add('main_outline_btn');
            preBtn1.classList.remove('main_btn');
            preBtn1.classList.add('main_outline_btn');
        });
        preBtn1.addEventListener('click', function() {
            preorderDateWrapper.style.display = 'none';
            preorderDateWrapper1.style.display = 'block';
            // finishWrapper.style.display = 'block';

            normalBtn.classList.add('main_outline_btn');
            normalBtn.classList.remove('main_btn');
            preBtn.classList.remove('main_btn');
            preBtn.classList.add('main_outline_btn');
            preBtn1.classList.remove('main_outline_btn');
            preBtn1.classList.add('main_btn');
        });
    });
</script>

<script>
    $('#use_wallet_discount').on('change',function(){
        if(confirm('{{ trans('home.are_you_sure?') }}')){
            var cart_id = {{ $cart->id }};

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                }
            });
            $.ajax({
                url: "{{ route('addwalletdiscount') }}",
                type: 'POST',
                data: {
                    cart_id:cart_id
                },
                success: function(data) {
                    location.reload();
                }
            });
        }
    });
    $('#open-map-btn').on('click',function(){
        $('#mapModal').modal('show');
        $('.modal-backdrop.show').css('z-index',999);
    });
    $('#branch_id').on('change', function() {
        $('#change_branch_form').submit();
    });

    @if($addresses != null && count($addresses) > 0)

    $('#add_address_btn').on('click', function () {
        if ($('#add_address_div').is(':visible')) {
            $('#add_address_div').hide();
            $('.restorant_input').val('');
        } else {
            $('#add_address_div').css('display', 'flex');
            $('#user_address_id').val(null).trigger('change');
        }
    });
    
    @endif

    $('.delete-item').on('click', function() {
        var item_id = $(this).data('itemid');
        var cart_id = $(this).data('cartid');

        $('.preloader').removeClass('preloader-deactivate');

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            }
        });
        $.ajax({
            url: "{{ route('cartDeleteItem') }}",
            type: 'POST',
            data: {
                item_id: item_id,
                cart_id: cart_id
            },
            success: function(data) {
                /*$('#cart_div').html(data.html);
                    
                $('#cart_total_price_show').html(data.cart_total_price+' {{ trans('home.EGP') }}');
                $('#cart_items_count_show').html(data.cart_item_count);
                
                $('.preloader').addClass('preloader-deactivate');*/
                location.reload();
            }
        });
    });

    $('.minus').on('click', function() {
        var quantity = parseInt($(this).next().val());
        if (quantity > 1) {
            var new_quantity = quantity - 1;
            var item_id = $(this).data('itemid');
            var cart_id = $(this).data('cartid');
            //$(this).next().val((quantity - 1));

            $('.preloader').removeClass('preloader-deactivate');

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                }
            });
            $.ajax({
                url: "{{ route('cartUpdateQuantity') }}",
                type: 'POST',
                data: {
                    new_quantity: new_quantity,
                    item_id: item_id,
                    cart_id: cart_id
                },
                success: function(data) {
                    /*$('#cart_div').html(data.html);
                        
                    $('#cart_total_price_show').html(data.cart_total_price+' {{ trans('home.EGP') }}');
                    $('#cart_items_count_show').html(data.cart_item_count);
                    
                    $('.preloader').addClass('preloader-deactivate');*/
                    location.reload();
                }
            });
        }
    });

    $('.plus').on('click', function() {
        var quantity = parseInt($(this).prev().val());
        if (quantity < 10) {
            //$(this).prev().val((quantity + 1));
            var new_quantity = quantity + 1;
            var item_id = $(this).data('itemid');
            var cart_id = $(this).data('cartid');
            //$(this).next().val((quantity - 1));

            $('.preloader').removeClass('preloader-deactivate');

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                }
            });
            $.ajax({
                url: "{{ route('cartUpdateQuantity') }}",
                type: 'POST',
                data: {
                    new_quantity: new_quantity,
                    item_id: item_id,
                    cart_id: cart_id
                },
                success: function(data) {
                    /*$('#cart_div').html(data.html);
                        
                    $('#cart_total_price_show').html(data.cart_total_price+' {{ trans('home.EGP') }}');
                    $('#cart_items_count_show').html(data.cart_item_count);
                    
                    $('.preloader').addClass('preloader-deactivate');*/
                    location.reload();
                }
            });
        }
    });
</script>
@endsection