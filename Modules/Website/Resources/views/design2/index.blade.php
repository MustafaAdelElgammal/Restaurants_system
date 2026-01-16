@extends('website::layouts.'.$layout_view_name)

@section('meta')
<meta name="robots" content="noindex">
<meta name="description" content="{{ $configration->meta_desc }}" />
<meta name="keywords" content="{{ $configration->meta_key }}">
<meta property="og:url" content="{{ url('/') }}" />
<meta property="og:type" content="article" />
<meta property="og:title" content="{{ $configration->name }}" />
<meta property="og:description" content="{{$configration->meta_desc}}" />
<meta property="og:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}" />
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $configration->name }}">
<meta name="twitter:description" content="{{$configration->meta_desc}}">
<meta name="twitter:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}">
<link rel="canonical" href="{{url('/')}}" />
@endsection

@section('title')
{{ trans('home.home') }}
@endsection

@section('content')
@if(!empty($sliders))
<!-- Start Slider -->
<section id="slider">
    <div id="carouselExampleFade" class="carousel slide carousel-fade" data-bs-ride="carousel">
        <div class="carousel-indicators">
            @foreach($sliders as $key => $slider)
            <button type="button" data-bs-target="#carouselExampleFade" data-bs-slide-to="{{$key}}"
                class="{{ ($key == 0)?'active':'' }}" aria-current="true" aria-label="Slide {{ ($key + 1) }}"></button>
            @endforeach
        </div>
        <div class="carousel-inner">
            @foreach($sliders as $key => $slider)
            <div class="carousel-item {{ ($key == 0)?'active':'' }}">
                @if($slider->meal_id != null && $slider->meal_id != ' ' )
                <a href="{{ route('show_meal',$slider->meal_id) }}" target="_blank">
                    @else
                    <a href="{{ route('menu') }}" target="_blank">
                        @endif
                        <img src="{{ url('uploads/slideshow/source') }}/{{ $slider->image }}" class="d-block" alt="...">
                    </a>
            </div>
            @endforeach

        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">{{ __('home.previous') }}</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">{{ __('home.next') }}</span>
        </button>
    </div>  
    <!-- <div class="background-grade"></div> -->

