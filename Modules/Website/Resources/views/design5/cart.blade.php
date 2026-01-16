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

    
        <!-- Start Breadcrumb 
    ============================================= -->
    <div class="breadcrumb-area ">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <ul class="breadcrumb w-100 d-flex">
                        <li><a href="{{url('/')}}">{{trans('home.Home')}}</a></li>
                        <li class="active">{{trans('home.Cart')}}
                        </li>
                    </ul>
                   
                </div>
                   <div class="col-lg-6">
    
                   </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumb -->
    <!-- Cart page   ============================================= -->
    <section class="cart_page py-70">
        <div class="container">
            <div class="row">
                @if($cart != null && $cart != '' && $cart->getCartMeals != null && count($cart->getCartMeals) > 0)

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
                                <div class="item_data d-sm-flex  mb-md-0 mb-3">
                                    <button class="btn mt-5 delete-item" data-itemid="{{ $cart_meal->id }}" data-cartid="{{ $cart->id }}" type="button" ><i class="fa fa-trash" aria-hidden="true"></i></button>
                                    <a href="{{ route('show_meal',$cart_meal->meal_id) }}">
                                        @if($cart_meal->getMeal->image)
                                            <img src="{{ url('uploads/meals/source') }}/{{ $cart_meal->getMeal->image }}" alt="...">
                                        @else
                                            <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}" alt="">
                                        @endif
                                    </a>
                                    <div class="mt-3">
                                        <h2 class="mb-2"><a href="{{ route('show_meal',$cart_meal->meal_id) }}">{{(App::getLocale() == 'en')?$cart_meal->meal_title_en:$cart_meal->meal_title_ar}}</a></h2>
                                        <p>    @if($cart_meal->getCartMealChoices != null && count($cart_meal->getCartMealChoices) > 0)
                                                    @foreach($cart_meal->getCartMealChoices as $cart_meal_choice)
                                                    <span>{{ (App::getLocale() == 'en')?$cart_meal_choice->sub_choice_title_en:$cart_meal_choice->sub_choice_title_ar }}</span>
                                                    @endforeach
                                                @endif </p>
                                        <p>
                                            @if($cart_meal->size_id != null && $cart_meal->size_id != ' ' )
                                            <td class="product-price"><span class="amount">{{ (App::getLocale() == 'en')?$cart_meal->getMealSize->getSize->title_en :$cart_meal->getMealSize->getSize->title_ar }}</span></td>
                                            @else
                                            <td>-</td>
                                            @endif
                                        </p>        
                                    </div>

                                </div>
                            </div>
                            <div class="col-md-3 col-6 d-flex align-items-center cart_item_qty justify-content-center">
                                <div class="num-block">
                                    <div class="num-in d-flex">
                                        <button type="button" class="qty-minus minus  d-flex justify-content-center align-items-center" data-itemid="{{ $cart_meal->id }}" data-cartid="{{ $cart->id }}">
                                            <i class="fas fa-minus"></i>
                                        </button>
                                        <input value="{{$cart_meal->quantity}}" />
                                        <button type="button" class="qty-plus plus  d-flex justify-content-center align-items-center" data-itemid="{{ $cart_meal->id }}" data-cartid="{{ $cart->id }}">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div
                                class="col-md-2 col-6 d-flex align-items-center cart_item_price justify-content-center">
                               {{ $cart_meal->total_price }}
                                                  
                                
                            </div>
                        </div>
                        @endforeach
                    </div>
                    
                </div>
                <div class="col-lg-3 px-8 mt-lg-0 mt-4">
                   
                    <div class="order_sammary">

                        <div class="d-flex justify-content-between  mb-3">
                            <div>{{trans('home.primary_price')}}:</div>
                            <div>{{ $cart->primary_price }} {{ __('home.EGP') }}</div>
                        </div>
                        <!--<div class="d-flex justify-content-between  mb-3">-->
                        <!--    <div>{{trans('home.delivery_cost')}} :</div>-->
                        <!--    <div>{{ $cart->delivery_cost }} {{ __('home.EGP') }}</div>-->
                        <!--</div>-->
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
                        <div class="d-flex justify-content-between mb-3 ">
                            <div>{{trans('home.vat_cost')}} :</div>
                            <div>{{ $cart->vat_cost }} {{ __('home.EGP') }}</div>
                        </div>
                        <div class="d-flex justify-content-between  mb-3">
                            <div>{{trans('home.service_charge_cost')}} :</div>
                            <div>{{ $cart->service_charge_cost }} {{ __('home.EGP') }}</div>
                        </div>
                        @if($cart->coupon_cost != null && $cart->coupon_cost != '' && $cart->coupon_cost > 0)
                        <div class="d-flex justify-content-between  mb-3">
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
                        
                        <div class="d-flex justify-content-between  total_price_sammary">

                            <div class="item_type">
                                {{trans('home.total_price')}}
                                <span>{{ __('home.including_vat') }}</span>
                            </div>
                            @if(($cart->coupon_cost != null && $cart->coupon_cost != '' && $cart->coupon_cost > 0) || ($cart->offer_discount != null && $cart->offer_discount != '' && $cart->offer_discount > 0))
                            <div class="item_value">{{ $cart->net_price }} {{ __('home.EGP') }}</div>
                            @else
                            <div class="item_value">{{ $cart->total_price }} {{ __('home.EGP') }}</div>
                            @endif
                        </div>
                    </div>
                    @if($package->coupons_status == 1)
                        @if(Auth::check() && !($cart->coupon != null && $cart->coupon != ''))
                        
                        @if($publish_coupons != null && count($publish_coupons) > 0)
                        <div class="mt-3">
                            <p>{{ trans('home.try_use_coupon_get_discount') }}</p>
                            @foreach($publish_coupons as $publish_coupon)
                            <button type="button" class="btn main_outline_btn mb-2 w-auto try-coupon">{{ $publish_coupon }}</button>
                            @endforeach
                        </div>
                        @endif
                        <div class="coupon-all">
                            <div class="coupon">
                                <form class="d-flex" method="POST" action="{{ route('cartCouponApply') }}">
                                    @csrf
                                    <input type="hidden" value="{{ $cart->id }}" name="cart_id" />
                                    <div class="d-flex mt-3 w-100">
                                        <input class="form-control  input-text restorant_input select_modal" name="promo_code" id="promo_code" type="text" placeholder="{{ trans('home.promo_code') }}">
                                        <button class="btn main_btn btn_select_modal" type="submit">{{ __('home.apply') }}</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        @endif
                    @endif
                    <a href="{{route('menu')}}" class="btn main_outline_btn mt-3">{{trans('home.Add More Items +')}}</a>
                    
                    @if ($branch != null && $branch != ' ')
                        @if($branch->availability)
                            @if($cart->total_price >= $setting->minimum_charge)
                            <a href="{{route('checkout')}}" class="btn main_btn mt-3">{{trans('home.Checkout')}}</a>
                            @else
                            <p class="mt-3">{{ trans('home.order_minimum_charge') }} {{ $setting->minimum_charge }}</p>
                            @endif
                        @else
                            <p class="mt-3">({{ App::getLocale() == 'en' ? $branch->title_en : $branch->title_ar }} : {{ $branch->availability_msg }})</p>
                        @endif
                    @else
                        <p class="mt-3">{{ trans('home.branch_not_found') }}</p>
                    @endif
                
                </div>
                
                @else
                <div class="col-md-12">
                    <img src="{{ url('Design1/images/empty_cart.png') }}" width="100%"/>    
                    
                </div>
                
                @endif
            </div>
        </div>
    </section>
    <!-- End Cart page -->
