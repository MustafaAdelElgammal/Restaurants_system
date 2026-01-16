<!DOCTYPE html>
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

    @if(App::getLocale() == 'ar')
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Nunito:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Alexandria:wght@100..900&family=Cairo:wght@200..1000&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
   
   @else
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Alexandria:wght@100..900&family=Cairo:wght@200..1000&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
  
   @endif
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('public/Design6/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    
  
    <link href="{{ asset('public/Design5/css/select2.min.css') }}" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('public/Design6/lib/animate/animate.min.css') }}" />
    <!-- Style CSS -->
 
    <!-- ========== End Stylesheet ========== -->
    @if(App::getLocale() == 'ar')
        <link rel="stylesheet" href="{{ asset('public/Design6/css/bootstrap.rtl.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/Design6/css/style-ar.css') }}?v=<?php echo filemtime("Design6/css/style-ar.css"); ?>" />
        <link rel="stylesheet" href="{{ asset('public/Design6/css/responsive-ar.css') }}?v=<?php echo filemtime("Design6/css/responsive.css"); ?>" />

       @else
          <link rel="stylesheet" href="{{ asset('public/Design6/css/style.css') }}?v=<?php echo filemtime("Design6/css/style.css"); ?>" />
    <!-- Responsive CSS -->
    <link rel="stylesheet" href="{{ asset('public/Design6/css/responsive.css') }}?v=<?php echo filemtime("Design6/css/responsive.css"); ?>" />
    @endif
    <style>
        .mt-10 {
            margin-top: 135px !important;
        }
    </style>
    @yield('style')

    {!! $configration->header_code !!}

</head>

