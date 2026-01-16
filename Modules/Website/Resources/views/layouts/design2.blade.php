<!DOCTYPE html>
<html lang="{{ App::getLocale()}}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @yield('meta')
    
    <title>{{ $configration->name }} | @yield('title')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}" type="image/x-icon"/>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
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
    <!-- Preloader -->
    <div class="preloader">
        <div class="loader">
            <div class="indicator">
                <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->logo }}">
            </div>
        </div>
    </div>
    <!-- End Preloader -->
    
    <!-- Navbar -->
    <div class="navbar-area sticky-top">
        <!-- Top Header -->
        
        <!-- Menu For Desktop Device -->
        <div class="main-nav">
            <div class="container-fluid">

                <div class="row align-content-center">
                    <div class="col-2 align-self-center s-pad">
                        <div class="logo">
                            <a class="navbar-brand" href="{{ route('home') }}">
                                <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->logo }}" alt="Logo">
                            </a>
                        </div>
                    </div>

                    <div class="col-6 align-self-center s-pad">
                        <div class="main-nav">
                            <div class="d-none d-md-block align-self-center text-center main-color drop-right">
                                <nav class="navbar navbar-expand-lg bg-body-tertiary ">
                                    <div class="container-fluid">
                                        <div class="collapse navbar-collapse wsmenu clearfix" id="navbarSupportedContent">
                                            <ul class="navbar-nav me-auto mb-2 mb-lg-0 wsmenu-list">
                                                <li class="nav-item">
                                                    <div class="menu">
                                                        <div class="navbar-header">
                                                            <div class="sidebarCollapse active">
                                                                <a class="nav-link"><img src="{{ asset('Design2/images/icons/menu.png') }}"></a>
                                                            </div>
                                                        </div>     
                                                    </div>    
                                                </li>
                                                   
                                                <li class="nav-item">    
                                                    <a class="nav-link {{ (request()->segment(1) == '')?'active':'' }}" aria-current="page" href="{{ route('home') }}">{{ trans('home.home') }}</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link {{ (request()->segment(1) == 'menu')?'active':'' }}" href="{{ route('menu') }}">{{ trans('home.menu') }}</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link {{ (request()->segment(1) == 'about_us')?'active':'' }}" href="{{ route('about_us') }}">{{ __('home.about_us') }}</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link {{ (request()->segment(1) == 'contact_us')?'active':'' }}" href="{{ route('contact_us') }}">{{ __('home.contact_us') }}</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </nav>
                            </div>
                        </div>
                    </div>
                    <div class="col-4 justify-content-end d-flex  align-self-center text-right s-pad">

                        <nav class="navbar navbar-expand-md navbar-light text-right">
                            <div class=" mean-menu right" id="navbarSupportedContent">
                                <ul class="navbar-nav">
                                    @if(App::getLocale() == 'en')
                                    <li class="nav-item">
                                        <a href="{{ route('localization','ar') }}" class="nav-link">{{ trans('home.ar') }}</a>
                                    </li>
                                    @else
                                    <li class="nav-item">
                                        <a href="{{ route('localization','en') }}" class="nav-link">{{ trans('home.en') }}</a>
                                    </li>
                                    @endif
                                    {{--
                                    <li class="nav-item">
                                        <a href="#" class="nav-link" data-bs-target="#searchModal" data-bs-toggle="modal"><img src="{{ asset('Design2/images/icons/search.png') }}"></a>
                                    </li>
                                    --}}
                                    <li class="nav-item">
                                        <a href="{{ route('cart') }}" class="nav-link">
                                            <img src="{{ asset('Design2/images/icons/card.png') }}">
                                            <span id="cart_items_count_show">{{ $cart_item_count }}</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="#" class="nav-link dropdown-toggle"><img src="{{ asset('Design2/images/icons/profile.png') }}">
                                        @guest
                                        {{ __('home.welcome') }}
                                        @else
                                        {{ substr(Auth::user()->name,0,10) }}
                                        @endguest
                                        
                                        </a>
                                        <ul class="dropdown-menu">
                                            @guest
                                            <li class="nav-item">
                                                <a href="{{ route('login') }}" class="nav-link">{{ trans('home.login') }}</a>
                                            </li>
                                            <li class="nav-item">
                                                <a href="{{ route('register') }}" class="nav-link">{{ trans('home.register') }}</a>
                                            </li>
                                            @else
                                            <li class="nav-item">
                                                <a href="{{ route('profile') }}" class="nav-link">{{ trans('home.profile') }}</a>
                                            </li>
                                            <li class="nav-item">
                                                <a href="{{ route('current_orders') }}" class="nav-link">{{ trans('home.current_orders') }}</a>
                                            </li>
                                            <li class="nav-item">
                                                <a href="{{ route('previous_orders') }}" class="nav-link">{{ trans('home.previous_orders') }}</a>
                                            </li>
                                            <li class="nav-item">
                                                <a href="{{ route('edit_profile') }}" class="nav-link">{{ trans('home.edit_profile') }}</a>
                                            </li>
                                            <li class="nav-item">
                                                <a href="{{ route('wallet') }}" class="nav-link">{{ trans('home.wallet') }}</a>
                                            </li>
                                            <li class="nav-item">
                                                <a href="{{ route('addresses.index') }}" class="nav-link">{{ trans('home.addresses') }}</a>
                                            </li>
                                            <li class="nav-item">
                                                <a href="#" class="nav-link" onclick="event.preventDefault(); document.getElementById('logout-form-topbar').submit();">{{ trans('home.logout') }}</a>
                                            </li>
                                            
                                            <form id="logout-form-topbar" action="{{ route('logout') }}" method="POST" style="display: none;">
                                                {{ csrf_field() }}
                                            </form>
                                            @endif
                                            
                                        </ul>
                                    </li>
                                    <li class="nav-item d-block d-md-none">
                                        <div class="menu">
                                            <div class="navbar-header">
                                                <div class="sidebarCollapse active">
                                                    <a href="#" class="nav-link"><img src="{{ asset('Design2/images/icons/menu.png') }}"></a>
                                                </div>
                                            </div>
                                        </div>

                                    </li>
                                </ul>
                            </div>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <nav id="sidebar" class="active">
        <div class="navbar-header">
            <button class="sidebarCollapse navbar-btn">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
        @auth
        <div class="d-flex align-items-center user-box">
            <div class="flex-shrink-0 user-img">
              <img src="{{ asset('Design2/images/icons/user.png') }}" alt="...">
            </div>
            <div class="flex-grow-1 ms-3">
                <h5>{{ Auth::user()->name }} <a href="#"><i class="fi fi-rr-edit"></i></a></h5>
            </div>
        </div>
        @endif
        
        <ul class="list-unstyled components">
            
            <li>
                <a class="hvr-forward" href="{{ route('home') }}">{{ trans('home.home') }}</a>
            </li>
            <li>
                <a href="{{ route('menu') }}" class="hvr-forward">{{ trans('home.menu') }}</a>
            </li>
            <li>
                <a href="{{ route('cart') }}" class="hvr-forward">{{ trans('home.cart') }}</a>
            </li>
            <li>
                <a href="{{ route('about_us') }}" class="hvr-forward">{{ trans('home.about_us') }}</a>
            </li>
            <li>
                <a href="{{ route('contact_us') }}" class="hvr-forward">{{ trans('home.contact_us') }}</a>
            </li>
            @guest
            <li>
                <a href="{{ route('login') }}" class="hvr-forward">{{ trans('home.login') }}</a>
            </li>
            <li>
                <a href="{{ route('register') }}" class="hvr-forward">{{ trans('home.register') }}</a>
            </li>
            @else
            <li>
                <a href="#" class="hvr-forward">{{ trans('home.profile') }}</a>
            </li>
            <li>
                <a href="#" class="hvr-forward">{{ trans('home.current_orders') }}</a>
            </li>
            <li>
                <a href="#" class="hvr-forward">{{ trans('home.edit_profile') }}</a>
            </li>
            <li>
                <a href="#" class="hvr-forward">{{ trans('home.wallet') }}</a>
            </li>
            
            <li>
                <a href="#" class="hvr-forward" onclick="event.preventDefault(); document.getElementById('logout-form-topbar').submit();">{{ trans('home.logout') }}</a>
            </li>
            
            <form id="logout-form-topbar" action="{{ route('logout') }}" method="POST" style="display: none;">
                {{ csrf_field() }}
            </form>
            @endif
        </ul>
    </nav>
    @if(in_array(request()->segment(1),['','search','menu','show_meal','cart','checkout']))
                    <div class="col-12 d-flex justify-content-center mt-2 mb-3">
                        <div class="d-sm-flex align-items-center">
                            <h4 class="text-white fz-16 mb-0">{{ trans('home.Select Order Type') }}</h4>

                            @if ($branches != null && count($branches) > 0 && $package->pickup_status == 1 && $setting->pickup_status == 1)
                                <button type="button" class="btn main_btn w-auto mx-sm-3 mx-0 px-3" data-bs-toggle="modal" data-bs-target="#mapModal1">
                                    {{ trans('home.Pickup') }}
                                    @if ($branch != null && $branch != '' && Cookie::get('order_type') == 'pickup')
                                        @if ($branch->availability)
                                            ({{ App::getLocale() == 'en' ? $branch->title_en : $branch->title_ar }} )
                                        @else
                                            ({{ App::getLocale() == 'en' ? $branch->title_en : $branch->title_ar }} : {{ $branch->availability_msg }})
                                        @endif
                                    @endif
                                </button>

                                <div class="modal fade" id="mapModal1" tabindex="-1" aria-labelledby="mapModalLabel" aria-hidden="true" data-bs-backdrop="static">
                                    <div class="modal-dialog modal-lg modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">{{ trans('home.select branch') }}</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <form action="{{ route('changeBranch') }}" method="POST" id="change_branch_form">
                                                <div class="modal-body">
                                                    @csrf
                                                    <div class="d-flex pt-3">
                                                        <select class="form-control restorant_input select_modal" name="branch_id" id="branch_id">
                                                            <option value="">{{ trans('home.choose') }}</option>
                                                            @foreach ($branches as $pickup_branch)
                                                                <option value="{{ $pickup_branch->id }}" {{ \Cookie::get('order_type') == 'pickup' && \Cookie::get('branch_id') !== null && \Cookie::get('branch_id') == $pickup_branch->id ? 'selected' : '' }}>{{ App::getLocale() == 'en' ? $pickup_branch->title_en : $pickup_branch->title_ar }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if ($setting->delivery_status == 1)
                                <!-- Button to open modal -->
                                <button type="button" class="btn main_btn w-auto px-3  mt-sm-0 mt-3" data-bs-toggle="modal" data-bs-target="#mapModal">
                                    {{ trans('home.Delivery') }}

                                    @if ($branch != null && $branch != '' && Cookie::get('order_type') == 'delivery')
                                        @if ($branch->availability)
                                            ({{ App::getLocale() == 'en' ? $branch->title_en : $branch->title_ar }} )
                                        @else
                                            ({{ App::getLocale() == 'en' ? $branch->title_en : $branch->title_ar }} : {{ $branch->availability_msg }})
                                        @endif
                                    @endif
                                </button>
                                <!-- Modal -->
                                <div class="modal fade" id="mapModal" tabindex="-1" aria-labelledby="mapModalLabel" aria-hidden="true" data-bs-backdrop="static">
                                    <div class="modal-dialog modal-lg modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">{{ trans('home.Pick a Location') }}</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                <div id="result" class="alert mt-2 d-none"></div>
        
                                            </div>
                                            <div class="modal-body">
                                                <div id="map" style="height: 400px; width: 100%;"></div>
                                                <input type="hidden" id="lat">
                                                <input type="hidden" id="lng">
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" id="confirmLocation" class="btn btn-success">OK</button>
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <h4 class="text-white fz-16 mb-0 px-2">
                                @if (!\Cookie::get('branch_id'))
                                    {{ trans('home.No branch selected') }}
                                @endif
                            </h4>
                        </div>
                    </div>
                    
                    @endif
    <!-- End Navbar -->
    
    @if(session()->has('msg'))
    <section id="bar" class="animate__animated  animate__fadeInRight animate__delay-4s">
        <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
            <p>{{ session()->pull('msg','default') }}</p>
            <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    </section>
    @endif
    
    @if(session()->has('error_msg'))
    <section id="bar" class="animate__animated  animate__fadeInRight animate__delay-4s">
        <div class="alert alert-danger alert-dismissible fade show text-center" role="alert">
            <p>{{ session()->pull('error_msg','default') }}</p>
            <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    </section>
    @endif
     
    @if ($errors->any())
    <section id="bar" class="animate__animated  animate__fadeInRight animate__delay-4s">
        <div class="alert alert-danger alert-dismissible fade show text-center" role="alert">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
            <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    </section>
    @endif
    
    @yield('content')

    <!-- Footer -->
    <footer class="footer-area">
        <div class="container">
            <div class="row">
                <div class="col-md-3 align-self-center">
                    <div class="logo">
                        <a href="{{ route('home') }}">
                            <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->logo }}" alt="">
                        </a>
                    </div>
                </div>
                <div class="col-md-3 align-self-center">
                    <ul>
                        <li>
                            <a href="{{ route('home') }}">{{ trans('home.home') }}</a>
                        </li>
                        <li>
                            <a href="{{ route('menu') }}">{{ trans('home.menu') }}</a>
                        </li>
                        <li>
                            <a href="{{ route('cart') }}">{{ trans('home.cart') }} </a>
                        </li>
                        <li>
                            <a href="{{ route('about_us') }}">{{ trans('home.about_us') }}</a>
                        </li>
                        <li>
                            <a href="{{ route('contact_us') }}">{{ trans('home.contact_us') }}</a>
                        </li>
                        <li>
                            <a href="{{ route('our_branches') }}">{{ trans('home.our_branches') }}</a>
                        </li>
                                
                    </ul>
                </div>
                @if($pages != null && count($pages) > 0)
                
                <div class="col-md-3 align-self-center">
                    <ul>
                        @foreach($pages as $page)
                        <li>
                            <a href="{{ route('show_page',['id' => $page->id,'title_en' => $page->title_en]) }}">
                                {{(App::getLocale() == 'en')?$page->title_en:$page->title_ar }}</a>

                            </a>
                        </li>
                        @endforeach
                        <li>
                            <a href="{{ route('client_reviews') }}">
                                {{ __('home.client_reviews') }}
                            </a>
                        </li>
                    </ul>
                </div>
                @endif
                <div class="col-md-3 align-self-center">
                    <h5>{{ __('home.follow_us') }}</h5>
                    <ul class="footer-social">
                        @if($setting->facebook)
                        <li><a href="{{ $setting->facebook }}"><img src="{{ asset('Design2/images/icons/ri_facebook-fill.png') }}" alt=""></a></li>
                        @endif
                        @if($setting->instgram)
                        <li><a href="{{ $setting->instgram }}"><img src="{{ asset('Design2/images/icons/mdi_instagram.png') }}" alt=""></a></li>
                        @endif
                        @if($setting->youtube)
                        <li><a href="{{ $setting->youtube }}"><img src="{{ asset('Design2/images/icons/mdi_youtube.png') }}" alt=""></a></li>
                        @endif
                    </ul>
                    <div class="call-num">
                        <img src="{{ url('uploads/configuration/source') }}/{{ $setting->hotline }}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- End Footer -->

    <!-- Copyright -->
    <div class="copyright-area">
        <div class="container">
            <div class="copyright-item">
                <p>Copyright ©{{ date('Y') }} Designed By <a href="https://hyper-design.com/" target="_blank">Hyper Design</a></p>
            </div>
        </div>
    </div>
    <!-- End Copyright -->

    <!-- Go Top -->
    <div class="go-top">
        <i class="fi fi-rr-angle-small-up"></i>
        <i class="fi fi-rr-angle-small-up"></i>
    </div>
    <!-- End Go Top -->
    {{--
    <!-- Start search -->
    <div class="modal fade account-modal" id="searchModal" aria-hidden="true" aria-labelledby="searchModalLabel" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-body">
                    <form>
                        <div class="mb-3">
                            <input type="text" class="form-control" id="examplesearch" aria-describedby="NameHelp">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- End search -->
    
--}}
    {{--
    <!-- Essential JS -->
    <script src="{{ asset('Design2/js/jquery-3.5.1.min.js') }}"></script>
    <script src="{{ asset('Design2/js/popper.min.js') }}"></script>
    <!--<script src="{{ asset('Design2/js/bootstrap.min.js') }}"></script>-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Owl Carousel JS -->
    <script src="{{ asset('Design2/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('Design2/js/jquery.meanmenu.js') }}"></script>
    <script src="{{ asset('Design2/js/select2.min.js') }}"></script>
    <script src="{{ asset('Design2/js/all.min.js') }}"></script>
    <script src="{{ asset('Design2/js/fontawesome.min.js') }}"></script>
    <script src="{{ asset('Design2/js/jquery.star-rating-svg.min.js') }}"></script>
    <!-- Nice Select JS -->
    <script src="{{ asset('Design2/js/jquery.nice-select.min.js') }}"></script>
    <script src="{{ asset('Design2/js/webslidemenu.js') }}"></script>
--}}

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
    <script>
        $(document).ready(function() {
    		$('.js-example-basic-single').select2({
    			placeholder: "{{ trans('home.select_branch') }}",
    			//allowClear: true
    		});
    		$('.select-area').select2({
    			placeholder: "Area",
    			allowClear: true
    		});
    		$('.select-job-title').select2({
    			placeholder: "Job Title",
    			allowClear: true
    		});
    	});
    </script>
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyB2DM4_HwOA3s6WsWcyhRt5Q_NO9CoxZpU&callback=initMap" async defer></script>

        <script>
            let map, marker;
            let mapInitialized = false;


            var savedLat = parseFloat("{{ session('user_lat') }}");
            var savedLng = parseFloat("{{ session('user_lng') }}");

            function initMap() {
                if (mapInitialized) return;
                mapInitialized = true;

                let defaultLocation = {
                    lat: 30.033333,
                    lng: 31.233334
                };

                if (!isNaN(savedLat) && !isNaN(savedLng)) {
                    defaultLocation = {
                        lat: savedLat,
                        lng: savedLng
                    };
                }

                map = new google.maps.Map(document.getElementById("map"), {
                    zoom: 13,
                    center: defaultLocation,
                });

                marker = new google.maps.Marker({
                    position: defaultLocation,
                    map: map,
                    draggable: true,
                });

                $('#lat').val(defaultLocation.lat);
                $('#lng').val(defaultLocation.lng);

                google.maps.event.addListener(marker, 'dragend', function() {
                    let pos = marker.getPosition();
                    $('#lat').val(pos.lat());
                    $('#lng').val(pos.lng());
                });

                google.maps.event.addListener(map, 'click', function(e) {
                    marker.setPosition(e.latLng);
                    $('#lat').val(e.latLng.lat());
                    $('#lng').val(e.latLng.lng());
                });

                if (isNaN(savedLat) || isNaN(savedLng)) {
                    if (navigator.geolocation) {
                        navigator.geolocation.getCurrentPosition(function(position) {
                            let userLoc = {
                                lat: position.coords.latitude,
                                lng: position.coords.longitude
                            };

                            map.setCenter(userLoc);
                            marker.setPosition(userLoc);

                            $('#lat').val(userLoc.lat);
                            $('#lng').val(userLoc.lng);
                        });
                    }
                }
            }

            document.addEventListener('DOMContentLoaded', function() {
                let branchId = "{{ \Cookie::get('branch_id') ?? '' }}";

                if (!branchId) {
                    setTimeout(function() {
                        let mapModal = new bootstrap.Modal(document.getElementById('mapModal'));
                        mapModal.show();
                    }, 800);
                }
            });

            $(document).on('click', '#confirmLocation', function() {
                let lat = $('#lat').val();
                let lng = $('#lng').val();

                if (!lat || !lng) {
                    alert('Please select a location on the map.');
                    return;
                }

                $('#result')
                    .removeClass('d-none alert-success alert-danger')
                    .addClass('alert alert-info')
                    .text('Checking location...');

                $.ajax({
                    url: "{{ route('checkLocation') }}",
                    type: "POST",
                    data: {
                        lat: lat,
                        lng: lng,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(response) {

                        if (response.status && response.data) {

                            $('#result')
                                .removeClass('alert-info alert-danger')
                                .addClass('alert-success')
                                .text('✅ Found Branch: ' + (response.data.title_ar ?? response.data.name_ar));

                            $('#selectedBranch').text(response.data.title_ar ?? response.data.name_ar);

                            document.cookie =
                                "branch_id=" + response.data.id +
                                ";path=/;max-age=86400";

                            location.reload();

                        } else {
                            $('#result')
                                .removeClass('alert-info alert-success')
                                .addClass('alert-danger')
                                .text('❌ ' + (response.message ?? 'Area not found.'));
                        }
                    },
                    error: function() {
                        $('#result')
                            .removeClass('alert-info alert-success')
                            .addClass('alert-danger')
                            .text('⚠️ Error checking location.');
                    }
                });
            });

            $('#branch_id').on('change', function() {
                $('#change_branch_form').submit();
            });
        </script>

    @yield('script')
</body>

</html>
