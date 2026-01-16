<html lang="en">


<head>
    <!-- ========== Meta Tags ========== -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Rescaf - Food & Restauratn Template">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- ========== Page Title ========== -->
    <title>{{ $configration->name }}</title>

    <!-- ========== Favicon Icon ========== -->
    <link rel="shortcut icon" href="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}" type="image/x-icon">

    <!-- ========== Start Stylesheet ========== -->
    <link href="https://fonts.googleapis.com/css2?family=Overlock+SC&display=swap" rel="stylesheet">
    <link rel='stylesheet' href="{{ asset('Design2/css/uicons-regular-rounded.css') }}">
    <!-- Bootstrap CSS -->
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!--<link rel="stylesheet" href="{{ asset('Design2/css/bootstrap.min.css') }}">   -->
    <!--<link rel="stylesheet" href="{{ asset('Design2/css/bootstrap-datepicker.css') }}">-->
    @if(App::getLocale() == 'ar')
    <link rel="stylesheet" href="{{ asset('Design2/css/bootstrap.rtl.min.css') }}">
    @endif
    <!-- Owl Carousel JS -->
    <link rel="stylesheet" href="{{ asset('Design2/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('Design2/css/meanmenu.css') }}">   
    <link rel="stylesheet" href="{{ asset('Design2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('Design2/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('Design2/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('Design2/css/star-rating-svg.css') }}">
    <!-- Nice Select CSS -->
    <link rel="stylesheet" href="{{ asset('Design2/css/nice-select.min.css') }}">
    <link rel="stylesheet" href="{{ asset('Design2/css/hover-min.css') }}">
    <link rel="stylesheet" href="{{ asset('Design2/css/fade-down.css') }}">
    <link rel="stylesheet" href="{{ asset('Design2/css/webslidemenu.css') }}">
    <link rel="stylesheet" href="{{ asset('Design2/css/dropdown-menu.css') }}">
    <!-- Style CSS -->
    <link rel="stylesheet" href="{{ asset('Design2/css/style.css') }}">
    <!-- Responsive CSS -->
    <!-- RTL CSS -->
  
    <link rel="stylesheet" href="{{ asset('Design2/css/responsive.css') }}">
    
    @yield('style')

    {!! $configration->header_code !!}

</head>

<body>
    <div class="breadcrumb-area ">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <ul class="breadcrumb w-100 d-flex">
                        <li><a href="{{url('/')}}">{{trans('home.Home')}}</a></li>
                        <li class="active">{{trans('home.Menu')}}
                        </li>
                    </ul>
                </div>
                <div class="col-lg-6">
                      
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumb -->

    <!-- Start Meals ============================================= -->
    <section class="meals_section tb-space">
        <div class="container">
            <div class="row">
                @if(isset($menus) && count($menus) > 0)
                
                <div class="container mt-4">
                
                    <!-- Nav Tabs -->
                    <ul class="nav nav-tabs menu_list" id="menuTabs" role="tablist">
                        @foreach($menus as $menuKey => $menu)
                            <li class="nav-item" role="presentation">
                                <button class="nav-link {{ $menuKey == 0 ? 'active' : '' }}" id="tab-{{$menuKey}}-tab" data-bs-toggle="tab" data-bs-target="#tab-{{$menuKey}}" type="button" role="tab" aria-controls="tab-{{$menuKey}}" aria-selected="{{ $menuKey == 0 ? 'true' : 'false' }}">
                                    {{ App::getLocale() == 'en' ? $menu->title_en : $menu->title_ar }}
                                </button>
                            </li>
                        @endforeach
                    </ul>
                
                    <!-- Tab Content -->
                    <div class="tab-content mt-3" id="menuTabsContent">
                        
                        @foreach($menus as $menuKey => $menu)
                        <div class="tab-pane fade {{ $menuKey == 0 ? 'show active' : '' }}" id="tab-{{$menuKey}}" role="tabpanel" aria-labelledby="tab-{{$menuKey}}-tab">
                            @if(isset($meals[$menu->id]))
                            <div class="row">
                                @foreach($meals[$menu->id] as $meal)
                                <div class="col-md-4">
                                    <div class="item">
                                        <div class="card product_card">
                                            <a href="{{ route('show_meal',$meal->id) }}">
                                                <div class="card-img">
                                                    @if($meal->image)
                                                        <img src="{{ url('uploads/meals/source') }}/{{ $meal->image }}" alt="">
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
                                                <div class=" d-flex justify-content-between align-items-center">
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
                                                   
                                                </div>
                
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                @endforeach
                            </div>
                            @endif
                        </div>
                        
                        @endforeach
                    </div>
                </div>
                
             
                @endif
                
            </div>
        </div>
    </section>
    <!-- End Meals -->
    <script src="{{ asset('Design2/js/jquery-3.5.1.min.js') }}"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Plugins -->
    <script src="{{ asset('Design2/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('Design2/js/jquery.meanmenu.js') }}"></script>
    <script src="{{ asset('Design2/js/select2.min.js') }}"></script>
    <script src="{{ asset('Design2/js/jquery.star-rating-svg.min.js') }}"></script>
    <script src="{{ asset('Design2/js/jquery.nice-select.min.js') }}"></script>
    <script src="{{ asset('Design2/js/webslidemenu.js') }}"></script>

    <!-- Owl Carousel JS -->
    <!-- Nice Select JS -->

    @if(App::getLocale() == 'ar')
        <script src="{{ asset('Design2/js/custom.js') }}"></script>
    @else
        <script src="{{ asset('Design2/js/custom.js') }}"></script>
    @endif


    </body>

    </html>

