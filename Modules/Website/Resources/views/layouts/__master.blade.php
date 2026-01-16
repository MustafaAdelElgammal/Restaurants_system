<!DOCTYPE html>
<html lang="{{ App::getLocale()}}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @yield('meta')
    
    <title>{{ $configration->name }} | @yield('title')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}" type="image/x-icon"/>
    <link href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel='stylesheet' href="{{ asset('Bait_Elmashweyat/css/uicons-regular-rounded.css') }}">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('Bait_Elmashweyat/css/bootstrap-datepicker.css') }}">
    @if(App::getLocale() == 'ar')
    <link rel="stylesheet" href="{{ asset('Bait_Elmashweyat/css/bootstrap.rtl.min.css') }}">
    @else
    <link rel="stylesheet" href="{{ asset('Bait_Elmashweyat/css/bootstrap.min.css') }}">
    @endif
    <!-- Owl Carousel JS -->
    <link rel="stylesheet" href="{{ asset('Bait_Elmashweyat/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('Bait_Elmashweyat/css/meanmenu.css') }}">
    <link rel="stylesheet" href="{{ asset('Bait_Elmashweyat/css/animate.css')}}">
    <link rel="stylesheet" href="{{ asset('Bait_Elmashweyat/css/hover-min.css') }}">
    <link rel="stylesheet" href="{{ asset('Bait_Elmashweyat/css/flaticon.css') }}">
    <link rel="stylesheet" href="{{ asset('Bait_Elmashweyat/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('Bait_Elmashweyat/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('Bait_Elmashweyat/css/star-rating-svg.css') }}">
    <!-- Nice Select CSS -->
    <link rel="stylesheet" href="{{ asset('Bait_Elmashweyat/css/select2.min.css') }}">
    <!-- Style CSS -->
    <link rel="stylesheet" href="{{ asset('Bait_Elmashweyat/css/style.css') }}">
    <!-- Responsive CSS -->
    <link rel="stylesheet" href="{{ asset('Bait_Elmashweyat/css/responsive.css') }}">
    <!-- RTL CSS -->
    @if(App::getLocale() == 'ar')
    <link rel="stylesheet" href="{{ asset('Bait_Elmashweyat/css/rtl.css') }}">
    @endif
    <style>
        #bar{
            position: fixed;
            z-index: 99;
            max-width: 300px;
            top: 20%;
            left: 10px;
        }
        #bar p{
            margin: 0;
        }
        .animate__animated.animate__delay-6s {
            -webkit-animation-delay: 6s;
            animation-delay: 6s;
            -webkit-animation-delay: calc(var(--animate-delay)*6);
            animation-delay: calc(var(--animate-delay)*6);
        }
    </style>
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
        
        <!-- Menu For Desktop Device -->
        <div class="main-nav">
            <div class="row align-content-center w-100">
                
                <div class="col-4 align-self-center text-left s-pad drop-right mob-hide">
                    <nav class="">
                        <ul class="navbar-nav">
                            
                            <li class="side-nav nav-item">
                                <a href="#" class="nav-link dropdown-toggle"><img src="{{ asset('Bait_Elmashweyat/images/icons/gloab.png') }}">{{ trans('home.'.App::getLocale()) }}</a>
                                <ul class="dropdown-menu">
                                    @if(App::getLocale() == 'en')
                                    <li class="nav-item">
                                        <a href="{{ route('localization','ar') }}" class="nav-link">{{ trans('home.ar') }}</a>
                                    </li>
                                    @else
                                    <li class="nav-item">
                                        <a href="{{ route('localization','en') }}" class="nav-link">{{ trans('home.en') }}</a>
                                    </li>
                                    @endif
                                </ul>
                            </li>
                            <li class="side-nav nav-item">
                                <a href="{{ route('home') }}" class="nav-link">{{ trans('home.home') }}</a>
                            </li>
                            <li class="side-nav nav-item">
                                <a href="{{ route('menu') }}" class="nav-link">{{ trans('home.menu') }}</a>
                            </li>
                            <li class="side-nav nav-item">
                                <a href="{{ route('cart') }}" class="nav-link">{{ trans('home.cart') }} <img src="{{ asset('Bait_Elmashweyat/images/icons/cart.png') }}"></a>
                            </li>
                        </ul>
                    </nav>
                    
                </div>
                <div class="col-4 align-self-center text-center s-pad">
                    <div class="logo">
                        <a class="navbar-brand" href="{{ route('home') }}">
                            <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->logo }}" alt="Logo">
                        </a>
                    </div>
                </div>
                <div class="col-8 col-md-4 align-self-center text-right s-pad drop-right">
                    <nav class="">
                        <ul class="navbar-nav">
                            <li class="side-nav nav-item">
                                <a href="tel:{{ $setting->phone1 }}" class="nav-link img-num">
                                    <img src="{{ url('uploads/configuration/source') }}/{{ $setting->hotline }}">
                                </a>
                            </li>
                            <li class="side-nav nav-item mob-show">
                                <a href="#" class="nav-link dropdown-toggle"><img src="{{ asset('Bait_Elmashweyat/images/icons/gloab.png') }}"><span class="mob-hide">{{ trans('home.'.App::getLocale()) }}</span></a>
                                <ul class="dropdown-menu">
                                    @if(App::getLocale() == 'en')
                                    <li class="nav-item">
                                        <a href="{{ route('localization','ar') }}" class="nav-link">{{ trans('home.ar') }}</a>
                                    </li>
                                    @else
                                    <li class="nav-item">
                                        <a href="{{ route('localization','en') }}" class="nav-link">{{ trans('home.en') }}</a>
                                    </li>
                                    @endif
                                </ul>
                            </li>
                            <li class="side-nav nav-item">
                                <a href="#" class="nav-link dropdown-toggle">
                                    <img src="{{ asset('Bait_Elmashweyat/images/icons/user.png') }}"> <span class="mob-hide">{{ trans('home.profile') }}</span>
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
                            <li class="side-nav nav-item mob-show">
                                <div class="menu">
                                    <div class="navbar-header">
                                        <div class="sidebarCollapse active">
                                            <a href="#" class="nav-link"><i class="fa-solid fa-bars"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </nav>
                    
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
              <img src="{{ asset('Bait_Elmashweyat/images/icons/user.png') }}" alt="...">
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
            @guest
            <li>
                <a href="{{ route('login') }}" class="hvr-forward">{{ trans('home.login') }}</a>
            </li>
            <li>
                <a href="{{ route('register') }}" class="hvr-forward">{{ trans('home.register') }}</a>
            </li>
            @else
            <li>
                <a href="{{ route('profile') }}" class="hvr-forward">{{ trans('home.profile') }}</a>
            </li>
            <li>
                <a href="{{ route('current_orders') }}" class="hvr-forward">{{ trans('home.current_orders') }}</a>
            </li>
            <li>
                <a href="{{ route('previous_orders') }}" class="hvr-forward">{{ trans('home.previous_orders') }}</a>
            </li>
            <li>
                <a href="{{ route('edit_profile') }}" class="hvr-forward">{{ trans('home.edit_profile') }}</a>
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
    <!-- End Navbar -->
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

    <div class="cart-fixed">
        <a href="{{ route('cart') }}">
            <p><img src="{{ asset('Bait_Elmashweyat/images/icons/cart.png') }}"> <span id="cart_total_price_show">{{ $cart_total_price }} {{ trans('home.EGP') }}</span></p>
            <span class="num" id="cart_items_count_show">{{ $cart_item_count }}</span>
        </a>
    </div>
    <!-- Footer -->
    <footer class="footer-area pt-50 pb-50">
        <div class="container-fluid">
            <div class="row">

                <div class="col-sm-6 col-lg-3">
                    <div class="footer-item">
                        <div class="footer-logo">
                            <a class="logo" href="{{ route('home') }}">
                                <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->logo }}" alt="Logo">
                            </a>
                            
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="footer-item">
                        <div class="footer-links">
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
                            </ul>
                        </div>
                    </div>
                </div>
                @if($pages != null && count($pages) > 0)
                <div class="col-6 col-lg-3">
                    <div class="footer-item">
                        <div class="footer-links">
                            <ul>
                                @foreach($pages as $page)
                                <li>
                                    <a href="{{ route('show_page',['id' => $page->id,'link' => ((App::getLocale() == 'en')?$page->title_en:$page->title_ar)]) }}">
                                        {{ (App::getLocale() == 'en')?$page->title_en:$page->title_ar }}
                                    </a>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
                @endif
                
                <div class="col-sm-6 col-lg-3">
                    <div class="footer-item">
                        <div class="footer-social">
                            <h3>Talk to us</h3>
                            <p>
                                <a href="tel:{{ $setting->phone1 }}">
                                    <img src="{{ asset('Bait_Elmashweyat/images/icons/num.png') }}">
                                </a>
                            </p>
                            <a href = "mailto: {{ $setting->email }}"><i class="fa-regular fa-envelope"></i> {{ $setting->email }}</a>
                            <ul>
                                @if($setting->facebook)
                                <li><a href="{{ $setting->facebook }}"><img src="{{ asset('Bait_Elmashweyat/images/icons/facebook.png') }}" alt=""></a></li>
                                @endif
                                @if($setting->instgram)
                                <li><a href="{{ $setting->instgram }}"><img src="{{ asset('Bait_Elmashweyat/images/icons/instgram.png') }}" alt=""></a></li>
                                @endif
                            </ul>
                        </div>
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
                <p>Copyright ©2021 Designed By <a href="https://hyper-design.com/" target="_blank">Hyper Design</a></p>
            </div>
        </div>
    </div>
    <!-- End Copyright -->

    <!-- Go Top -->
    <div class="go-top">
        <i class="fa-solid fa-angle-up"></i>
        <i class="fa-solid fa-angle-up"></i>
    </div>
    <!-- End Go Top -->
    {{--
    <!-- Start Search modal -->
    <div class="modal fade" id="searchModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><i class="fi fi-rr-cross"></i></button>
              </div>
            <div class="modal-body">
                <form action="" >
                    <input type="text" class="form-control">
                    <button class="btn"><i class="fi-rr-search"></i></button>
                </form>
            </div>
          </div>
        </div>
    </div>
    <!-- End Search modal -->
    --}}
    <!-- Essential JS -->
    <script src="{{ asset('Bait_Elmashweyat/js/jquery-3.5.1.min.js') }}"></script>
    <script src="{{ asset('Bait_Elmashweyat/js/popper.min.js') }}"></script>
    <script src="{{ asset('Bait_Elmashweyat/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('Bait_Elmashweyat/js/bootstrap-datepicker.js') }}"></script>
    <!-- Owl Carousel JS -->
    <script src="{{ asset('Bait_Elmashweyat/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('Bait_Elmashweyat/js/jquery.meanmenu.js') }}"></script>
    <!-- Nice Select JS -->
    <script src="{{ asset('Bait_Elmashweyat/js/select2.min.js') }}"></script>
    <script src="{{ asset('Bait_Elmashweyat/js/lazyload.min.js') }}"></script>
    <script src="{{ asset('Bait_Elmashweyat/js/jquery.star-rating-svg.min.js') }}"></script>
    <!-- Custom JS -->
    @if(App::getLocale() == 'ar')
        <script src="{{ asset('Bait_Elmashweyat/js/custom-rtl.js') }}"></script>
    @else
        <script src="{{ asset('Bait_Elmashweyat/js/custom.js') }}"></script>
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
    @yield('script')
</body>

</html>
