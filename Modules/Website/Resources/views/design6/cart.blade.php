@extends('website::layouts.'.$layout_view_name)

@section('meta')
<meta name="robots" content="noindex">
<meta name="description" content="{{ $configration->meta_desc }}" />
<meta name="keywords" content="{{ $configration->meta_key }}">
<meta property="og:url" content="{{ route('cart') }}" />
<meta property="og:type" content="article" />
<meta property="og:title" content="{{ $configration->name }}" />
<meta property="og:description" content="{{$configration->meta_desc}}" />
<meta property="og:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}" />
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $configration->name }}">
<meta name="twitter:description" content="{{$configration->meta_desc}}">
<meta name="twitter:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}">
<link rel="canonical" href="{{route('cart')}}" />
@endsection

@section('title')
{{ trans('home.cart') }}
@endsection

@section('content')
<main>
    <section>
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    @include(('website::'.$layout_view_name.'.components.change_branches'))
                </div>
                <div class="col-12">
                    <h2 class="section-title mb-5">{{trans('home.cart')}} {{$cart_item_count}}</h2>
                </div>
                @if($cart != null && $cart != '' && $cart->getCartMeals != null && count($cart->getCartMeals) > 0)

                <div class="col-lg-9">

                    <div class="cart-box ">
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
                                        {{--
                                        <button type="button" class="qty-minus minus  d-flex justify-content-center align-items-center" data-itemid="{{ $cart_meal->id }}" data-cartid="{{ $cart->id }}">
                                            <i class="fas fa-minus"></i>
                                        </button>
                                        <input value="{{$cart_meal->quantity}}" />
                                        <button type="button" class="qty-plus plus  d-flex justify-content-center align-items-center" data-itemid="{{ $cart_meal->id }}" data-cartid="{{ $cart->id }}">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                        --}}
                                        <span class="d-flex justify-content-center align-items-center minus" data-itemid="{{ $cart_meal->id }}" data-cartid="{{ $cart->id }}">
                                            <i class="fas fa-minus"></i>
                                        </span>
                                        <input type="text" class="in-num" class="count item_quantity" name="qty" value="{{ $cart_meal->quantity }}" readonly="">
                                        <span class="d-flex justify-content-center align-items-center plus" data-itemid="{{ $cart_meal->id }}" data-cartid="{{ $cart->id }}">
                                            <i class="fas fa-plus"></i>
                                        </span>

                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2 col-6 d-flex  cart_item_delete justify-content-center">
                                <button class="btn delete-item" data-itemid="{{ $cart_meal->id }}" data-cartid="{{ $cart->id }}" type="button">
                                    <img src="{{ asset('public/Design6/images/ic_delete.png') }}" />
                                </button>
                            </div>
                        </div>
                        <hr>
                        @endforeach
                    </div>
                </div>
                

                <div class="col-lg-3">
                    @if($package->coupons_status == 1)
                        @if(Auth::check() && !($cart->coupon != null && $cart->coupon != ''))
                        <div class="side-card">
                            <h6>{{trans('home.coupon')}}</h6>
                            
                            @if($publish_coupons != null && count($publish_coupons) > 0)
                            <div class="mt-3">
                                <p>{{ trans('home.try_use_coupon_get_discount') }}</p>
                                @foreach($publish_coupons as $publish_coupon)
                                <button type="button" class="btn btn-outline-dark mb-2 w-auto try-coupon">{{ $publish_coupon }}</button>
                                @endforeach
                            </div>
                            @endif
                            <div class="address-box">
    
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


                    <div class="side-card">
                        <h6>{{trans('home.Price')}}</h6>


                        <div class="mb-3">
                            <span class="bold">{{trans('home.primary_price')}}:</span>
                            <span class="float-end bold">{{ $cart->primary_price }} {{ __('home.EGP') }}</span>
                        </div>


                        @if($cart->order_type == "delivery")
                        <div class="mb-3">
                            <span class="bold">{{trans('home.delivery_cost')}} :</span>
                            <span class="float-end bold">+ {{ $cart->delivery_cost }} {{ __('home.EGP') }}</span>
                        </div>
                        @else
                        <div class="mb-3">
                            <span class="bold">{{trans('home.pickup')}} :</span>
                            <span class="float-end bold">{{ __('home.pickup from branch') }}</span>
                        </div>
                        @endif
                        <div class="mb-3 ">
                            <span class="bold">{{trans('home.vat_cost')}} :</span>
                            <span class="float-end bold">+ {{ $cart->vat_cost }} {{ __('home.EGP') }}</span>
                        </div>
                        <div class="mb-3">
                            <span class="bold">{{trans('home.service_charge_cost')}} :</span>
                            <span class="float-end bold">+ {{ $cart->service_charge_cost }} {{ __('home.EGP') }}</span>
                        </div>
                        @if($cart->coupon_cost != null && $cart->coupon_cost != '' && $cart->coupon_cost > 0)
                        <div class="mb-3">
                            <span class="bold">{{trans('home.coupon_cost')}} :</span>
                            <span class="float-end bold">- {{ $cart->coupon_cost }} {{ __('home.EGP') }}</span>
                        </div>
                        @endif
                        @if($cart->offer_discount != null && $cart->offer_discount != '' && $cart->offer_discount > 0)
                        <div class="mb-3">
                            <span class="bold">{{trans('home.offer_discount')}} :</span>
                            <span class="float-end bold">- {{ $cart->offer_discount }} {{ __('home.EGP') }}</span>
                        </div>
                        @endif

                        <div class="d-flex justify-content-between  total_price_sammary">

                            <span class="bold">
                                {{trans('home.total_price')}} 
                            </span>

                            @if(($cart->coupon_cost != null && $cart->coupon_cost != '' && $cart->coupon_cost > 0) ||
                            ($cart->offer_discount != null && $cart->offer_discount != '' && $cart->offer_discount > 0))
                            <span class="float-end bold">{{ $cart->net_price }} {{ __('home.EGP') }}</span>
                            @else
                            <span class="float-end bold">{{ $cart->total_price }} {{ __('home.EGP') }}</span>
                            @endif
                            
                        </div>
                        <p>{{ __('home.including_vat') }}</p>
                    </div>



                    @if ($branch != null && $branch != ' ')
                        @if($branch->availability)
                            @if($cart->total_price >= $setting->minimum_charge)
                            <a href="{{route('checkout')}}" class="btn main-btn mt-4 w-100">{{trans('home.Checkout')}}</a>
                            @else
                            <p class="mt-3">{{ trans('home.order_minimum_charge') }} {{ $setting->minimum_charge }}</p>
                            @endif
                        @else
                        <p class="mt-3">({{ App::getLocale() == 'en' ? $branch->title_en : $branch->title_ar }} : {{
                            $branch->availability_msg }})</p>
                        @endif
                    @else
                    <p class="mt-3">{{ trans('home.branch_not_found') }}</p>
                    @endif
                </div>
                @else
                <div class="col-md-12 m-auto">
                    <img src="{{ url('Design1/images/empty_cart.png') }}" width="50%" />
                </div>
                @endif
            </div>
        </div>
    </section>
    
    @if($package->cross_selling_status == 1)
        
        @if($best_sales_meals_cross != null && count($best_sales_meals_cross) > 0)
        <section class=" py-5">
          <div class="container">
            <div class="row">
              <div class="col-12">
                <h3 class="khan_title text-center mb-5 wow fadeInUp " data-wow-delay="0.2s"
              style="visibility: visible; animation-delay: 0.2s; animation-name: fadeInUp;">{{trans('home.Additional')}}</h3>
              </div>
            </div>
            <div class="row g-4 justify-content-center">
            @foreach($best_sales_meals_cross as $meal)  
              <!-- Card -->
              <div class="col-md-3 col-sm-6 wow fadeInUp mt-10" data-wow-delay="0.2s" style="visibility: visible; animation-delay: 0.2s; animation-name: fadeInUp;">
                <div class="food-card">
                  <img src="{{ url('uploads/meals/source') }}/{{ $meal->image }}" class="food-img">
                  <h6 class="food-title">{{ (App::getLocale() =='en')?$meal->title_en:$meal->title_ar }}</h6>
                  <p class="food-desc">{{ (App::getLocale() =='en')?$meal->description_en:$meal->description_ar }}</p>
                  <div class="food-footer">
                    
                    @php
                        $meal_price = $meal->meal_price;
                    @endphp
                    @if($meal_price['discount_price'] > 0)
                    <span class="price"> {{ $meal_price['meal_discount_price'] }} <del>{{$meal_price['meal_price'] }}</del> {{ trans('home.EGP') }}</span>
                    @else
                    <span class="price">{{ $meal_price['meal_price'] }} {{ trans('home.EGP')}}</span>
                    @endif
                    @if(!empty(\Cookie::get('branch_id')) && $branch != null && $branch != ' ')
                                                
                        <button class="btn main-btn btn-cart quantityBtn addToCart" data-mealid="{{ $meal->id }}" data-branchid="{{ ((\Cookie::get('branch_id') !== null)?\Cookie::get('branch_id'):(($branches != null && count($branches) == 1)?$branches[0]->id:'')) }}">
                             {{ trans('home.add to cart') }}
                        </button>
                    @else
                        <p class="mb-0 fz-16">{{ trans('home.must_choose_branch_first') }}</p>
                    @endif
                    
                  </div>
                </div>
              </div>
            @endforeach  
            
            </div>
          </div>
    
    
        </section>
        @endif
        
        @if($best_sales_meals_up != null && count($best_sales_meals_up) > 0)
        <section class=" py-5">
          <div class="container">
            <div class="row">
              <div class="col-12">
                <h3 class="khan_title text-center mb-5 wow fadeInUp " data-wow-delay="0.2s"
              style="visibility: visible; animation-delay: 0.2s; animation-name: fadeInUp;">{{trans('home.Other Seller')}}</h3>
              </div>
            </div>
            <div class="row g-4 justify-content-center">
            @foreach($best_sales_meals_up as $meal)
              <!-- Card -->
              <div class="col-md-3 col-sm-6 wow fadeInUp mt-10" data-wow-delay="0.2s" style="visibility: visible; animation-delay: 0.2s; animation-name: fadeInUp;">
                <div class="food-card">
                  <img src="{{ url('uploads/meals/source') }}/{{ $meal->image }}" class="food-img">
                  <h6 class="food-title">{{ (App::getLocale() =='en')?$meal->title_en:$meal->title_ar }}</h6>
                  <p class="food-desc">{{ (App::getLocale() =='en')?$meal->description_en:$meal->description_ar }}</p>
                  <div class="food-footer">
                    
                    @php
                        $meal_price = $meal->meal_price;
                    @endphp
                    @if($meal_price['discount_price'] > 0)
                    <span class="price"> {{ $meal_price['meal_discount_price'] }} <del>{{$meal_price['meal_price'] }}</del> {{ trans('home.EGP') }}</span>
                    @else
                    <span class="price">{{ $meal_price['meal_price'] }} {{ trans('home.EGP')}}</span>
                    @endif
                    @if(!empty(\Cookie::get('branch_id')) && $branch != null && $branch != ' ')
                                                
                        <button class="btn main-btn btn-cart quantityBtn addToCart" data-mealid="{{ $meal->id }}" data-branchid="{{ ((\Cookie::get('branch_id') !== null)?\Cookie::get('branch_id'):(($branches != null && count($branches) == 1)?$branches[0]->id:'')) }}">
                             {{ trans('home.add to cart') }}
                        </button>
                    @else
                        <p class="mb-0 fz-16">{{ trans('home.must_choose_branch_first') }}</p>
                    @endif
                    
                  </div>
                </div>
              </div>
            @endforeach  
            
            </div>
          </div>
    
    
        </section>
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

