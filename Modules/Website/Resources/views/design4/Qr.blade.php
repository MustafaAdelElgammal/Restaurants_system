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

   <link href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;500;600&display=swap" rel="stylesheet">
    
  
    <meta name="msapplication-TileImage" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}" />
<!-- Bootstrap CSS -->
    @if(App::getLocale() == 'ar')
    <link rel="stylesheet" href="{{ asset('public/Design4/css/bootstrap.rtl.min.css') }}">
    @else
    <link rel="stylesheet" href="{{ asset('public/Design4/css/bootstrap.min.css') }}">
    @endif
    <!-- Owl Carousel JS -->
    <link rel="stylesheet" href="{{ asset('public/Design4/css/slick.css') }}">
    <link rel="stylesheet" href="{{ asset('public/Design4/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/Design4/css/ionicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/Design4/css/pe-icon-7-stroke.css') }}">
    <link rel="stylesheet" href="{{ asset('public/Design4/css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('public/Design4/css/nice-select.css') }}">
    <link rel="stylesheet" href="{{ asset('public/Design4/css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('public/Design4/css/jquery-ui.min.css') }}">
    
    <link rel="stylesheet" href="{{ asset('public/Design4/css/animate.min.css')}}">
    <link rel="stylesheet" href="{{ asset('public/Design4/css/hover-min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/Design4/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/Design4/css/meanmenu.css') }}">
    <link rel="stylesheet" href="{{ asset('public/Design4/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/Design4/css/star-rating-svg.css') }}">
    <!-- Nice Select CSS -->
    <link rel="stylesheet" href="{{ asset('Design4/css/select2.min.css') }}">
    <!-- Style CSS -->
    <!-- Responsive CSS -->
    <link rel="stylesheet" href="{{ asset('Design4/css/responsive.css') }}">
    <!-- RTL CSS -->
    @if(App::getLocale() == 'ar')
    <link rel="stylesheet" href="{{ asset('Design4/css/rtl.css') }}">
    @endif
    <link rel="stylesheet" href="{{ asset('Design4/css/style.css') }}">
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
    <!-- End Meals -->
    <script src="{{ asset('public/Design4/js/jquery-3.6.0.min.js')}}"></script>
    <script src="{{ asset('public/Design4/js/jquery-migrate-3.3.2.min.js')}}"></script>
    <script src="{{ asset('public/Design4/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{ asset('public/Design4/js/slick.min.js')}}"></script>
    <script src="{{ asset('public/Design4/js/owl.carousel.min.js')}}"></script>
    <script src="{{ asset('public/Design4/js/wow.min.js')}}"></script>
    <script src="{{ asset('public/Design4/js/jquery.scrollup.min.js')}}"></script>
    <script src="{{ asset('public/Design4/js/jquery.nice-select.js')}}"></script>
    <script src="{{ asset('public/Design4/js/jquery.magnific-popup.min.js')}}"></script>
    <script src="{{ asset('public/Design4/js/mailchimp-ajax.js')}}"></script>
    <script src="{{ asset('public/Design4/js/jquery-ui.min.js')}}"></script>
    <script src="{{ asset('public/Design4/js/jquery.zoom.min.js')}}"></script>
    <script src="{{ asset('public/Design4/js/main.js')}}"></script>

    <script type="application/ld+json">
        {
        "@context": "https://schema.org",
        "@type": "WebSite",
        "name": "Bucker",
        "url": "https://design4.hyper-restaurant.com/"
        }
    </script>

    </body>

    </html>

