@extends('website::layouts.'.$layout_view_name)

@section('meta')
    <meta name="robots" content="noindex">
    <meta name="description" content="{{ $configration->meta_desc }}"/>
    <meta name="keywords" content="{{ $configration->meta_key }}">
    <meta property="og:url" content="{{ route($page_title) }}"/>
    <meta property="og:type" content="article"/>
    <meta property="og:title" content="{{ $configration->name }}"/>
    <meta property="og:description" content="{{$configration->meta_desc}}"/>
    <meta property="og:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}"/>
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $configration->name }}">
    <meta name="twitter:description" content="{{$configration->meta_desc}}">
    <meta name="twitter:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}">
    <link rel="canonical" href="{{route($page_title)}}"/>
@endsection

@section('title')
    {{ trans('home.'.$page_title) }}
@endsection

@section('content')
    
    
    <!-- breadcrumbs area start -->
    <div class="breadcrumbs_aree breadcrumbs_bg mb-110" data-bgimg="img/others/breadcrumbs-bg.png">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumbs_text">
                        <h1>    {{ trans('home.'.$page_title) }}</h1>
                        <ul>
                            <li><a href="{{url('/')}}">{{trans('home.Home')}} </a></li>
                            <li> //     {{ trans('home.'.$page_title) }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- breadcrumbs area end -->
    <div class="account-page-area">
        <div class="container">
            <div class="row">
                     @include('user::'.$view_folder_name.'.user.components.user_nav')

                <div class="col-lg-9">
                    
                            <div class="myaccount-dashboard">
                                 @foreach($orders as $order)
                                    <div class="card">
                                        <a href="{{ route('order_details',$order->id) }}">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0">
                                                  <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->logo }}" alt="...">
                                                </div>
                                                <div class="flex-grow-1 ms-3">
                                                    <h5>{{ (App::getLocale() == 'en')?$order->getBranch->title_en:$order->getBranch->title_ar }}</h5>
                                                    <p>{{ __('home.order_status') }} : {{ __('home.'.\Modules\Restaurant\Entities\Order::$status[$order->status]) }}</p>
                                                    <p><i class="fa-solid fa-calendar"></i> <span>{{ $order->created_at }}</span></p>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                    @endforeach
                            </div>

                  
                </div>
            </div>
        </div>
    </div>

    
@endsection