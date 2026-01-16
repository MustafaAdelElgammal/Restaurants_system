<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1, shrink-to-fit=no" name="viewport">
    <meta name="description" content="Hyper Restaurant admin">
    <meta name="author" content="Hyper Design">
    <meta name="keywords" content="">

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}" type="image/x-icon"/>

    <!-- Title -->
    <title>{{ $configration->name }} | {{ __('admin.dashboard') }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!---Fontawesome css-->
    <link href="{{ asset('admin_assets/plugins/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <!---Ionicons css-->
    <link href="{{ asset('admin_assets/plugins/ionicons/css/ionicons.min.css') }}" rel="stylesheet">

    <!---Typicons css-->
    <link href="{{ asset('admin_assets/plugins/typicons.font/typicons.css') }}" rel="stylesheet">

    <!---Feather css-->
    <link href="{{ asset('admin_assets/plugins/feather/feather.css') }}" rel="stylesheet">

    <!---Falg-icons css-->
    <link href="{{ asset('admin_assets/plugins/flag-icon-css/css/flag-icon.min.css') }}" rel="stylesheet">
    
    <!---Style css-->
    @if(app()->getLocale() == 'en')
        <link href="{{ asset('admin_assets/css/style.css') }}" rel="stylesheet">
        <link href="{{ asset('admin_assets/css/custom-style.css') }}" rel="stylesheet">
        <link href="{{ asset('admin_assets/css/skins.css') }}" rel="stylesheet">
        <link href="{{ asset('admin_assets/css/dark-style.css') }}" rel="stylesheet">
        <link href="{{ asset('admin_assets/css/custom-dark-style.css') }}" rel="stylesheet">
    @else
        <link href="{{ asset('admin_assets/css-rtl/style.css') }}" rel="stylesheet">
        <link href="{{ asset('admin_assets/css-rtl/custom-style.css') }}" rel="stylesheet">
        <link href="{{ asset('admin_assets/css-rtl/skins.css') }}" rel="stylesheet">
        <link href="{{ asset('admin_assets/css-rtl/dark-style.css') }}" rel="stylesheet">
        <link href="{{ asset('admin_assets/css-rtl/custom-dark-style.css') }}" rel="stylesheet">
    @endif

    <!---Select2 css-->
    <link href="{{ asset('admin_assets/plugins/select2/css/select2.min.css') }}" rel="stylesheet">

    <!--Mutipleselect css-->
    <link rel="stylesheet" href="{{ asset('admin_assets/plugins/multipleselect/multiple-select.css') }}">

    <!---Sidebar css-->
    <link href="{{ asset('admin_assets/plugins/sidebar/sidebar.css') }}" rel="stylesheet">

    <!---Jquery.mCustomScrollbar css-->
    <link href="{{ asset('admin_assets/plugins/jquery.mCustomScrollbar/jquery.mCustomScrollbar.css') }}"
          rel="stylesheet">

    <!---DataTables css-->
    <link href="{{ asset('admin_assets/plugins/datatable/dataTables.bootstrap4.min.css') }}" rel="stylesheet"/>
    <link href="{{ asset('admin_assets/plugins/datatable/responsivebootstrap4.min.css') }}" rel="stylesheet"/>
    <link href="{{ asset('admin_assets/plugins/datatable/fileexport/buttons.bootstrap4.min.css') }}" rel="stylesheet"/>

    <!---Select2 css-->
    <link href="{{ asset('admin_assets/plugins/select2/css/select2.min.css') }}" rel="stylesheet">
    @yield('head')
    <!---Sidemenu css-->
    @if(app()->getLocale() == 'en')
        <link href="{{ asset('admin_assets/plugins/sidemenu/closed-sidemenu.css') }}" rel="stylesheet">
    @else
        <link href="{{ asset('admin_assets/plugins/sidemenu/closed-sidemenu-rtl.css') }}" rel="stylesheet">
    @endif
    <!---Fileupload css-->
    <link href="{{ asset('admin_assets/plugins/fileuploads/css/fileupload.css') }}" rel="stylesheet" type="text/css"/>

    <!---Fancy uploader css-->
    <link href="{{ asset('admin_assets/plugins/fancyuploder/fancy_fileupload.css') }}" rel="stylesheet"/>

    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <style>
        .main-sidebar-body .nav-sub-link {
            font-size: 15px;
        }
        .main-sidebar-body .nav-link{
            font-size: 17px;
        }
        .breadcrumb{
            font-size: 20px;
        }
    </style>
    @yield('style')
</head>

<body class="main-body">
@include('sweetalert::alert')

<!-- Loader -->
<div id="global-loader">
    <img src="{{ asset('admin_assets/img/loader.svg') }}" class="loader-img" alt="Loader">
</div>
<!-- End Loader -->

<!-- Page -->
<div class="page">
    <!-- Sidemenu -->
    <div class="main-sidebar main-sidebar-sticky side-menu">
        <div class="sidemenu-logo">
            <a class="main-logo" href="{{ url('/admin') }}">
                <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->logo }}" class="header-brand-img desktop-logo" alt="logo">
                <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}" class="header-brand-img icon-logo" alt="logo">
                <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->logo }}" class="header-brand-img desktop-logo theme-logo" alt="logo">
                <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}" class="header-brand-img icon-logo theme-logo" alt="logo">
            </a>
        </div>
        <div class="main-sidebar-body">
            <ul class="nav">
                <li class="nav-label">{{ __('admin.dashboard') }}</li>
                <li class="nav-item active show">
                    <a class="nav-link" href="{{ url('/admin') }}"><i class="fe fe-airplay"></i><span class="sidemenu-label">{{ __('admin.dashboard') }}</span></a>
                </li>
                <li class="nav-label">{{ __('admin.applications') }}</li>
                
                @php
                    $show_restaurant = in_array(request()->segment(2),['Table','Company','Bundle','branches','menu_sections','choices','SubChoice','sizes','meals','meal_sizes','areas']);
                @endphp
                
                @if(Auth::guard('admin')->check() && Auth::guard('admin')->user()->canAny(['show_company','Table_show','Bundle_show','branches_show','menu_sections_show','choices_show','SubChoice_show','sizes_show','meals_show','areas_show']))
                <li class="nav-item {{ ($show_restaurant)?'show':'' }}">
                    <a class="nav-link with-sub" href=""><i class="fe fe-layout"></i>
                        <span class="sidemenu-label">{{ __('admin.restaurant') }}</span>
                    </a>
                    <ul class="nav-sub">
                        @can('show_company')
                        <li class="nav-sub-item {{ (request()->segment(2) == 'companies')?'active':'' }}">
                            <a class="nav-sub-link" href="{{ route('admin.companies.index') }}">{{ __('admin.companies') }}</a>
                        </li>
                        @endcan
                        @can('branches_show')
                        <li class="nav-sub-item {{ (request()->segment(2) == 'branches')?'active':'' }}">
                            <a class="nav-sub-link" href="{{ route('branches.index') }}">{{ __('admin.branches') }}</a>
                        </li>
                        @endcan
                        @can('areas_show')
                        <li class="nav-sub-item {{ (request()->segment(2) == 'areas')?'active':'' }}">
                            <a class="nav-sub-link" href="{{ route('areas.index') }}">{{ __('admin.areas') }}</a>
                        </li>
                        @endcan
                        @can('Bundle_show')
                        <li class="nav-sub-item {{ (request()->segment(2) == 'Bundle')?'active':'' }}">
                            <a class="nav-sub-link" href="{{ route('Bundle.index') }}">{{ __('admin.Bundle') }}</a>
                        </li>
                        @endcan
                        @can('menu_sections_show')
                        <li class="nav-sub-item {{ (request()->segment(2) == 'menu_sections')?'active':'' }}">
                            <a class="nav-sub-link" href="{{ route('menu_sections.index') }}">{{ __('admin.menus') }}</a>
                        </li>
                        @endcan
                        @if($package->cross_selling_status == 1)
                            @can('choices_show')
                            <li class="nav-sub-item {{ (request()->segment(2) == 'choices')?'active':'' }}">
                                <a class="nav-sub-link" href="{{ route('choices.index') }}">{{ __('admin.choices') }}</a>
                            </li>
                            @endcan
                            @can('SubChoice_show')
                            <li class="nav-sub-item {{ (request()->segment(2) == 'SubChoice')?'active':'' }}">
                                <a class="nav-sub-link" href="{{ route('SubChoice.index') }}">{{ __('admin.SubChoice') }}</a>
                            </li>
                            @endcan
                        @endif
                        @can('sizes_show')
                        <li class="nav-sub-item {{ (request()->segment(2) == 'sizes')?'active':'' }}">
                            <a class="nav-sub-link" href="{{ route('sizes.index') }}">{{ __('admin.sizes') }}</a>
                        </li>
                        @endcan
                        @can('meals_show')
                    
                        
                        <li class="nav-sub-item {{ in_array(request()->segment(2), ['meals', 'meal_sizes']) ? 'active' : '' }}">
                            <a class="nav-sub-link" href="{{ route('meals.index') }}">
                                {{ __('admin.meals') }}
                            </a>
                        </li>

                        @endcan
                        @if($package->manual_ordering_status == 1) 
                            @can('Table_show')
                            <li class="nav-sub-item {{ (request()->segment(2) == 'Table')?'active':'' }}">
                                <a class="nav-sub-link" href="{{ route('Table.index') }}">{{ __('admin.Table') }}</a>
                            </li>
                            @endcan
                        @endif    
                        
                    </ul>
                </li>
                @endif
                
                @php
                    $show_website = in_array(request()->segment(2),['about_structure','Booking','FormQuestion','FormUserAnswer','SystemNotifications','SmsNotifications','blog_categories','blogs','faqs','testomnials','offers','coupons','ads','slideshow','services','pages']);
                @endphp
                
                @if(Auth::guard('admin')->check() && Auth::guard('admin')->user()->canAny(['about_structure_show','Booking','FormQuestion_show','FormUserAnswer_show','blog_categories_show','SmsNotifications_show','SystemNotifications_show','faqs_show','blogs_show','testomnials_show','services_show','offers_show','coupons_show','ads_show','slideshow_show','pages_show']))
                <li class="nav-item {{ ($show_website)?'show':'' }}">
                    <a class="nav-link with-sub" href=""><i class="fe fe-layers"></i>
                        <span class="sidemenu-label">{{ __('admin.website') }}</span>
                    </a>
                    <ul class="nav-sub">
                        @can('offers_show')
                        <li class="nav-sub-item {{ (request()->segment(2) == 'offers')?'active':'' }}">
                            <a class="nav-sub-link" href="{{ route('offers.index') }}">{{ __('admin.offers') }}</a>
                        </li>
                        @endcan
                        @if($package->coupons_status == 1)
                            @can('coupons_show')
                            <li class="nav-sub-item {{ (request()->segment(2) == 'coupons')?'active':'' }}">
                                <a class="nav-sub-link" href="{{ route('coupons.index') }}">{{ __('admin.coupons') }}</a>
                            </li>
                            @endcan
                        @endif
                        @can('ads_show')
                        <li class="nav-sub-item {{ (request()->segment(2) == 'ads')?'active':'' }}">
                            <a class="nav-sub-link" href="{{ route('ads.index') }}">{{ __('admin.ads') }}</a>
                        </li>
                        @endcan
                        @can('slideshow_show')
                        <li class="nav-sub-item {{ (request()->segment(2) == 'slideshow')?'active':'' }}">
                            <a class="nav-sub-link" href="{{ route('slideshow.index') }}">{{ __('admin.slideshow') }}</a>
                        </li>
                        @endcan
                        @can('pages_show')
                        <li class="nav-sub-item {{ (request()->segment(2) == 'pages')?'active':'' }}">
                            <a class="nav-sub-link" href="{{ route('pages.index') }}">{{ __('admin.pages') }}</a>
                        </li>
                        @endcan
                        
                        @can('services_show')
                        <li class="nav-sub-item {{ (request()->segment(2) == 'services')?'active':'' }}">
                            <a class="nav-sub-link" href="{{ route('services.index') }}">{{ __('admin.services') }}</a>
                        </li>
                        @endcan
                        
                        @can('blog_categories_show')
                        <li class="nav-sub-item {{ (request()->segment(2) == 'blog_categories')?'active':'' }}">
                            <a class="nav-sub-link" href="{{ route('blog_categories.index') }}">{{ __('admin.blog_categories') }}</a>
                        </li>
                        @endcan
                        
                        @can('blogs_show')
                        <li class="nav-sub-item {{ (request()->segment(2) == 'blogs')?'active':'' }}">
                            <a class="nav-sub-link" href="{{ route('blogs.index') }}">{{ __('admin.blogs') }}</a>
                        </li>
                        @endcan
                        @can('testomnials_show')
                        <li class="nav-sub-item {{ (request()->segment(2) == 'testomnials')?'active':'' }}">
                            <a class="nav-sub-link" href="{{ route('testomnials.index') }}">{{ __('admin.testomnials') }}</a>
                        </li>
                        @endcan
                        @can('faqs_show')
                        <li class="nav-sub-item {{ (request()->segment(2) == 'faqs')?'active':'' }}">
                            <a class="nav-sub-link" href="{{ route('faqs.index') }}">{{ __('admin.faqs') }}</a>
                        </li>
                        @endcan
                        @can('about_structure_show')
                        <li class="nav-sub-item {{ (request()->segment(2) == 'about_structure')?'active':'' }}">
                            <a class="nav-sub-link" href="{{ route('about_structure.index') }}">{{ __('admin.about_structure') }}</a>
                        </li>
                        @endcan
                        @can('Booking_show')
                        <li class="nav-sub-item {{ (request()->segment(2) == 'Booking')?'active':'' }}">
                            <a class="nav-sub-link" href="{{ route('Booking.index') }}">{{ __('admin.Booking') }}</a>
                        </li>
                        @endcan
                        @if($package->feedback_status == 1)
                            @can('FormQuestion_show')
                            <li class="nav-sub-item {{ (request()->segment(2) == 'FormQuestion')?'active':'' }}">
                                <a class="nav-sub-link" href="{{ route('FormQuestion.index') }}?form_id=2">{{ __('admin.FormQuestion') }}</a>
                            </li>
                            @endcan
                            @can('FormUserAnswer_show')
                            <li class="nav-sub-item {{ (request()->segment(2) == 'FormUserAnswer')?'active':'' }}">
                                <a class="nav-sub-link" href="{{ route('FormUserAnswer.index') }}?form_id=2">{{ __('admin.FormUserAnswer') }}</a>
                            </li>
                            @endcan
                        @endif    
                        @can('SystemNotifications_show')
                        <li class="nav-sub-item {{ (request()->segment(2) == 'SystemNotifications')?'active':'' }}">
                            <a class="nav-sub-link" href="{{ route('SystemNotifications.index') }}">{{ __('admin.SystemNotifications') }}</a>
                        </li>
                        @endcan
                        @if($package->sms_text_msg_status == 1)
                            @can('SmsNotifications_show')
                            <li class="nav-sub-item {{ (request()->segment(2) == 'SmsNotifications')?'active':'' }}">
                                <a class="nav-sub-link" href="{{ route('SmsNotifications.index') }}">{{ __('admin.SmsNotifications') }}</a>
                            </li>
                            @endcan
                        @endif
                        
                        
                    </ul>
                </li>
                @endif
                
                
               {{--@can('show_production_management')--}}
                <li
                    class="nav-item nav-item-mega {{in_array(request()->segment(2),['recipe_heads','prod_trans_heads'])?'active show' : ''}}">
                    <a class="nav-link with-sub" href=""><i class="fe fe-layers"></i>{{__('admin.Production')}}</a>
                    <div class="nav-sub nav-sub-mega">
                        <div class="container">
                            <div>
                                <ul class="nav">
                                    <li><span>{{__('admin.basic data')}}</span></li>
                                    @can('show_recipe_head')
                                    <li class="nav-sub-item {{ request()->segment(2) == 'recipe_heads' ? 'active' : '' }}">
                                        <a class="nav-sub-link"
                                            href="{{route('admin.recipe_heads.index')}}">{{__('admin.recipe_heads')}}</a>
                                    </li>
                                    @endcan
                                </ul>
                            </div>
                            <div>
                                <ul class="nav">
                                    <li><span>{{__('admin.transactions')}}</span></li>
                                    @can('show_prod_trans_head')
                                    <li
                                        class="nav-sub-item {{ request()->segment(2) == 'prod_trans_heads' ? 'active' : '' }}">
                                        <a class="nav-sub-link"
                                            href="{{route('admin.prod_trans_heads.index')}}">{{__('admin.prod_trans_heads')}}</a>
                                    </li>
                                    <li
                                        class="nav-sub-item {{ request()->segment(2) == 'receive_prod_trans_heads' ? 'active' : '' }}">
                                        <a class="nav-sub-link"
                                            href="{{route('admin.receive_prod_trans_heads.index')}}">{{__('admin.receive_prod_trans_heads')}}</a>
                                    </li>
                                    @endcan
    
                                </ul>
                            </div>
                            <div>
                                <ul class="nav">
                                    <li><span>{{__('admin.Reports')}}</span></li>
                                    @can('show_product_budget_report')
                                    <li
                                        class="nav-sub-item {{ request()->segment(3) == 'product_budget_report' ? 'active' : '' }}">
                                        <a class="nav-sub-link"
                                            href="{{route('admin.receive_prod_trans_heads.product_budget_report')}}">{{__('admin.product_budget_report')}}</a>
                                    </li>
                                    @endcan
                                </ul>
                            </div>
    
                        </div>
                    </div>
                </li>
                {{--@endcan--}}
                
                
                @can('show_store_management')
                <li
                    class="nav-item nav-item-mega {{in_array(request()->segment(2),['receive_items','product','receipt_assets','products','product_categories','product_sub_categories','stores','units','brands',''])?'active show' : ''}}">
                    <a class="nav-link with-sub" href=""><i class="fe fe-layers"></i>{{__('admin.Inventory_Management')}}</a>
                    <div class="nav-sub nav-sub-mega">
                        <div class="container">
                            <div>
                                <ul class="nav">
                                    <li><span>{{__('admin.basic data')}}</span></li>
                                    @can('show_brand')
                                    <li class="nav-sub-item {{ request()->segment(2) == 'brands' ? 'active' : '' }}">
                                        <a class="nav-sub-link"
                                            href="{{ route('admin.brands.index', ['type' => 'product']) }}">{{__('admin.Brands')}}</a>
                                    </li>
                                    @endcan
                                    @can('show_product_category')
                                    <li
                                        class="nav-sub-item {{ request()->segment(2) == 'product_categories' ? 'active' : '' }}">
                                        <a class="nav-sub-link"
                                            href="{{route('admin.product_categories.index', ['type' => 'product'])}}">{{__('admin.ProductCategories')}}</a>
                                    </li>
                                    <li
                                        class="nav-sub-item {{ request()->segment(2) == 'product_sub_categories' ? 'active' : '' }}">
                                        <a class="nav-sub-link"
                                            href="{{route('admin.product_sub_categories.index', ['type' => 'product'])}}">{{__('admin.ProductSubCategories')}}</a>
                                    </li>
                                    @endcan
    
                                    @can('show_product')
                                    <li class="nav-sub-item {{ request()->segment(2) == 'products' ? 'active' : '' }}">
                                        <a class="nav-sub-link"
                                            href="{{route('admin.products.index')}}">{{__('admin.Products')}}</a>
                                    </li>
                                    @endcan
                                    @can('show_store')
                                    <li class="nav-sub-item {{ request()->segment(2) == 'stores' ? 'active' : '' }}">
                                        <a class="nav-sub-link"
                                            href="{{route('admin.stores.index')}}">{{__('admin.Stores')}}</a>
                                    </li>
                                    @endcan
                                    @can('show_unit')
                                    <li class="nav-sub-item {{ request()->segment(2) == 'units' ? 'active' : '' }}">
                                        <a class="nav-sub-link"
                                            href="{{route('admin.units.index')}}">{{__('admin.Units')}}</a>
                                    </li>
                                    @endcan
    
    
                                </ul>
                            </div>
                            
    
                        </div>
                    </div>
                </li>
                @endcan
                
                
                
                
                @php
                    $show_financial = in_array(request()->segment(2),['Atm','FinancialBox','FinancialOperation','FinancialTransfer','ExpenseType','Expenses']);
                @endphp
                
                @if(Auth::guard('admin')->check() && Auth::guard('admin')->user()->canAny(['Atm_show','FinancialBox_show','FinancialOperation_show','ExpenseType_show','Expenses_show']))
                <li class="nav-item {{ ($show_financial)?'show':'' }}">
                    <a class="nav-link with-sub" href=""><i class="fe fe-percent"></i>
                        <span class="sidemenu-label">{{ __('admin.Financial') }}</span>
                    </a>
                    <ul class="nav-sub">
                        @can('Atm_show')
                        <li class="nav-sub-item {{ (request()->segment(2) == 'Atm')?'active':'' }}">
                            <a class="nav-sub-link" href="{{ route('Atm.index') }}">{{ __('admin.Atm') }}</a>
                        </li>
                        @endcan
                        @can('ExpenseType_show')
                        <li class="nav-sub-item {{ (request()->segment(2) == 'ExpenseType')?'active':'' }}">
                            <a class="nav-sub-link" href="{{ route('ExpenseType.index') }}">{{ __('admin.ExpenseType') }}</a>
                        </li>
                        @endcan
                        @can('Expenses_show')
                        <li class="nav-sub-item {{ (request()->segment(2) == 'Expenses')?'active':'' }}">
                            <a class="nav-sub-link" href="{{ route('Expenses.index') }}">{{ __('admin.Expenses') }}</a>
                        </li>
                        @endcan
                        @can('FinancialBox_show')
                        <li class="nav-sub-item {{ (request()->segment(2) == 'FinancialBox')?'active':'' }}">
                            <a class="nav-sub-link" href="{{ route('FinancialBox.index') }}">{{ __('admin.FinancialBox') }}</a>
                        </li>
                        @endcan
                        @can('FinancialOperation_show')
                        <li class="nav-sub-item {{ (request()->segment(2) == 'FinancialOperation')?'active':'' }}">
                            <a class="nav-sub-link" href="{{ route('FinancialOperation.index') }}">{{ __('admin.FinancialOperation') }}</a>
                        </li>
                        @endcan
                        @can('FinancialTransfer_show')
                        <li class="nav-sub-item {{ (request()->segment(2) == 'FinancialTransfer')?'active':'' }}">
                            <a class="nav-sub-link" href="{{ route('FinancialTransfer.index') }}">{{ __('admin.FinancialTransfer') }}</a>
                        </li>
                        @endcan
                        
                       
                    </ul>
                </li>
                @endif
                
                @php
                    $show_orders_reports = in_array(request()->segment(2),['orders','meals_report']);
                @endphp
                
                @if(Auth::guard('admin')->check() && Auth::guard('admin')->user()->canAny(['orders_show','meals_report_show']))
                <li class="nav-item {{ ($show_orders_reports)?'show':'' }}">
                    <a class="nav-link with-sub" href=""><i class="fe fe-book-open"></i>
                        <span class="sidemenu-label">{{ __('admin.orders_reports') }}</span>
                    </a>
                    <ul class="nav-sub">
                        @can('orders_show')
                        <li class="nav-sub-item {{ (request()->segment(2) == 'orders') && !request()->has('status')?'active':'' }}">
                            <a class="nav-sub-link" href="{{ route('admin.orders') }}">{{ __('admin.orders') }}</a>
                        </li>
                        <li class="nav-sub-item {{ (request()->segment(2) == 'orders' && request()->query('status') == '0')?'active':'' }}">
                            <a class="nav-sub-link" href="{{ route('admin.orders') }}?status=0">{{ __('admin.pending orders') }}</a>
                        </li>
                        <li class="nav-sub-item {{ (request()->segment(2) == 'orders' && request()->query('status') == 1)?'active':'' }}">
                            <a class="nav-sub-link" href="{{ route('admin.orders') }}?status=1">{{ __('admin.accepted orders') }}</a>
                        </li>
                        <li class="nav-sub-item {{ (request()->segment(2) == 'orders' && request()->query('status') == 2)?'active':'' }}">
                            <a class="nav-sub-link" href="{{ route('admin.orders') }}?status=2">{{ __('admin.rejected orders') }}</a>
                        </li>
                        @endcan
                        @can('meals_report_show')
                        <li class="nav-sub-item {{ (request()->segment(2) == 'meals_report')?'active':'' }}">
                            <a class="nav-sub-link" href="{{ route('admin.meals_report') }}">{{ __('admin.meals_report') }}</a>
                        </li>
                        @endcan
                        
                    </ul>
                </li> 
                @endif
                
                @php
                    $show_delivery = in_array(request()->segment(2),['delivery','delivery_report','delivery_location','delivery_routes','delivery_balance_operations']);
                @endphp
                
                @if(Auth::guard('admin')->check() && Auth::guard('admin')->user()->canAny(['delivery_report_show','delivery_location_show','delivery_routes_show','delivery_show','delivery_balance_show']))
                <li class="nav-item {{ ($show_delivery)?'show':'' }}">
                    <a class="nav-link with-sub" href=""><i class="fe fe-truck"></i>
                        <span class="sidemenu-label">{{ __('admin.delivery') }}</span>
                    </a>
                    <ul class="nav-sub">
                        @can('delivery_show')
                        <li class="nav-sub-item {{ (request()->segment(2) == 'delivery')?'active':'' }}">
                            <a class="nav-sub-link" href="{{  route('delivery.index') }}">{{ __('admin.delivery') }}</a>
                        </li>
                        @endcan
                        @can('delivery_balance_show')
                        <li class="nav-sub-item {{ (request()->segment(2) == 'delivery_balance_operations')?'active':'' }}">
                            <a class="nav-sub-link" href="{{  route('admin.deliveryBalanceOperations') }}">{{ __('admin.delivery_balance_operations') }}</a>
                        </li>
                        @endcan
                        @can('delivery_report_show')
                        <li class="nav-sub-item {{ (request()->segment(2) == 'delivery_report')?'active':'' }}">
                            <a class="nav-sub-link" href="{{ route('admin.delivery_report') }}">{{ __('admin.delivery_report') }}</a>
                        </li>
                        @endcan
                        @can('delivery_location_show')
                        <li class="nav-sub-item {{ (request()->segment(2) == 'delivery_location')?'active':'' }}">
                            <a class="nav-sub-link" href="{{ route('admin.deliveryLocation') }}">{{ __('admin.delivery_location') }}</a>
                        </li>
                        @endcan
                        @can('delivery_routes_show')
                        <li class="nav-sub-item {{ (request()->segment(2) == 'delivery_routes')?'active':'' }}">
                            <a class="nav-sub-link" href="{{ route('admin.deliveryRoutes') }}">{{ __('admin.delivery_routes') }}</a>
                        </li>
                        @endcan
                        
                    </ul>
                </li>
                @endif
                
                @php
                    $show_crm = in_array(request()->segment(2),['users_segmentations','Customers']);  
                @endphp
                
                @if(Auth::guard('admin')->check() && Auth::guard('admin')->user()->canAny(['users_segmentations_show','CustomerProfile_show']))
                <li class="nav-item {{ ($show_crm)?'show':'' }}">
                    <a class="nav-link with-sub" href=""><i class="fe fe-truck"></i>
                        <span class="sidemenu-label">{{ __('admin.crm_system') }}</span>
                    </a>
                    <ul class="nav-sub">
                        @can('users_segmentations_show')
                        <li class="nav-sub-item {{ (request()->segment(2) == 'users_segmentations')?'active':'' }}">
                            <a class="nav-sub-link" href="{{  route('users_segmentations.index') }}">{{ __('admin.users_segmentations') }}</a>
                        </li>
                        @endcan
                        @can('CustomerProfile_show')
                        <li class="nav-sub-item {{ (request()->segment(2) == 'Customers')?'active':'' }}">
                            <a class="nav-sub-link" href="{{  route('Customers') }}">{{ __('admin.Customers') }}</a>
                        </li>
                        @endcan
                    </ul>
                </li>
                @endif
                
                @php
                    $show_users = in_array(request()->segment(2),['users','contactus','JobApplication','clients_reviews']);
                @endphp
                
                @if(Auth::guard('admin')->check() && Auth::guard('admin')->user()->canAny(['users_show','contactus_show','clients_reviews_show','JobApplication_show']))
                <li class="nav-item {{ ($show_users)?'show':'' }}">
                    <a class="nav-link with-sub" href=""><i class="fe fe-users"></i>
                        <span class="sidemenu-label">{{ __('admin.users') }}</span>
                    </a>
                    <ul class="nav-sub">
                        @can('users_show')
                        <li class="nav-sub-item {{ (request()->segment(2) == 'users')?'active':'' }}">
                            <a class="nav-sub-link" href="{{ route('users.index') }}">{{ __('admin.users') }}</a>
                        </li>
                        @endcan
                        @can('contactus_show')
                        <li class="nav-sub-item {{ (request()->segment(2) == 'contactus')?'active':'' }}">
                            <a class="nav-sub-link" href="{{ route('contactus.index') }}">{{ __('admin.contact_messages') }}</a>
                        </li>
                        @endcan
                        @can('clients_reviews_show')
                        <li class="nav-sub-item {{ (request()->segment(2) == 'clients_reviews')?'active':'' }}">
                            <a class="nav-sub-link" href="{{ route('clients_reviews.index') }}">{{ __('admin.clients_reviews') }}</a>
                        </li>
                        @endcan
                        <li class="nav-sub-item {{ (request()->segment(2) == 'JobApplication')?'active':'' }}">
                            <a class="nav-sub-link" href="{{ route('JobApplication.index') }}">{{ __('admin.JobApplication') }}</a>
                        </li>
                        {{--
                        <li class="nav-sub-item">
                            <a class="nav-sub-link" href="#">{{ __('admin.notifications') }}</a>
                        </li>
                        --}}
                    </ul>
                </li>
                @endif
                
                @php
                    $show_admins = in_array(request()->segment(2),['admins','roles']);
                @endphp
                
                @if(Auth::guard('admin')->check() && Auth::guard('admin')->user()->canAny(['admins_show','roles_show']))
                <li class="nav-item {{ ($show_admins)?'show':'' }}">
                    <a class="nav-link with-sub" href=""><i class="fe fe-user-check"></i>
                        <span class="sidemenu-label">{{ __('admin.admins') }}</span>
                    </a>
                    <ul class="nav-sub">
                        @can('admins_show')
                        <li class="nav-sub-item {{ (request()->segment(2) == 'admins')?'active':'' }}">
                            <a class="nav-sub-link" href="{{ route('admins.index') }}">{{ __('admin.admins') }}</a>
                        </li>
                        @endcan
                        @can('roles_show')
                        <li class="nav-sub-item {{ (request()->segment(2) == 'roles')?'active':'' }}">
                            <a class="nav-sub-link" href="{{ route('roles.index') }}">{{ __('admin.roles') }}</a>
                        </li>
                        @endcan
                        
                        <!--<li class="nav-sub-item">-->
                        <!--    <a class="nav-sub-link" href="{{ route('permissions.index') }}">{{ __('admin.permissions') }}</a>-->
                        <!--</li>-->
                        
                    </ul>
                </li> 
                @endif
                
                @php
                    $show_configrations = in_array(request()->segment(2),['configurations','settings','payment_methods','JobTitle']);
                @endphp
                
                
                @if(Auth::guard('admin')->check() && Auth::guard('admin')->user()->canAny(['configurations_edit','settings_edit','payment_methods_show','JobTitle_create']))
                <li class="nav-item {{ ($show_configrations)?'show':'' }}">
                    <a class="nav-link with-sub" href=""><i class="fe fe-settings"></i>
                        <span class="sidemenu-label">{{ __('admin.configrations') }}</span>
                    </a>
                    <ul class="nav-sub">
                        @can('configurations_edit')
                        <li class="nav-sub-item {{ (request()->segment(2) == 'configurations' && request()->segment(3) == 'en')?'active':'' }}">
                            <a class="nav-sub-link" href="{{ url('admin/configurations/en') }}">{{ __('admin.configration_en') }}</a>
                        </li>
                        <li class="nav-sub-item {{ (request()->segment(2) == 'configurations' && request()->segment(3) == 'ar')?'active':'' }}">
                            <a class="nav-sub-link" href="{{ url('admin/configurations/ar') }}">{{ __('admin.configration_ar') }}</a>
                        </li>
                        @endcan
                        @can('settings_edit')
                        <li class="nav-sub-item {{ (request()->segment(2) == 'settings')?'active':'' }}">
                            <a class="nav-sub-link" href="{{ url('admin/settings') }}">{{ __('admin.settings') }}</a>
                        </li>
                        @endcan
                        
                        @can('payment_methods_show')
                        <li class="nav-sub-item {{ (request()->segment(2) == 'payment_methods')?'active':'' }}">
                            <a class="nav-sub-link" href="{{ route('payment_methods.index') }}">{{ __('admin.payment_methods') }}</a>
                        </li>
                        @endcan
                        @can('JobTitle_create')
                        <li class="nav-sub-item {{ (request()->segment(2) == 'JobTitle')?'active':'' }}">
                            <a class="nav-sub-link" href="{{ route('JobTitle.index') }}">{{ __('admin.JobTitle') }}</a>
                        </li>
                        @endcan
                        <!--@can('translations_edit')-->
                        <!--<li class="nav-sub-item">-->
                        <!--    <a class="nav-sub-link" href="{{ url('translations') }}">{{ __('admin.translations') }}</a>-->
                        <!--</li>-->
                        <!--@endcan-->
                    </ul>
                </li> 
                @endif
               {{-- 
                @php
                    $show_locations = in_array(request()->segment(2),['regions','areas']);
                @endphp
                
                @if(Auth::guard('admin')->check() && Auth::guard('admin')->user()->canAny(['regions_show','areas_show']))
                <li class="nav-item {{ ($show_locations)?'show':'' }}">
                    <a class="nav-link with-sub" href=""><i class="fe fe-layout"></i>
                        <span class="sidemenu-label">{{ __('admin.locations') }}</span>
                    </a>
                    <ul class="nav-sub">
                        @can('regions_show')
                        <li class="nav-sub-item {{ (request()->segment(2) == 'regions')?'active':'' }}">
                            <a class="nav-sub-link" href="{{ route('regions.index') }}">{{ __('admin.regions') }}</a>
                        </li>
                        @endcan
                    
                    </ul>
                </li>
                @endif  --}}
            </ul>
        </div>
    </div>
    <!-- End Sidemenu -->
    <div class="main-content side-content pt-0">
        <!-- Main Header-->
        <div class="main-header side-header sticky">
            <div class="container-fluid">
                <div class="main-header-left">
                    <a class="main-logo d-lg-none" href="{{ url('/admin') }}">
                        <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->logo }}" class="header-brand-img desktop-logo" alt="logo">
                        <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->logo }}" class="header-brand-img icon-logo" alt="logo">
                        <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->logo }}" class="header-brand-img desktop-logo theme-logo" alt="logo">
                        <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->logo }}" class="header-brand-img icon-logo theme-logo" alt="logo">
                    </a>
                    <a class="main-header-menu-icon" href="" id="mainSidebarToggle"><span></span></a>
                </div>
                @if($setting->expiry_date != null && $setting->expiry_date < date('Y-m-d',strtotime('+1 months')))
                <div class="alert alert-danger" role="alert">
                    <h5>{{ __('admin.subscription_expires') }} <b>{{ $setting->expiry_date }}</b> {{ __('admin.please_renew') }}</h5>
                </div>
                @endif
                <div class="main-header-right">
                    {{--
                    <div class="dropdown main-profile-menu">
                        
                        <a class="main-img-user" href="">
                            <i id="notificationIcon" class="fa fa-bell fa-2x"></i>
                            {{ $orders->count()}}
                        </a>
                        <div class="dropdown-menu">
                            @foreach($orders as $order)
                            <a class="dropdown-item" href="{{ route('admin.orders.show',$order->id) }}">
                                {{trans('admin.order no is ')}}{{ $order->id }}
                            </a>
                            @endforeach
                            
                        </div>
                        
                        <a class="main-img-user" href="#">
                            <i id="notificationIcon" class="fa fa-bell fa-2x"></i>
                            <span id="pendingCount">0</span>
                        </a>
                        
                        <div class="dropdown-menu" id="ordersDropdown">
                            <span class="dropdown-item text-muted"> {{trans('home.no_orders')}} </span>
                        </div>
                       

                    </div>
                     --}}
                    <div class="dropdown main-header-notification">
                        <a class="nav-link icon" href="#">
                            <i class="fe fe-bell"></i>
                            
                                <span id="pendingCount" class="pulse bg-danger">0</span>
                            
                        </a>
                        <div class="dropdown-menu" id="ordersDropdown">
                            <span class="dropdown-item text-muted"> {{trans('home.no_orders')}} </span>
                        </div>
                        
                    </div>
                    
                    <div class="dropdown main-profile-menu">
                        <a class="nav-link icon" href="#">
                            <i class="fe fe-globe"></i>
                        </a>
                        <div class="dropdown-menu">
                            
                            @if(App::getLocale() == 'en')
                            <a class="dropdown-item" href="{{ route('setLocalization','ar') }}">
                                {{ __('admin.ar') }}
                            </a>
                            @else
                            <a class="dropdown-item" href="{{ route('setLocalization','en') }}">
                                {{ __('admin.en') }}
                            </a>
                            @endif
                            
                        </div>
                    </div>
                    
                    <div class="dropdown main-profile-menu">
                        <a class="main-img-user" href=""><img alt="avatar" src="{{ asset('admin_assets/') }}/img/users/user.png"></a>
                        <div class="dropdown-menu">
                            <a class="dropdown-item" href="{{ route('admin_profile') }}">
                                {{ __('admin.admin_profile') }}
                            </a>
                            
                            <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                                <i class="fe fe-power"></i>
                                {{trans('admin.log_out')}}
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                    {{ csrf_field() }}
                                </form>
                            </a>
                        </div>
                    </div>
                    <div class="dropdown d-md-flex">
                        <a class="nav-link icon full-screen-link">
                            <i class="fe fe-maximize fullscreen-button"></i>
                        </a>
                    </div>
                    
                </div>
            </div>
        </div>
        <!-- End Main Header-->

        <div class="container-fluid">
            @yield('content')
        </div>

    </div>
    
    <!-- Main Footer-->

