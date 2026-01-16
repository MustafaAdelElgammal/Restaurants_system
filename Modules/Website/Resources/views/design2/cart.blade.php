@extends('website::layouts.'.$layout_view_name)

@section('meta')
    <meta name="robots" content="noindex">
    <meta name="description" content="{{ $configration->meta_desc }}"/>
    <meta name="keywords" content="{{ $configration->meta_key }}">
    <meta property="og:url" content="{{ route('cart') }}"/>
    <meta property="og:type" content="article"/>
    <meta property="og:title" content="{{ $configration->name }}"/>
    <meta property="og:description" content="{{$configration->meta_desc}}"/>
    <meta property="og:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}"/>
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $configration->name }}">
    <meta name="twitter:description" content="{{$configration->meta_desc}}">
    <meta name="twitter:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}">
    <link rel="canonical" href="{{route('cart')}}"/>
@endsection

@section('title')
    {{ trans('home.cart') }}
@endsection

@section('content')
    <!-- START Category -->
    <section id="cart">
        <div class="container">
            <div class="row">
                <div class="col-md-8 pt-100">
                    
                   
                    @if($cart != null && $cart != '' && $cart->getCartMeals != null && count($cart->getCartMeals) > 0)
                
                    <h4>{{ trans('home.cart') }}</h4>
                    <div class="items">
                        <p>{{ __('home.items') }} <span>({{ $cart_item_count }})</span></p>
                    </div>
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th colspan="2">{{ __('home.items') }}</th>
                                    <th>{{ __('home.total') }}</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cart->getCartMeals as $cart_meal)
                                <tr>
                                    <td colspan="2">
                                        <div class="d-flex">
                                            <div class="product-img">
                                                @if($cart_meal->getMeal->image)
                                                    <img src="{{ url('uploads/meals/source') }}/{{$cart_meal->getMeal->image}}" alt="...">
                                                @else
                                                    <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}" alt="">
                                                @endif
                                            </div>
                                            <div class="card-body">
                                                <h5>{{ (App::getLocale() == 'en')?$cart_meal->meal_title_en:$cart_meal->meal_title_ar }}</h5>
                                                <div class="row">
                                                    <div class="col-md-4 nopadding">
                                                        <p>{{ __('home.quantity') }}</p>
                                                    </div>
                                                    <div class="col-md-5">
                                                        <span class="qtyminus minus" data-itemid="{{ $cart_meal->id }}" data-cartid="{{ $cart->id }}">-</span>
                                                        <input type="number" class="qty count item_quantity" name="qty" value="{{ $cart_meal->quantity }}">
                                                        <span class="qtyplus plus" data-itemid="{{ $cart_meal->id }}" data-cartid="{{ $cart->id }}">+</span>
                                                    </div>
                                                    
                                                </div>
                                                @if($cart_meal->getCartMealChoices != null && count($cart_meal->getCartMealChoices) > 0)
                                                    @foreach($cart_meal->getCartMealChoices as $cart_meal_choice)
                                                    <p class="pt-10">{{ (App::getLocale() == 'en')?$cart_meal_choice->sub_choice_title_en:$cart_meal_choice->sub_choice_title_ar }}</p>
                                                    @endforeach
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td><div class="price">{{ $cart_meal->total_price }} {{ __('home.EGP') }}</div></td>
                                    <td>
                                        <button class="btn btn-danger mt-5 delete-item" data-itemid="{{ $cart_meal->id }}" data-cartid="{{ $cart->id }}" type="button" ><i class="fa fa-trash" aria-hidden="true"></i></button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    
                    <img src="{{ url('Design2/images/empty-cart.png') }}" width="100%"/>    
                    @endif
                </div>
                @if($cart != null && $cart != '' && $cart->getCartMeals != null && count($cart->getCartMeals) > 0)
                
                <div class="col-md-4 pt-100 right-side h-vh bk-blue">
                    @if($package->coupons_status == 1)
                        @if(Auth::check() && !($cart->coupon != null && $cart->coupon != ''))
                        
                            <h5>{{ trans('home.promo_code') }}</h5>
                            
                            @if($publish_coupons != null && count($publish_coupons) > 0)
                            <div class="mt-3">
                                <p>{{ trans('home.try_use_coupon_get_discount') }}</p>
                                @foreach($publish_coupons as $publish_coupon)
                                <button type="button" class="btn main_outline_btn mb-2 w-auto try-coupon">{{ $publish_coupon }}</button>
                                @endforeach
                            </div>
                            @endif
                            <form class="d-flex" role="" method="POST" action="{{ route('cartCouponApply') }}">
                                @csrf
                                <input type="hidden" value="{{ $cart->id }}" name="cart_id" />
                                <div class="row">
                                    <div class="form-group col-md-12">
                                        <label for="promo_code">{{ __('home.enter_promo_code_here') }}</label>
                                        <input class="form-control" name="promo_code" id="promo_code" type="text" placeholder="{{ trans('home.promo_code') }}" aria-label="{{ trans('home.promo_code') }}">
                                    </div>
                                    <div class="form-group col-md-12 text-center">
                                        <button class="btn main-btn" type="submit">{{ __('home.apply') }}</button>
                                    </div>
                                </div>
                            </form>                    
                        
                        @endif
                    @endif
                    <h4>{{ __('home.summary') }}</h4>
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
                    <hr>
                    @else
                    <div class="d-flex justify-content-between">
                        <p>{{ __('home.pickup') }}</p>
                        <span>{{ __('home.pickup from branch') }}</span>
                    </div>
                    <hr>
                    @endif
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
                    
                    <div class="d-flex justify-content-between">
                        <p>{{ __('home.total_price') }}</p>
                        @if(($cart->coupon_cost != null && $cart->coupon_cost != '' && $cart->coupon_cost > 0) || ($cart->offer_discount != null && $cart->offer_discount != '' && $cart->offer_discount > 0))
                            <span>{{ $cart->net_price }} {{ __('home.EGP') }}</span>
                        @else
                            <span>{{ $cart->total_price }} {{ __('home.EGP') }}</span>
                        @endif
                        <p>{{ __('home.including_vat') }}</p>
                    </div>
                   
                    @if ($branch != null && $branch != ' ')
                        @if($branch->availability)
                            @if($cart->total_price >= $setting->minimum_charge)
                            <a href="{{route('checkout')}}" class="btn main_btn w-100">{{trans('home.Checkout')}}</a>
                            @else
                            <p class="w-100">{{ trans('home.order_minimum_charge') }} {{ $setting->minimum_charge }}</p>
                            @endif
                        @else
                            <p class="w-100">({{ App::getLocale() == 'en' ? $branch->title_en : $branch->title_ar }} : {{ $branch->availability_msg }})</p>
                        @endif
                    @else
                        <p class="w-100">{{ trans('home.branch_not_found') }}</p>
                    @endif
                </div>
                @endif
            </div>
        </div>
    </section>
    <!-- End Category -->
    
  @if($package->cross_selling_status == 1)  
    @if($best_sales_meals_cross != null && count($best_sales_meals_cross) > 0)
    <section id="products">
        <div class="container">
            <div class="section-title">
                <h2>{{ trans('home.additional') }}</h2>
            </div>
            
            <div class="tab-content" id="myTabContent">
                        @foreach($best_sales_meals_cross as $meal)
                        <div class="item">
                            <a href="{{ route('show_meal',$meal->id) }}">
                                <div class="card product-card">
                                    <img class="product-icons" src="{{ asset('Design2/images/icons/malky.png') }}">
                                    <div class="card-img">
                                        <img src="{{ url('uploads/meals/source') }}/{{ (App::getLocale() == 'en')?$meal->best_sales_image_en:$meal->best_sales_image_ar }}" alt="">
                                    </div>
                                    <div class="card-body">
                                        <h5 class="product-name">
                                            {{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}
                                        </h5>
                                        <p class="product-details">
                                            {{ (App::getLocale() == 'en')?$meal->description_en:$meal->description_ar }}
                                        </p>
                                        <p class="product-price">
                                            @if($meal->has_sizes == 1 && $meal->getMealSizes != null && count($meal->getMealSizes) > 0)
                                           <!--<h1 class="section_title text-center my-4">{{trans('home.Size :')}}</h1>-->
        
                                            <div class="row">
                                            
                        
                                                @foreach($meal->getMealSizes as $key => $meal_size)
                        
                                                    @php
                                                        $meal_size_price = $meal->getMealSizePrice($meal_size->size_id);
                                                    @endphp
                                                @if($meal_size_price['discount_price'] > 0)
                                                <div class="col-12">
                                                   <div class="mb-2">
                                                            {{ (App::getLocale() == 'en')?$meal_size->getSize->title_en:$meal_size->getSize->title_ar }}
                                                        
                                                            (<span> {{ $meal_size_price['meal_size_discount_price'] }} <del>{{
                                                                    $meal_size_price['meal_size_price'] }}</del> {{ trans('home.EGP') }} </span>)
                                                    </div>
                                                </div>
                                            
                                                @else
                                                 <div class="col-12">
                                                   <div class="">
                                                            {{ (App::getLocale() == 'en')?$meal_size->getSize->title_en:$meal_size->getSize->title_ar }}
                                                            
                                                            (<span> {{ $meal_size_price['meal_size_price'] }} {{ trans('home.EGP') }} </span>)
                                                    </div>
                                                </div>
                                                @endif
                        
                                                @endforeach
                                            </div>
                                            @else
                                            <div class="price_box mt-3">
                                                @if($meal->meal_price['discount_price'] > 0)
                                            
                                                <h2 class=" current_price"> {{ $meal->meal_price['meal_discount_price']
                                                    }} <del>{{ $meal->meal_price['meal_price'] }}</del> {{ trans('home.EGP') }}</h2>
                                                @else
                                                <h2 class=" current_price"> {{ $meal->meal_price['meal_price'] }} {{
                                                    trans('home.EGP') }}</h2>
                                                @endif
                        
                                            </div>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        @endforeach
                    
            </div>
        </div>
    </section>
    @endif
    
    @if($best_sales_meals_up != null && count($best_sales_meals_up) > 0)
    <section id="products">
        <div class="container">
            <div class="section-title">
                <h2>{{ trans('home.Best Seller') }}</h2>
            </div>
            
            <div class="tab-content" id="myTabContent">
                        @foreach($best_sales_meals_up as $meal)
                        <div class="item">
                            <a href="{{ route('show_meal',$meal->id) }}">
                                <div class="card product-card">
                                    <img class="product-icons" src="{{ asset('Design2/images/icons/malky.png') }}">
                                    <div class="card-img">
                                        <img src="{{ url('uploads/meals/source') }}/{{ (App::getLocale() == 'en')?$meal->best_sales_image_en:$meal->best_sales_image_ar }}" alt="">
                                    </div>
                                    <div class="card-body">
                                        <h5 class="product-name">
                                            {{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}
                                        </h5>
                                        <p class="product-details">
                                            {{ (App::getLocale() == 'en')?$meal->description_en:$meal->description_ar }}
                                        </p>
                                        <p class="product-price">
                                            @if($meal->has_sizes == 1 && $meal->getMealSizes != null && count($meal->getMealSizes) > 0)
                                           <!--<h1 class="section_title text-center my-4">{{trans('home.Size :')}}</h1>-->
        
                                            <div class="row">
                                            
                        
                                                @foreach($meal->getMealSizes as $key => $meal_size)
                        
                                                    @php
                                                        $meal_size_price = $meal->getMealSizePrice($meal_size->size_id);
                                                    @endphp
                                                @if($meal_size_price['discount_price'] > 0)
                                                <div class="col-12">
                                                   <div class="mb-2">
                                                            {{ (App::getLocale() == 'en')?$meal_size->getSize->title_en:$meal_size->getSize->title_ar }}
                                                        
                                                            (<span> {{ $meal_size_price['meal_size_discount_price'] }} <del>{{
                                                                    $meal_size_price['meal_size_price'] }}</del> {{ trans('home.EGP') }} </span>)
                                                    </div>
                                                </div>
                                            
                                                @else
                                                 <div class="col-12">
                                                   <div class="">
                                                            {{ (App::getLocale() == 'en')?$meal_size->getSize->title_en:$meal_size->getSize->title_ar }}
                                                            
                                                            (<span> {{ $meal_size_price['meal_size_price'] }} {{ trans('home.EGP') }} </span>)
                                                    </div>
                                                </div>
                                                @endif
                        
                                                @endforeach
                                            </div>
                                            @else
                                            <div class="price_box mt-3">
                                                @if($meal->meal_price['discount_price'] > 0)
                                            
                                                <h2 class=" current_price"> {{ $meal->meal_price['meal_discount_price']
                                                    }} <del>{{ $meal->meal_price['meal_price'] }}</del> {{ trans('home.EGP') }}</h2>
                                                @else
                                                <h2 class=" current_price"> {{ $meal->meal_price['meal_price'] }} {{
                                                    trans('home.EGP') }}</h2>
                                                @endif
                        
                                            </div>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        @endforeach
                    
            </div>
        </div>
    </section>
    @endif
  @endif
@endsection

@section('script')
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyB2DM4_HwOA3s6WsWcyhRt5Q_NO9CoxZpU&callback=initMap" async defer></script>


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
    $('.try-coupon').on('click',function(){
        var code = $(this).html();
        $('#promo_code').val(code);
    });
    
    $('#branch_id').on('change',function(){
        $('#change_branch_form').submit();
    });
    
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
@endsection