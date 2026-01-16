@extends('website::layouts.'.$layout_view_name)

@section('meta')
<meta name="robots" content="noindex">
<meta name="description" content="{{ $meal->description_en }} {{ $meal->description_ar }}" />
<meta name="keywords" content="{{ $meal->title_en }} {{ $meal->title_ar }}">
<meta property="og:url" content="{{ route('show_meal',$meal->id) }}" />
<meta property="og:type" content="article" />
<meta property="og:title" content="{{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}" />
<meta property="og:description"
    content="{{ (App::getLocale() == 'en')?$meal->description_en:$meal->description_ar }}" />
<meta property="og:image" content="{{ url('uploads/meals/source') }}/{{$meal->image}}" />
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}">
<meta name="twitter:description" content="{{ (App::getLocale() == 'en')?$meal->description_en:$meal->description_ar }}">
<meta name="twitter:image" content="{{ url('uploads/meals/source') }}/{{$meal->image}}">
<link rel="canonical" href="{{ route('show_meal',$meal->id) }}" />
@endsection

@section('title')
{{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}
@endsection

@section('content')

<!-- breadcrumbs area start -->
<div class="breadcrumbs_aree breadcrumbs_bg mb-100"
    data-bgimg="{{ asset('uploads/configuration/source') }}/{{ $configration->logo }}">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="breadcrumbs_text">
                    <h1>{{trans('home.meal_details')}}</h1>
                    <ul>
                        <li><a href="{{url('/')}}">{{trans('home.Home')}} </a></li>
                        <li> {{trans('home.meal_details')}}</li>
                    </ul>
                </div>
            </div>
              
        </div>
    </div>
</div>
<!-- breadcrumbs area end -->

<!-- single product section start-->
<div class="single_product_section mb-100">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-md-6">
                <div class="single_product_gallery">
                    <div class="product_gallery_inner d-flex">
                        <div class="product_gallery_main_img">
                            <div class="gallery_img_list">
                                    @if($meal->image)
                                        <img data-image="{{ url('uploads/meals/source') }}/{{$meal->image}}"
                                            src="{{ url('uploads/meals/source') }}/{{$meal->image}}" alt="">

                                    @else
                                        <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}"  alt="">
                                    @endif 
                            </div>
                        </div>
                        @if($meal->has_sizes == 0 && $meal->getMealSizes != null && count($meal->getMealSizes) > 0)

                        <div class="text-white fz-20 text-bold mb-3">
                                        @if($meal->meal_price['discount_price'] > 0)
                                    
                                        <h2 class=" current_price mb-0">{{ __('home.price') }} : {{ $meal->meal_price['meal_discount_price']
                                            }} <del>{{ $meal->meal_price['meal_price'] }}</del> {{ trans('home.EGP') }}</h2>
                                        @else
                                        <h2 class=" current_price mb-0">{{ __('home.price') }} : {{ $meal->meal_price['meal_price'] }} {{
                                            trans('home.EGP') }}</h2>
                                        @endif
                
                        </div>
                        @endif
                    </div>
                </div>
            </div>
                

            <form action="{{ route('addToCart') }}" id="add_to_cart_from1" method="POST">
                @csrf
                    <input type="hidden" value="{{ $meal->id }}" name="meal_id" />
                    <input type="hidden" value="1" name="quantity" />
                    <input type="hidden" value="{{ (\Cookie::get('order_type') !== null)?\Cookie::get('order_type'):'delivery' }}" name="order_type" id="order_type"  />
                    <input type="hidden" value="{{ ((\Cookie::get('branch_id') !== null)?\Cookie::get('branch_id'):(($branches != null && count($branches) == 1)?$branches[0]->id:'')) }}" name="branch_id" /> 
           

                <div class="col-lg-6 col-md-6">
                    <div class="product_details_sidebar">
                        <h2 class="product__title">{{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}</h2>



                        <p class="product_details_desc">{{ (App::getLocale() ==
                            'en')?$meal->description_en:$meal->description_ar }}
                        </p>

                        <div class="quantity">
                            <button class="qty-minus minuss dis d-flex justify-content-center align-items-center" type="button" data-mealid="{{ $meal->id }}">
                                <i class="fas fa-minus"></i></button>
                                    
                            <input type="number" class="form-control quantity in-num" value="1" min="1" max="10" name="quantity" id="quantity" data-mealid="{{ $meal->id }}" />
                                                                                    
                            <button class="qty-plus pluss d-flex justify-content-center align-items-center" type="button" data-mealid="{{ $meal->id }}">
                                                    <i class="fas fa-plus"></i></button>
                                                                                    
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 col-md-12">
                    
                    @if($meal->has_sizes == 1 && $meal->getMealSizes != null && count($meal->getMealSizes) > 0)
                    <div class="variant_list d-flex align-items-center">
                        <label>{{trans('home.Size :')}}</label>

                        @foreach($meal->getMealSizes as $key => $meal_size)

                        @php
                        $meal_size_price = $meal->getMealSizePrice($meal_size->size_id);
                        @endphp
                        @if($meal_size_price['discount_price'] > 0)
                        <input class="form-check-input meal_size"
                            data-sizeprice="{{ $meal_size_price['meal_size_discount_price'] }}" type="radio"
                            id="meal_size_{{ $meal_size->id }}" {{ ($key==0)?'checked':'' }} name="size_id"
                            value="{{ $meal_size->id }}">
                        <label class="form-check-label" for="meal_size_{{ $meal_size->id }}">
                            {{ (App::getLocale() == 'en')?$meal_size->getSize->title_en:$meal_size->getSize->title_ar }}
                            <br />
                            (<span> {{ $meal_size_price['meal_size_discount_price'] }} <del>{{
                                    $meal_size_price['meal_size_price'] }}</del> {{ trans('home.EGP') }} </span>)
                        </label>
                        @else
                        <input class="form-check-input meal_size"
                            data-sizeprice="{{ $meal_size_price['meal_size_price'] }}" type="radio"
                            id="meal_size_{{ $meal_size->id }}" {{ ($key==0)?'checked':'' }} name="size_id"
                            value="{{ $meal_size->id }}">
                        <label class="form-check-label" for="meal_size_{{ $meal_size->id }}">
                            {{ (App::getLocale() == 'en')?$meal_size->getSize->title_en:$meal_size->getSize->title_ar }}
                            <br />
                            (<span> {{ $meal_size_price['meal_size_price'] }} {{ trans('home.EGP') }} </span>)
                        </label>
                        @endif

                        @endforeach
                    </div>
                    @else
                    <div class="price_box">
                        @if($meal->meal_price['discount_price'] > 0)
                        <span class="current_price">{{ __('home.price') }} : {{ $meal->meal_price['meal_discount_price']
                            }} <del>{{ $meal->meal_price['meal_price'] }}</del> {{ trans('home.EGP') }}</span>
                        @else
                        <span class="current_price">{{ __('home.price') }} : {{ $meal->meal_price['meal_price'] }} {{
                            trans('home.EGP') }}</span>
                        @endif

                    </div>
                    @endif

                </div>
                
                
                <div class="col-lg-12 col-md-12">
                    @if($meal->getMealChoices != null && count($meal->getMealChoices) > 0)
                    <label>{{trans('home.choices')}} :</label>
                    @foreach($meal->getMealChoices as $key => $meal_choice)
                    <div class="section-title text-center">
                        <h5>
                            {{ (App::getLocale() == 'en')?$meal_choice->title_en:$meal_choice->title_ar }}
                            ( <span>
                                @if($meal_choice->pivot->min >= 1)
                                {{trans('home.maximum_select').' '.$meal_choice->pivot->max . ' '.trans('home.item')}}
                                @else
                                {{trans('home.optional')}}
                                @endif
                            </span> )
                        </h5>
                    </div>
                    <div class="row justify-content-center">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="row">
                                    @foreach($meal_choice->getMealSubChoices() as $meal_subChoice)

                                    @if($meal_choice->pivot->max == 1)
                                    <div class="col-md-4">
                                        <div class="form-check">
                                            <input class="form-check-input meal_subchoice"
                                                data-choiceprice="{{ $meal_subChoice->price }}" type="radio"
                                                id="meal_subchoice_{{ $meal->id }}_{{ $meal_subChoice->id }}"
                                                value="{{$meal_subChoice->id}}" name="choices[{{$meal_choice->id}}][]"
                                                class="choices{{$meal_choice->id}}">
                                            <label class="form-check-label"
                                                for="meal_subchoice_{{ $meal->id }}_{{ $meal_subChoice->id }}">{{(App::getLocale()
                                                == 'en')?$meal_subChoice->title_en:$meal_subChoice->title_ar}}
                                                @if($meal_subChoice->price > 0)
                                                <br />
                                                <span>{{$meal_subChoice->price.' '.trans('home.EGP')}}</span>
                                                @endif
                                            </label>
                                        </div>
                                    </div>
                                    @else
                                    <div class="col-md-4">
                                        <div class="form-check">
                                            <input class="form-check-input meal_subchoice"
                                                data-choiceprice="{{ $meal_subChoice->price }}" type="checkbox"
                                                id="meal_subchoice_{{ $meal->id }}_{{ $meal_subChoice->id }}"
                                                value="{{$meal_subChoice->id}}" name="choices[{{$meal_choice->id}}][]"
                                                class="choices{{$meal_choice->id}}">
                                            <label class="form-check-label"
                                                for="meal_subchoice_{{ $meal->id }}_{{ $meal_subChoice->id }}">
                                                {{(App::getLocale() ==
                                                'en')?$meal_subChoice->title_en:$meal_subChoice->title_ar}}
                                                @if($meal_subChoice->price > 0)
                                                <br />
                                                <span>{{$meal_subChoice->price.' '.trans('home.EGP')}}</span>
                                                @endif
                                            </label>
                                        </div>
                                    </div>
                                    @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                    @endif
                </div>
                
                <div class="row justify-content-center text-center meal-footer">


                    <div class="col-12 col-md-3 d-flex justify-content-center align-items-center">
                        @if(!empty(\Cookie::get('branch_id')) && $branch != null && $branch != ' ')
                                <button class="btn total_price d-flex justify-content-center align-items-center" type="submit">
                                    <img src="{{ asset('Design1/images/icons/cart.png') }}" class="pr-2">
                                    @if($meal->meal_price['discount_price'] > 0)
                                        {{ __('home.price') }} : {{ $meal->meal_price['meal_discount_price']}} 
                                                    <del>{{ $meal->meal_price['meal_price'] }}</del> {{ trans('home.EGP') }}
                                    @else
                                        {{ __('home.price') }} : {{ $meal->meal_price['meal_price'] }} {{trans('home.EGP') }}
                                    @endif

                                </button>
                        @else
                        <a class="btn total_price d-flex justify-content-center align-items-center" href="#change_branch_form">
                            {{ trans('home.select_branch') }}
                            <img src="{{ asset('Design1/images/icons/cart.png') }}"  class="pr-2">
                                                    @if($meal->meal_price['discount_price'] > 0)
                                            {{ __('home.price') }} : {{ $meal->meal_price['meal_discount_price']
                                                }} <del>{{ $meal->meal_price['meal_price'] }}</del> {{ trans('home.EGP') }}
                                            @else
                                            {{ __('home.price') }} : {{ $meal->meal_price['meal_price'] }} {{
                                                trans('home.EGP') }}
                                            @endif

                        </a>
                        @endif
                    </div>

                </div>

            </form>
        </div>
    </div>
</div>
<!-- product details section end-->
@if($package->cross_selling_status == 1)

    @if($best_sales_meals != null && count($best_sales_meals) > 0)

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
                @foreach($best_sales_meals as $meal)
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
    
    
    <!-- Modal -->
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
    $('#branch_id').on('change',function(){
        $('#change_branch_form').submit();
    });
    
    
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