</main>



@endsection

@section('script')

<script>
    $('.try-coupon').on('click',function(){
        var code = $(this).html();
        $('#promo_code').val(code);
    });
    
    $('.delete-item').on('click', function () {
        var item_id = $(this).data('itemid');
        var cart_id = $(this).data('cartid');
        console.log(item_id, cart_id);

        $('.preloader').removeClass('preloader-deactivate');

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            }
        });
        $.ajax({
            url: "{{ route('cartDeleteItem') }}",
            type: 'POST',
            data: { item_id: item_id, cart_id: cart_id },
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
                data: { new_quantity: new_quantity, item_id: item_id, cart_id: cart_id },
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
        console.log(quantity);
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
                data: { new_quantity: new_quantity, item_id: item_id, cart_id: cart_id },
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

<script>

    $('#add_to_cart_btn').on('click', function () {
        var form = $('#add_to_cart_from');
        var form_action = form.attr('action');
        var form_data = form.serialize();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            }
        });
        $.ajax({
            url: form_action,
            type: 'POST',
            data: form_data,
            success: function (data) {
                if (data.type == 'error') {
                    $('#meal_details #alert_msg').attr('style', 'display:block');
                    $('#meal_details #alert_msg .message').html(data.message);
                } else {
                    $('#meal_details #alert_msg').attr('style', 'display:none');
                    $('#meal_modal').modal('hide');
                    $('#msg_details').html('<h5>' + data.message + '</h5>');
                    $('#msg_modal').modal('show');

                    $('#cart_total_price_show').html(data.cart_total_price + ' {{ trans('home.EGP') }}');
                    $('.cart_items_count_show').html(data.cart_item_count);

                }
                console.log(data);
            }
        });
    });

    $('.addToCart').on('click', function () {
        var meal_id = $(this).data('mealid');
        var branch_id = $(this).data('branchid');
        if (branch_id != null && branch_id != '') {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                }
            });
            $.ajax({
                url: "{{ route('getMealDetails') }}",
                type: 'post',
                data: { meal_id: meal_id, branch_id: branch_id },
                success: function (data) {
                    $('#meal_details').html(data.html);
                    $('#meal_modal').modal('show');
                }
            });
        } else {
            $('#branch_id').select2('focus');
            $('#branch_id').select2('open');
        }
    });

</script>
@endsection