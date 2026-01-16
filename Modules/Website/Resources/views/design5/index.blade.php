@extends('website::layouts.'.$layout_view_name)

@section('meta')
    <meta name="robots" content="noindex">
    <meta name="description" content="{{ $configration->meta_desc }}"/>
    <meta name="keywords" content="{{ $configration->meta_key }}">
    <meta property="og:url" content="{{ url('/') }}"/>
    <meta property="og:type" content="article"/>
    <meta property="og:title" content="{{ $configration->name }}"/>
    <meta property="og:description" content="{{$configration->meta_desc}}"/>
    <meta property="og:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}"/>
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $configration->name }}">
    <meta name="twitter:description" content="{{$configration->meta_desc}}">
    <meta name="twitter:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}">
    <link rel="canonical" href="{{url('/')}}"/>
@endsection

@section('title')
    {{ trans('home.home') }}
@endsection

@section('content')


    <!-- Start Banner ============================================= -->
    <section class="banner_wrapper_img">
        <img src="{{ asset('public/uploads/configuration/source') }}/{{ $configration->home_image }}" alt="banner image" class="w-100">

    </section>
    <!-- End Banner -->
    @if($ads != null && count($ads) > 0)

    <!-- Start Offers ============================================= -->
    <section class="offers_section tb-space">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h2 class="section_title">
                        {{trans('home.ads')}}
                    </h2>
                </div>
                <div class="col-12">
                    <div class="owl-carousel owl-theme offers-owl mt-4">
                        @foreach($ads as $ad)
                        <div class="item">
                            @if($ad->meal_id != null && $ad->meal_id != ' ' )
                            <a href="{{ route('show_meal',$ad->meal_id) }}">
                            @else
                            <a href="{{ route('menu') }}">
                            
                            @endif
                                <div class="offer_item">
                                    <div class="badge_logo">
                                        <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}" alt="">
                                    </div>
                                    <div>
                                     <img src="{{ url('uploads/ads/source') }}/{{$ad->image}}" class="offer_img" alt="">
                                    </div>
                                    <!--<div class="meal_caption"> -->
                                    <!--    <a href="#">  Small petal shoulder board tray  </a>-->
                                   
                                    <!--    <div>-->
                                    <!--     300.00 EGP                                   -->
                                    <!--     </div>-->
                                        
                                    <!--</div>-->
                                </div>

                            </a>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Offers -->
    @endif
    @if($best_sales_meals != null && count($best_sales_meals) > 0)

    <!-- Start Meals ============================================= -->
    <section class="meals_section tb-space">
        <div class="container">
            <div class="row">
                <div class="col-12 d-flex justify-content-between mb-3">
                    <h2 class="section_title">
                        {{trans('home.Best Seller')}}
                    </h2>
                    <a href="{{route('menu')}}" class="view_more">{{trans('home.View more')}}</a>
                </div>
                @foreach($best_sales_meals as $meal)
                <div class="col-lg-4 col-sm-6">
                    <div class="item d-flex h-100">
                        <div class="card product_card">
                            <a href="{{ route('show_meal',$meal->id) }}">
                                <div class="card-img">
                                    @if($meal->image)
                                        <img src="{{ url('uploads/meals/source') }}/{{ (App::getLocale() == 'en')?$meal->best_sales_image_en:$meal->best_sales_image_ar }}" alt="">
                                    @else
                                        <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}" alt="">
                                    @endif 
                                </div>
                            </a>
                            <div class="card-body ">
                                <h5 class="product_name"> {{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }} </h5>
                                <p class="product_desc">
                                    {{ (App::getLocale() == 'en')?$meal->description_en:$meal->description_ar }}
                                </p>
                                <div class=" d-flex justify-content-between">
                                    <div class="product_price">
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
                                        
                                    </div>
                                    <div class="">
                                        <!--<button class="quantityBtn" data-bs-toggle="modal"-->
                                        <!--    data-bs-target="#mealDetailsModal-{{$meal->id}}">-->
                                        <!--    <i class="fa fa-plus" aria-hidden="true"></i>-->
                                        <!--</button>-->
                                        <a class="quantityBtn" href="{{ route('show_meal',$meal->id) }}" >
                                            <i class="fa fa-plus" aria-hidden="true"></i>
                                        </a>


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

