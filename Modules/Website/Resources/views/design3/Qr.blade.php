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

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('Design3/css/bootstrap.min.css') }}">
    
    @if(App::getLocale() == 'ar')
    <link rel="stylesheet" href="{{ asset('Design3/css/bootstrap.rtl.min.css') }}">
    @endif
    <link href="{{ asset('Design3/css/font-awesome.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('Design3/css/flaticon-set.css') }}" rel="stylesheet" />
    <link href="{{ asset('Design3/css/magnific-popup.css') }}" rel="stylesheet" />
    <link href="{{ asset('Design3/css/owl.carousel.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('Design3/css/owl.theme.default.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('Design3/css/select2.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('Design3/css/animate.css') }}" rel="stylesheet" />
    <link href="{{ asset('Design3/css/bootsnav.css') }}" rel="stylesheet" />
    <link href="{{ asset('Design3/css/style.css') }}?v=<?php echo filemtime("Design3/css/style.css"); ?>" rel="stylesheet">
    <link href="{{ asset('Design3/css/responsive.css') }}?v=<?php echo filemtime("Design3/css/responsive.css"); ?>" rel="stylesheet" />
    <!-- ========== End Stylesheet ========== -->

    <!-- ========== Google Fonts ========== -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Poppins:300,500,600,700,800" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Dancing+Script:400,700" rel="stylesheet">
    
    <!-- RTL CSS -->
    @if(App::getLocale() == 'ar')
    <link rel="stylesheet" href="{{ asset('Design3/css/rtl.css') }}?v=<?php echo filemtime("Design3/css/rtl.css"); ?>">
    @endif
    <!-- ========== Google Fonts ========== -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alexandria:wght@100..900&family=Cairo:wght@200..1000&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">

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
                                                    <img src="{{ url('uploads/meals/source') }}/{{ $meal->image }}" alt="">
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
<script src="{{ asset('Design3/js/jquery-1.12.4.min.js') }}"></script>
    <script src="{{ asset('Design3/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('Design3/js/equal-height.min.js') }}"></script>
    <script src="{{ asset('Design3/js/jquery.appear.js') }}"></script>
    <script src="{{ asset('Design3/js/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('Design3/js/select2.min.js') }}"></script>
    <script src="{{ asset('Design3/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('Design3/js/modernizr.custom.13711.js') }}"></script>
    <script src="{{ asset('Design3/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('Design3/js/wow.min.js') }}"></script>
    <script src="{{ asset('Design3/js/isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('Design3/js/imagesloaded.pkgd.min.js') }}"></script>
    <script src="{{ asset('Design3/js/count-to.js') }}"></script>
    <script src="{{ asset('Design3/js/jquery.nice-select.min.js') }}"></script>
    <script src="{{ asset('Design3/js/YTPlayer.min.js') }}"></script>
    <script src="{{ asset('Design3/js/bootsnav.js') }}"></script>
    @if(App::getLocale() == 'ar')
        <script src="{{ asset('Design3/js/main-rtl.js') }}?v=<?php echo filemtime("Design3/js/main-rtl.js"); ?>"></script>
    @else
        <script src="{{ asset('Design3/js/main.js') }}?v=<?php echo filemtime("Design3/js/main.js"); ?>"></script>
    @endif
    

    </body>

    </html>

