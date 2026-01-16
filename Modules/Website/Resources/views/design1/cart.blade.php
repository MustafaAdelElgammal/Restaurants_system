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


    <!-- Start head page -->
    <section id="head-section" >
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('home.home') }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ trans('home.cart') }}</li>
                </ol>
            </nav>
            <div class="text-center">
                @include(('website::'.$layout_view_name.'.components.change_branch'))
            </div>
        </div>
    </section>
    <!-- End head page -->
    
    <!-- Start categories -->
     <section id="cart" class="location">
        <div class="container-flex">
            <div class="row justify-content-center" id="cart_div">
                @if($cart != null && $cart != '' && $cart->getCartMeals != null && count($cart->getCartMeals) > 0)
                <div class="col-md-8">
                    <div class="card table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th class="cart-th" scope="col">{{ __('home.items') }} <span>{{ $cart_item_count }}</span></th>
                                    <th class="text-center" scope="col">{{ __('home.quantity') }}</th>
                                    <th class="text-center" scope="col">{{ __('home.total') }}</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cart->getCartMeals as $cart_meal)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                <img src="{{ url('uploads/meals/source') }}/{{ $cart_meal->getMeal->image }}" alt="...">
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h5>{{ (App::getLocale() == 'en')?$cart_meal->meal_title_en:$cart_meal->meal_title_ar }}</h5>
                                                @if($cart_meal->size_id != null && $cart_meal->size_id != ' ' )
                                                <p>{{ (App::getLocale() == 'en')?$cart_meal->getMealSize->getSize->title_en:$cart_meal->getMealSize->getSize->title_ar }}</p>
                                                
                                                @endif
                                                @if($cart_meal->getCartMealChoices != null && count($cart_meal->getCartMealChoices) > 0)
                                                    @foreach($cart_meal->getCartMealChoices as $cart_meal_choice)
                                                    <p>{{ (App::getLocale() == 'en')?$cart_meal_choice->sub_choice_title_en:$cart_meal_choice->sub_choice_title_ar }}</p>
                                                    @endforeach
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="qty mt-5">
                                            <span class="minus" data-itemid="{{ $cart_meal->id }}" data-cartid="{{ $cart->id }}">-</span>
                                            <input type="number" class="count item_quantity" name="qty" value="{{ $cart_meal->quantity }}">
                                            <span class="plus" data-itemid="{{ $cart_meal->id }}" data-cartid="{{ $cart->id }}">+</span>
                                        </div>
                                    </td>
                                    <td><p class="mt-5 price">{{ $cart_meal->total_price }}</p></td>
                                    <td>
                                        <button class="btn btn-danger mt-5 delete-item" data-itemid="{{ $cart_meal->id }}" data-cartid="{{ $cart->id }}" type="button" ><i class="fa fa-trash" aria-hidden="true"></i></button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    {{--
                    <div class="card">
                        <h3>{{ __('home.special_requests') }}</h3>
                        <textarea class="form-control" name="special_requests" placeholder="{{ __('home.special_requests') }}" cols="30" rows="10"></textarea>
                    </div>
                    --}}
                </div>
                <div class="col-md-4">
                    @if($package->coupons_status == 1)
                        @if(Auth::check() && !($cart->coupon != null && $cart->coupon != ''))
                        <div class="card promo-code-card">
                            <h5>{{ trans('home.promo_code') }}</h5>
                            @if($publish_coupons != null && count($publish_coupons) > 0)
                            <div class="mt-3">
                                <p>{{ trans('home.try_use_coupon_get_discount') }}</p>
                                @foreach($publish_coupons as $publish_coupon)
                                <button type="button" class="btn btn-outline-dark mb-2 w-auto try-coupon">{{ $publish_coupon }}</button>
                                @endforeach
                            </div>
                            @endif
                            <form class="d-flex" role="" method="POST" action="{{ route('cartCouponApply') }}">
                                @csrf
                                <input type="hidden" value="{{ $cart->id }}" name="cart_id" />
                                <input class="form-control me-2" name="promo_code" id="promo_code" type="text" placeholder="{{ trans('home.promo_code') }}" aria-label="{{ trans('home.promo_code') }}">
                                <button class="btn sec-btn" type="submit">{{ __('home.apply') }}</button>
                            </form>                    
                        </div>
                        @endif
                    @endif
                    <div class="card total-card">
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="flex-shrink-0">
                              <h5>{{ __('home.primary_price') }}: </h5>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <p>{{ $cart->primary_price }} {{ __('home.EGP') }}</p>
                            </div>
                        </div>
                        @if($cart->pickup_status == 0)
                        <div class="d-flex align-items-center border-bottom-dash">
                            <div class="flex-shrink-0">
                              <h5>{{ __('home.delivery_cost') }}: </h5>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <p>{{ $cart->delivery_cost }} {{ __('home.EGP') }}</p>
                            </div>
                        </div>
                        @else
                        <div class="d-flex align-items-center border-bottom-dash">
                            <div class="flex-shrink-0">
                              <h5>{{ __('home.pickup') }}: </h5>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <p>{{ __('home.pickup from branch') }}</p>
                            </div>
                        </div>
                        
                        @endif
                        
                        <div class="d-flex align-items-center border-bottom-dash">
                            <div class="flex-shrink-0">
                              <h5>{{ __('home.vat_cost') }}: </h5>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <p>{{ $cart->vat_cost }} {{ __('home.EGP') }}</p>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-center border-bottom-dash">
                            <div class="flex-shrink-0">
                              <h5>{{ __('home.service_charge_cost') }}: </h5>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <p>{{ $cart->service_charge_cost }} {{ __('home.EGP') }}</p>
                            </div>
                        </div>
                        
                        @if($cart->coupon_cost != null && $cart->coupon_cost != '' && $cart->coupon_cost > 0)
                        <div class="d-flex align-items-center border-bottom-dash">
                            <div class="flex-shrink-0">
                              <h5>{{ __('home.coupon_cost') }}: </h5>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <p>- {{ $cart->coupon_cost }} {{ __('home.EGP') }}</p>
                            </div>
                        </div>
                        @endif
                        @if($cart->offer_discount != null && $cart->offer_discount != '' && $cart->offer_discount > 0)
                        <div class="d-flex align-items-center border-bottom-dash">
                            <div class="flex-shrink-0">
                              <h5>{{ __('home.offer_discount') }}: </h5>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <p>- {{ $cart->offer_discount }} {{ __('home.EGP') }}</p>
                            </div>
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
                        
                    </div>
                    <div class="btns">
                        <a class="btn sec-btn" href="{{ route('menu') }}">{{ __('home.add_more_items') }} +</a>
                        @if(\Cookie::get('branch_id') !== null || (in_array(\Cookie::get('branch_id'),$branches->pluck('id')->toArray())))
                        <a class="btn main-btn" href="{{ route('checkout') }}">{{ __('home.checkout') }}</a>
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
    </section> 
    
    
    
    
    
    
    @if($best_sales_meals_cross != null && count($best_sales_meals_cross) > 0)
    <!-- Start Create -->
    <section id="offers">
        <div class="container">
            <div class="section-title">
                <h2>{{ trans('home.additional') }}</h2>
            </div>
            
            <div class="owl-carousel owl-theme best-sell">
                @foreach($best_sales_meals_cross as $meal)
                <div class="item">
                    <a href="{{ route('show_meal',$meal->id) }}">
                        <div class="product-card card">
                            <div class="card-img">
                                <img src="{{ url('uploads/meals/source') }}/{{ $meal->image }}" alt="">
                                <img src="{{ asset('Design1/images/icons/logo-icon.png') }}" class="creation" alt="">
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    <!-- End Create -->
    @endif
    @if($best_sales_meals_up != null && count($best_sales_meals_up) > 0)
    <!-- Start Create -->
    <section id="offers">
        <div class="container">
            <div class="section-title">
                <h2>{{ trans('home.Best Seller') }}</h2>
            </div>
            
            <div class="owl-carousel owl-theme best-sell">
                @foreach($best_sales_meals_up as $meal)
                <div class="item">
                    <a href="{{ route('show_meal',$meal->id) }}">
                        <div class="product-card card">
                            <div class="card-img">
                                <img src="{{ url('uploads/meals/source') }}/{{ $meal->image }}" alt="">
                                <img src="{{ asset('Design1/images/icons/logo-icon.png') }}" class="creation" alt="">
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    <!-- End Create -->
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