<!--End Footer-->
</div>
<!-- End Page -->

<!-- Back-to-top -->
<a href="#top" id="back-to-top"><i class="fe fe-arrow-up"></i></a>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>


<!-- Jquery js-->
<script src="{{ asset('admin_assets/plugins/jquery/jquery.min.js') }}"></script>

<!-- Bootstrap js-->
<script src="{{ asset('admin_assets/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

<!-- Ionicons js-->
<script src="{{ asset('admin_assets/plugins/ionicons/ionicons.js') }}"></script>

<!-- Rating js-->
<script src="{{ asset('admin_assets/plugins/rating/jquery.rating-stars.js') }}"></script>

<!-- Flot js-->
<script src="{{ asset('admin_assets/plugins/jquery.flot/jquery.flot.js') }}"></script>
<script src="{{ asset('admin_assets/plugins/jquery.flot/jquery.flot.resize.js') }}"></script>
<script src="{{ asset('admin_assets/js/chart.flot.sampledata.js') }}"></script>

<!-- Chart.Bundle js-->
<script src="{{ asset('admin_assets/') }}/plugins/chart.js/Chart.bundle.min.js"></script>

<!-- Peity js-->
<script src="{{ asset('admin_assets/plugins/peity/jquery.peity.min.js') }}"></script>

