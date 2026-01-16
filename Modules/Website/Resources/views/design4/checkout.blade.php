@extends('website::layouts.'.$layout_view_name)

@section('meta')
    <meta name="robots" content="noindex">
    <meta name="description" content="{{ $configration->meta_desc }}"/>
    <meta name="keywords" content="{{ $configration->meta_key }}">
    <meta property="og:url" content="{{ route('checkout') }}"/>
    <meta property="og:type" content="article"/>
    <meta property="og:title" content="{{ $configration->name }}"/>
    <meta property="og:description" content="{{$configration->meta_desc}}"/>
    <meta property="og:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}"/>
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $configration->name }}">
    <meta name="twitter:description" content="{{$configration->meta_desc}}">
    <meta name="twitter:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}">
    <link rel="canonical" href="{{route('checkout')}}"/>
@endsection

@section('style')
<style>
    .select2.select2-container {
        width:100% !important;
    }
</style>
@endsection

@section('title')
    {{ trans('home.checkout') }}
@endsection

@section('content')


    <!-- breadcrumbs area start -->
    <div class="breadcrumbs_aree breadcrumbs_bg mb-110" data-bgimg="img/others/breadcrumbs-bg.png">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumbs_text">
                        <h1>{{trans('home.Checkout')}}</h1>
                        <ul>
                            <li><a href="{{url('/')}}">{{trans('home.Home')}}</a></li>
                            <li> // {{trans('home.Checkout')}}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- breadcrumbs area end -->
    <div class="checkout-area">
        <div class="container">
            @if($package->coupons_status == 1)
                @if(!($cart->coupon != null && $cart->coupon != ''))
                <div class="row">
                    <div class="col-12">
    
                        <div class="coupon-accordion">
                            <h3>{{trans('home.Have a coupon?')}} <span id="showcoupon">{{trans('home.Click here to enter your code')}}</span></h3>
                            <div id="checkout_coupon" class="coupon-checkout-content">
                                <div class="coupon-info">
                                    <form class="d-flex" method="POST" action="{{ route('cartCouponApply') }}">
                                        @csrf
                                            <input type="hidden" value="{{ $cart->id }}" name="cart_id" />
                                            <input class="form-control me-2 input-text"
                                                       name="promo_code"
                                                       type="text"
                                                       placeholder="{{ trans('home.promo_code') }}">
                                        <button class="btn sec-btn" type="submit">{{ __('home.apply') }}</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            @endif
           
            <form action="{{ route('finishOrder') }}" method="POST">
            @csrf
            <input type="hidden" value="{{ $cart->id }}" name="cart_id"  />
            <div class="row">
                @if(\Cookie::get('order_type') != null && \Cookie::get('order_type') == "delivery")
                <div class="col-lg-6 col-12">
                    
                        <div class="checkbox-form">
                            @if($addresses != null && count($addresses) > 0)

                            <h3></h3>
                            <div class="row">
                                <div class="col-md-12 form-group" id="addresses_div">
                                    <div class="card option">
                                        <p>{{ __('home.select_from_your_addresses') }}</p>
                                        <select class="form-control select2" name="user_address_id" id="user_address_id">
                                            <option></option>
                                            @foreach($addresses as $address)
                                            <option value="{{ $address->id }}">
                                                {{ (App::getLocale() == 'en')?$address->getArea->name_en:$address->getArea->name_ar }} - 
                                                @if($address->sub_region != null && $address->sub_region != '')
                                                {{ $address->sub_region }}  
                                                @endif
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
                                            </option>
                                            @endforeach
                                        </select>
                                        
                                    </div>
                                </div>
                                <div class="col-md-12 form-group">
                                    <button class="btn btn-primary" type="button" id="add_address_btn">{{ __('home.add_new_address') }}</button>
                                </div>
                            </div>
                            @endif
                            <div class="different-address" id="add_address_div" style="display:{{ ($addresses != null && count($addresses) > 0)?'none':'flex' }}">
                                <div class="ship-different-title">
                                    <h3>
                                        <label>{{ __('home.add_new_address') }}</label>
                                        <input id="ship-box" type="checkbox">
                                    </h3>
                                </div>
                                <div id="ship-box-info" class="row">
                                     <div class="col-md-6 mb-4">
                                        <h4>{{trans('home.Select Delivery Location')}}</h4>
                                    
                                        <!-- Button to open modal -->
                                        <button type="button" class="btn btn-primary" id="open-map-btn">
                                            {{trans('home.Select on Map')}}
                                        </button>
                                    
                                        <!-- Show result or selected branch -->
                                        <div class="mt-3">
                                            <p id="selectedBranch">
                                                @if(\Cookie::get('branch_id'))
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
                                
                                
                                
                                
                                <div class="form-group col-md-6">
                                    <label for="sub_region">{{ __('home.sub_region') }} <span style="color:red;font-size: 20px;">*</span></label>
                                    <input type="text" name="sub_region" id="sub_region" class="form-control address_input" placeholder="{{ __('home.sub_region') }}" />
                                </div>
                                
                                <div class="form-group col-md-6">
                                    <label for="street">{{ __('home.street') }} <span style="color:red;font-size: 20px;">*</span></label>
                                    <input type="text" name="street" id="street" class="form-control address_input" placeholder="{{ __('home.street') }}" />
                                </div>
                                
                                <div class="form-group col-md-6">
                                    <label for="main_phone">{{ __('home.phone') }} 1 <span style="color:red;font-size: 20px;">*</span></label>
                                    <input type="text" name="main_phone" value="{{ Auth::user()->mobile }}" id="main_phone" class="form-control address_input" placeholder="{{ __('home.phone') }} 1" />
                                </div>
                                
                                <div class="form-group col-md-6">
                                    <label for="phone">{{ __('home.phone') }} 2 <span style="color:red;font-size: 20px;">*</span></label>
                                    <input type="text" name="phone" id="phone" class="form-control address_input" placeholder="{{ __('home.phone') }} 2" />
                                </div>
                                
                                <div class="form-group col-md-4">
                                    <label for="building_number">{{ __('home.building_number') }}</label>
                                    <input type="text" name="building_number" id="building_number" class="form-control address_input" placeholder="{{ __('home.building_number') }}" />
                                </div>
                                
                                <div class="form-group col-md-4">
                                    <label for="floor_number">{{ __('home.floor_number') }}</label>
                                    <input type="text" name="floor_number" id="floor_number" class="form-control address_input" placeholder="{{ __('home.floor_number') }}" />
                                </div>
                                
                                <div class="form-group col-md-4">
                                    <label for="apartment_number">{{ __('home.apartment_number') }}</label>
                                    <input type="text" name="apartment_number" id="apartment_number" class="form-control address_input" placeholder="{{ __('home.apartment_number') }}" />
                                </div>
                                
                                <div class="form-group col-md-6">
                                    <label for="special_sign">{{ __('home.special_sign') }}</label>
                                    <textarea class="form-control address_input" name="special_sign" id="special_sign"></textarea>
                                </div>
                                <input type="hidden" id="lat" name="latitude" value="{{ session('user_lat') }}" readonly placeholder="{{ trans('home.latitude') }}" required class="form-control lat">
                        
                                <input type="hidden" id="lng" name="longitude" value="{{ session('user_lng') }}" readonly placeholder="{{ trans('home.longitude') }}" required class="form-control lng">
                                </div>
                                
                                
                            </div>
                            <div class="order-notes">
                                    <div class="checkout-form-list checkout-form-list-2">
                                        <label>Order Notes</label>
                                        <textarea id="checkout-mess" cols="30" rows="10" class="form-control address_input" name="extra_info" id="extra_info"
                                            placeholder="Notes about your order, e.g. special notes for delivery."></textarea>
                                    </div>
                                </div>
                        </div>
                    
                </div>
                @endif
                <div class="col-lg-6 col-12">
                    @if($cart != null && $cart != '' && $cart->getCartMeals != null && count($cart->getCartMeals) > 0)

                    <div class="your-order">
                        
                        <h3>{{trans('home.Your order')}}</h3>
                        <div class="your-order-table table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th class="cart-product-name">{{trans('home.Product')}}</th>
                                        <th class="cart-product-total">{{trans('home.Total')}}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($cart->getCartMeals as $cart_meal)

                                        <tr class="cart-item">
                                        <td class="cart-product-name"> {{(App::getLocale() == 'en')?$cart_meal->meal_title_en:$cart_meal->meal_title_ar}}<strong
                                                class="product-quantity">
                                                {{ $cart_meal->quantity }}</strong></td>
                                        <td class="cart-product-total"><span class="amount">{{ $cart_meal->total_price }}</span></td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr class="cart-subtotal">
                                        <th>{{trans('home.primary_price')}} </th>
                                        <td>
                                            <span>{{ $cart->primary_price }} {{ __('home.EGP') }}</span>
                                        </td>
                                    </tr>
                                    @if($cart->order_type == "delivery")
                                    <tr class="cart-subtotal">
                                        <th>{{trans('home.delivery_cost')}}</th>
                                        <td>
                                            <span class="amount">{{ $cart->delivery_cost }} {{ __('home.EGP') }}</span>
                                        </td>
                                    </tr>
                                    @else
                                    <tr class="cart-subtotal">
                                        <th>{{trans('home.pickup')}}</th>
                                        <td>
                                            <span class="amount">{{ __('home.pickup from branch') }}</span>
                                        </td>
                                    </tr>
                                    
                                    @endif
                                    <tr class="cart-subtotal">
                                        <th>{{trans('home.vat_cost')}}</th> 
                                        <td>
                                            <span class="amount">{{ $cart->vat_cost }} {{ __('home.EGP') }}</span>
                                        </td>
                                    </tr>
                                    <tr class="cart-subtotal">
                                        <th>{{trans('home.service_charge_cost')}} </th>
                                        <td>
                                            <span class="amount">{{ $cart->service_charge_cost }} {{ __('home.EGP') }}</span>
                                        </td>
                                    </tr>
                                    <tr class="cart-subtotal">
                                        @if($cart->coupon_cost != null && $cart->coupon_cost != '' && $cart->coupon_cost > 0)
                                        <th>{{trans('home.coupon_cost')}} </th>
                                        <td>
                                            <span class="amount">{{ $cart->coupon_cost }} {{ __('home.EGP') }}</span>
                                        </td>
                                        @endif
                                    </tr>
                                    @if($cart->wallet_discount != null && $cart->wallet_discount != '' && $cart->wallet_discount > 0)
                                        <tr class="cart-subtotal">
                                            <th>{{trans('home.wallet_discount')}} </th>
                                            <td>
                                                <span class="amount">{{ $cart->wallet_discount }} {{ __('home.EGP') }}</span>
                                            </td>
                                        </tr>
                                    @endif
                                    <tr class="cart-subtotal">
                                        @if($cart->offer_discount != null && $cart->offer_discount != '' && $cart->offer_discount > 0)
                                        <th>{{trans('home.offer_discount')}} </th>
                                        <td>
                                            <span class="amount">{{ $cart->offer_discount }} {{ __('home.EGP') }}</span>
                                        </td>    
                                        @endif
                                    </tr>
                                    <tr class="order-total">
                                        <th>{{trans('home.total_price')}} {{ __('home.including_vat') }}</th>
                                        <td>
                                            <strong>
                                                @if(($cart->coupon_cost != null && $cart->coupon_cost != '' && $cart->coupon_cost > 0) || ($cart->offer_discount != null && $cart->offer_discount != '' && $cart->offer_discount > 0) || ($cart->wallet_discount != null && $cart->wallet_discount != '' && $cart->wallet_discount > 0))
                                                    <span class="amount">{{ $cart->net_price }} {{ __('home.EGP') }}</span>
                                                @else
                                                    <span class="amount">{{ $cart->total_price }} {{ __('home.EGP') }}</span>
                                                @endif
                                            </strong>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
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
                        </div>
                        
                        <div class="payment-method">
                            <div class="payment-accordion">
                                <div id="accordion">
                                    <div class="card">
                                        <div class="card-header" id="#payment-1">
                                        
                                             <p>{{ __('home.select_payment_mthod') }}</p>
                                            @foreach($payment_methods as $payment_method)
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" value="{{ $payment_method->id }}" required name="payment_method_id" id="payment_method{{ $payment_method->id }}">
                                                <label class="form-check-label" for="payment_method{{ $payment_method->id }}">
                                                    @if($payment_method->image != null && $payment_method->image != '')
                                                    <img src="{{ url('uploads/payment_methods/source') }}/{{ $payment_method->image }}" width="50"/>
                                                    @endif
                                                    {{ (App::getlocale() == 'en')?$payment_method->title_en:$payment_method->title_ar }}
                                                </label>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    
                                </div>
                                
                            </div>
                        </div>
                    </div>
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
                        <button type="button" id="normalOrderBtn" class="btn main_outline_btn mb-2 w-auto">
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
                    @else
                        <img src="{{ url('Design1/images/empty_cart.png') }}" width="100%"/>    
                
                    @endif
                </div>
            </div>
            
                    
                    
            </form>
           
        </div>
    </div>


