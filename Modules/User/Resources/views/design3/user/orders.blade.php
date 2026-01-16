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
    
    <!-- Start Breadcrumb 
    ============================================= -->
    <div class="breadcrumb-area shadow text-center dark bg-fixed text-light" style="background-image: url({{ asset('uploads/configuration/source') }}/{{ $configration->home_image }});">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h1>{{ trans('home.'.$page_title) }}</h1>
                    <ul class="breadcrumb">
                        <li><a href="{{ route('home') }}"><i class="fas fa-home"></i> {{ __('home.home') }}</a></li>
                        <li class="active">{{ trans('home.'.$page_title) }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumb -->

    <!-- Start 404 
    ============================================= -->
    <div class="profile default-padding">
        <div class="container">
            
            <div class="row">
                @include('user::'.$view_folder_name.'.user.components.user_nav')
                <div class="col-lg-9 col-md-12 profile-info order-info">
                    <h2>{{trans('home.My Orders')}}</h2>
                    @foreach($orders as $order)
                    <a href="{{ route('order_details',$order->id) }}">
                    <div class="info d-flex">
                        <div class="meal-img">
                            <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->logo }}" alt="">
                        </div>
                        <div class="meal-name">
                            <h6>{{ (App::getLocale() == 'en')?$order->getBranch->title_en:$order->getBranch->title_ar }}</h6>
                            <p class="price">{{$order->net_price}} {{ trans('home.EGP') }}</p>
                            <div>
                                <button class="btn btn-theme effect btn-sm" href="#">{{ __('home.'.\Modules\Restaurant\Entities\Order::$status[$order->status]) }}</button>
                            </div>
                        </div>
                    </div>  
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <!-- End 404 -->
    
@endsection