<!-- Jquery-Ui js-->
<script src="{{ asset('admin_assets/plugins/jquery-ui/ui/widgets/datepicker.js') }}"></script>

<!-- Select2 js-->
<script src="{{ asset('admin_assets/plugins/select2/js/select2.min.js') }}"></script>
<script src="{{ asset('admin_assets/js/select2.js') }}"></script>


<!--MutipleSelect js-->
<script src="{{ asset('admin_assets/plugins/multipleselect/multiple-select.js') }}"></script>
<script src="{{ asset('admin_assets/plugins/multipleselect/multi-select.js') }}"></script>

<!-- Jquery.mCustomScrollbar js-->
<script
    src="{{ asset('admin_assets/plugins/jquery.mCustomScrollbar/jquery.mCustomScrollbar.concat.min.js') }}"></script>

<!-- Perfect-scrollbar js-->
<script src="{{ asset('admin_assets/plugins/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>

<script src="{{ asset('admin_assets/js/form-elements.js') }}"></script>

<!-- Sidemenu js-->
<script src="{{ asset('admin_assets/plugins/sidemenu/sidemenu.js') }}"></script>

<!-- Sidebar js-->
<script src="{{ asset('admin_assets/plugins/sidebar/sidebar.js') }}"></script>

<!-- Sticky js-->
<script src="{{ asset('admin_assets/js/sticky.js') }}"></script>

