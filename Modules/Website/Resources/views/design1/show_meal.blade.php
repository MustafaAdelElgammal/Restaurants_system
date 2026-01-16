@extends('website::layouts.'.$layout_view_name)

@section('meta')
    <meta name="robots" content="noindex">
    <meta name="description" content="{{ $meal->description_en }} {{ $meal->description_ar }}"/>
    <meta name="keywords" content="{{ $meal->title_en }} {{ $meal->title_ar }}">
    <meta property="og:url" content="{{ route('show_meal',$meal->id) }}"/>
    <meta property="og:type" content="article"/>
    <meta property="og:title" content="{{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}"/>
    <meta property="og:description" content="{{ (App::getLocale() == 'en')?$meal->description_en:$meal->description_ar }}"/>
    <meta property="og:image" content="{{ url('uploads/meals/source') }}/{{$meal->image}}"/>
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}">
    <meta name="twitter:description" content="{{ (App::getLocale() == 'en')?$meal->description_en:$meal->description_ar }}">
    <meta name="twitter:image" content="{{ url('uploads/meals/source') }}/{{$meal->image}}">
    <link rel="canonical" href="{{ route('show_meal',$meal->id) }}"/>
@endsection

@section('title')
    {{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}
@endsection

@section('content')


    <!-- Start head page -->
    <section id="head-section">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ trans('home.home') }}</a></li>
                  <li class="breadcrumb-item"><a href="{{ route('menu') }}">{{ trans('home.menu') }}</a></li>
                  <li class="breadcrumb-item active" aria-current="page">{{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}</li> 
                </ol>
            </nav>
            <div class="text-center">
               @include(('website::'.$layout_view_name.'.components.change_branch'))
            </div>
        </div>
    </section>
    <!-- End head page -->

    <!-- Start categories -->
    <section id="meal">
        <div class="container">
            <form action="{{ route('addToCart') }}" id="add_to_cart_from" method="POST">
            @csrf
            <input type="hidden" value="{{ $meal->id }}" name="meal_id" />
            <input type="hidden" value="{{ ((\Cookie::get('branch_id') !== null)?\Cookie::get('branch_id'):(($branches != null && count($branches) == 1)?$branches[0]->id:'')) }}" name="branch_id" />
            <input type="hidden" value="{{ (\Cookie::get('order_type') !== null)?\Cookie::get('order_type'):'delivery' }}" name="order_type" id="order_type"  />
            
            <div class="row">
                <div class="col-md-12 nopadding">
                    <div class="d-flex meal-head">
                        <div class="flex-shrink-0">
                          <img src="{{ url('uploads/meals/source') }}/{{$meal->image}}" alt="...">
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5>{{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}</h5>
                            <p>{{ (App::getLocale() == 'en')?$meal->description_en:$meal->description_ar }}</p>
                            <div class="quantity">
                                <button class="btn main-btn qty-minus" type="button">-</button>
                                <input class="qty" style="max-width: 100px;" type="text" name="quantity" id="quantity" value="1">
                                <button class="btn main-btn qty-plus" type="button">+</button>
                            </div>
                        
                            @if($meal->has_sizes == 1 && $meal->getMealSizes != null && count($meal->getMealSizes) > 0)
                            <div class="section-title text-center">
                                <h5>{{ trans('home.choose_from_sizes') }}</h5>
                            </div>
                            <div class="row justify-content-center">
                                <div class="col-md-12">
                                    <div class="card">
                                        <div class="row">
                                            @foreach($meal->getMealSizes as $key => $meal_size)
                                            <div class="col-md-4">
                                                <div class="form-check">
                                                    @php
                                                    $meal_size_price = $meal->getMealSizePrice($meal_size->size_id);
                                                    @endphp
                                                    @if($meal_size_price['discount_price'] > 0)
                                                        <input class="form-check-input meal_size" data-sizeprice="{{ $meal_size_price['meal_size_discount_price'] }}" type="radio" id="meal_size_{{ $meal_size->id }}" {{ ($key == 0)?'checked':'' }} name="size_id" value="{{ $meal_size->id }}" >
                                                        <label class="form-check-label" for="meal_size_{{ $meal_size->id }}">
                                                            {{ (App::getLocale() == 'en')?$meal_size->getSize->title_en:$meal_size->getSize->title_ar }} <br/>
                                                            (<span> {{ $meal_size_price['meal_size_discount_price'] }} <del>{{ $meal_size_price['meal_size_price'] }}</del> {{ trans('home.EGP') }} </span>)
                                                        </label>
                                                    @else
                                                        <input class="form-check-input meal_size" data-sizeprice="{{ $meal_size_price['meal_size_price'] }}" type="radio" id="meal_size_{{ $meal_size->id }}" {{ ($key == 0)?'checked':'' }} name="size_id" value="{{ $meal_size->id }}" >
                                                        <label class="form-check-label" for="meal_size_{{ $meal_size->id }}">
                                                            {{ (App::getLocale() == 'en')?$meal_size->getSize->title_en:$meal_size->getSize->title_ar }} <br/>
                                                            (<span> {{ $meal_size_price['meal_size_price'] }} {{ trans('home.EGP') }} </span>)
                                                        </label>
                                                    @endif
                                                    
                                                </div>                                  
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @else
                            <div class="section-title">
                                @if($meal->meal_price['discount_price'] > 0)
                                <h5>{{ __('home.price') }} : {{ $meal->meal_price['meal_discount_price'] }} <del>{{ $meal->meal_price['meal_price'] }}</del> {{ trans('home.EGP') }}</h5>
                                @else
                                <h5>{{ __('home.price') }} : {{ $meal->meal_price['meal_price'] }} {{ trans('home.EGP') }}</h5>
                                @endif
                            </div>
                            @endif
                            
                            @if($meal->getMealChoices != null && count($meal->getMealChoices) > 0)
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
                                                            <input class="form-check-input meal_subchoice" data-choiceprice="{{ $meal_subChoice->price }}" type="radio" id="meal_subchoice_{{ $meal->id }}_{{ $meal_subChoice->id }}" value="{{$meal_subChoice->id}}" name="choices[{{$meal_choice->id}}][]" class="choices{{$meal_choice->id}}">
                                                            <label class="form-check-label" for="meal_subchoice_{{ $meal->id }}_{{ $meal_subChoice->id }}">{{(App::getLocale() == 'en')?$meal_subChoice->title_en:$meal_subChoice->title_ar}}
                                                                @if($meal_subChoice->price > 0)
                                                                <br/>
                                                                <span>{{$meal_subChoice->price.' '.trans('home.EGP')}}</span>
                                                                @endif
                                                            </label>
                                                        </div>                                  
                                                    </div>
                                                    @else
                                                    <div class="col-md-4">
                                                        <div class="form-check">
                                                            <input class="form-check-input meal_subchoice" data-choiceprice="{{ $meal_subChoice->price }}" type="checkbox" id="meal_subchoice_{{ $meal->id }}_{{ $meal_subChoice->id }}" value="{{$meal_subChoice->id}}" name="choices[{{$meal_choice->id}}][]" class="choices{{$meal_choice->id}}">
                                                            <label class="form-check-label" for="meal_subchoice_{{ $meal->id }}_{{ $meal_subChoice->id }}">
                                                                {{(App::getLocale() == 'en')?$meal_subChoice->title_en:$meal_subChoice->title_ar}}
                                                                @if($meal_subChoice->price > 0)
                                                                <br/>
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
                    </div>
                </div>
            </div>
            
            <div class="row justify-content-center text-center meal-footer">
                <div class="col-12 col-md-3 d-flex justify-content-center align-items-center">
                    @if(\Cookie::get('branch_id') !== null || ($branches != null && count($branches) == 1))
                    <button class="main-btn btn" type="submit">
                        {{ trans('home.add_to_cart') }} 
                        <img src="{{ asset('Design1/images/icons/cart.png') }}">
                    </button>
                    @else
                    <a class="main-btn btn" href="#change_branch_form">
                        {{ trans('home.select_branch') }} 
                        <img src="{{ asset('Design1/images/icons/cart.png') }}">
                    </a>
                    @endif
                </div>
            </div>
        </div>
            
    </section> 

<!-- End categories -->

    @if($best_sales_meals != null && count($best_sales_meals) > 0)
    <!-- Start Create -->
    <section id="offers">
        <div class="container">
            <div class="section-title">
                <h2>{{ trans('home.Best Seller') }}</h2>
            </div>
            
            <div class="owl-carousel owl-theme best-sell">
                @foreach($best_sales_meals as $meal)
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
    $('#branch_id').on('change',function(){
        $('#change_branch_form').submit();
    });
    
    $('#quantity').on('change',function(){
        var quan = parseInt($(this).val());
        var price = {{ ($meal->meal_price['discount_price'] > 0)?$meal->meal_price['meal_discount_price']:$meal->meal_price['meal_price'] }};
        var new_price = quan * price;
        //console.log(quan,price,new_price);
        $('#show_price').html(new_price);
    });

    $('.qty-minus').on('click',function(){
        var qty = parseInt($('#quantity').val());
        //console.log(qty);
        if(qty > 1){
            $('#quantity').val((qty - 1));
            $('#quantity').trigger('change');
        }
    });
    $('.qty-plus').on('click',function(){
        var qty = parseInt($('#quantity').val());
        if(qty <= 9){
            $('#quantity').val((qty + 1));
            $('#quantity').trigger('change');
        }
    });
                
    @if($meal->getMealChoices != null && count($meal->getMealChoices) > 0)
        @foreach($meal->getMealChoices as $key => $meal_choice)
            @if($meal_choice->pivot->min >= 1)
                
                $('input.choices{{$meal_choice->id}}').on('change',function(){
                    
                    var limit{{$meal_choice->id}} = {{$meal_choice->pivot->max}};
                    console.log($('input.choices{{$meal_choice->id}}:checked').length);
                    var main_div = $(this).parent().parent().parent().parent();
                    
                    if($('input.choices{{$meal_choice->id}}:checked').length >= limit{{$meal_choice->id}}) {
                        main_div.removeClass('show');
                        main_div.next().find('.collapse').addClass('show');
                    }
    
                    if($('input.choices{{$meal_choice->id}}:checked').length > limit{{$meal_choice->id}}) {
                        this.checked = false;
                        main_div.removeClass('show');
                        main_div.next().find('.collapse').addClass('show');
                    }
    
                    var html = '';
                    $('input.choices{{$meal_choice->id}}:checked').each(function(){
                        html += ' - '+$(this).next().html();
                    });
                    console.log(html);
                    $('#choices_text{{$meal_choice->id}}').html(html);
    
                });
            @endif
        @endforeach
    @endif
</script>
@endsection