@endsection




@section('script')

<script>
   
    

    let best_sales_meals = @json($best_sales_meals);
    
    let mealId;
    
    function changeprice(mealId, quan){
    let meal = best_sales_meals.find(m => m.id === mealId);
    if(meal){
        let price = meal.price;
        // let price = (meal.meal_price.discount_price > 0) 
        //     ? meal.meal_price.meal_discount_price 
        //     : meal.meal_price.meal_price;

        let new_price = quan * price;
        // $('#show_price').html(new_price);
         $('#show_price').val(new_price);

    }
}

$('#quantity').on('change', function(){
    let quan   = parseInt($(this).val()) || 1;
    $('#quantity').val(quan); // تحديث الـ input
    changeprice(mealId, quan);
});

$('.qty-minus').on('click', function(){
     mealId = $(this).data('mealid');
    let $input = $('.quantity[data-mealid="'+mealId+'"]');
    let qty = parseInt($input.val()) || 1;
     if(qty == 1){
          $input.closest(".num-block").find(".minus").addClass("dis");
    }

    if(qty > 1){
        qty = qty - 1;
        // $('#quantity').val(qty).trigger('change');
        $input.val(qty).trigger('change');


    }
   
});

$('.qty-plus').on('click', function(){
    mealId = $(this).data('mealid');
    // let qty = parseInt($('#quantity').val()) || 1;
    let $input = $('.quantity[data-mealid="'+mealId+'"]');
    let qty = parseInt($input.val()) || 1;

    if(qty < 10){
        qty = qty + 1;
        // $('#quantity').val(qty).trigger('change');
         $input.val(qty).trigger('change');
          $input.closest(".num-block").find(".minus").removeClass("dis");
    }
});

  
    
    
    
    
    
    
    
    
    
    

    // function changeprice(mealId){
    //     $('#quantity').on('change',function(){
    //     var quan = parseInt($(this).val());
        
    //     $('#quantity').val(quan); 


    //     let meal = best_sales_meals.find(m => m.id === mealId);


    //     console.log(mealId,quan , meal)
    //     var price = meal.price;
    //     // let price = (meal.meal_price.discount_price > 0) 
    //     //         ? meal.meal_price.meal_discount_price 
    //     //         : meal.meal_price.meal_price;

    //     var new_price = quan * price;
    //     // console.log(quan,price,new_price);
        
    //     $('#show_price').html(new_price);
    // });
        
    // }

    // $('.qty-minus').on('click',function(){
    //     var mealId = $(this).data('mealid');
    //     var qty = parseInt($('#quantity').val());
    //     // console.log(qty);
    //     if(qty > 1){
    //         $('#quantity').val((qty - 1));
    //         $('#quantity').trigger('change');
    //          changeprice(mealId);
    //         }
    //     });
    // $('.qty-plus').on('click',function(){
    //     var mealId = $(this).data('mealid');
    //     var qty = parseInt($('#quantity').val());
    //     // console.log(qty);
    //     if(qty <= 9){
    //         $('#quantity').val((qty + 1));
    //         $('#quantity').trigger('change');
    //     //  console.log(mealId);
    //          changeprice(mealId);
    //         // let quan = qty + 1;
            
    //         // let best_sales_meals = @json($best_sales_meals);
    //         // let meal = best_sales_meals.find(m => m.id === mealId);
    
    //         // // console.log(mealId,quan , meal)
    //         // var price = meal.price;
    //         // // let price = (meal.meal_price.discount_price > 0) 
    //         // //         ? meal.meal_price.meal_discount_price 
    //         // //         : meal.meal_price.meal_price;
    
    //         // var new_price = quan * price;
    //         // // console.log(quan,price,new_price);
    //         // $('#show_price').html(new_price);
    //     }
    // });
                
    
</script>
@endsection