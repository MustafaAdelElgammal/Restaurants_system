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

<main>
    <section>
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    @include(('website::'.$layout_view_name.'.components.change_branches'))
                </div>
            </div>
            @if($cart != null && $cart != '' && $cart->getCartMeals != null && count($cart->getCartMeals) > 0)
            <form action="{{ route('finishOrder') }}" method="POST">
                @csrf
                <input type="hidden" value="{{ $cart->id }}" name="cart_id" />
                <div class="row">
                    <div class="col-12">
                        <h2 class="section-title mb-5">{{trans('home.Checkout')}} </h2>
                    </div>
                    
                    <div class="col-lg-8">
                        <div class="cart-box">
                            <!-- Item -->
                            @foreach($cart->getCartMeals as $cart_meal)
                            <div class="row">
                                <div class="col-md-6 d-flex ">
                                    <div class="item_data d-flex ">
                                        <img src="{{ url('uploads/meals/source') }}/{{ $cart_meal->getMeal->image }}" alt="meal image" class="rounded-circle cart-img">
    
                                        <div class="">
                                            <h2 class="food-title mb-2">{{ $cart_meal->quantity }} X 
                                            {{(App::getLocale() == 'en')?$cart_meal->meal_title_en:$cart_meal->meal_title_ar}}
                                            </h2>
                                            <p class="food-desc">
                                                @if($cart_meal->size_id != null && $cart_meal->size_id != ' ' )
                                                <td class="product-price"><span class="amount">{{ (App::getLocale() == 'en')?$cart_meal->getMealSize->getSize->title_en:$cart_meal->getMealSize->getSize->title_ar }}</span></td>
                                                @else
                                                <td>-</td>
                                                @endif
                                            </p>
                                            <p class="food-desc">
                                                @if($cart_meal->getCartMealChoices != null && count($cart_meal->getCartMealChoices) > 0)
                                                    @foreach($cart_meal->getCartMealChoices as $cart_meal_choice)
                                                    <span>{{ (App::getLocale() == 'en')?$cart_meal_choice->sub_choice_title_en:$cart_meal_choice->sub_choice_title_ar }}</span>
                                                    @endforeach
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2 d-flex ">
                                    <div class="food-price">{{ $cart_meal->total_price }} {{ trans('home.EGP') }}</div>
                                </div>
                                <div class="col-md-2 col-6 d-flex align-items-center cart_item_qty justify-content-center">
                                    <div class="num-block">
                                        <div class="num-in d-flex align-items-center justify-content-between">
                                            <input type="text" class="in-num" class="count item_quantity" value="{{ $cart_meal->quantity }}" readonly="">

                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2 col-6 d-flex  cart_item_delete justify-content-center">
                                    
                                </div>
                            </div>
                            <hr>
                            @endforeach
                            
                        </div>
                        <div class="checkout-box">
                            @if(\Cookie::get('order_type') != null && \Cookie::get('order_type') == "delivery")

                                @if($addresses != null && count($addresses) > 0)
                                <div class="col-12">
                                    <h5 class="checkout-title my-4">{{ __('home.select_from_your_addresses') }}</h5>
                                </div>
                                <div class="col-12">
                                    @foreach($addresses as $address)
                                    <div class="form-check mb-4">
                                        <input type="radio" class="form-check-input" value="{{ $address->id }}" name="user_address_id" id="user_address_{{ $address->id }}" />
                                        <label class="form-check-label" for="user_address_{{ $address->id }}">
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
                                    <div class="form-check mb-4">
                                        <button class="btn main-btn w-25" type="button" id="add_address_btn">{{ __('home.add_new_address') }}</button>
                                    </div>
                                </div>
                                
                                <div class="col-12 cart-box" id="add_address_div" style="display:{{ ($addresses != null && count($addresses) > 0)?'none':'flex' }}">
                                    <div class="row">
                                        <div class="col-12 mb-4">
                                            <h5 class="checkout-title my-4">
                                                {{trans('home.Select Delivery Location')}}
                                                <button type="button" class="btn  main-btn w-auto px-3" id="open-map-btn">
                                                    {{trans('home.Select on Map')}}
                                                </button>
                                            </h5>

                                            <div class="mt-3">
                                                <p id="selectedBranch">
                                                    @if(\Cookie::get('branch_id') && $branch)
                                                    {{ trans('home.branch') }} : {{ (App::getLocale() == 'en') ? $branch->title_en : $branch->title_ar }}
                                                    @else
                                                    {{trans('home.No branch selected')}}
                                                    @endif
                                                </p>
                                                <div id="result" class="alert mt-2 d-none"></div>
                                                @if(\Cookie::get('area_id'))
                                                <input type="hidden" name="area_id" id="area_id" value="{{ $area->id }}">
                                                <p>{{ trans('home.area') }} : {{ (App::getLocale() == 'en') ? $area->name_en : $area->name_ar}}</p>
                                                @endif
                                            </div>
                                        </div>
        
                                        <div class="col-md-6 mb-4">
                                            <label for="street" class="restorant_lbl">{{ __('home.street') }} <span style="color:red;font-size: 20px;">*</span></label>
                                            <input type="text" name="street" id="street" class="form-control checkout_input" placeholder="{{ __('home.street') }}" />
                                        </div>
        
                                        <div class="col-md-6 mb-4">
                                            <label for="main_phone" class="restorant_lbl">{{ __('home.phone') }} 1 <span style="color:red;font-size: 20px;">*</span></label>
                                            <input type="text" name="main_phone" value="{{ $user->mobile }}" id="main_phone" class="form-control checkout_input" placeholder="{{ __('home.phone') }} 1" />
                                        </div>
        
                                        <div class="col-md-6 mb-4">
                                            <label for="phone" class="restorant_lbl">{{ __('home.phone') }} 2 <span style="color:red;font-size: 20px;">*</span></label>
                                            <input type="text" name="phone" id="phone" class="form-control checkout_input" placeholder="{{ __('home.phone') }} 2" />
                                        </div>
        
                                        <div class="col-md-6 mb-4">
                                            <label for="building_number" class="restorant_lbl">{{ __('home.building_number') }}</label>
                                            <input type="text" name="building_number" id="building_number" class="form-control checkout_input" placeholder="{{ __('home.building_number') }}" />
                                        </div>
        
                                        <div class="col-md-6 mb-4">
                                            <label for="floor_number" class="restorant_lbl">{{ __('home.floor_number') }}</label>
                                            <input type="text" name="floor_number" id="floor_number" class="form-control checkout_input" placeholder="{{ __('home.floor_number') }}" />
                                        </div>
        
                                        <div class="col-md-6 mb-4">
                                            <label for="apartment_number" class="restorant_lbl">{{ __('home.apartment_number') }}</label>
                                            <input type="text" name="apartment_number" id="apartment_number" class="form-control checkout_input" placeholder="{{ __('home.apartment_number') }}" />
                                        </div>
        
                                        <div class="col-12 mb-4">
                                            <label for="special_sign" class="restorant_lbl">{{ __('home.special_sign') }}</label>
                                            <textarea class="form-control restorant_input checkout_input" rows="3" name="special_sign" id="special_sign"></textarea>
                                        </div>
                                         <input type="hidden" id="lat" name="latitude" value="{{ session('user_lat') }}" readonly placeholder="{{ trans('home.latitude') }}" required class="form-control lat">
                                
                                        <input type="hidden" id="lng" name="longitude" value="{{ session('user_lng') }}" readonly placeholder="{{ trans('home.longitude') }}" required class="form-control lng">
                                    </div>
                                </div>
                                
                                <div class="col-12">
                                    <!-- Additional Info -->
                                    <h6 class="checkout-title mb-2">{{trans('home.SPECIAL REQUESTS')}}</h6>
                                    <textarea class="form-control custom-textarea mb-4" name="special_sign" id="special_sign" placeholder="notes about your order, notes" rows="4"></textarea>
                                </div>
    
                                @endif
                            @endif
                        </div>
                    </div>
    
                    <div class="col-lg-4">
                        {{--
                        <div class="side-card">
                            <h6>Your address</h6>
                            <div class="address-box">
                                <img src="./images/mdi_location.png" alt="" />
                                <input type="text" placeholder="Enter delivery address" />
                            </div>
                        </div>
                        --}}
                        <div class="side-card">
                            <h6>{{ trans('home.Your order') }}</h6>
                            <hr />
                            
                            <div class="mb-3">
                                <span class="bold">{{trans('home.primary_price')}}:</span>
                                <span class="float-end bold">{{ $cart->primary_price }} {{ __('home.EGP') }}</span>
                            </div>
    
                            @if($cart->order_type == "delivery")
                            <div class="mb-3">
                                <span class="bold">{{trans('home.delivery_cost')}} :</span>
                                <span class="float-end bold">{{ $cart->delivery_cost }} {{ __('home.EGP') }}</span>
                            </div>
                            @else
                            <div class="mb-3">
                                <span class="bold">{{trans('home.pickup')}} :</span>
                                <span class="float-end bold"> {{ __('home.pickup from branch') }}</span>
                            </div>
                            @endif
                            <div class="mb-3 ">
                                <span class="bold">{{trans('home.vat_cost')}} :</span>
                                <span class="float-end bold">{{ $cart->vat_cost }} {{ __('home.EGP') }}</span>
                            </div>
                            <div class="mb-3">
                                <span class="bold">{{trans('home.service_charge_cost')}} :</span>
                                <span class="float-end bold">{{ $cart->service_charge_cost }} {{ __('home.EGP') }}</span>
                            </div>
                            @if($cart->coupon_cost != null && $cart->coupon_cost != '' && $cart->coupon_cost > 0)
                            <div class="mb-3">
                                <span class="bold">{{trans('home.coupon_cost')}} :</span>
                                <span class="float-end bold">{{ $cart->coupon_cost }} {{ __('home.EGP') }}</span>
                            </div>
                            @endif
                            @if($cart->offer_discount != null && $cart->offer_discount != '' && $cart->offer_discount > 0)
                            <div class="mb-3">
                                <span class="bold">{{trans('home.offer_discount')}} :</span>
                                <span class="float-end bold">{{ $cart->offer_discount }} {{ __('home.EGP') }}</span>
                            </div>
                            @endif
                            
                            <div class="d-flex justify-content-between  total_price_sammary">

                                <span class="bold">
                                    {{trans('home.total_price')}} 
                                </span>
    
                                @if(($cart->coupon_cost != null && $cart->coupon_cost != '' && $cart->coupon_cost > 0) || ($cart->offer_discount != null && $cart->offer_discount != '' && $cart->offer_discount > 0))
                                <span class="float-end bold">{{ $cart->net_price }} {{ __('home.EGP') }}</span>
                                @else
                                <span class="float-end bold">{{ $cart->total_price }} {{ __('home.EGP') }}</span>
                                @endif
                                
                            </div>
                            <p>{{ __('home.including_vat') }}</p>
                            
                            {{--<small class="d-block text-center mt-2 t_coupon">I have a coupon</small>--}}
                        </div>
                        
                        <div class="side-card">
                            <h6>{{trans('home.payment method')}}:</h6>
                            <hr />
                            <div class="my-4">
                                @foreach($payment_methods as $payment_method)
                                <label class="payment-option d-flex align-items-start justify-content-between mb-3" for="payment_method{{ $payment_method->id }}">
                                    <div class="">
                                        <div class="mb-1">
                                            <span class="icon-box me-2">
                                                @if($payment_method->image != null && $payment_method->image != '')
                                                <img src="{{ url('uploads/payment_methods/source') }}/{{ $payment_method->image }}"/>
                                                @endif
                                            </span>
                                            <span class="text-bold">{{ (App::getlocale() == 'en')?$payment_method->title_en:$payment_method->title_ar }}</span>
                                        </div>
                                        
                                    </div>
                                    <div>
                                        <input class="form-check-input mt-1" type="radio" value="{{ $payment_method->id }}" required name="payment_method_id" id="payment_method{{ $payment_method->id }}">
                                    </div>
                                </label>
                                @endforeach
                            </div>
                        
                        </div>
                        
                        
                        <div class="side-card">
                            <h6>{{trans('home.Finish Order')}}:</h6>
                            <hr />
                            
                            @php
                                if(($cart->coupon_cost != null && $cart->coupon_cost != '' && $cart->coupon_cost > 0) || ($cart->offer_discount != null && $cart->offer_discount != '' && $cart->offer_discount > 0) || ($cart->wallet_discount != null && $cart->wallet_discount != '' && $cart->wallet_discount > 0)){
                                    $order_total = $cart->net_price;
                                }else{
                                    $order_total = $cart->total_price;
                                }
                            @endphp
                            
                            @if($user->total_balance > 0 && !($cart->wallet_discount != null && $cart->wallet_discount != '' && $cart->wallet_discount > 0))
                            <div class="my-4">
                                <label class="payment-option d-flex align-items-start justify-content-between mb-3" for="use_wallet_discount">
                                    <div class="">
                                        <div class="mb-1">
                                            <span class="icon-box me-2">
                                                <img src="{{ url('Design6/images/solar_card.png') }}"/>
                                            </span>
                                            <span class="text-bold">
                                                @if($user->total_balance > $order_total)
                                                {{ trans('home.use_your_points') }} ({{ (int)($order_total / $setting->point_value) }} {{ trans('home.point') }}) {{ trans('home.get_discount') }} ({{ number_format($order_total,2) }} {{ __('home.EGP') }})
                                                @else
                                                {{ trans('home.use_your_points') }} ({{ (int)$user->total_points }} {{ trans('home.point') }}) {{ trans('home.get_discount') }} ({{ number_format($user->total_balance,2) }} {{ __('home.EGP') }})
                                                @endif
                                            </span>
                                        </div>
                                        
                                    </div>
                                    <div>
                                        <input class="form-check-input mt-1" type="checkbox" name="wallet_discount" value="{{ $user->total_balance }}" id="use_wallet_discount">
                                    </div>
                                </label>
                            </div>
                            <hr />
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
                    
                            <div class="my-4">
                                <button type="button" id="normalOrderBtn" class="btn btn-dark mb-2 w-auto">
                                    {{ trans('home.Order Now') }}
                                </button>
                                @if($package->pre_order_status == 1)
                                    @if($setting-> pre_order == 1)
                                        <button type="button" id="preOrderBtn" class="btn btn-outline-dark w-auto mb-2">
                                            {{ trans('home.Pre Order') }}
                                        </button>
                                        @if($setting->pre_order_text_status == 1 && $setting->pre_order_text != null)
                                        <button type="button" id="preOrderBtn1" class="btn btn-outline-dark w-auto mb-2">
                                            {{ trans('home.Pre Order text') }}
                                        </button>
                                        @endif
                                    @endif
                                @endif
                                
                                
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
                                        <button type="submit" class="btn main-btn mt-4 w-100" >
                                            {{ trans('home.Finish Order') }}
                                            <i class="fas fa-chevron-right px-3"></i>
                                        </button>
                                        @else
                                        <p>{{ trans('home.order_minimum_charge') }} {{ $setting->minimum_charge }}</p>
                                        @endif
                                    @else
                                    <p>({{ App::getLocale() == 'en' ? $branch->title_en : $branch->title_ar }} : {{ $branch->availability_msg }})</p>
                                    @endif
                                @else
                                <p>{{ trans('home.branch_not_found') }}</p>
                                @endif
                                
                                @if(\Cookie::get('area_id') && \Cookie::get('area_id') != null && $area)
                                    <p>{{trans('home.Estimated delivery time')}} : {{ $area->delivery_time }} </p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </form>
            @else
            <div class="row">
                <div class="col-md-12 m-auto">
                    <img src="{{ url('Design1/images/empty_cart.png') }}" width="100%" />
                </div>
            </div>
            @endif
        </div>
    </section>
