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
    <!--<link rel="stylesheet" href="{{ asset('Design4/css/bootstrap-datepicker.css') }}">-->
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
            -webkit-animation-delay: 1s;
            animation-delay: 1s;
            -webkit-animation-delay: calc(var(--animate-delay)*6);
            animation-delay: calc(var(--animate-delay)*6);
        }
    </style>
    @yield('style')
    
    {!! $configration->header_code !!}
</head>



<body>


    <!--offcanvas menu area start-->
    <div class="body_overlay">

    </div>
    <div class="offcanvas_menu">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="offcanvas_menu_wrapper">
                        <div class="canvas_close">
                            <a href="javascript:void(0)"><i class="ion-android-close"></i></a>
                        </div>
                        <div class="welcome_text text-center">
                            <p>{{trans('home.Welcome to')}} {{$configration->name}}</p>
                        </div>
                        <div id="menu" class="text-left ">
                            <ul class="offcanvas_main_menu">
                                <li class="menu-item-has-children active">
                                    <a href="{{url('/')}}">{{trans('home.home')}}</a>
                                </li>
                                <li class="{{ (request()->segment(1) == 'menu')?'active':'' }}">
                                        <a href="{{ route('menu') }}">{{ trans('home.menu') }}</a>
                                    </li>
                                    
                                    <li class="{{ (request()->segment(1) == 'about_us')?'active':'' }}">
                                        <a href="{{ route('about_us') }}">{{ trans('home.about_us') }}</a>
                                    </li>
                                    <li class="{{ (request()->segment(1) == 'blogs')?'active':'' }}">
                                        <a href="{{ route('blogs') }}">{{ trans('home.blogs') }}</a>
                                    </li>
                                    <li class="{{ (request()->segment(1) == 'contact_us')?'active':'' }}">
                                        <a href="{{ route('contact_us') }}">{{ trans('home.contact_us') }}</a>
                                    </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--offcanvas menu area end-->
    
    
