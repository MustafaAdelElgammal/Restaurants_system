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

    <!-- ========== Start Stylesheet ========== -->
    <link href="{{ asset('public/Design5/css/bootstrap.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('public/Design5/css/font-awesome.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('public/Design5/css/flaticon-set.css') }}" rel="stylesheet" />
    <link href="{{ asset('public/Design5/css/owl.carousel.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('public/Design5/css/owl.theme.default.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('public/Design5/css/select2.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('public/Design5/css/animate.css') }}" rel="stylesheet" />

    @if (App::getLocale() == 'ar')
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-rtl/3.4.0/css/bootstrap-rtl.min.css" integrity="sha512-3Lr2MkT5iW+jVhwKFUBa+zQk8Uklef98/3mebU6wNxTzj65enYrFXaeuqPAYWxcQd1GAt9aUBvYHOIcl2SUsKA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <link href="{{ asset('public/Design5/css/style-ar.css') }}?v=<?php echo filemtime("Design5/css/style-ar.css"); ?>" rel="stylesheet">
        <link href="{{ asset('public/Design5/css/responsive-ar.css') }}?v=<?php echo filemtime("Design5/css/responsive-ar.css"); ?>" rel="stylesheet" />
    @else
        <link href="{{ asset('public/Design5/css/style.css') }}?v=<?php echo filemtime("Design5/css/style.css"); ?>" rel="stylesheet">
        <link href="{{ asset('public/Design5/css/responsive.css') }}?v=<?php echo filemtime("Design5/css/responsive.css"); ?>" rel="stylesheet" />

    @endif
    <!-- ========== End Stylesheet ========== -->

    <!-- ========== Google Fonts ========== -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alexandria:wght@100..900&family=Cairo:wght@200..1000&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
    
    @yield('style')

    {!! $configration->header_code !!}

</head>

