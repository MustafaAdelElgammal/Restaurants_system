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
    
    <!-- Start Slider -->
    <section id="slider">
        <div id="carouselExampleFade" class="carousel slide carousel-fade" data-bs-ride="carousel">
            <div class="carousel-inner">
                @foreach($sliders as $key => $slider)
                <div class="carousel-item {{ ($key == 0)?'active':'' }}">
                    <!--<a href="{{ ($slider->url != null && $slider->url != '')?$slider->url:'#' }}" target="_blank">-->
                        @if($slider->meal_id != null && $slider->meal_id != ' ' )
                            <a href="{{ route('show_meal',$slider->meal_id) }}">
                        @else
                            <a href="{{ route('menu') }}">
                        @endif    
                        <img src="{{ url('uploads/slideshow/source') }}/{{ $slider->image }}" class="d-block " alt="...">
                    </a>
                </div>
                @endforeach
                
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="prev">
              <span class="carousel-control-prev-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="next">
              <span class="carousel-control-next-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Next</span>
            </button>
          </div>
          <!-- <div class="background-grade"></div> -->
          
    </section>
    <!-- End Slider -->
    
    @if($best_sales_meals != null && count($best_sales_meals) > 0)
    <!-- Start Create -->
    <section id="offers">
        <div class="container">
            <div class="section-title">
                <h2>{{ trans('home.best_sales') }}</h2>
            </div>
            
            <div class="owl-carousel owl-theme best-sell">
                @foreach($best_sales_meals as $meal)
                <div class="item">
                    <a href="{{ route('show_meal',$meal->id) }}">
                        <div class="product-card card">
                            <div class="card-img">
                                <img src="{{ url('uploads/meals/source') }}/{{ (App::getLocale() == 'en')?$meal->best_sales_image_en:$meal->best_sales_image_ar }}" alt="">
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
    
    @if($ads != null && count($ads) > 0)
    <!-- Start categories -->
    <section id="categories">
        <div class="container nopadding">
            <div class="section-title">
                <h2>{{ __('home.ads') }} </h2>
                {{--<a class="morelink" href="#">{{ trans('home.view_more') }}</a>--}}
            </div>
            <div class="row">
                @foreach($ads as $ad)
                <div class="col-12 col-md-6 col-lg-4">
                        @if($ad->meal_id != null && $ad->meal_id != ' ' )
                            <a href="{{ route('show_meal',$ad->meal_id) }}">
                        @else
                            <a href="{{ route('menu') }}">
                        @endif
                        <div class="card">
                            <div class="card-img">
                                <img src="{{ url('uploads/ads/source') }}/{{$ad->image}}" alt="">
                            </div>
                            {{--
                            <div class="card-body">
                                <h5>{{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}</h5>
                                <p>{{ (App::getLocale() == 'en')?$meal->description_en:$meal->description_ar }}</p>
                                <div class="price">
                                    @if($meal->meal_price['discount_price'] > 0)
                                    <p>{{ $meal->meal_price['meal_price'] }} <del>{{ $meal->meal_price['meal_discount_price'] }}</del> {{ trans('home.EGP') }}</p>
                                    @else
                                    <p>{{ $meal->meal_price['meal_price'] }} {{ trans('home.EGP') }}</p>
                                    @endif
                                </div>
                                <div class="add-card">
                                    <a href="#">
                                        <img src="{{ asset('Design1/images/icons/add.png') }}" alt="">
                                    </a>
                                </div>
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
    
    @if($home_menus != null && count($home_menus) > 0)
    <!-- Start categories -->
    <section id="categories">
        @foreach($home_menus as $home_menu)
        <div class="container nopadding">
            <div class="section-title">
                <h2>{{ (App::getLocale() == 'en')?$home_menu->title_en:$home_menu->title_ar }} </h2>
                <a class="morelink" href="{{ route('menu') }}">{{ trans('home.view_more') }}</a>
            </div>
            <div class="row">
                @foreach($home_menu->getHomeMeals as $meal)
                <div class="col-12 col-md-6 col-lg-4">
                    <a href="{{ route('show_meal',$meal->id) }}">
                        <div class="card">
                            <div class="card-img">
                                <img src="{{ url('uploads/meals/source') }}/{{$meal->image}}" alt="">
                            </div>
                            <div class="card-body">
                                <h5>{{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}</h5>
                                <p>{{ (App::getLocale() == 'en')?$meal->description_en:$meal->description_ar }}</p>
                                <div class="price">
                                    @if($meal->meal_price['discount_price'] > 0)
                                    <p>{{ $meal->meal_price['meal_price'] }} <del>{{ $meal->meal_price['meal_discount_price'] }}</del> {{ trans('home.EGP') }}</p>
                                    @else
                                    <p>{{ $meal->meal_price['meal_price'] }} {{ trans('home.EGP') }}</p>
                                    @endif
                                </div>
                                {{--
                                <div class="add-card">
                                    <a href="#">
                                        <img src="{{ asset('Design1/images/icons/add.png') }}" alt="">
                                    </a>
                                </div>
                                --}}
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
        @endforeach
    </section> 
    @endif
    <!-- End categories -->

@endsection