@if($package->cross_selling_status == 1)
    @if($best_sales_meals_cross != null && count($best_sales_meals_cross) > 0)

    <!-- Start Meals ============================================= -->
    <section class="meals_section tb-space">
        <div class="container">
            <div class="row">
                <div class="col-12 d-flex justify-content-between mb-3">
                    <h2 class="section_title">
                        {{trans('home.Additional')}}
                    </h2>
                    <a href="{{route('menu')}}" class="view_more">{{trans('home.View more')}}</a>
                </div>
                @foreach($best_sales_meals_cross as $meal)
                <div class="col-md-4">
                    <div class="item">
                        <div class="card product_card">
                            <a href="{{ route('show_meal',$meal->id) }}">
                                <div class="card-img">
                                    <img src="{{ url('uploads/meals/source') }}/{{ $meal->image }}" alt="">
                                </div>
                            </a>
                            <div class="card-body ">
                                <h5 class="product_name"> {{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }} </h5>
                                <p class="product_desc">
                                    {{ (App::getLocale() == 'en')?$meal->description_en:$meal->description_ar }}
                                </p>
                                <div class=" d-flex justify-content-between">
                                    <div class="product_price">
                                        @php
                                            $meal_price = $meal->meal_price;
                                        @endphp
                                        
                                        <div class="price_box mt-3">
                                            @if($meal_price['discount_price'] > 0)
                                            <h2 class=" current_price"> {{ $meal_price['meal_discount_price'] }} <del>{{ $meal_price['meal_price'] }}</del> {{ trans('home.EGP') }}</h2>
                                            @else
                                            <h2 class=" current_price">{{ $meal_price['meal_price'] }} {{ trans('home.EGP') }}</h2>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="">
                                        
                                        @if(!empty(\Cookie::get('branch_id')))
                                        <button class="quantityBtn add_to_cart" data-mealid="{{ $meal->id }}" data-branchid="{{ ((\Cookie::get('branch_id') !== null)?\Cookie::get('branch_id'):(($branches != null && count($branches) == 1)?$branches[0]->id:'')) }}">
                                            <i class="fa fa-plus" aria-hidden="true"></i>
                                        </button>
                                        @else
                                        <p>{{trans('home.must choose branch First')}}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    <!-- End Meals -->
    @endif
    @if($best_sales_meals_up != null && count($best_sales_meals_up) > 0)

    <!-- Start Meals ============================================= -->
    <section class="meals_section tb-space">
        <div class="container">
            <div class="row">
                <div class="col-12 d-flex justify-content-between mb-3">
                    <h2 class="section_title">
                        {{trans('home.Other Seller')}}
                    </h2>
                    <a href="{{route('menu')}}" class="view_more">{{trans('home.View more')}}</a>
                </div>
                @foreach($best_sales_meals_up as $meal)
                <div class="col-md-4">
                    <div class="item">
                        <div class="card product_card">
                            <a href="{{ route('show_meal',$meal->id) }}">
                                <div class="card-img">
                                    <img src="{{ url('uploads/meals/source') }}/{{ $meal->image }}" alt="">
                                </div>
                            </a>
                            <div class="card-body ">
                                <h5 class="product_name"> {{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }} </h5>
                                <p class="product_desc">
                                    {{ (App::getLocale() == 'en')?$meal->description_en:$meal->description_ar }}
                                </p>
                                <div class=" d-flex justify-content-between">
                                    <div class="product_price">
                                        @php
                                            $meal_price = $meal->meal_price;
                                        @endphp
                                        
                                        <div class="price_box mt-3">
                                            @if($meal_price['discount_price'] > 0)
                                            <h2 class=" current_price"> {{ $meal_price['meal_discount_price'] }} <del>{{ $meal_price['meal_price'] }}</del> {{ trans('home.EGP') }}</h2>
                                            @else
                                            <h2 class=" current_price">{{ $meal_price['meal_price'] }} {{ trans('home.EGP') }}</h2>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="">
                                        @if(!empty(\Cookie::get('branch_id')))
                                        <button class="quantityBtn add_to_cart" data-mealid="{{ $meal->id }}" data-branchid="{{ ((\Cookie::get('branch_id') !== null)?\Cookie::get('branch_id'):(($branches != null && count($branches) == 1)?$branches[0]->id:'')) }}">
                                            <i class="fa fa-plus" aria-hidden="true"></i>
                                        </button>
                                        @else
                                        <p>{{trans('home.must choose branch First')}}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
                
            </div>
        </div>
    </section>
    <!-- End Meals -->
    @endif
    
    @if($best_sales_meals_up != null && count($best_sales_meals_up) > 0 && $best_sales_meals_cross != null && count($best_sales_meals_cross) > 0)
    <!-- Modal -->
    <div class="modal fade restorant_modal" id="meal_modal" tabindex="-1" aria-labelledby="meal_modal_label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow">
                <div class="meal-data" id="meal_details">
                    
                </div>
                
                <div class="modal-footer">
                    @if($branch != null && $branch != '' && $branch->availability)
                    <button type="button" class="btn main_btn" id="add_to_cart_btn">{{ trans('home.add_to_cart') }}</button>
                    @else
                    <p class="w-100 text-center">({{ App::getLocale() == 'en' ? $branch->title_en : $branch->title_ar }} : {{ $branch->availability_msg }})</p>
                    @endif
                </div>
                
            </div>
        </div>
    </div>
    
    <!-- Modal -->
    <div class="modal fade restorant_modal" id="msg_modal" tabindex="-1" aria-labelledby="msg_modal_label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow">
                <div class="meal-data" id="msg_details">
                    
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn main_btn" data-bs-dismiss="modal">{{ trans('home.ok') }}</button>
                </div>
            </div>
        </div>
    </div>
    @endif

