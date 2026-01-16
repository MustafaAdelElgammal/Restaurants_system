<!DOCTYPE html>
<html lang="{{ App::getLocale()}}">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @yield('meta')
    
    <title>{{ $configration->name }} | @yield('title')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}" type="image/x-icon"/>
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
    <style>
        .se-pre-con {
            background: url({{ asset('uploads/configuration/source') }}/{{ $configration->logo }}) center no-repeat #fff;
        }
        
        .cart .num {
            background-color: #e7272d;
            color: white;
            padding: 1px 5px;
            border-radius: 50%;
            position: relative;
            bottom: 10px;
        }
    </style>
    @yield('style')
    
    {!! $configration->header_code !!}
</head>

<body>
    <!-- Preloader Start -->
    <div class="se-pre-con"></div>
    <!-- Preloader Ends -->

    <!-- Start Header Top 
    ============================================= -->
    <div class="top-bar-area inline bg-theme">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-9 address-info text-left">
                    <div class="info box">
                        <ul>
                            <li>
                                <i class="fas fa-map-marker-alt"></i> {{ $configration->main_address }}
                            </li>
                            <li>
                                <i class="fas fa-envelope-open"></i> {{ $setting->email }}
                            </li>
                            <li>
                                <i class="fas fa-phone"></i> {{ $setting->phone1 }}
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-3 social text-right">
                    <ul>
                        @if($setting->facebook != null && $setting->facebook != '')
                        <li>
                            <a href="{{ $setting->facebook }}"><i class="fab fa-facebook-f"></i></a>
                        </li>
                        @endif
                        @if($setting->twitter != null && $setting->twitter != '')
                        <li>
                            <a href="{{ $setting->twitter }}"><i class="fab fa-twitter"></i></a>
                        </li>
                        @endif
                        @if($setting->youtube != null && $setting->youtube != '')
                        <li>
                            <a href="{{ $setting->youtube }}"><i class="fab fa-youtube"></i></a>
                        </li>
                        @endif
                        @if($setting->instgram != null && $setting->instgram != '')
                        <li>
                            <a href="{{ $setting->instgram }}"><i class="fab fa-instagram"></i></a>
                        </li>
                        @endif
                        @if($setting->tiktok != null && $setting->tiktok != '')
                        <li>
                            <a href="{{ $setting->tiktok }}"><i class="fab fa-tiktok"></i></a>
                        </li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- End Header Top -->

    <!-- Header 
    ============================================= -->
    <header id="home">

        <!-- Start Navigation -->
        <nav 
            @if(request()->segment(1) != null && request()->segment(1) != '')
            class="navbar navbar-default attr-border navbar-sticky bootsnav"
            @else
            class="navbar navbar-default navbar-fixed dark no-background bootsnav inc-border active-border"
            @endif
        >

            <!-- Start Top Search -->
            <div class="container">
                <div class="row">
                    <div class="top-search">
                        <div class="input-group">
                            <form action="{{ route('search') }}" method="GET">
                                <input type="text" name="search_text" required class="form-control" placeholder="{{ trans('home.search') }}">
                                <button type="submit">
                                    <i class="fas fa-search"></i>
                                </button>  
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Top Search -->

            <div class="container">

                <!-- Start Atribute Navigation -->
                <div class="attr-nav">
                    <ul class="nav navbar-nav navbar-right">
                        <li class="cart">
                            <a href="{{ route('cart') }}">
                                {{ trans('home.cart') }} <i class="fas fa-shopping-cart"></i>
                                <span class="num" id="cart_items_count_show">{{ $cart_item_count }}</span>
                            </a>
                        </li>
                        <li class="dropdown user">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown" ><i class="fas fa-user"></i></a></a>
                            <ul class="dropdown-menu">
                                @guest
                                <li>
                                    <a href="{{ route('login') }}">{{ trans('home.login') }}</a>
                                </li>
                                <li>
                                    <a href="{{ route('register') }}">{{ trans('home.register') }}</a>
                                </li>
                                @else
                                <li>
                                    <a href="{{ route('profile') }}">{{ trans('home.profile') }}</a>
                                </li>
                                <li>
                                    <a href="{{ route('current_orders') }}">{{ trans('home.current_orders') }}</a>
                                </li>
                                <li>
                                    <a href="{{ route('previous_orders') }}">{{ trans('home.previous_orders') }}</a>
                                </li>
                                <li>
                                    <a href="{{ route('edit_profile') }}">{{ trans('home.edit_profile') }}</a>
                                </li>
                                <li>
                                    <a href="{{ route('wallet') }}">{{ trans('home.wallet') }}</a>
                                </li>
                                <li>
                                    <a href="{{ route('addresses.index') }}">{{ trans('home.addresses') }}</a>
                                </li>
                                <li>
                                    <a href="#" class="nav-link" onclick="event.preventDefault(); document.getElementById('logout-form-topbar').submit();">{{ trans('home.logout') }}</a>
                                </li>
                                
                                <form id="logout-form-topbar" action="{{ route('logout') }}" method="POST" style="display: none;">
                                    {{ csrf_field() }}
                                </form>
                                @endif
                                
                            </ul>
                        </li>
                        <li class="search"><a href="#"><i class="fa fa-search"></i></a></li>
                        @if(App::getLocale() == 'en')
                        <li>
                            <a href="{{ route('localization','ar') }}">{{ trans('home.ar') }}</a>
                        </li>
                        @else
                        <li>
                            <a href="{{ route('localization','en') }}">{{ trans('home.en') }}</a>
                        </li>
                        @endif
                    </ul>
                </div>        
                <!-- End Atribute Navigation -->

                <!-- Start Header Navigation -->
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#navbar-menu">
                        <i class="fa fa-bars"></i>
                    </button>
                    <a class="navbar-brand" href="{{url('/')}}">
                        <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->logo }}" class="logo" alt="Logo">
                    </a>
                </div>
                <!-- End Header Navigation -->

                <!-- Collect the nav links, forms, and other content for toggling -->
                <div class="collapse navbar-collapse" id="navbar-menu">
                    <ul class="nav navbar-nav navbar-right" data-in="#" data-out="#">
                        
                        <li class="{{ (request()->segment(1) == '')?'active':'' }}">
                            <a href="{{ route('home') }}" >{{ trans('home.home') }}</a>
                        </li>
                        
                        <li class="{{ (request()->segment(1) == 'menu')?'active':'' }}">
                            <a href="{{ route('menu') }}">{{ trans('home.menu') }}</a>
                        </li>
                        
                        <li class="{{ (request()->segment(1) == 'about_us')?'active':'' }}">
                            <a href="{{ route('about_us') }}">{{ trans('home.about_us') }}</a>
                        </li>
                        <li class="{{ (request()->segment(1) == 'contact_us')?'active':'' }}">
                            <a href="{{ route('contact_us') }}">{{ trans('home.contact_us') }}</a>
                        </li>
                    </ul>
                </div><!-- /.navbar-collapse -->
            </div>
        </nav>
        <!-- End Navigation -->

    </header>
    <!-- End Header -->
    
    @if(session()->has('msg'))
    <section id="bar" class="animate__animated  animate__fadeInRight animate__delay-4s">
        <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
            <p>{{ session()->pull('msg','default') }}</p>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    </section>
    @endif
    
    @if(session()->has('error_msg'))
    <section id="bar" class="animate__animated  animate__fadeInRight animate__delay-4s">
        <div class="alert alert-danger alert-dismissible fade show text-center" role="alert">
            <p>{{ session()->pull('error_msg','default') }}</p>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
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
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    </section>
    @endif
    
    @yield('content')
    
    <!-- Start Footer 
    ============================================= -->
    <footer>
        <div class="container">
            <div class="row">

                <div class="f-items inc-border default-padding">
                    {{--
                    <!-- Single Item -->
                    <div class="col-md-4 equal-height item">
                        <div class="f-item">
                            <h4>{{ trans('home.about_us') }}</h4>
                            <p>{{ $configration->about_us }}</p>
                            <form action="#">
                                <div class="input-group">
                                    <input type="email" placeholder="Enter your e-mail here" class="form-control" name="email">
                                    <button type="submit"><i class="fa fa-paper-plane"></i></button>  
                                </div>
                            </form>
                        </div>
                    </div>
                    <!-- End Single Item -->
                    --}}
                    <!-- Single Item -->
                    <div class="col-md-4 equal-height item">
                        <div class="f-item address">
                            <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->logo }}" alt="Logo">
                            <p>
                                <i class="fas fa-map-marker-alt"></i> {{ $configration->main_address }}
                            </p>
                            <ul>
                                <li>
                                    <span>{{ trans('home.phone') }}: </span> {{ $setting->phone1 }}
                                </li>
                                <li>
                                    <span>{{ trans('home.email') }}: </span> <a href="mailto:{{ $setting->email }}">{{ $setting->email }}</a>
                                </li>
                            </ul>
                            
                        </div>
                        
                    </div>
                    <!-- End Single Item -->
                    <div class="col-md-4  equal-height item">
                        <div class="f-item link">
                            <h4>{{ trans('home.useful_links') }}</h4>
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
                                <li>
                                    <a href="{{ route('client_reviews') }}">
                                        {{ __('home.client_reviews') }}
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <!-- Single Item -->
                    <div class="col-md-4 equal-height item">
                        <div class="f-item social">
                            <h4>{{ trans('home.follow_us') }}</h4>
                            <ul>
                                @if($setting->facebook != null && $setting->facebook != '')
                                <li>
                                    <a href="{{ $setting->facebook }}"><i class="fab fa-facebook-f"></i></a>
                                </li>
                                @endif
                                @if($setting->twitter != null && $setting->twitter != '')
                                <li>
                                    <a href="{{ $setting->twitter }}"><i class="fab fa-twitter"></i></a>
                                </li>
                                @endif
                                @if($setting->youtube != null && $setting->youtube != '')
                                <li>
                                    <a href="{{ $setting->youtube }}"><i class="fab fa-youtube"></i></a>
                                </li>
                                @endif
                                @if($setting->instgram != null && $setting->instgram != '')
                                <li>
                                    <a href="{{ $setting->instgram }}"><i class="fab fa-instagram"></i></a>
                                </li>
                                @endif
                                @if($setting->tiktok != null && $setting->tiktok != '')
                                <li>
                                    <a href="{{ $setting->tiktok }}"><i class="fab fa-tiktok"></i></a>
                                </li>
                                @endif
                            </ul>
                            @if($configration->opening_hours_branches != null && $configration->opening_hours_branches != '')
                            <h4 class="mt-3">{{ trans('home.opening_hours_branches') }}</h4>
                            {!! $configration->opening_hours_branches !!}
                            @endif
                            
                            @if($configration->opening_hours_delivery != null && $configration->opening_hours_delivery != '')
                            <h4 class="mt-3">{{ trans('home.opening_hours_delivery') }}</h4>
                            {!! $configration->opening_hours_delivery !!}
                            @endif
                        </div>
                    </div>
                    <!-- End Single Item -->
                </div>
            </div>
        </div>
        <!-- Start Footer Bottom -->
        <div class="footer-bottom bg-dark">
            <div class="container">
                <div class="row">
                    <div class="col-md-6">
                        <p>&copy; Copyright {{ date('Y') }}. All Rights Reserved by <a href="https://hyper-design.com/">Hyper-Design</a></p>
                    </div>
                    <div class="col-md-6 text-right link">
                        <ul>
                            @foreach($pages as $page)
                            <li>
                                <a href="{{ route('show_page',['id' => $page->id,'title_en' => $page->title_en]) }}">
                                    {{(App::getLocale() == 'en')?$page->title_en:$page->title_ar }}</a>
                                </a>
                            </li>
                            @endforeach
                            
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Footer Bottom -->
    </footer>
    <!-- End Footer -->

    <!-- jQuery Frameworks
    ============================================= -->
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
    
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyB2DM4_HwOA3s6WsWcyhRt5Q_NO9CoxZpU&callback=initMap" async defer></script>
    
    <script>
    let map, marker;
    let mapInitialized = false;
    
    // 🗺️ Initialize Google Map
    function initMap() {
        if (mapInitialized) return;
        mapInitialized = true;
    
        let defaultLocation = { lat: 30.033333, lng: 31.233334 }; // Cairo default
    
        map = new google.maps.Map(document.getElementById("map"), {
            zoom: 8,
            center: defaultLocation,
        });
    
        marker = new google.maps.Marker({
            position: defaultLocation,
            map: map,
            draggable: true,
        });
    
        // Update inputs on drag or click
        google.maps.event.addListener(marker, 'dragend', function () {
            let pos = marker.getPosition();
            $('#lat').val(pos.lat());
            $('#lng').val(pos.lng());
        });
    
        google.maps.event.addListener(map, 'click', function (e) {
            marker.setPosition(e.latLng);
            $('#lat').val(e.latLng.lat());
            $('#lng').val(e.latLng.lng());
        });
    
        // Try user’s geolocation
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function (position) {
                let userLoc = { lat: position.coords.latitude, lng: position.coords.longitude };
                map.setCenter(userLoc);
                marker.setPosition(userLoc);
                $('#lat').val(userLoc.lat);
                $('#lng').val(userLoc.lng());
            });
        }
    }
    
    /*document.addEventListener('DOMContentLoaded', function () {
        let branchId = "{{ \Cookie::get('branch_id') ?? '' }}";
        if (!branchId) {
            setTimeout(function () {
                $('#mapModal').modal('show');
            }, 800);
        }
    });*/
    
    $(document).on('click', '#confirmLocation', function () {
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
            success: function (response) {
                if (response.status && response.data) {
                    $('#result')
                        .removeClass('alert-info alert-danger')
                        .addClass('alert-success')
                        .text('✅ Found Branch: ' + (response.data.title_ar ?? response.data.name_ar));
    
                    $('#selectedBranch').text(response.data.title_ar ?? response.data.name_ar);
    
                    document.cookie = "branch_id=" + response.data.id + ";path=/;max-age=86400";
                    location.reload();
    
                
                } else {
                    $('#result')
                        .removeClass('alert-info alert-success')
                        .addClass('alert-danger')
                        .text('❌ ' + (response.message ?? 'Area not found.'));
                }
            },
            error: function () {
                $('#result')
                    .removeClass('alert-info alert-success')
                    .addClass('alert-danger')
                    .text('⚠️ Error checking location.');
            }
        });
    });
    </script>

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
    @yield('script')
    
</body>

</html>