<body>

    <!-- Header ============================================= -->
    <header class="header-web web-view">
        <!-- lower Header -->
        <section class="lower-header">
            <div class="container-fluid">
                <div class="row justify-content-between align-items-center">
                    <div class="col-5">
                        <ul class="navbar-nav d-flex align-items-center flex-lg-row position-relative">
                            <li class="nav-link">
                                @if (App::getLocale() == 'en')

                                    <a class="dropdown" id="dropdownMenuButton4" data-bs-toggle="dropdown" aria-expanded="false">
                                        <span><img src="{{ asset('public/Design5/img/icons/lang.png') }}" alt="lang" /></span>
                                        {{ trans('home.EN') }}
                                        <span class="pe-2">
                                            <img src="{{ asset('public/Design5/img/icons/ion_chevron-back.png') }}" alt="lang" />
                                        </span>
                                    </a>
                                    <div class="dropdown-menu lang-dropdown" aria-labelledby="dropdownMenuButton4">
                                        <ul class="sub-menu__sub-list px-0 list-unstyled">
                                            <li class="sub-menu__sub-item pb-2">
                                                <a href="{{ route('localization', 'ar') }}" class="sub-menu-link">
                                                    {{ trans('home.AR') }}
                                                </a>
                                            </li>

                                        </ul>
                                    </div>
                                @else
                                    <a class="dropdown" id="dropdownMenuButton4" data-bs-toggle="dropdown" aria-expanded="false">
                                        <span><img src="{{ asset('public/Design5/img/icons/lang.png') }}" alt="lang" /></span>
                                        {{ trans('home.AR') }}
                                        <span class="pe-2">
                                            <img src="{{ asset('public/Design5/img/icons/ion_chevron-back.png') }}" alt="lang" />
                                        </span>
                                    </a>
                                    <div class="dropdown-menu lang-dropdown" aria-labelledby="dropdownMenuButton4">
                                        <ul class="sub-menu__sub-list px-0 list-unstyled">

                                            <li class="sub-menu__sub-item pb-0">
                                                <a href="{{ route('localization', 'en') }}" class="sub-menu-link">
                                                    {{ trans('home.EN') }}

                                                </a>
                                            </li>
                                        </ul>
                                    </div>

                                @endif
                            </li>
                            <li class="nav-link active">
                                <a href="{{ url('/') }}" class="home-link"> {{ trans('home.Home') }} </a>
                            </li>
                            <li class="nav-link">
                                <a href="{{ route('menu') }}" class=""> {{ trans('home.Menu') }} </a>
                            </li>

                            <li class="nav-link">
                                <a href="{{ route('cart') }}" class="">
                                    <span class="count_wrap d-flex justify-content-center cart_items_count_show">
                                        {{ $cart_item_count }}
                                    </span>
                                    <span><img src="{{ asset('public/Design5/img/icons/bxs_cart.png') }}" alt=""></span>
                                </a>
                            </li>

                        </ul>
                    </div>
                    <div class="col-2">
                        <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}" alt="" class="hader-logo"">
                    </div>
                    <div class="col-4">
                        <div class="d-flex justify-content-end nav-section">
                            <nav class="navbar navbar-expand-lg">
                                <div class="collapse navbar-collapse">
                                    <ul class="navbar-nav align-items-center">
                                        <li class="nav-link ms-3">
                                            <a href="javascript:void(0)" class="pr-0">
                                                <div class="help_image">
                                                    <img src="{{ asset('uploads/configuration/source') }}/{{ $setting->hotline }}" alt="">
                                                </div>
                                            </a>
                                        </li>
                                        <!--<li class="nav-link ms-3">-->
                                        <!--    <a href="javascript:void(0)">-->
                                        <!--        <span>-->
                                        <!--            <img src="{{ asset('public/Design5/img/icons/user.png') }}" alt="user">-->
                                        <!--        </span>-->
                                        <!--       {{ trans('home.Profile') }}-->
                                        <!--    </a>-->
                                        <!--</li>-->
                                        <li class="nav-link dropdown ms-3">
                                            <a href="javascript:void(0)" class="dropdown" id="accountDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                                <span> <img src="{{ asset('public/Design5/img/icons/user.png') }}" alt="user"></span>
                                                {{ trans('home.Account') }}
                                                <span class="pe-2">
                                                    <img src="{{ asset('public/Design5/img/icons/ion_chevron-back.png') }}" alt="lang" />
                                                </span>
                                            </a>
                                            <!--<a class="nav-link dropdown-toggle" href="#" id="accountDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">-->
                                            <!--    <i class="icofont-user-alt-7"></i> {{ trans('home.Account') }}-->
                                            <!--</a>-->
                                            <ul class="dropdown-menu p-0 dropdown-menu-profile" aria-labelledby="accountDropdown">
                                                @guest
                                                    <li>
                                                        <a class="sub-menu-link px-0" href="{{ route('login') }}">{{ trans('home.login') }}</a>
                                                    </li>
                                                    <li>
                                                        <a class="sub-menu-link px-0" href="{{ route('register') }}">{{ trans('home.register') }}</a>
                                                    </li>
                                                @else
                                                    <li>
                                                        <a class="sub-menu-link px-0" href="{{ route('profile') }}">{{ trans('home.profile') }}</a>
                                                    </li>
                                                    <li>
                                                        <a class="sub-menu-link px-0" href="{{ route('current_orders') }}">{{ trans('home.current_orders') }}</a>
                                                    </li>
                                                    <li>
                                                        <a class="sub-menu-link px-0" href="{{ route('previous_orders') }}">{{ trans('home.previous_orders') }}</a>
                                                    </li>
                                                    <li>
                                                        <a class="sub-menu-link px-0" href="{{ route('edit_profile') }}">{{ trans('home.edit_profile') }}</a>
                                                    </li>
                                                    <li>
                                                        <a class="sub-menu-link px-0" href="{{ route('wallet') }}">{{ trans('home.wallet') }}</a>
                                                    </li>
                                                    <li>
                                                        <a class="sub-menu-link px-0" href="{{ route('addresses.index') }}">{{ trans('home.addresses') }}</a>
                                                    </li>
                                                    <li>
                                                        <a class="sub-menu-link px-0" href="#" onclick="event.preventDefault(); document.getElementById('logout-form-topbar').submit();">
                                                            {{ trans('home.logout') }}
                                                        </a>
                                                    </li>
                                                    <form id="logout-form-topbar" action="{{ route('logout') }}" method="POST" style="display:none;">
                                                        @csrf
                                                    </form>
                                                @endguest
                                            </ul>
                                        </li>

                                        </li>


                                    </ul>
                                </div>
                            </nav>
                        </div>
                    </div>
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
                </div>
            </div>
        </section>
    </header>
    <header class="px-0 header-mobile mobile-view">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <div class="side-menu-close d-flex d-lg-none flex-wrap flex-column align-items-center justify-content-center menu-mobile">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </div>
                <div class="">
                    <div class="header-logo">
                        <a class="" href="{{ url('/') }}">
                            <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}" alt="logo" class="img-logo-mobile" />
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
                    <a class="nav-link" href="{{ url('/') }}"> {{ trans('home.Home') }} </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('menu') }}"> {{ trans('home.Menu') }} </a>
                </li>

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
                <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        </section>
    @endif

    @if (session()->has('error_msg'))
        <section id="bar" class="animate__animated  animate__fadeInRight animate__delay-4s">
            <div class="alert alert-danger alert-dismissible fade show text-center" role="alert">
                <p>{{ session()->pull('error_msg', 'default') }}</p>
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
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        </section>
    @endif
    <!-- End Header -->
    @yield('content')




    </div>
