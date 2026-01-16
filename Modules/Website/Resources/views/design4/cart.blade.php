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

    <!-- breadcrumbs area start -->
    <div class="breadcrumbs_aree breadcrumbs_bg mb-110" data-bgimg="img/others/breadcrumbs-bg.png">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumbs_text">
                        <h1>{{trans('home.Cart')}}</h1>
                        <ul>
                            <li><a href="{{url('/')}}">{{trans('home.Home')}}</a></li>
                            <li> // {{trans('home.Cart')}}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <!-- breadcrumbs area end -->
    <div class="cart-area">
        <div class="container">
            <div class="row">
                
                <div class="col-">
                    <div class="head-logo">
                        <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->logo }}" alt="">
                    </div>
                            
                </div>
                
                
                @if($cart != null && $cart != '' && $cart->getCartMeals != null && count($cart->getCartMeals) > 0)
                <div class="col-12">
                        <div class="table-content table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th class="product_remove">{{trans('home.remove')}}</th>
                                        <th class="product-thumbnail">{{trans('home.images')}}</th>
                                        <th class="cart-product-name">{{trans('home.Product')}}</th>
                                        <th class="product-price">{{trans('home.Size')}}</th>
                                        <th class="product-quantity">{{trans('home.Quantity')}}</th>
                                        <th class="product-quantity">{{trans('home.choices')}}</th>
                                        <th class="product-subtotal">{{trans('home.Total')}}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($cart->getCartMeals as $cart_meal)

                                    <tr>
                                        <td class="product_remove">
                                            <button class="btn btn-danger mt-5 delete-item" data-itemid="{{ $cart_meal->id }}" data-cartid="{{ $cart->id }}" type="button" ><i class="fa fa-trash" aria-hidden="true"></i></button>

                                        </td>
                                        <td class="product-thumbnail">
                                            <a href="{{ route('show_meal',$cart_meal->meal_id) }}">
                                                @if($cart_meal->getMeal->image)
                                                 <img src="{{ url('uploads/meals/source') }}/{{ $cart_meal->getMeal->image }}" alt="...">

                                                @else
                                                    <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}"  alt="">
                                                @endif 

                                            </a>
                                        </td>
                                        <td class="product-name"><a href="{{ route('show_meal',$cart_meal->meal_id) }}">{{(App::getLocale() == 'en')?$cart_meal->meal_title_en:$cart_meal->meal_title_ar}}</a>
                                        </td>
                                        @if($cart_meal->size_id != null && $cart_meal->size_id != ' ' )
                                        <td class="product-price"><span class="amount">{{ (App::getLocale() == 'en')?$cart_meal->getMealSize->getSize->title_en :$cart_meal->getMealSize->getSize->title_ar }}</span></td>
                                        @else
                                        <td>-</td>
                                        @endif
                                        <td class="product_pro_button quantity">

                                                <button type="button" class="minus" data-itemid="{{ $cart_meal->id }}" data-cartid="{{ $cart->id }}">-</button>
                                                <input value="{{ $cart_meal->quantity }}" >
                                                <button type="button" class="plus" data-itemid="{{ $cart_meal->id }}" data-cartid="{{ $cart->id }}">+</button>
                                        </td>
                                        <td>
                                            @if($cart_meal->getCartMealChoices != null && count($cart_meal->getCartMealChoices) > 0)
                                                    @foreach($cart_meal->getCartMealChoices as $cart_meal_choice)
                                                    <span>{{ (App::getLocale() == 'en')?$cart_meal_choice->sub_choice_title_en:$cart_meal_choice->sub_choice_title_ar }}</span>
                                                    @endforeach
                                                @endif
                                        </td>
                                        <td class="product-subtotal"><span class="amount">{{ $cart_meal->total_price }}</span></td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @if($package->coupons_status == 1)
                            @if(Auth::check() && !($cart->coupon != null && $cart->coupon != ''))
    
                            <div class="row">
                                <div class="col-12">
                                    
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
                                                <input class="form-control me-2 input-text" name="promo_code" id="promo_code" type="text" placeholder="{{ trans('home.promo_code') }}">
                                                <button class="btn sec-btn" type="submit">{{ __('home.apply') }}</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                        @endif
                        <div class="row">
                            <div class="col-md-5 ml-auto">
                                <div class="cart-page-total">
                                    <h2>{{trans('home.Cart totals')}}</h2>
                                    <ul>
                                        <li>{{trans('home.primary_price')}} <span>{{ $cart->primary_price }} {{ __('home.EGP') }}</span></li>
                                        @if($cart->order_type == "delivery")
                                        <li>{{trans('home.delivery_cost')}} <span>{{ $cart->delivery_cost }} {{ __('home.EGP') }}</span></li>
                                        @else
                                        <li>{{trans('home.pickup')}} <span>{{ __('home.pickup from branch') }}</span></li>
                                        @endif
                                        <li>{{trans('home.vat_cost')}} <span>{{ $cart->vat_cost }} {{ __('home.EGP') }}</span></li>
                                        <li>{{trans('home.service_charge_cost')}} <span>{{ $cart->service_charge_cost }} {{ __('home.EGP') }}</span></li>
                                        @if($cart->coupon_cost != null && $cart->coupon_cost != '' && $cart->coupon_cost > 0)
                                        <li>{{trans('home.coupon_cost')}} <span>{{ $cart->coupon_cost }} {{ __('home.EGP') }}</span></li>
                                        @endif
                                        @if($cart->offer_discount != null && $cart->offer_discount != '' && $cart->offer_discount > 0)
                                        <li>{{trans('home.offer_discount')}} <span>{{ $cart->offer_discount }} {{ __('home.EGP') }}</span></li>
                                        @endif
                                        <li>{{trans('home.total_price')}} {{ __('home.including_vat') }}
                                            @if(($cart->coupon_cost != null && $cart->coupon_cost != '' && $cart->coupon_cost > 0) || ($cart->offer_discount != null && $cart->offer_discount != '' && $cart->offer_discount > 0))
                                                <span>{{ $cart->net_price }} {{ __('home.EGP') }}</span>
                                            @else
                                                <span>{{ $cart->total_price }} {{ __('home.EGP') }}</span>
                                            @endif
                                        </li>
                                    </ul>
                                    
                                     @if ($branch != null && $branch != ' ')
                                        @if($branch->availability)
                                            @if($cart->total_price >= $setting->minimum_charge)
                                            <a href="{{route('checkout')}}">{{trans('home.Proceed to checkout')}}</a>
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
                            </div>
                        </div>
                </div>
                @else
                <div class="col-md-12">
                    <img src="{{ url('Design4/images/empty_cart.png') }}" width="100%"/>    
                    
                </div>
                @endif
            </div>
        </div>
    </div>