<!--mini cart-->
    <div class="mini_cart">
        @if($cart != null && $cart != '' && $cart->getCartMeals != null && count($cart->getCartMeals) > 0)
        <div class="cart_gallery">
            <div class="cart_close">
                <div class="cart_text">
                    <h3>{{trans('home.cart')}}</h3>
                </div>
                <div class="mini_cart_close">
                    <a href="javascript:void(0)"><i class="ion-android-close"></i></a>
                </div>
            </div>
            @foreach($cart->getCartMeals as $cart_meal)
            <div class="cart_item">
                <div class="cart_img">
                    <a href="{{ route('show_meal',$cart_meal->meal_id) }}"><img src="{{ url('uploads/meals/source') }}/{{ $cart_meal->getMeal->image }}" alt=""></a>
                </div>
                <div class="cart_info">
                    <a href="{{ route('show_meal',$cart_meal->meal_id) }}">
                        {{(App::getLocale() == 'en')?$cart_meal->meal_title_en:$cart_meal->meal_title_ar}}
                    </a>
                        <button type="button" class="minus" data-itemid="{{ $cart_meal->id }}" data-cartid="{{ $cart->id }}">-</button>
                        <input value="{{ $cart_meal->quantity }}">
                        <button type="button" class="plus" data-itemid="{{ $cart_meal->id }}" data-cartid="{{ $cart->id }}">+</button>               
                    
                    </div>
                <div class="cart_remove">
                    <button class="btn btn-danger mt-5 delete-item" data-itemid="{{ $cart_meal->id }}" data-cartid="{{ $cart->id }}" type="button" ><i class="fa fa-trash" aria-hidden="true"></i></button>

                </div>
            </div>
            @endforeach
        </div>
        <div class="mini_cart_table">
            <div class="cart_table_border">
                <div class="cart_total">
                    <span>{{trans('home.primary_price')}}</span>
                    <span class="price">{{ $cart->primary_price }} {{ __('home.EGP') }}</span>
                </div>
                
                <div class="cart_total">
                    <span>{{trans('home.delivery_cost')}}</span>
                    <span class="price">{{ $cart->delivery_cost }} {{ __('home.EGP') }}</span>
                </div>
                
                <div class="cart_total">
                    <span>{{trans('home.vat_cost')}}</span>
                    <span class="price">{{ $cart->vat_cost }} {{ __('home.EGP') }}</span>
                </div>
                
                <div class="cart_total">
                    <span>{{trans('home.service_charge_cost')}}</span>
                    <span class="price">{{ $cart->service_charge_cost }} {{ __('home.EGP') }}</span>
                </div>
                @if($cart->coupon_cost != null && $cart->coupon_cost != '' && $cart->coupon_cost > 0)
                <div class="cart_total">
                    <span>{{trans('home.coupon_cost')}}</span>
                    <span class="price">{{ $cart->coupon_cost }} {{ __('home.EGP') }}</span>
                </div>
                @endif
                @if($cart->offer_discount != null && $cart->offer_discount != '' && $cart->offer_discount > 0)
                <div class="cart_total">
                    <span>{{trans('home.offer_discount')}}</span>
                    <span class="price">{{ $cart->offer_discount }} {{ __('home.EGP') }}</span>
                </div>
                @endif
                <div class="cart_total">
                    <span>{{trans('home.total_price')}} {{ __('home.including_vat') }}</span>
                    <span class="price">{{ $cart->offer_discount }} {{ __('home.EGP') }}</span>
                    @if(($cart->coupon_cost != null && $cart->coupon_cost != '' && $cart->coupon_cost > 0) || ($cart->offer_discount != null && $cart->offer_discount != '' && $cart->offer_discount > 0))
                        <span class="price">{{ $cart->net_price }} {{ __('home.EGP') }}</span>
                    @else
                        <span class="price">{{ $cart->total_price }} {{ __('home.EGP') }}</span>
                    @endif
                </div>
                
            </div>
        </div>
        <div class="mini_cart_footer">
            <div class="cart_button">
                <a href="{{route('cart')}}">{{trans('home.View cart')}}</a>
            </div>
            <!--<div class="cart_button">-->
            <!--    <a href="checkout.html"><i class="fa fa-sign-in"></i> Checkout</a>-->
            <!--</div>-->
        </div>
        @else
        <div>
            {{trans('home.no data')}}
        </div>
        @endif
    </div>
    <!--mini cart end-->

    <!-- page search box -->
    <div class="page_search_box">
        <div class="search_close">
            <i class="ion-close-round"></i>
        </div>
        <form class="border-bottom" action="#">
            <input class="border-0" placeholder="Search products..." type="text">
            <button type="submit"><span class="pe-7s-search"></span></button>
        </form>
    </div>

    <!--header area start-->
    <header class="header_section">
        <div class="header_top">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="header_top_inner d-flex justify-content-between">
                            <div class="welcome_text">
                                <p>{{ $configration->main_address }}</p>
                            </div>
                            <div class="header_top_sidebar d-flex align-items-center">
                                <ul class="d-flex">
                                    <li><i class="icofont-phone"></i> <a href="tel:{{ $setting->phone1 }}">{{ $setting->phone1 }}</a>
                                    </li>
                                    <li><i class="icofont-envelope"></i> <a
                                            href="{{ $configration->main_address }}">{{ $configration->main_address }}</a></li>
                                    <li class="account_link"> <i class="icofont-user-alt-7"></i><a href="#">{{ trans('home.Account')}}</a>
                                    
                                        <ul class="dropdown_account_link">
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
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="main_header d-flex justify-content-between align-items-center">
                        <div class="header_logo">
                            <a class="sticky_none" href="{{url('/')}}"><img src="{{ asset('uploads/configuration/source') }}/{{ $configration->logo }}" alt=""></a>
                        </div>
                        <!--main menu start-->
                        <div class="main_menu d-none d-lg-block">
                            <nav>
                                <ul class="d-flex">
                                    
                                    <li class="{{ (request()->segment(1) == '')?'active':'' }}">
                                        <a href="{{ route('home') }}" >{{ trans('home.home') }}</a>
                                    </li>
                                    
                                    <li class="{{ (request()->segment(1) == 'menu')?'active':'' }}">
                                        <a href="{{ route('menu') }}">{{ trans('home.menu') }}</a>
                                    </li>
                                    
                                    <li class="{{ (request()->segment(1) == 'about_us')?'active':'' }}">
                                        <a href="{{ route('about_us') }}">{{ trans('home.about_us') }}</a>
                                    </li>
                                    <li class="{{ (request()->segment(1) == 'blogs')?'active':'' }}">
                                        <a href="{{ route('blogs') }}">{{ trans('home.blogs') }}</a>
                                    </li>
                                    <li class="{{ (request()->segment(1) == 'contact_us')?'active':'' }}">
                                        <a href="{{ route('contact_us') }}">{{ trans('home.contact_us') }}</a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                        <!--main menu end-->
                        
                        <div class="header_account">
                            <ul class="d-flex">
                                <li class="header_search"><a href="javascript:void(0)"><i class="pe-7s-search"></i></a>
                                </li>
                                <!--<li class="header_wishlist"><a href="wishlist.html"><i class="pe-7s-like"></i></a></li>-->
                                <li class="shopping_cart"><a href="javascript:void(0)"><i class="pe-7s-shopbag"></i></a>
                                    <span class="item_count">
                                        @if(!empty($cart))
                                         {{$cart_item_count}}
                                        @else
                                        
                                        0
                                        @endif
                                    </span>
                                </li>
                            </ul>
                            <div class="canvas_open">
                                <a href="javascript:void(0)"><i class="ion-navicon"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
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
    </header>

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
    @yield('content')



    <!--footer area start-->
    <footer class="footer_widgets">
        <div class="container">
          
            <div class="main_footer">
                <div class="row">
                    <div class="col-12">
                        <div class="main_footer_inner d-flex">
                            <div class="footer_widget_list contact footer_list_width">
                                <h3>{{trans('home.Contact Us')}}</h3>
                                <div class="footer_contact_desc">
                                    <p>{{trans('home.If you have any question.please contact us at')}} <a href="mailto:{{ $setting->email }}">{{ $setting->email }}</a></p>
                                </div>
                                <div class="footer_contact_info">
                                    <div class="footer_contact_info_list d-flex align-items-center">
                                        <div class="footer_contact_info_icon">
                                            <span class="pe-7s-map-marker"></span>
                                        </div>
                                        <div class="footer_contact_info_text">
                                            <p>{{ $configration->main_address }}</p>
                                        </div>
                                    </div>
                                    <div class="footer_contact_info_list d-flex align-items-center">
                                        <div class="footer_contact_info_icon">
                                            <span class="pe-7s-phone"></span>
                                        </div>
                                        <div class="footer_contact_info_text">
                                            <ul>
                                                @if(!empty($setting->phone2))
                                                <li><a href="tel:{{ $setting->phone2 }}">{{ $setting->phone2 }}</a>
                                                </li>
                                                @endif
                                                @if(!empty($setting->phone3))
                                                <li><a href="tel:{{ $setting->phone3 }}">{{ $setting->phone3 }}</a>
                                                </li>
                                                @endif
                                            </ul>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div class="footer_menu_widget footer_list_width middle d-flex">
                                <div class="footer_widget_list">
                                    <h3>{{trans('home.Information')}}</h3>
                                    <div class="footer_menu">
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
                                <div class="footer_widget_list">
                                    <h3>Account</h3>
                                    <div class="footer_menu">
                                        <ul>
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
                                                
                                                @endif
                                        </ul>
                                    </div>
                                </div>
                            </div>
                           {{-- <div class="footer_widget_list footer_list_width">
                                <h3>newsletter</h3>
                                <div class="footer_newsletter">
                                    <div class="newsletter_desc">
                                        <p>If you have any question.please
                                            contact us at <a href="contact.html">Send Us a Email</a></p>
                                    </div>

                                    <div class="newsletter_subscribe">
                                        <form id="mc-form">
                                            <input id="mc-email" type="email" autocomplete="off" placeholder="Email Address">
                                            <button id="mc-submit"><i class="ion-arrow-right-c"></i></button>
                                        </form>
                                        <!-- mailchimp-alerts Start -->
                                        <div class="mailchimp-alerts text-centre">
                                            <div class="mailchimp-submitting"></div>
                                            <!-- mailchimp-submitting end -->
                                            <div class="mailchimp-success"></div>
                                            <!-- mailchimp-success end -->
                                            <div class="mailchimp-error"></div>
                                            <!-- mailchimp-error end -->
                                        </div><!-- mailchimp-alerts end -->
                                    </div>
                                    <div class="footer_paypal">
                                        <a href="#"><img src="img/others/paypal.png" alt=""></a>
                                    </div>
                                </div>
                            </div>--}}
                        </div>
                    </div>
                </div>
            </div>
            <div class="footer_bottom">
                <div class="copyright_right text-center">
                    <p>&copy; Copyright {{ date('Y') }}. All Rights Reserved by <a href="https://hyper-design.com/">Hyper-Design</a></p>

                </div>
            </div>
        </div>
    </footer>
    <!--footer area end-->




    <!-- JS
