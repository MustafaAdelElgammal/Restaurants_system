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

@if(($branches != null && count($branches) > 1 && \Cookie::get('branch_id') !== null) || ($branches != null &&
count($branches) > 0))
<!-- START Category -->
<section id="cart" class="checkout">
    <div class="container">

            
                @if($errors->any())
                <div class="card">
                    <div class="form-group">
                        @foreach($errors->all() as $error)
                        <p style="color:red">{{ $error }}</p>
                        @endforeach
                    </div>
                </div>
                @endif
                <h4>{{ trans('home.checkout') }}</h4>



                @if($cart != null && $cart != '' && $cart->getCartMeals != null && count($cart->getCartMeals) > 0)

            <form action="{{ route('finishOrder') }}" method="POST">
                <div class="row">
                    @csrf
                    <input type="hidden" value="{{ $cart->id }}" name="cart_id" />
                    <div class="col-md-8">
                        @if(\Cookie::get('order_type') != null && \Cookie::get('order_type') == "delivery")
    
                        <div class="adresses">
                            @if($addresses != null && count($addresses) > 0)
                            <p class="top">{{ __('home.addresses') }}</p>
                            <div class="card">
                                <p>{{ __('home.select_from_your_addresses') }}</p>
                                <select class="form-control select2" name="user_address_id" id="user_address_id">
                                    <option></option>
                                    @foreach($addresses as $address)
                                    <option value="{{ $address->id }}">
                                        {{ (App::getLocale() == 'en')?$address->getArea->name_en:$address->getArea->name_ar
                                        }} -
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
                            @endif
    
                            <div class="accordion accordion-flush" id="accordionFlushExample">
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button id="add_address_btn"
                                            class="accordion-button {{ ($addresses != null && count($addresses) > 0)?'collapsed':'' }}"
                                            type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne"
                                            aria-expanded="{{ ($addresses != null && count($addresses) > 0)?'false':'true' }}"
                                            aria-controls="flush-collapseOne">
                                            <i class="fa-solid fa-plus"></i> {{ __('home.add_new_address') }}
                                        </button>
                                    </h2>
                                    <div id="flush-collapseOne"
                                        class="accordion-collapse collapse {{ ($addresses != null && count($addresses) > 0)?'':'show' }}"
                                        data-bs-parent="#accordionFlushExample">
                                        <div class="accordion-body">
                                            <div class="row">
                                                <div class="col-md-6 mb-4">
                                                    <h4>{{trans('home.Select Delivery Location')}}</h4>
    
                                                    <!-- Button to open modal -->
                                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                                        data-bs-target="#mapModal">
                                                        {{trans('home.Select on Map')}}
                                                    </button>
    
                                                    <!-- Show result or selected branch -->
                                                    <div class="mt-3">
                                                        <p id="selectedBranch">
                                                            @if(\Cookie::get('branch_id'))
                                                            {{ (App::getLocale() == 'en') ? $branch->title_en :
                                                            $branch->title_ar }}
                                                            @else
                                                            {{trans('home.No branch selected')}}
                                                            @endif
                                                        </p>
                                                        <div id="result" class="alert mt-2 d-none"></div>
                                                        @if(\Cookie::get('area_id'))
                                                        <input type="hidden" name="area_id" id="area_id"
                                                            value="{{ $area->id }}">
                                                        <p>{{ (App::getLocale() == 'en') ? $area->name_en : $area->name_ar}}
                                                        </p>
                                                        @endif
                                                    </div>
                                                </div>
    
                                                <!--<div class="form-group col-md-6 mb-3">-->
                                                <!--    <label for="sub_region" class="form-label">{{ __('home.sub_region') }} <span style="color:red;font-size: 20px;">*</span></label>-->
                                                <!--    <input type="text" name="sub_region" id="sub_region" class="form-control address_input" placeholder="{{ __('home.sub_region') }}" />-->
                                                <!--</div>-->
    
                                                <div class="form-group col-md-6 mb-3">
                                                    <label for="street" class="form-label">{{ __('home.street') }} <span
                                                            style="color:red;font-size: 20px;">*</span></label>
                                                    <input type="text" name="street" id="street"
                                                        class="form-control address_input"
                                                        placeholder="{{ __('home.street') }}" />
                                                </div>
    
                                                <div class="form-group col-md-6 mb-3">
                                                    <label for="main_phone" class="form-label">{{ __('home.phone') }} 1
                                                        <span style="color:red;font-size: 20px;">*</span></label>
                                                    <input type="text" name="main_phone" value="{{ Auth::user()->mobile }}"
                                                        id="main_phone" class="form-control address_input"
                                                        placeholder="{{ __('home.phone') }} 1" />
                                                </div>
    
                                                <div class="form-group col-md-6 mb-3">
                                                    <label for="phone" class="form-label">{{ __('home.phone') }} 2 <span
                                                            style="color:red;font-size: 20px;">*</span></label>
                                                    <input type="text" name="phone" id="phone"
                                                        class="form-control address_input"
                                                        placeholder="{{ __('home.phone') }} 2" />
                                                </div>
    
                                                <div class="form-group col-md-4 mb-3">
                                                    <label for="building_number" class="form-label">{{
                                                        __('home.building_number') }}</label>
                                                    <input type="text" name="building_number" id="building_number"
                                                        class="form-control address_input"
                                                        placeholder="{{ __('home.building_number') }}" />
                                                </div>
    
                                                <div class="form-group col-md-4 mb-3">
                                                    <label for="floor_number" class="form-label">{{ __('home.floor_number')
                                                        }}</label>
                                                    <input type="text" name="floor_number" id="floor_number"
                                                        class="form-control address_input"
                                                        placeholder="{{ __('home.floor_number') }}" />
                                                </div>
    
                                                <div class="form-group col-md-4 mb-3">
                                                    <label for="apartment_number" class="form-label">{{
                                                        __('home.apartment_number') }}</label>
                                                    <input type="text" name="apartment_number" id="apartment_number"
                                                        class="form-control address_input"
                                                        placeholder="{{ __('home.apartment_number') }}" />
                                                </div>
    
                                                <div class="form-group col-md-6 mb-3">
                                                    <label for="special_sign" class="form-label">{{ __('home.special_sign')
                                                        }}</label>
                                                    <textarea class="form-control address_input" name="special_sign"
                                                        id="special_sign"></textarea>
                                                </div>
    
                                                <div class="form-group col-md-6 mb-3">
                                                    <label for="extra_info" class="form-label">{{ __('home.extra_info')
                                                        }}</label>
                                                    <textarea class="form-control address_input" name="extra_info"
                                                        id="extra_info"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                        <div class="adresses">
                            <p class="top">{{ __('home.select_payment_mthod') }}</p>
                            <div class="card">
                                @foreach($payment_methods as $payment_method)
                                <div class="form-check ">
                                    <input class="form-check-input" type="radio" value="{{ $payment_method->id }}" required
                                        name="payment_method_id" id="payment_method{{ $payment_method->id }}">
                                    <label class="form-check-label" for="payment_method{{ $payment_method->id }}">
                                        @if($payment_method->image != null && $payment_method->image != '')
                                        <img src="{{ url('uploads/payment_methods/source') }}/{{ $payment_method->image }}"
                                            width="50" />
                                        @endif
                                        {{ (App::getlocale() == 'en')?$payment_method->title_en:$payment_method->title_ar }}
                                        <div class="clear"></div>
                                    </label>
                                </div>
                                @endforeach
                            </div>
                            <p class="top">{{ __('home.special_requests') }}</p>
                            <div class="card">
                                <textarea class="form-control" name="special_requests"
                                    placeholder="{{ __('home.special_requests') }}" rows="5"></textarea>
                            </div>
    
    
    
                        </div>
                    </div>
                    @if($cart != null && $cart != '' && $cart->getCartMeals != null && count($cart->getCartMeals) > 0)
                    <div class="col-md-4 pt-100 right-side h-vh bk-blue">
                        <h4>{{ __('home.summary') }}</h4>
                        <hr>
                        @foreach($cart->getCartMeals as $cart_meal)
                        <div class="d-flex">
                            <div class="product-img">
                                @if($cart_meal->getMeal->image)
                                    <img src="{{ url('uploads/meals/source') }}/{{$cart_meal->getMeal->image}}" alt="...">
                                @else
                                    <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}" alt="">
                                @endif 
                            </div>
                            <div class="card-body">
                                <h5>{{ (App::getLocale() == 'en')?$cart_meal->meal_title_en:$cart_meal->meal_title_ar }}
                                </h5>
                                <p>{{ __('home.quantity') }} : {{ $cart_meal->quantity }}</p>
                                @if($cart_meal->getCartMealChoices != null && count($cart_meal->getCartMealChoices) > 0)
                                @foreach($cart_meal->getCartMealChoices as $cart_meal_choice)
                                <p>{{ (App::getLocale() ==
                                    'en')?$cart_meal_choice->sub_choice_title_en:$cart_meal_choice->sub_choice_title_ar
                                    }}</p>
                                @endforeach
                                @endif
                                <p class="price">{{ $cart_meal->total_price }} {{ __('home.EGP') }}</p>
                            </div>
                        </div>
                        @endforeach
                        <hr>
                        <div class="d-flex justify-content-between">
                            <p>{{ __('home.primary_price') }}</p>
                            <span>{{ $cart->primary_price }} {{ __('home.EGP') }}</span>
                        </div>
                        <hr>
                        @if($cart->order_type == "delivery")
                        <div class="d-flex justify-content-between">
                            <p>{{ __('home.delivery_cost') }}</p>
                            <span>{{ $cart->delivery_cost }} {{ __('home.EGP') }}</span>
                        </div>
                        @else
                        <div class="d-flex justify-content-between">
                            <div>{{trans('home.pickup')}} :</div>
                            <span> {{ __('home.pickup from branch') }}</span>
                        </div>

                        @endif
                        <hr>
                        <div class="d-flex justify-content-between">
                            <p>{{ __('home.vat_cost') }}</p>
                            <span>{{ $cart->vat_cost }} {{ __('home.EGP') }}</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <p>{{ __('home.service_charge_cost') }}</p>
                            <span>{{ $cart->service_charge_cost }} {{ __('home.EGP') }}</span>
                        </div>
                        <hr>
                        @if($cart->coupon_cost != null && $cart->coupon_cost != '' && $cart->coupon_cost > 0)
                        <div class="d-flex justify-content-between">
                            <p>{{ __('home.coupon_cost') }}</p>
                            <span>{{ $cart->coupon_cost }} {{ __('home.EGP') }}</span>
                        </div>
                        <hr>
                        @endif
                        @if($cart->offer_discount != null && $cart->offer_discount != '' && $cart->offer_discount > 0)
                        <div class="d-flex justify-content-between">
                            <p>{{ __('home.offer_discount') }}</p>
                            <span>{{ $cart->offer_discount }} {{ __('home.EGP') }}</span>
                        </div>
                        <hr>
                        @endif
                        @if($cart->wallet_discount != null && $cart->wallet_discount != '' && $cart->wallet_discount >0)
                        <div class="d-flex justify-content-between">
                            <p>{{ __('home.wallet_discount') }}</p>
                            <span>{{ $cart->wallet_discount }} {{ __('home.EGP') }}</span>
                        </div>
                        <hr>
                        @endif

                        <div class="d-flex justify-content-between">
                            <p>{{ __('home.total_price') }}</p>
                            @if(($cart->coupon_cost != null && $cart->coupon_cost != '' && $cart->coupon_cost > 0) ||
                            ($cart->offer_discount != null && $cart->offer_discount != '' && $cart->offer_discount > 0)
                            || ($cart->wallet_discount != null && $cart->wallet_discount != '' && $cart->wallet_discount
                            > 0))
                            <span>{{ $cart->net_price }} {{ __('home.EGP') }}</span>
                            @else
                            <span>{{ $cart->total_price }} {{ __('home.EGP') }}</span>
                            @endif
                            <p>{{ __('home.including_vat') }}</p>
                        </div>
                        @php
                        if(($cart->coupon_cost != null && $cart->coupon_cost != '' && $cart->coupon_cost > 0) ||
                        ($cart->offer_discount != null && $cart->offer_discount != '' && $cart->offer_discount > 0) ||
                        ($cart->wallet_discount != null && $cart->wallet_discount != '' && $cart->wallet_discount > 0)){
                        $order_total = $cart->net_price;
                        }else{
                        $order_total = $cart->total_price;
                        }
                        @endphp

                        @if($user->total_balance > 0 && !($cart->wallet_discount != null && $cart->wallet_discount != ''&& $cart->wallet_discount > 0))

                        <div class="d-flex align-items-center mt-3">
                            <input class="form-check-input" type="checkbox" name="wallet_discount"
                                value="{{ $user->total_balance }}" id="use_wallet_discount">
                            <label class="form-check-label d-flex justify-content-between px-2 rest_txt"
                                for="use_wallet_discount">
                                @if($user->total_balance > $order_total)
                                {{ trans('home.use_your_points') }} ({{ (int)($order_total / $setting->point_value) }}
                                {{ trans('home.point') }}) {{ trans('home.get_discount') }} ({{
                                number_format($order_total,2) }} {{ __('home.EGP') }})
                                @else
                                {{ trans('home.use_your_points') }} ({{ (int)$user->total_points }} {{
                                trans('home.point') }}) {{ trans('home.get_discount') }} ({{
                                number_format($user->total_balance,2) }} {{ __('home.EGP') }})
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
                            <input type="checkbox" name="check_status" id="check_status" value="1"
                                class="form-check-input">
                            <label for="preorder_date" class="form-label">{{ (App::getLocale() ==
                                'en')?$setting->pre_order_text:$setting->pre_order_text_ar }}</label>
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
                            <p>({{ App::getLocale() == 'en' ? $branch->title_en : $branch->title_ar }} : {{
                                $branch->availability_msg }})</p>
                        </div>
                        @endif
                        @else
                        <div class="mt-3" id="finishWrapper" style="display:block;">
                            <p>{{ trans('home.branch_not_found') }}</p>
                        </div>
                        @endif
                        <a href="{{route('menu')}}" class="btn main_outline_btn mt-4">{{trans('home.Add More Items
                            +')}}</a>
                        @if(\Cookie::get('area_id') && \Cookie::get('area_id') != null && $area)

                        <div class="add_address_options my-3 text-center delivery_time">
                            {{trans('home.Estimated delivery time')}}
                            <div class="mt-3">{{ $area->delivery_time }}</div>
                        </div>
                        @endif
                    </div>
                    @endif
                </div>    
            </form>


                @else
                <img src="{{ url('Design2/images/empty-cart.png') }}" width="100%" />
                @endif
        
</section>
<!-- End Category -->
@endif

@endsection

@section('script')
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyB2DM4_HwOA3s6WsWcyhRt5Q_NO9CoxZpU&callback=initMap" async
    defer></script>


<script>
    let map, marker;
    let mapInitialized = false;

    // 🗺️ Initialize Google Map
    function initMap() {
        if (mapInitialized) return;
        mapInitialized = true;

        let defaultLocation = { lat: 30.033333, lng: 31.233334 }; // Cairo default

        map = new google.maps.Map(document.getElementById("map"), {
            zoom: 8,
            center: defaultLocation,
        });

        marker = new google.maps.Marker({
            position: defaultLocation,
            map: map,
            draggable: true,
        });

        // Update inputs on drag or click
        google.maps.event.addListener(marker, 'dragend', function () {
            let pos = marker.getPosition();
            $('#lat').val(pos.lat());
            $('#lng').val(pos.lng());
        });

        google.maps.event.addListener(map, 'click', function (e) {
            marker.setPosition(e.latLng);
            $('#lat').val(e.latLng.lat());
            $('#lng').val(e.latLng.lng());
        });

        // Try user’s geolocation
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function (position) {
                let userLoc = { lat: position.coords.latitude, lng: position.coords.longitude };
                map.setCenter(userLoc);
                marker.setPosition(userLoc);
                $('#lat').val(userLoc.lat);
                $('#lng').val(userLoc.lng());
            });
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        let branchId = "{{ \Cookie::get('branch_id') ?? '' }}";
        if (!branchId) {
            setTimeout(function () {
                let mapModal = new bootstrap.Modal(document.getElementById('mapModal'));
                mapModal.show();
            }, 800);
        }
    });

    $(document).on('click', '#confirmLocation', function () {
        let lat = $('#lat').val();
        let lng = $('#lng').val();

        if (!lat || !lng) {
            alert('Please select a location on the map.');
            return;
        }

        $('#result')
            .removeClass('d-none alert-success alert-danger')
            .addClass('alert alert-info')
            .text('Checking location...');

        $.ajax({
            url: "{{ route('checkLocation') }}",
            type: "POST",
            data: {
                lat: lat,
                lng: lng,
                _token: "{{ csrf_token() }}"
            },
            success: function (response) {
                if (response.status && response.data) {
                    $('#result')
                        .removeClass('alert-info alert-danger')
                        .addClass('alert-success')
                        .text('✅ Found Branch: ' + (response.data.title_ar ?? response.data.name_ar));

                    $('#selectedBranch').text(response.data.title_ar ?? response.data.name_ar);

                    document.cookie = "branch_id=" + response.data.id + ";path=/;max-age=86400";
                    location.reload();


                } else {
                    $('#result')
                        .removeClass('alert-info alert-success')
                        .addClass('alert-danger')
                        .text('❌ ' + (response.message ?? 'Area not found.'));
                }
            },
            error: function () {
                $('#result')
                    .removeClass('alert-info alert-success')
                    .addClass('alert-danger')
                    .text('⚠️ Error checking location.');
            }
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
            if ($('#add_address_div').css('display') == 'flex') {
                $('#add_address_div').attr('style', 'display:none');
                //$('#user_address_id').attr('disabled',false);

                //$('.address_input').attr('disabled',true);

                $('.address_input').val('');

                $('#region_id').trigger('change');
                $('#area_id').trigger('change');
            } else {
                $('#add_address_div').attr('style', 'display:flex');
                //$('#user_address_id').attr('disabled',true);

                $('#user_address_id').val('');
                $('#user_address_id').trigger('change');
                //$('.address_input').attr('disabled',false);
            }
        });

    $('#user_address_id').select2({
        'placeholder': '{{ __('home.select_address') }}',
    });
    @endif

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

            // preBtn.classList.add('main_outline_btn');
            // preBtn.classList.remove('main_outline_btn');
            // preBtn1.classList.add('main_outline_btn');
            // preBtn1.classList.remove('main_outline_btn');
            // normalBtn.classList.remove('main_outline_btn');
            // normalBtn.classList.add('main_outline_btn');
        });

        normalBtn.addEventListener('click', function () {
            preorderDateWrapper.style.display = 'none';
            preorderDateWrapper1.style.display = 'none';
            // finishWrapper.style.display = 'block';

            // normalBtn.classList.add('btn-primary');
            // normalBtn.classList.remove('btn-outline-primary');
            // preBtn.classList.remove('btn-warning');
            // preBtn.classList.add('btn-outline-warning');
            // preBtn.classList.remove('btn-warning');
            // preBtn.classList.add('btn-outline-warning');
        });
        preBtn1.addEventListener('click', function () {
            preorderDateWrapper.style.display = 'none';
            preorderDateWrapper1.style.display = 'block';
            // finishWrapper.style.display = 'block';

            // normalBtn.classList.add('main_outline_btn');
            // normalBtn.classList.remove('btn-outline-');
            // preBtn.classList.remove('btn-warning');
            // preBtn.classList.add('btn-outline-warning');
            // preBtn1.classList.remove('btn-primary');
            // preBtn1.classList.add('btn-outline-primary');
        });
    });
</script>

@endsection