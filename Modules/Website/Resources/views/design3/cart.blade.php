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

@section('style')
<style>
    .choose-branches {
        margin-top: 25px;
    }
    .choose-branches h4 {
        margin-top: 15px;
    }
</style>
@endsection

@section('title')
    {{ trans('home.cart') }}
@endsection

@section('content')

    <!-- Start Breadcrumb 
    ============================================= -->
    <div class="breadcrumb-area shadow text-center dark bg-fixed text-light" style="background-image: url({{ asset('uploads/configuration/source') }}/{{ $configration->home_image }});">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h1>{{ __('home.cart') }}</h1>
                    <ul class="breadcrumb">
                        <li><a href="{{route('cart')}}"><i class="fas fa-home"></i> {{ __('home.home') }}</a></li>
                        <li class="active">{{ __('home.cart') }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumb -->

    <!-- Start cart 
    ============================================= -->
    <div class="cart">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 choose-branches text-center">
                    @include(('website::'.$layout_view_name.'.components.change_branches'))
                </div>
                @if($cart != null && $cart != '' && $cart->getCartMeals != null && count($cart->getCartMeals) > 0)
                <div class="col-lg-9 col-md-12">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            @foreach($cart->getCartMeals as $cart_meal)
                            <tr>
                                <td>
                                    <div class="meal-img">
                                        <img src="{{ url('uploads/meals/source') }}/{{ $cart_meal->getMeal->image }}" alt="{{ (App::getLocale() == 'en')?$cart_meal->meal_title_en:$cart_meal->meal_title_ar }}">
                                    </div>
                                </td>
                                <td>
                                    <div class="meal-name">
                                        <h5>{{ (App::getLocale() == 'en')?$cart_meal->meal_title_en:$cart_meal->meal_title_ar }}</h5>
                                    </div>
                                </td>
                                <td>
                                    <div class="Quantity">
                                        <div class="qty-input">
                                            <button class="qty-count qty-count--minus minus" data-action="minus" type="button" data-itemid="{{ $cart_meal->id }}" data-cartid="{{ $cart->id }}">-</button>
                                            <input class="product-qty" type="number" name="qty" min="1" step="1" value="{{ $cart_meal->quantity }}" readonly>
                                            <button class="qty-count qty-count--add plus" data-action="add" type="button" data-itemid="{{ $cart_meal->id }}" data-cartid="{{ $cart->id }}">+</button>
                                        </div>
                                    </div>
                                </td>
                                
                                <td>
                                    <div class="meal-price">
                                        <h5>{{ $cart_meal->total_price}} {{ trans('home.EGP') }}</h5>
                                    </div>
                                </td>
                                
                                <td>
                                    <div class="remove">
                                        <button class="btn delete-item" data-itemid="{{ $cart_meal->id }}" data-cartid="{{ $cart->id }}" type="button" style="background-color: #f0f8ff00;">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </td>
                              </tr>
                            @endforeach

                        </table>
                      </div>
                </div>
                <div class="col-lg-3 col-md-12 total">
                    <h4>{{trans('home.Cart Totals')}}</h4>
                    <div class="card">
                        @if($package->coupons_status == 1)
                            @if(Auth::check() && !($cart->coupon != null && $cart->coupon != ''))
                            
                            @if($publish_coupons != null && count($publish_coupons) > 0)
                            <div class="mt-3">
                                <p>{{ trans('home.try_use_coupon_get_discount') }}</p>
                                @foreach($publish_coupons as $publish_coupon)
                                <button type="button" class="btn btn-outline-dark mb-2 w-auto try-coupon">{{ $publish_coupon }}</button>
                                @endforeach
                            </div>
                            @endif
                            
                            <div class="d-flex">
                                
                                <form class="d-flex" role="" method="POST" action="{{ route('cartCouponApply') }}">
                                    @csrf
                                    <input type="hidden" value="{{ $cart->id }}" name="cart_id" />
                                    <div class="form-group">
                                        <label for="promo_code">{{ trans('home.promo_code') }}</label>
                                        <input class="form-control" name="promo_code" id="promo_code" required type="text" placeholder="{{ trans('home.promo_code') }}" aria-label="{{ trans('home.promo_code') }}">
                                    </div>
                                    
                                    <button class="btn-theme effect btn-md" type="submit" style="max-height: 50px;margin-top: 30px;">{{ __('home.apply') }}</button>
                                </form>                    
                            </div>
                            @endif
                        @endif
                        <div class="d-flex">
                            <div class="title">{{ __('home.primary_price') }}:</div>
                            <div class="price">{{ $cart->primary_price }} {{ __('home.EGP') }}</div>
                        </div>
                        @if($cart->order_type == "delivery")

                        <div class="d-flex">
                            <div class="title">{{ __('home.delivery_cost') }}:</div>
                            <div class="price">{{ $cart->delivery_cost }} {{ __('home.EGP') }}</div>
                        </div>
                        @else
                        <div class="d-flex">
                            <div class="title">{{ __('home.pickup') }}:</div>
                            <div class="price">{{ __('home.pickup from branch') }}</div>
                        </div>
                        
                        @endif
                        <div class="d-flex">
                            <div class="title">{{ __('home.vat_cost') }}:</div>
                            <div class="price">{{ $cart->vat_cost }} {{ __('home.EGP') }}</div>
                        </div>
                        <div class="d-flex">
                            <div class="title">{{ __('home.service_charge_cost') }}:</div>
                            <div class="price">{{ $cart->service_charge_cost }} {{ __('home.EGP') }}</div>
                        </div>
                        
                        @if($cart->coupon_cost != null && $cart->coupon_cost != '' && $cart->coupon_cost > 0)
                        <div class="d-flex">
                            <div class="title">{{ __('home.coupon_cost') }}:</div>
                            <div class="price">{{ $cart->coupon_cost }} {{ __('home.EGP') }}</div>
                        </div>
                        @endif
                        @if($cart->offer_discount != null && $cart->offer_discount != '' && $cart->offer_discount > 0)
                        <div class="d-flex">
                            <div class="title">{{ __('home.offer_discount') }}:</div>
                            <div class="price">{{ $cart->offer_discount }} {{ __('home.EGP') }}</div>
                        </div>
                        @endif
                        
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                              <h5>{{ __('home.total_price') }}</h5>
                              <p>{{ __('home.including_vat') }}</p>
                            </div>
                            @if(($cart->coupon_cost != null && $cart->coupon_cost != '' && $cart->coupon_cost > 0) || ($cart->offer_discount != null && $cart->offer_discount != '' && $cart->offer_discount > 0))
                            <div class="flex-grow-1 ms-3">
                                <p class="total-price">{{ $cart->net_price }} {{ __('home.EGP') }}</p>
                            </div>
                            @else
                            <div class="flex-grow-1 ms-3">
                                <p class="total-price">{{ $cart->total_price }} {{ __('home.EGP') }}</p>
                            </div>
                            @endif
                        </div>
                        
                        @if(\Cookie::get('branch_id') !== null || (in_array(\Cookie::get('branch_id'),$branches->pluck('id')->toArray())))

                        <a class="btn btn-theme effect btn-sm" href="{{route('checkout')}}">{{ __('home.checkout') }}</a>
                        @endif
                    </div>
                </div>
                @else
                <div class="col-md-4">
                    <img src="{{ url('Design1/images/empty_cart.png') }}" width="100%"/>    
                </div>
                
                @endif
            </div>
        </div>
    </div>
    <!-- End cart -->

    
    @if($best_sales_meals_cross != null && count($best_sales_meals_cross) > 0)

    <div class="food-menu-area path-less carousel-shadow bg-gray default-padding">
        <div class="container">
            <div class="row">
                <div class="col-md-8 col-md-offset-2">
                    <div class="site-heading text-center">
                        <h3>{{ trans('home.Additional') }}</h3>
                    </div>
                </div>
                <div class="col-md-12">
        
                    <div class="menu-lists food-menu-carousel owl-carousel owl-theme text-center">
                        @foreach($best_sales_meals_cross as $meal)
                    
                        <div class="item">
                            <div class="thumb">
                                <a href="{{ route('show_meal',$meal->id) }}">
                                    <img src="{{ url('uploads/meals/source') }}/{{ (App::getLocale() == 'en')?$meal->best_sales_image_en:$meal->best_sales_image_ar }}" alt="Thumb">
                                </a>
                                <div class="price">
                                    @if($meal->meal_price['discount_price'] > 0)
                                    <h5>{{ $meal->meal_price['meal_price'] }} <del>{{ $meal->meal_price['meal_discount_price'] }}</del> {{ trans('home.EGP') }}</h5>
                                    @else
                                    <h5>{{ $meal->meal_price['meal_price'] }} {{ trans('home.EGP') }}</h5>
                                    @endif
                                </div>
                            </div>
                            <div class="info">
                                <h4>
                                    <a href="{{ route('show_meal',$meal->id) }}">
                                        {{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}
                                    </a>
                                </h4>
                                {{--<span>Mutton / Olive Oil / Salt</span>--}}
                                <p>{!! (App::getLocale() == 'en')?$meal->description_en:$meal->description_ar !!}</p>
                                <div class="button">
                                    <a href="{{ route('show_meal',$meal->id) }}">{{ trans('home.order_now') }}</a>
                                </div>
                            </div>
                        </div>
                    
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
    @if($best_sales_meals_up != null && count($best_sales_meals_up) > 0)

    <div class="food-menu-area path-less carousel-shadow bg-gray">
        <div class="container">
            <div class="row">
                <div class="col-md-8 col-md-offset-2">
                    <div class="site-heading text-center">
                        <h3>{{ trans('home.Other Seller') }}</h3>
                    </div>
                </div>
                
                <div class="col-md-12">
        
                    <div class="menu-lists food-menu-carousel owl-carousel owl-theme text-center">
                        @foreach($best_sales_meals_up as $meal)
                    
                        <div class="item">
                            <div class="thumb">
                                <a href="{{ route('show_meal',$meal->id) }}">
                                    <img src="{{ url('uploads/meals/source') }}/{{ (App::getLocale() == 'en')?$meal->best_sales_image_en:$meal->best_sales_image_ar }}" alt="Thumb">
                                </a>
                                <div class="price">
                                    @if($meal->meal_price['discount_price'] > 0)
                                    <h5>{{ $meal->meal_price['meal_price'] }} <del>{{ $meal->meal_price['meal_discount_price'] }}</del> {{ trans('home.EGP') }}</h5>
                                    @else
                                    <h5>{{ $meal->meal_price['meal_price'] }} {{ trans('home.EGP') }}</h5>
                                    @endif
                                </div>
                            </div>
                            <div class="info">
                                <h4>
                                    <a href="{{ route('show_meal',$meal->id) }}">
                                        {{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}
                                    </a>
                                </h4>
                                {{--<span>Mutton / Olive Oil / Salt</span>--}}
                                <p>{!! (App::getLocale() == 'en')?$meal->description_en:$meal->description_ar !!}</p>
                                <div class="button">
                                    <a href="{{ route('show_meal',$meal->id) }}">{{ trans('home.order_now') }}</a>
                                </div>
                            </div>
                        </div>
                    
                        @endforeach
                    </div>
                </div>
            </div>
            
        </div>
    </div>
    @endif

@endsection

@section('script')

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