============================================ -->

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
    
<script>

    $('.delete-item').on('click',function(){
        var item_id = $(this).data('itemid');
        var cart_id = $(this).data('cartid');
        
        $('.preloader').removeClass('preloader-deactivate');
            
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            }
        });
        $.ajax({
            url:"{{ route('cartDeleteItem') }}",
            type:'POST',
            data:{item_id:item_id,cart_id:cart_id},
            success:function(data)
            {
                /*$('#cart_div').html(data.html);
                    
                $('#cart_total_price_show').html(data.cart_total_price+' {{ trans('home.EGP') }}');
                $('#cart_items_count_show').html(data.cart_item_count);
                
                $('.preloader').addClass('preloader-deactivate');*/
                location.reload();
            }
        });
    });

    $('.minus').on('click',function(){
        var quantity = parseInt($(this).next().val());
        if(quantity > 1){
            var new_quantity = quantity - 1;
            var item_id = $(this).data('itemid');
            var cart_id = $(this).data('cartid');
            //$(this).next().val((quantity - 1));
            
            $('.preloader').removeClass('preloader-deactivate');
            
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                }
            });
            $.ajax({
                url:"{{ route('cartUpdateQuantity') }}",
                type:'POST',
                data:{new_quantity:new_quantity,item_id:item_id,cart_id:cart_id},
                success:function(data)
                {
                    /*$('#cart_div').html(data.html);
                        
                    $('#cart_total_price_show').html(data.cart_total_price+' {{ trans('home.EGP') }}');
                    $('#cart_items_count_show').html(data.cart_item_count);
                    
                    $('.preloader').addClass('preloader-deactivate');*/
                    location.reload();
                }
            });
        }
    });
    
    $('.plus').on('click',function(){
        var quantity = parseInt($(this).prev().val());
        if(quantity < 10){
            //$(this).prev().val((quantity + 1));
            var new_quantity = quantity + 1;
            var item_id = $(this).data('itemid');
            var cart_id = $(this).data('cartid');
            //$(this).next().val((quantity - 1));
            
            $('.preloader').removeClass('preloader-deactivate');
            
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                }
            });
            $.ajax({
                url:"{{ route('cartUpdateQuantity') }}",
                type:'POST',
                data:{new_quantity:new_quantity,item_id:item_id,cart_id:cart_id},
                success:function(data)
                {
                    /*$('#cart_div').html(data.html);
                        
                    $('#cart_total_price_show').html(data.cart_total_price+' {{ trans('home.EGP') }}');
                    $('#cart_items_count_show').html(data.cart_item_count);
                    
                    $('.preloader').addClass('preloader-deactivate');*/
                    location.reload();
                }
            });
        }
    });
    $('.add_to_cart').on('click',function(){
        
    });
    
</script>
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