<!-- Dashboard js-->
<script src="{{ asset('admin_assets/js/index.js') }}"></script>

<!-- Custom js-->
<script src="{{ asset('admin_assets/plugins/rating/jquery.rating-stars.js') }}"></script>

<!-- Data Table js -->
<script src="{{ asset('admin_assets/plugins/datatable/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('admin_assets/plugins/datatable/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('admin_assets/js/table-data.js') }}"></script>
<script src="{{ asset('admin_assets/plugins/datatable/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('admin_assets/plugins/datatable/fileexport/dataTables.buttons.min.js') }}"></script>
<script src="{{ asset('admin_assets/plugins/datatable/fileexport/buttons.bootstrap4.min.js') }}"></script>
<script src="{{ asset('admin_assets/plugins/datatable/fileexport/jszip.min.js') }}"></script>
<script src="{{ asset('admin_assets/plugins/datatable/fileexport/pdfmake.min.js') }}"></script>
<script src="{{ asset('admin_assets/plugins/datatable/fileexport/vfs_fonts.js') }}"></script>
<script src="{{ asset('admin_assets/plugins/datatable/fileexport/buttons.html5.min.js') }}"></script>
<script src="{{ asset('admin_assets/plugins/datatable/fileexport/buttons.print.min.js') }}"></script>
<script src="{{ asset('admin_assets/plugins/datatable/fileexport/buttons.colVis.min.js') }}"></script>
<script src="{{ asset('admin_assets/js/advanced-form-elements.js') }}"></script>
<script src="{{ asset('admin_assets/js/chart.flot.js') }}"></script>
<script src="{{ asset('admin_assets/js/tinymce/tinymce.min.js') }}"></script>
<!--Fileuploads js-->
<script src="{{ asset('admin_assets/plugins/fileuploads/js/fileupload.js')}}"></script>
<script src="{{ asset('admin_assets/plugins/fileuploads/js/file-upload.js')}}"></script>

