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
    {{--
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
    --}}
    <!-- Start categories -->
    <section id="cart" class="profile">
        <div class="container">
            <div class="row">
                <div class="col-md-4 pt-100 right-side h-vh bk-blue">
                    <h4 class="mt-3 mb-5">{{ Auth::user()->name }}</h4>
                    <ul class="profile-links">
                        <li><a href="{{ route('profile') }}">{{ trans('home.profile') }}</a></li>
                        <li><a href="{{ route('edit_profile') }}">{{ trans('home.edit_profile') }}</a></li>
                        <li><a href="{{ route('addresses.index') }}">{{ trans('home.addresses') }}</a></li>
                        <li>
                            <a href="{{ route('current_orders') }}">
                                @if($page_title == 'current_orders')
                                <img src="{{ asset('Design2/images/icons/solar_rewind-back-bold-duotone.png') }}" alt="">
                                @endif
                                {{ trans('home.current_orders') }}
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('previous_orders') }}">
                                @if($page_title == 'previous_orders')
                                <img src="{{ asset('Design2/images/icons/solar_rewind-back-bold-duotone.png') }}" alt="">
                                @endif
                                {{ trans('home.previous_orders') }}
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="col-md-8 pt-100">
                    <div class="d-flex justify-content-between">
                        <h4>{{ trans('home.'.$page_title) }}</h4>
                    </div>
                    <hr>
                    @if($orders != null && count($orders) > 0)
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th colspan="2">{{ __('home.orders') }}</th>
                                    <th>{{ __('home.total') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orders as $order)
                                <tr>
                                    <td colspan="2">
                                        <div class="d-flex">
                                            <div class="product-img">
                                                <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->logo }}" alt="">
                                            </div>
                                            <div class="card-body">
                                                <h5>{{ (App::getLocale() == 'en')?$order->getBranch->title_en:$order->getBranch->title_ar }}</h5>
                                                <p class="pt-10">{{ __('home.order_status') }} : <span> {{ __('home.'.\Modules\Restaurant\Entities\Order::$status[$order->status]) }} </span></p>
                                                <p class="pt-10">{{ __('home.created_at') }} : <span> {{ $order->created_at }} </span></p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="price">
                                            {{ $order->net_price }} {{ __('home.EGP') }}
                                        </div>
                                        <a href="{{ route('order_details',$order->id) }}" class="btn btn-primary"><i class="fa-solid fa-eye"></i></a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </section> 
    
    <!-- End categories -->
    
@endsection