@endsection

@section('script')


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
    
    @if($addresses != null && count($addresses) > 0)
    $('#add_address_btn').on('click',function(){
        if($('#add_address_div').css('display') == 'flex'){
            $('#add_address_div').attr('style','display:none');
            //$('#user_address_id').attr('disabled',false);
            
            //$('.address_input').attr('disabled',true);
            
            $('.address_input').val('');
            
            $('#region_id').trigger('change');
            $('#area_id').trigger('change');
        }else{
            $('#add_address_div').attr('style','display:flex');
            //$('#user_address_id').attr('disabled',true);
            
            $('#user_address_id').val('');
            $('#user_address_id').trigger('change');
            //$('.address_input').attr('disabled',false);
        }
    });
    
    @endif
    
    $('.delete-item').on('click',function(){
        var item_id = $(this).data('itemid');
        var cart_id = $(this).data('cartid');
        
        $('.preloader').removeClass('preloader-deactivate');
            
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            }
        });
        $.ajax({
            url:"{{ route('cartDeleteItem') }}",
            type:'POST',
            data:{item_id:item_id,cart_id:cart_id},
            success:function(data)
            {
                /*$('#cart_div').html(data.html);
                    
                $('#cart_total_price_show').html(data.cart_total_price+' {{ trans('home.EGP') }}');
                $('#cart_items_count_show').html(data.cart_item_count);
                
                $('.preloader').addClass('preloader-deactivate');*/
                location.reload();
            }
        });
    });

    $('.minus').on('click',function(){
        var quantity = parseInt($(this).next().val());
        if(quantity > 1){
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
                url:"{{ route('cartUpdateQuantity') }}",
                type:'POST',
                data:{new_quantity:new_quantity,item_id:item_id,cart_id:cart_id},
                success:function(data)
                {
                    /*$('#cart_div').html(data.html);
                        
                    $('#cart_total_price_show').html(data.cart_total_price+' {{ trans('home.EGP') }}');
                    $('#cart_items_count_show').html(data.cart_item_count);
                    
                    $('.preloader').addClass('preloader-deactivate');*/
                    location.reload();
                }
            });
        }
    });
    
    $('.plus').on('click',function(){
        var quantity = parseInt($(this).prev().val());
        if(quantity < 10){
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
                url:"{{ route('cartUpdateQuantity') }}",
                type:'POST',
                data:{new_quantity:new_quantity,item_id:item_id,cart_id:cart_id},
                success:function(data)
                {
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

<script>
document.addEventListener('DOMContentLoaded', function () {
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

    preBtn.addEventListener('click', function () {
        preorderDateWrapper.style.display = 'block';
        preorderDateWrapper1.style.display = 'none';
        // finishWrapper.style.display = 'block';

        preBtn.classList.add('btn-primary');
        preBtn.classList.remove('btn-outline-primary');
        preBtn1.classList.add('btn-warning');
        preBtn1.classList.remove('btn-outline-warning');
        normalBtn.classList.remove('btn-warning');
        normalBtn.classList.add('btn-outline-warning');
    });

    normalBtn.addEventListener('click', function () {
        preorderDateWrapper.style.display = 'none';
        preorderDateWrapper1.style.display = 'none';
        // finishWrapper.style.display = 'block';

        normalBtn.classList.add('btn-primary');
        normalBtn.classList.remove('btn-outline-primary');
        preBtn.classList.remove('btn-warning');
        preBtn.classList.add('btn-outline-warning');
        preBtn.classList.remove('btn-warning');
        preBtn.classList.add('btn-outline-warning');
    });
    preBtn1.addEventListener('click', function () {
        preorderDateWrapper.style.display = 'none';
        preorderDateWrapper1.style.display = 'block';
        // finishWrapper.style.display = 'block';

        normalBtn.classList.add('btn-warning');
        normalBtn.classList.remove('btn-outline-warning');
        preBtn.classList.remove('btn-warning');
        preBtn.classList.add('btn-outline-warning');
        preBtn1.classList.remove('btn-primary');
        preBtn1.classList.add('btn-outline-primary');
    });
});
</script>

@endsection