</section>
<!-- End Slider -->
@endif
@if($best_sales_menu_meals != null && count($best_sales_menu_meals) > 0)
<section id="products">
    <div class="container">
        <div class="section-title">
            <h2>{{ trans('home.best_sales') }}</h2>
        </div>
        <ul class="nav nav-tabs" id="myTab" role="tablist">
            @foreach($best_sales_menu_meals as $key => $best_sale_meals)
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ ($loop->first)?'active':'' }}" id="sale_meals{{ $key }}" data-bs-toggle="tab"
                    data-bs-target="#sale_meals-pane{{ $key }}" type="button" role="tab"
                    aria-controls="sale_meals-pane{{ $key }}" aria-selected="true">
                    {{ (App::getLocale() ==
                    'en')?$best_sale_meals[0]->menu_section->title_en:$best_sale_meals[0]->menu_section->title_ar }}
                </button>
            </li>
            @endforeach
        </ul>
        <div class="tab-content" id="myTabContent">
            @foreach($best_sales_menu_meals as $key => $best_sale_meals)
            <div class="tab-pane fade {{ ($loop->first)?'show active':'' }}" id="sale_meals-pane{{ $key }}"
                role="tabpanel" aria-labelledby="sale_meals{{ $key }}" tabindex="0">
                <div class="owl owl-carousel owl-products">
                    @foreach($best_sale_meals as $meal)
                    <div class="item">
                        <a href="{{ route('show_meal',$meal->id) }}">
                            <div class="card product-card">
                                <img class="product-icons" src="{{ asset('Design2/images/icons/malky.png') }}">
                                <div class="card-img">
                                    @if($meal->image)
                                        <img src="{{ url('uploads/meals/source') }}/{{ (App::getLocale() == 'en')?$meal->best_sales_image_en:$meal->best_sales_image_ar }}"alt="">
                                    @else
                                        <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}" alt="">
                                    @endif 
                                </div>
                                <div class="card-body">
                                    <h5 class="product-name">
                                        {{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}
                                    </h5>
                                    <p class="product-details">
                                        {{ (App::getLocale() == 'en')?$meal->description_en:$meal->description_ar }}
                                    </p>
                                    <p class="product-price">
                                        @if($meal->has_sizes == 1 && $meal->getMealSizes != null &&
                                        count($meal->getMealSizes) > 0)
                                        <!--<h1 class="section_title text-center my-4">{{trans('home.Size :')}}</h1>-->

                                    <div class="row">


                                        @foreach($meal->getMealSizes as $key => $meal_size)

                                        @php
                                        $meal_size_price = $meal->getMealSizePrice($meal_size->size_id);
                                        @endphp
                                        @if($meal_size_price['discount_price'] > 0)
                                        <div class="col-12">
                                            <div class="mb-2">
                                                {{ (App::getLocale() ==
                                                'en')?$meal_size->getSize->title_en:$meal_size->getSize->title_ar }}

                                                (<span> {{ $meal_size_price['meal_size_discount_price'] }} <del>{{
                                                        $meal_size_price['meal_size_price'] }}</del> {{
                                                    trans('home.EGP') }} </span>)
                                            </div>
                                        </div>

                                        @else
                                        <div class="col-12">
                                            <div class="">
                                                {{ (App::getLocale() ==
                                                'en')?$meal_size->getSize->title_en:$meal_size->getSize->title_ar }}

                                                (<span> {{ $meal_size_price['meal_size_price'] }} {{ trans('home.EGP')
                                                    }} </span>)
                                            </div>
                                        </div>
                                        @endif

                                        @endforeach
                                    </div>
                                    @else
                                    <div class="price_box mt-3">
                                        @if($meal->meal_price['discount_price'] > 0)

                                        <h2 class=" current_price"> {{ $meal->meal_price['meal_discount_price']
                                            }} <del>{{ $meal->meal_price['meal_price'] }}</del> {{ trans('home.EGP') }}
                                        </h2>
                                        @else
                                        <h2 class=" current_price"> {{ $meal->meal_price['meal_price'] }} {{
                                            trans('home.EGP') }}</h2>
                                        @endif

                                    </div>
                                    @endif
                                    </p>
                                    {{--<button class="btn main-btn">Buy Now</button>--}}
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@if($home_menus != null && count($home_menus) > 0)
<section id="products">
    <div class="container">
        <div class="section-title">
            <h2>{{ __('home.new_arrivals') }}</h2>
            <a href="{{ route('menu') }}">{{ trans('home.view_more') }}</a>
        </div>
        <ul class="nav nav-tabs" id="myTab" role="tablist">
            @foreach($home_menus as $key => $home_menu)
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ ($key == 0)?'active':'' }}" id="menu-tab{{ $key }}" data-bs-toggle="tab"
                    data-bs-target="#menu-tab-pane{{ $key }}" type="button" role="tab"
                    aria-controls="menu-tab-pane{{ $key }}" aria-selected="true">
                    {{ (App::getLocale() == 'en')?$home_menu->title_en:$home_menu->title_ar }}
                </button>
            </li>
            @endforeach
        </ul>

        <div class="tab-content" id="myTabContent">
            @foreach($home_menus as $key => $home_menu)
            <div class="tab-pane fade {{ ($key == 0)?'show active':'' }}" id="menu-tab-pane{{ $key }}" role="tabpanel"
                aria-labelledby="menu-tab{{ $key }}" tabindex="0">
                <div class="owl owl-carousel owl-products">
                    @foreach($home_menu->getHomeMeals as $meal)
                    <div class="item">
                        <a href="{{ route('show_meal',$meal->id) }}">
                            <div class="card product-card">
                                <img class="product-icons" src="{{ asset('Design2/images/icons/malky.png') }}">
                                <div class="card-img">
                                    @if($meal->image)
                                        <img src="{{ url('uploads/meals/source') }}/{{$meal->image}}" alt="">
                                    @else
                                        <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}" alt="">
                                    @endif 
                                </div>
                                <div class="card-body">
                                    <h5 class="product-name">
                                        {{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}
                                    </h5>
                                    <p class="product-details">
                                        {{ (App::getLocale() == 'en')?$meal->description_en:$meal->description_ar }}
                                    </p>
                                    <p class="product-price">
                                        @if($meal->has_sizes == 1 && $meal->getMealSizes != null &&
                                        count($meal->getMealSizes) > 0)
                                        <!--<h1 class="section_title text-center my-4">{{trans('home.Size :')}}</h1>-->

                                    <div class="row">


                                        @foreach($meal->getMealSizes as $key => $meal_size)

                                        @php
                                        $meal_size_price = $meal->getMealSizePrice($meal_size->size_id);
                                        @endphp
                                        @if($meal_size_price['discount_price'] > 0)
                                        <div class="col-12">
                                            <div class="mb-2">
                                                {{ (App::getLocale() ==
                                                'en')?$meal_size->getSize->title_en:$meal_size->getSize->title_ar }}

                                                (<span> {{ $meal_size_price['meal_size_discount_price'] }} <del>{{
                                                        $meal_size_price['meal_size_price'] }}</del> {{
                                                    trans('home.EGP') }} </span>)
                                            </div>
                                        </div>

                                        @else
                                        <div class="col-12">
                                            <div class="">
                                                {{ (App::getLocale() ==
                                                'en')?$meal_size->getSize->title_en:$meal_size->getSize->title_ar }}

                                                (<span> {{ $meal_size_price['meal_size_price'] }} {{ trans('home.EGP')
                                                    }} </span>)
                                            </div>
                                        </div>
                                        @endif

                                        @endforeach
                                    </div>
                                    @else
                                    <div class="price_box mt-3">
                                        @if($meal->meal_price['discount_price'] > 0)

                                        <h2 class=" current_price"> {{ $meal->meal_price['meal_discount_price']
                                            }} <del>{{ $meal->meal_price['meal_price'] }}</del> {{ trans('home.EGP') }}
                                        </h2>
                                        @else
                                        <h2 class=" current_price"> {{ $meal->meal_price['meal_price'] }} {{
                                            trans('home.EGP') }}</h2>
                                        @endif

                                    </div>
                                    @endif
                                    </p>
                                    {{--<button class="btn main-btn">Buy Now</button>--}}
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- End categories -->

@if(!empty($best_sales_meals))
<section id="products">
    <div class="container">
        <div class="section-title">
            <h2>{{ __('home.best_seller') }}</h2>
        </div>

        <div class="tab-content" id="myTabContent">
            <div class="tab-pane fade show active" id="menu-tab-pane" role="tabpanel" aria-labelledby="menu-tab"
                tabindex="0">
                <div class="owl owl-carousel owl-products">
                    @foreach($best_sales_meals as $meal)
                    <div class="item">
                        <a href="{{ route('show_meal',$meal->id) }}">
                            <div class="card product-card">
                                <img class="product-icons" src="{{ asset('Design2/images/icons/malky.png') }}">
                                <div class="card-img">
                                    @if($meal->image)
                                        <img src="{{ url('uploads/meals/source') }}/{{$meal->image}}" alt="">
                                    @else
                                        <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}" alt="">
                                    @endif 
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
                                                        {{ (App::getLocale() ==
                                                        'en')?$meal_size->getSize->title_en:$meal_size->getSize->title_ar }}
        
                                                        (<span> {{ $meal_size_price['meal_size_discount_price'] }} <del>{{
                                                                $meal_size_price['meal_size_price'] }}</del> {{
                                                            trans('home.EGP') }} </span>)
                                                    </div>
                                                </div>
    
                                            @else
                                                <div class="col-12">
                                                    <div class="">
                                                        {{ (App::getLocale() ==
                                                        'en')?$meal_size->getSize->title_en:$meal_size->getSize->title_ar }}
        
                                                        (<span> {{ $meal_size_price['meal_size_price'] }} {{ trans('home.EGP')
                                                            }} </span>)
                                                    </div>
                                                </div>
                                            @endif

                                        @endforeach
                                    </div>
                                    @else
                                    <div class="price_box mt-3">
                                        @if($meal->meal_price['discount_price'] > 0)

                                        <h2 class=" current_price"> {{ $meal->meal_price['meal_discount_price']}} <del>{{ $meal->meal_price['meal_price'] }}</del> {{ trans('home.EGP') }}
                                        </h2>
                                        @else
                                        <h2 class=" current_price"> {{ $meal->meal_price['meal_price'] }} {{trans('home.EGP') }}</h2>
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
        </div>

    </div>