<!--Fancy uploader js-->
<script src="{{ asset('admin_assets/plugins/fancyuploder/jquery.ui.widget.js') }}"></script>
<script src="{{ asset('admin_assets/plugins/fancyuploder/jquery.fileupload.js') }}"></script>
<script src="{{ asset('admin_assets/plugins/fancyuploder/jquery.iframe-transport.js') }}"></script>
<script src="{{ asset('admin_assets/plugins/fancyuploder/jquery.fancy-fileupload.js') }}"></script>
<script src="{{ asset('admin_assets/plugins/fancyuploder/fancy-uploader.js') }}"></script>
<!-- Ion-rangeslider js-->
<script src="{{ asset('admin_assets/plugins/ion-rangeslider/js/ion.rangeSlider.min.js') }}"></script>
@yield('script')
@stack('scripts')
<script>
    $('.publishOrUnpublish').on('click',function(){
        var model = $(this).data('model');
        var ids = [];
        $(':checkbox:checked').each(function(i){
            ids[i] = $(this).val();
        });
        if(ids.length === 0) //tell you if the array is empty
        {
            alert("Please Select atleast one checkbox");
        }
        else
        {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                }
            });
            $.ajax({
                url:"{{ route('admin.change_status_all') }}",
                type:'post',
                data:{model:model,ids:ids},
                success:function(data)
                {
                    location.reload();
                }
            });
        }
            
    });

    function Delete(id) {
        new swal({
            title: 'هل انت متاكد؟',
            text: "عند الحذف لا يمكن استرجاع البيانات",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'نعم احذف'
        }).then((result) => {
            // console.log(result,id);
            if (result) {
                $('#'+id).submit();
            }
        })
    }

    function confirmMessage(action, message) {
        if (message == null)
            message = "{{ __('Are you sure?') }}";
        new swal({
            title: message,
            icon: "warning",
            buttons: true,
            dangerMode: true,
        })
            .then((willDelete) => {
                if (willDelete) {
                    action();
                } else {
                    //
                }
            });
    }

    function error(message) {
        new swal("done !", message, "error");
    }

    function success(message) {
        new swal("done !", message, "success");
    }


    $(document).ready(function () {
        $('.default-datatable').each(function () {
            $(this).DataTable({
                "pageLength": 10,
                dom: 'Bfrtip',
                "sorting": false,
                /*"language": {
                    "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Arabic.json"
                },*/
                buttons: [
                    'copyHtml5',
                    'excelHtml5',
                    'csvHtml5',
                    'pdfHtml5'
                ]
            });
        });
        $('#defaultDatatable').DataTable({
            "pageLength": 10,
            dom: 'Bfrtip',
            "sorting": false,
            buttons: [
                'copyHtml5',
                'excelHtml5',
                'csvHtml5',
                'pdfHtml5'
            ]
        });

        @if (request()->action== 'create')
        $('#createModal').modal('show');
        @endif

        $('.select2').select2({
            'placeholder': 'Choose One'
        });

        setTimeout(function () {
            $('.menu-open-button').click()
        }, 500);


        tinymce.init({
            mode: "specific_textareas",
            mode: "textareas",
            editor_selector: "area1",
            height: 250,
            fontsize_formats: "8pt 10pt 12pt 14pt 18pt 24pt 36pt",
            theme: 'modern',
            @if(app()->getLocale() == 'en')
            directionality: 'ltr',
            @else
            directionality: 'rtl',
            @endif
            plugins: [
                'advlist autolink lists link image charmap print preview hr anchor pagebreak',
                'searchreplace wordcount visualblocks visualchars code fullscreen',
                'insertdatetime media nonbreaking save table contextmenu directionality',
                'emoticons template paste textcolor colorpicker textpattern imagetools jbimages'
            ],
            toolbar1: 'insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image jbimages',
            toolbar2: 'print preview media | forecolor backcolor | fontsizeselect fontselect | ltr rtl',
            //image_advtab: true,
            templates: [
                {title: 'Test template 1', content: 'Test 1'},
                {title: 'Test template 2', content: 'Test 2'}
            ],
            content_css: [
                '//fonts.googleapis.com/css?family=Lato:300,300i,400,400i',
                '//www.tinymce.com/css/codepen.min.css'
            ]
        });
    });

    function datatable(id) {
        $('#' + id).DataTable({
            "pageLength": 10,
            dom: 'Bfrtip',
            "sorting": false,
            "language": {
                "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Arabic.json"
            },
            buttons: [
                'copyHtml5',
                'excelHtml5',
                'csvHtml5',
                'pdfHtml5'
            ]
        });
    }
    