@if($package->cross_selling_status == 1)
      
    @if($best_sales_meals_up != null && count($best_sales_meals_up) > 0)

    <!-- product section start -->
    <div class="product_section mb-80 wow fadeInUp" data-wow-delay="0.1s" data-wow-duration="1.1s">
        <div class="container">
            <div class="section_title text-center mb-55">
                <h2>{{trans('home.Other Seller')}}</h2>
            </div>
            <div class="row product_slick slick_navigation slick__activation" data-slick='{
                "slidesToShow": 4,
                "slidesToScroll": 1,
                "arrows": true,
                "dots": false,
                "autoplay": false,
                "speed": 300,
                "infinite": true ,  
                "responsive":[ 
                  {"breakpoint":992, "settings": { "slidesToShow": 3 } }, 
                  {"breakpoint":768, "settings": { "slidesToShow": 2 } }, 
                  {"breakpoint":500, "settings": { "slidesToShow": 1 } }  
                 ]                                                     
            }'>
                @foreach($best_sales_meals_up as $meal)
                <div class="col-lg-3">
                    <article class="single_product">
                        <figure>
                            <div class="product_thumb">
                                <a href="{{ route('show_meal',$meal->id) }}"><img src="{{ url('uploads/meals/source') }}/{{ $meal->image }}" alt=""></a>
                                <div class="action_links">
                                    <ul class="d-flex justify-content-center">
                                        <li class="add_to_cart">
                                          
                                                    @if(!empty(\Cookie::get('branch_id')) && $branch != null && $branch != ' ')
                                                
                                                        <button class="quantityBtn add_to_cart" data-mealid="{{ $meal->id }}" data-branchid="{{ ((\Cookie::get('branch_id') !== null)?\Cookie::get('branch_id'):(($branches != null && count($branches) == 1)?$branches[0]->id:'')) }}">
                                                            <i class="pe-7s-shopbag" aria-hidden="true"></i>
                                                        </button>
                                                        @else
                                                        <p class="mb-0 fz-16">{{ trans('home.must_choose_branch_first') }}</p>
                                                        @endif
                                        </li>
                                        {{--<li class="wishlist"><a href="wishlist.html" title="Add to Wishlist"><span
                                                    class="pe-7s-like"></span></a></li>--}}
                                        <li class="quick_button"><a href="{{ route('show_meal',$meal->id) }}" title="Quick View" data-bs-toggle="modal"
                                                data-bs-target="#modal_box-{{$meal->id}}">
                                                <span class="pe-7s-look"></span></a></li>
                                    </ul>
                                </div>
                            </div>
                            <figcaption class="product_content text-center">
                                <h4><a href="{{ route('show_meal',$meal->id) }}">{{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}</a></h4>
                                <div class="price_box">
                                    <span class="current_price">{{$meal->price}}</span>
                                </div>
                            </figcaption>
                        </figure>
                    </article>
                </div>

                @endforeach
                
            </div>
        </div>
    </div>
    
    <!-- product section end -->
    
    <div class="modal fade restorant_modal" id="meal_modal" tabindex="-1" aria-labelledby="meal_modal_label" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content shadow">
                            <div class="meal-data" id="meal_details">
                                
                            </div>
                            
                            <div class="modal-footer">
                                @if($branch != null && $branch != '')
                                    @if($branch->availability)
                                    <button type="button" class="btn main_btn" id="add_to_cart_btn">{{ trans('home.add_to_cart') }}</button>
                                    @else
                                    <p class="w-100 text-center">({{ App::getLocale() == 'en' ? $branch->title_en : $branch->title_ar }} : {{ $branch->availability_msg }})</p>
                                    @endif
                                @else
                                <p class="w-100 text-center">{{ trans('home.must choose branch First') }}</p>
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