</main>


@endsection

@section('script')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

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

            preBtn.classList.add('btn-dark');
            preBtn.classList.remove('btn-outline-dark');
            preBtn1.classList.add('btn-outline-dark');
            preBtn1.classList.remove('btn-dark');
            normalBtn.classList.remove('btn-dark');
            normalBtn.classList.add('btn-outline-dark');
        });

        normalBtn.addEventListener('click', function () {
            preorderDateWrapper.style.display = 'none';
            preorderDateWrapper1.style.display = 'none';
            // finishWrapper.style.display = 'block';

            normalBtn.classList.add('btn-dark');
            normalBtn.classList.remove('btn-outline-dark');
            preBtn.classList.remove('btn-dark');
            preBtn.classList.add('btn-outline-dark');
            preBtn1.classList.remove('btn-dark');
            preBtn1.classList.add('btn-outline-dark');
        });
        preBtn1.addEventListener('click', function () {
            preorderDateWrapper.style.display = 'none';
            preorderDateWrapper1.style.display = 'block';
            // finishWrapper.style.display = 'block';

            normalBtn.classList.add('btn-outline-dark');
            normalBtn.classList.remove('btn-dark');
            preBtn.classList.remove('btn-dark');
            preBtn.classList.add('btn-outline-dark');
            preBtn1.classList.remove('btn-outline-dark');
            preBtn1.classList.add('btn-dark');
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
    $('#branch_id').on('change', function () {
        $('#change_branch_form').submit();
    });

    @if ($addresses != null && count($addresses) > 0)

        $('#add_address_btn').on('click', function () {
            if ($('#add_address_div').is(':visible')) {
                $('#add_address_div').hide();
                $('.restorant_input').val('');
            } else {
                $('#add_address_div').css('display', 'flex');
                $('#user_address_id').val(null).trigger('change');
            }
        });

    $('#user_address_id').select2({
        placeholder: "{{ __('home.select_address') }}",
        allowClear: true
    });

    @endif

    $('.delete-item').on('click', function () {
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
            success: function (data) {
                /*$('#cart_div').html(data.html);
                    
                $('#cart_total_price_show').html(data.cart_total_price+' {{ trans('home.EGP') }}');
                $('#cart_items_count_show').html(data.cart_item_count);
                
                $('.preloader').addClass('preloader-deactivate');*/
                location.reload();
            }
        });
    });

    $('.minus').on('click', function () {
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
                success: function (data) {
                    /*$('#cart_div').html(data.html);
                        
                    $('#cart_total_price_show').html(data.cart_total_price+' {{ trans('home.EGP') }}');
                    $('#cart_items_count_show').html(data.cart_item_count);
                    
                    $('.preloader').addClass('preloader-deactivate');*/
                    location.reload();
                }
            });
        }
    });

    $('.plus').on('click', function () {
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
                success: function (data) {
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