@endif

    
@endsection

@section('script')

<script>
    $('.try-coupon').on('click',function(){
        var code = $(this).html();
        $('#promo_code').val(code);
    });
    
    $('.delete-item').on('click',function(){
        console.log('ggggggggggggggg');
        var item_id = $(this).data('itemid');
        var cart_id = $(this).data('cartid');
        console.log(item_id , cart_id);
        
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
        console.log(quantity);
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
    
    $('#add_to_cart_btn').on('click',function(){
        var form = $('#add_to_cart_from');
        var form_action = form.attr('action');
        var form_data = form.serialize();
        
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            }
        });
        $.ajax({
            url:form_action,
            type:'POST',
            data:form_data,
            success:function(data)
            {
                if(data.type == 'error'){
                    $('#meal_details #alert_msg').attr('style','display:block');
                    $('#meal_details #alert_msg .message').html(data.message);
                }else{
                    $('#meal_details #alert_msg').attr('style','display:none');
                    $('#meal_modal').modal('hide');
                    $('#msg_details').html('<h5>'+data.message+'</h5>');
                    $('#msg_modal').modal('show');
                        
                    $('#cart_total_price_show').html(data.cart_total_price+' {{ trans('home.EGP') }}');
                    $('.cart_items_count_show').html(data.cart_item_count);
                    
                }
                console.log(data);
            }
        });
    });
    
    $('.add_to_cart').on('click',function(){
        var meal_id = $(this).data('mealid');
        var branch_id = $(this).data('branchid');
        if(branch_id != null && branch_id != ''){
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                }
            });
            $.ajax({
                url:"{{ route('getMealDetails') }}",
                type:'post',
                data:{meal_id:meal_id,branch_id:branch_id},
                success:function(data)
                {
                    $('#meal_details').html(data.html);
                    $('#meal_modal').modal('show');
                }
            });
        }else{
            $('#branch_id').select2('focus');
            $('#branch_id').select2('open');
        }
    });
    
</script>
@endsection