<body>

    <header class="fixed-top navbar-blur border-bottom border-secondary-subtle web-view">
        <div class="container px-4">
            <div class="d-flex align-items-center justify-content-between navbar-height">
                <!-- Logo Section -->
                <a class="d-flex align-items-center gap-2 text-decoration-none text-dark" href="{{ url('/') }}">
                    <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->logo }}" alt="" class="">
                </a>
                <div class="d-md-flex align-items-center g-5">
                    <nav class="d-flex gap-4">
                        <a href="{{ url('/') }}" class="nav-link custom-link ">{{ trans('home.Home') }}</a>
                        <a href="{{ route('packages') }}" class="nav-link custom-link ">{{ trans('home.packages') }}</a>
                        <a href="{{ route('menu') }}" class="nav-link custom-link ">{{ trans('home.Menu') }}</a>
                        <a href="{{ route('about_us') }}" class="nav-link custom-link ">{{ trans('home.About Us') }}</a>
                        <a href="{{ route('contact_us') }}" class="nav-link custom-link ">{{ trans('home.Contact Us') }}</a>
                    </nav>
                </div>
                <div class="d-md-flex align-items-center gap-4 ">
                    
                    <div class="d-flex align-items-center gap-3">
                        @if($setting->add_to_cart_status == 1)
                        <a href="{{ route('cart') }}" class="inline-flex  btn main-outline-btn   btn-sign-in align-items-center position-relative" type="button">
                            <img src="{{ asset('public/Design6/images/solar_cart.png') }}" alt="">
                            <span class="cart_badge d-flex justify-content-center align-items-center cart_items_count_show">{{ $cart_item_count }}</span>
                        </a>
                        @endif
                        
                        @if(App::getLocale() == 'en')
                        <a href="{{ route('localization', 'ar') }}" class="inline-flex  btn main-outline-btn   btn-sign-in align-items-center position-relative">
                            {{ trans('home.AR') }}
                        </a>
                        @else
                        <a href="{{ route('localization', 'en') }}" class="inline-flex  btn main-outline-btn   btn-sign-in align-items-center position-relative">
                            {{ trans('home.EN') }}
                        </a>
                        @endif
                        
                        @guest
                            <a class="btn main-outline-btn btn-sign-in" href="{{ route('login') }}">{{ trans('home.login') }}</a>
                            <a class="btn  rounded-3 main-btn auth_header_btn" href="{{ route('register') }}">{{ trans('home.Signup') }}</a>
                        @else
                            <nav class="navbar navbar-expand-lg">
                                <div class="collapse navbar-collapse">
                                    <ul class="navbar-nav align-items-center">
                                        {{--
                                        @if($setting->hotline != null && $setting->hotline != '')
                                        <li class="nav-link ms-3">
                                            <a href="javascript:void(0)" class="pr-0">
                                                <div class="help_image">
                                                    <img src="{{ asset('uploads/configuration/source') }}/{{ $setting->hotline }}" alt="">
                                                </div>
                                            </a>
                                        </li>
                                        @endif
                                        --}}
                                        <li class="nav-link dropdown ms-3">
                                            <a href="javascript:void(0)" class="dropdown" id="accountDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                                <span> <img src="{{ asset('public/Design5/img/icons/user.png') }}" alt="user"></span>
                                                {{ trans('home.Account') }}
                                            </a>

                                            <ul class="dropdown-menu p-0 dropdown-menu-profile" aria-labelledby="accountDropdown">

                                                <li>
                                                    <a class="sub-menu-link px-0" href="{{ route('profile') }}">{{ trans('home.profile') }}</a>
                                                </li>
                                                @if($setting->add_to_cart_status == 1)
                                                <li>
                                                    <a class="sub-menu-link px-0" href="{{ route('current_orders') }}">{{ trans('home.current_orders') }}</a>
                                                </li>
                                                <li>
                                                    <a class="sub-menu-link px-0" href="{{ route('previous_orders') }}">{{ trans('home.previous_orders') }}</a>
                                                </li>
                                                @endif
                                                
                                                <li>
                                                    <a class="sub-menu-link px-0" href="{{ route('edit_profile') }}">{{ trans('home.edit_profile') }}</a>
                                                </li>
                                                @if($setting->add_to_cart_status == 1)
                                                <li>
                                                    <a class="sub-menu-link px-0" href="{{ route('wallet') }}">{{ trans('home.wallet') }}</a>
                                                </li>
                                                <li>
                                                    <a class="sub-menu-link px-0" href="{{ route('addresses.index') }}">{{ trans('home.addresses') }}</a>
                                                </li>
                                                @endif
                                                <li>
                                                    <a class="sub-menu-link px-0" href="#" onclick="event.preventDefault(); document.getElementById('logout-form-topbar').submit();">
                                                        {{ trans('home.logout') }}
                                                    </a>
                                                </li>
                                                <form id="logout-form-topbar" action="{{ route('logout') }}" method="POST" style="display:none;">
                                                    @csrf
                                                </form>

                                            </ul>
                                        </li>


                                    </ul>
                                </div>
                            </nav>
                        @endguest
                    </div>

                </div>


            </div>
        </div>
    </header>
    <header class="p-3 header-mobile mobile-view">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <div class="side-menu-close d-flex d-lg-none flex-wrap flex-column align-items-center justify-content-center menu-mobile">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                    <a href="#" class="inline-flex  btn main-outline-btn   btn-sign-in align-items-center position-relative" type="button">
                        <img src="{{ asset('public/Design6/images/solar_cart.png') }}" alt="">
                        <span class="cart_badge d-flex justify-content-center align-items-center">1</span>
                    </a>
                </div>
                <div class="">
                    <div class="header-logo">
                        <a class="d-flex align-items-center gap-2 text-decoration-none text-dark" href="#">
                            <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->logo }}" alt="">
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <div class="side-menu-wrap">
        <nav class="navbar side-menu-nav">
            <ul class="main-menu d-flex flex-column flex-lg-row align-items-lg-center list-unstyled p-0 m-0">
                <li class="nav-item">
                    <a href="{{ url('/') }}" class="nav-link">{{ trans('home.Home') }}</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('menu') }}" class="nav-link ">{{ trans('home.Menu') }}</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('about_us') }}" class="nav-link ">{{ trans('home.About Us') }}</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('contact_us') }}" class="nav-link ">{{ trans('home.Contact Us') }}</a>
                </li>
                @guest
                <li class="nav-item px-3 mb-3">
                    <a href="{{ route('login') }}" class="btn main-btn  w-100">{{ trans('home.login') }}</a>
                </li>
                <li class="nav-item my-3 px-3">
                    <a href="{{ route('register') }}" class="btn  main-btn w-100">{{ trans('home.Signup') }}</a>
                </li>
                @else
                <li class="nav-item my-3 px-3">
                    <a href="{{ route('profile') }}" class="btn main-btn w-100">{{ trans('home.profile') }}</a>
                </li>
                @if($setting->add_to_cart_status == 1)
                <li class="nav-item my-3 px-3">
                    <a href="{{ route('current_orders') }}" class="btn   main-btn w-100">{{ trans('home.current_orders') }}</a>
                </li>
                <li class="nav-item my-3 px-3">
                    <a href="{{ route('previous_orders') }}" class="btn   main-btn w-100">{{ trans('home.previous_orders') }}</a>
                </li>
                @endif
                
                <li class="nav-item my-3 px-3">
                    <a href="{{ route('edit_profile') }}" class="btn   main-btn w-100">{{ trans('home.edit_profile') }}</a>
                </li>
                
                @if($setting->add_to_cart_status == 1)
                <li class="nav-item my-3 px-3">
                    <a href="{{ route('wallet') }}" class="btn main-btn w-100">{{ trans('home.wallet') }}</a>
                </li>
                <li class="nav-item my-3 px-3">
                    <a href="{{ route('addresses.index') }}" class="btn  main-btn w-100">{{ trans('home.addresses') }}</a>
                </li>
                @endif
                <li class="nav-item my-3 px-3">
                    <a class="btn   main-btn w-100" href="#" onclick="event.preventDefault(); document.getElementById('logout-form-topbar').submit();">
                        {{ trans('home.logout') }}
                    </a>
                </li>
                <form id="logout-form-topbar" action="{{ route('logout') }}" method="POST" style="display:none;">
                    @csrf
                </form>

                @endguest
            </ul>
        </nav>
        <div class="side-menu-close d-flex flex-wrap flex-column align-items-center justify-content-center">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>

    @if (session()->has('msg'))
        <section id="bar" class="animate__animated  animate__fadeInRight animate__delay-4s">
            <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
                <p>{{ session()->pull('msg', 'default') }}</p>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        </section>
    @endif

    @if (session()->has('error_msg'))
        <section id="bar" class="animate__animated  animate__fadeInRight animate__delay-4s">
            <div class="alert alert-danger alert-dismissible fade show text-center" role="alert">
                <p>{{ session()->pull('error_msg', 'default') }}</p>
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
    <!-- End Header -->
    @yield('content')

    <footer class="footer">
        <div class="container">
            <div class="row gy-4">

                <!-- Logo -->
                <div class="col-lg-3 col-md-6">
                    <div class="footer-logo">
                        <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->logo }}" alt="">
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="col-lg-3 col-md-6">
                    <h6>{{ trans('home.Quick Links') }}</h6>
                    <ul>
                        <li><a href="{{ url('/') }}">{{ trans('home.Home') }}</a></li>
                        <li><a href="{{ route('menu') }}">{{ trans('home.Menu') }}</a></li>
                        <li><a href="{{ route('about_us') }}">{{ trans('home.About Us') }}</a></li>
                        <li><a href="{{ route('contact_us') }}">{{ trans('home.Contact Us') }}</a></li>
                    </ul>
                </div>

                <!-- Useful Links -->
                <div class="col-lg-3 col-md-6">
                    <h6>{{ trans('home.Useful Links') }}</h6>
                    <ul>
                        @foreach ($pages as $page)
                            <li>
                                <a href="{{ route('show_page', ['id' => $page->id, 'title_en' => $page->title_en]) }}">{{ App::getLocale() == 'en' ? $page->title_en : $page->title_ar }}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Follow Us -->
                <div class="col-lg-3 col-md-6">
                    <h6>{{ trans('home.Follow Us') }}</h6>
                    <div class="social-icons">
                        <a href="{{ $setting->facebook }}"><img src="{{ asset('public/Design6/images/ri_facebook-fill.png') }}" alt=""></a>
                        <a href="{{ $setting->instgram }}"><img src="{{ asset('public/Design6/images/mdi_instagram.png') }}" alt=""></a>
                        <a href="{{ $setting->youtube }}"><img src="{{ asset('public/Design6/images/mdi_youtube.png') }}" alt=""></a>
                    </div>
                </div>

            </div>

            <!-- Copyright -->
            <div class="footer-bottom ">
                © {{ $configration->name }} {{ trans('home.All Rights Reserved') }}
            </div>
        </div>
    </footer>
    <!-- Start Footer ============================================= -->

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="{{ asset('public/Design6/js/popper.min.js') }}"></script>
    <script src="{{ asset('public/Design6/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('public/Design6/lib/wow/wow.min.js') }}"></script>
    <script src="{{ asset('public/Design5/js/select2.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/wow/1.1.2/wow.min.js" integrity="sha512-Eak/29OTpb36LLo2r47IpVzPBLXnAMPAVypbSZiZ4Qkf8p/7S/XRG5xp7OKWPPYfJT6metI+IORkR5G8F900+g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <!-- Custom JS -->
    
    @if(App::getLocale() == 'en')
    <script src="{{ asset('public/Design6/js/custom.js') }}"></script>
    @else
    <script src="{{ asset('public/Design6/js/custom-rtl.js') }}"></script>
    @endif
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyB2DM4_HwOA3s6WsWcyhRt5Q_NO9CoxZpU&callback=initMap" async defer></script>
    
    @if (session()->has('branch_close'))
        <script>
            Swal.fire({
                icon: 'error',
                title: '{{ session()->pull('branch_close') }}',
                showConfirmButton: false,
                timer: 2500
            });
        </script>
    @endif

    @yield('script')
    
    @if($setting->add_to_cart_status == 1)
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
    @endif

</body>

</html>