</div>
    <section>
        <div class="container">
    <div class="row">
        <div class="col-3 d-flex justify-content-end my-md-5 btn_card">
        <a href="{{ route('cart') }}">
            <div class="total_price d-flex justify-content-center align-items-center auto_width">
                <div class="badge_count d-flex justify-content-center align-items-center cart_items_count_show">{{ $cart_item_count }}</div>
                <img src="{{ asset('public/Design5/img/icons/bxs_cart2.png') }}" alt="" class="pr-2">
                @if ($cart != null && $cart != '')
                    @if (($cart->coupon_cost != null && $cart->coupon_cost != '' && $cart->coupon_cost > 0) || ($cart->offer_discount != null && $cart->offer_discount != '' && $cart->offer_discount > 0))
                        <span id="cart_total_price_show">{{ $cart->net_price }} {{ __('home.EGP') }}</span>
                    @else
                        <span id="cart_total_price_show">{{ $cart->total_price }} {{ __('home.EGP') }}</span>
                    @endif
                @else
                    <span id="cart_total_price_show">0 {{ __('home.EGP') }}</span>
                @endif
            </div>
        </a>
    </div>
    </section>
    <!-- Start Footer ============================================= -->
    <footer class="footer">
        <div class="container">
            <div class="row text-white">
                <!-- Logo -->
                <div class="col-12 footer-logo">
                    <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}" alt="Logo" class="img-fluid">
                </div>
            </div>
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-5">
                <!-- Menu -->
                <div class="col">
                    <h6>{{ trans('home.Menu') }}</h6>
                    <a href="{{ url('/') }}">{{ trans('home.Home') }}</a>
                    <a href="{{ route('cart') }}">
                        <span><img src="{{ asset('public/Design5/img/icons/bxs_cart.png') }}" alt=""></span>
                    </a>
                    <a href="{{ route('about_us') }}">{{ trans('home.About Us') }}</a>
                </div>

                <!-- Policies -->
                <div class="col">
                    <h6>{{ trans('home.Privacy policy') }}</h6>
                    @foreach ($pages as $page)
                        <a href="{{ route('show_page', ['id' => $page->id, 'title_en' => $page->title_en]) }}">{{ App::getLocale() == 'en' ? $page->title_en : $page->title_ar }}</a>
                    @endforeach
                    <a href="{{ route('hiring') }}">{{ trans('home.Job applications') }}</a>
                </div>

                <!-- Login / Signup -->
                <div class="col">
                    <h6>{{ trans('home.Login') }}</h6>
                    <!--<a href="{{ route('login') }}">{{ trans('home.Login') }}</a>-->
                    <!--<a href="{{ route('register') }}">{{ trans('home.Signup') }}</a>-->

                    @guest
                        <a href="{{ route('login') }}">{{ trans('home.login') }}</a>
                        <a href="{{ route('register') }}">{{ trans('home.register') }}</a>
                    @else
                        <a href="{{ route('profile') }}">{{ trans('home.profile') }}</a>
                        <a href="{{ route('current_orders') }}">{{ trans('home.current_orders') }}</a>
                        <a href="{{ route('previous_orders') }}">{{ trans('home.previous_orders') }}</a>
                        <a href="{{ route('edit_profile') }}">{{ trans('home.edit_profile') }}</a>
                        <a href="{{ route('wallet') }}">{{ trans('home.wallet') }}</a>
                        <a href="{{ route('addresses.index') }}">{{ trans('home.addresses') }}</a>
                        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form-topbar').submit();">{{ trans('home.logout') }}</a>
                        @endif
                    </div>
                    <!-- Contact -->
                    <div class="col">
                        <h6>{{ trans('home.Talk to us') }}</h6>
                        <div class="num_img"> <img src="{{ asset('uploads/configuration/source') }}/{{ $setting->hotline }}" alt=""></div>
                    </div>
                    <!-- Language + Social -->
                    <div class="col text-md-end">
                        <div class="mb-3 mt-sm-0 mt-4">
                            <div class="nav-link">

                                @if (App::getLocale() == 'en')

                                    <a class="dropdown" id="dropdownMenuButton4" data-bs-toggle="dropdown" aria-expanded="false">
                                        <span><img src="{{ asset('public/Design5/img/icons/lang.png') }}" alt="lang" /></span>
                                        {{ trans('home.EN') }}
                                        <span class="pe-2">
                                            <img src="{{ asset('public/Design5/img/icons/ion_chevron-back.png') }}" alt="lang" />
                                        </span>
                                    </a>
                                    <div class="dropdown-menu lang-dropdown" aria-labelledby="dropdownMenuButton4">
                                        <ul class="sub-menu__sub-list px-0 list-unstyled">
                                            <li class="sub-menu__sub-item pb-2">
                                                <a href="{{ route('localization', 'ar') }}" class="sub-menu-link">
                                                    {{ trans('home.AR') }}
                                                </a>
                                            </li>

                                        </ul>
                                    </div>
                                @else
                                    <a class="dropdown" id="dropdownMenuButton4" data-bs-toggle="dropdown" aria-expanded="false">
                                        <span><img src="{{ asset('public/Design5/img/icons/lang.png') }}" alt="lang" /></span>
                                        {{ trans('home.AR') }}
                                        <span class="pe-2">
                                            <img src="{{ asset('public/Design5/img/icons/ion_chevron-back.png') }}" alt="lang" />
                                        </span>
                                    </a>
                                    <div class="dropdown-menu lang-dropdown" aria-labelledby="dropdownMenuButton4">
                                        <ul class="sub-menu__sub-list px-0 list-unstyled">

                                            <li class="sub-menu__sub-item pb-0">
                                                <a href="{{ route('localization', 'en') }}" class="sub-menu-link">
                                                    {{ trans('home.EN') }}

                                                </a>
                                            </li>
                                        </ul>
                                    </div>

                                @endif
                            </div>
                        </div>

                    </div>
                </div>
                <!-- Bottom text -->
                <div class="footer-bottom mt-3 d-sm-flex justify-content-between align-items-center">

                    <p>© {{ $configration->name }} All Rights Reserved</p>
                    <div class="social-icons d-flex">
                        <a href="{{ $setting->facebook }}"><i class="fab fa-facebook"></i></a>
                        <a href="{{ $setting->instgram }}"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
        </footer>
        <!-- End Footer -->

        <!-- jQuery Frameworks ============================================= -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.1/jquery.min.js" integrity="sha512-aVKKRRi/Q/YV+4mjoKBsE4x3H+BkegoM/em46NNlCqNTmUYADjBbeNefNxYV7giUp0VxICtqdrbqU7iVaeZNXA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.9.2/umd/popper.min.js" integrity="sha512-2rNj2KJ+D8s1ceNasTIex6z4HWyOnEYLVC3FigGOmyQCZc2eBXKgOxQmo3oKLHyfcj53uz4QMsRCWNbLd32Q1g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script src="{{ asset('public/Design5/js/bootstrap.min.js') }}"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <script src="{{ asset('public/Design5/js/select2.min.js') }}"></script>
        <script src="{{ asset('public/Design5/js/owl.carousel.min.js') }}"></script>
        <script src="{{ asset('public/Design5/js/wow.min.js') }}"></script>
        <script src="{{ asset('public/Design5/js/jquery.nice-select.min.js') }}"></script>
        @if (App::getLocale() == 'ar')
            <script src="{{ asset('public/Design5/js/main-ar.js') }}?v=<?php echo filemtime("Design5/js/main-ar.js"); ?>"></script>
        @else
            <script src="{{ asset('public/Design5/js/main.js') }}?v=<?php echo filemtime("Design5/js/main.js"); ?>"></script>
        @endif

        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        @if(in_array(request()->segment(1),['','search','menu','show_meal','cart','checkout']))
            @if ($branch != null && $branch != '' && ! $branch->availability)
            <script>
                Swal.fire({
                    icon: 'error',
                    title: '{{ trans('admin.branch') }} {{ App::getLocale() == 'en' ? $branch->title_en : $branch->title_ar }} {{ $branch->availability_msg }}',
                    showConfirmButton: false,
                    timer: 3000
                });
            </script>
            @endif
        @endif
        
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
