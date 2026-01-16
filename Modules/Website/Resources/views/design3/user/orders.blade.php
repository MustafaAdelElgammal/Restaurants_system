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
    <!-- Start head page -->
    <section id="head-section">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('home.home') }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ trans('home.'.$page_title) }}</li>
                </ol>
            </nav>
            <div class="section-title">
                <h2>Profile</h2>
            </div>
        </div>
    </section>
    <!-- End head page -->
    
    <!-- Start categories -->
     <section id="profile" class="order">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-3">
                    <div class="card">
                        <h3>{{ __('home.my_profile') }}</h3>
                        <ul>
                            <li><a  class="hvr-forward" href="{{ route('profile') }}"><i class="fa-solid fa-user"></i> {{ trans('home.profile') }}</a></li>
                            <li><a class=" hvr-forward" href="{{ route('edit_profile') }}"><i class="fa-solid fa-user-pen"></i>{{ trans('home.edit_profile') }}</a></li>
                            <li><a class=" hvr-forward" href="{{ route('addresses.index') }}"><i class="fa-solid fa-location-dot"></i>{{ trans('home.addresses') }}</a></li>
                        </ul>
                        <hr>
                        <h3>{{ trans('home.orders') }}</h3>
                        <ul>
                            <li><a class="{{ ($page_title == 'current_orders')?'active':'' }} hvr-forward" href="{{ route('current_orders') }}"><i class="fa-solid fa-spinner fa-spin"></i> {{ trans('home.current_orders') }}</a></li>
                            <li><a class="{{ ($page_title == 'previous_orders')?'active':'' }} hvr-forward" href="{{ route('previous_orders') }}"><i class="fa-solid fa-check-double"></i> {{ trans('home.previous_orders') }}</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-9">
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
    </section> 
    
    <!-- End categories -->
    
@endsection