</section>


@endif

@if($ads != null && count($ads) > 0)
<section id="products">
    <div class="container">
        <div class="section-title">
            <h2>{{ __('home.ads') }}</h2>
            {{--<a href="{{ route('menu') }}">{{ trans('home.view_more') }}</a>--}}
        </div>

             <div>               
                    @foreach($ads as $ad)    
                    <div class="item">  
                        @if($ad->meal_id != null && $ad->meal_id != ' ' )
                        <a href="{{ route('show_meal',$ad->meal_id) }}" target="_blank">
                            @else
                            <a href="{{ route('menu') }}" target="_blank">
                                @endif
                                <div class="card product-card">
                                    <img class="product-icons" src="{{ asset('Design2/images/icons/malky.png') }}">
                                    <div class="card-img">
                                        <img src="{{ url('uploads/meals/source') }}/{{$meal->image}}" alt="">
                                    </div>
                                    {{--
                                    <div class="card-body">
                                        <h5 class="product-name">
                                            {{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}
                                        </h5>
                                        <p class="product-details">
                                            {{ (App::getLocale() == 'en')?$meal->description_en:$meal->description_ar }}
                                        </p>
                                        <p class="product-price">
                                            @if($meal->meal_price['discount_price'] > 0)
                                            {{ $meal->meal_price['meal_price'] }} <del>{{
                                                $meal->meal_price['meal_discount_price'] }}</del> {{ trans('home.EGP')
                                            }}
                                            @else
                                            {{ $meal->meal_price['meal_price'] }} {{ trans('home.EGP') }}
                                            @endif
                                        </p>
                                        <button class="btn main-btn">Buy Now</button>
                                    </div>
                                    --}}
                                </div>
                            </a>
                    </div>
                    @endforeach
                </div>
         
    </div>

</section>
@endif
{{--
<!-- Start locations -->
<section id="location">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="section-title d-block text-center">
                    <h2>{{ __('home.our_branches') }}</h2>
                    <p>{{ __('home.our_branches_msg') }}</p>
                    <a href="{{ route('our_branches') }}" class="main-btn btn">{{ __('home.view_all') }}</a>
                </div>

            </div>
        </div>
    </div>
</section>
<!-- End locations -->
--}}
@endsection