</script>
<!-- Sticky js-->
<script src="{{ asset('admin_assets/js/custom.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

    $(document).ready(function() {
    let soundEnabled = false;
       const bellSound = new Audio('https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3');
    bellSound.preload = 'auto';
    document.addEventListener('click', function enableSound() {
        soundEnabled = true;
        bellSound.play().then(() => {
            bellSound.pause();
            bellSound.currentTime = 0;
            // console.log("✅ الصوت مفعّل وجاهز للاستخدام");
        }).catch(err => console.warn("⚠️ تم تفعيل الصوت ولكن لم يُشغّل بعد:", err));
        document.removeEventListener('click', enableSound);
    }, { once: true }); 
    
    function showPendingOrdersToast(count = 1) {
        if (soundEnabled) {
            bellSound.currentTime = 0;
            bellSound.play().catch(err => console.warn('🔇 تم حظر الصوت تلقائياً:', err));
        }
        
        Swal.fire({
            toast: true,
            position: 'bottom-end',
            icon: 'success',
            title: `🛍️ يوجد ${count} طلب${count > 1 ? 'ات' : ''} قيد الانتظار`,
            showConfirmButton: false,
            timer: 4000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer);
                toast.addEventListener('mouseleave', Swal.resumeTimer);
            }
        });
    }
    
    function fetchApiData() {
        $.ajax({
            url: "{{ route('getPendingOrderNotifications') }}",
            method: "GET",
            dataType: "json",
            success: function (data) {
                // console.log("API Response:", data);
                if (data.count > 0) {
                    showPendingOrdersToast(data.count);
                    let dropdown = $('#ordersDropdown');
                    let pendingCount = $('#pendingCount');
                    dropdown.empty();
        
                    if (data.orders.length === 0) {
                        dropdown.append('<span class="dropdown-item text-muted"> {{trans('home.no_orders')}}</span>');
                        return;
                    }
        
                    const orderText = "{{ trans('admin.order no is ') }}";

                    data.orders.forEach(function (order) {
                        dropdown.append(`
                            <a class="dropdown-item" href="/admin/orders/${order.id}">
                                ${orderText} ${order.id}
                            </a>`);
                    });
                                     
                    pendingCount.text(data.count);
                  
                  
                }
            },
            error: function (xhr, status, error) {
                console.error("API Error:", error);
                Swal.fire({
                    icon: 'error',
                    title: 'خطأ',
                    text: 'حدث خطأ في جلب البيانات',
                    timer: 4000,
                    showConfirmButton: false
                });
            }
        });
    }
    
    fetchApiData();
    
    setInterval(fetchApiData, 30000);
});
</script>

</body>
</html>
