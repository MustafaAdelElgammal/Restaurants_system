@extends('website::layouts.'.$layout_view_name)

@section('meta')
    <meta name="robots" content="noindex">
    <meta name="description" content="{{ $configration->meta_desc }}"/>
    <meta name="keywords" content="{{ $configration->meta_key }}">
    <meta property="og:url" content="{{ route('profile') }}"/>
    <meta property="og:type" content="article"/>
    <meta property="og:title" content="{{ $configration->name }}"/>
    <meta property="og:description" content="{{$configration->meta_desc}}"/>
    <meta property="og:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}"/>
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $configration->name }}">
    <meta name="twitter:description" content="{{$configration->meta_desc}}">
    <meta name="twitter:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}">
    <link rel="canonical" href="{{route('profile')}}"/>
@endsection

@section('title')
    {{ trans('home.profile') }}
@endsection

@section('content')
    
        <!-- breadcrumbs area start -->
    <div class="breadcrumbs_aree breadcrumbs_bg mb-110" data-bgimg="img/others/breadcrumbs-bg.png">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumbs_text">
                        <h1>{{trans('home.profile')}}</h1>
                        <ul>
                            <li><a href="{{url('/')}}">{{trans('home.Home')}} </a></li>
                            <li> // {{trans('home.profile')}}</li>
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
                                @if($user->image != null && $user->image != '')
                                <img src="{{ url('uploads/users/source') }}/{{ $user->image }}" />
                                @else
                                <img src="{{ asset('front_assets/images/icons/user2.png') }}" alt="">
                                @endif
                                <h4>{{ __('home.name') }} :</h4>
                                <p>{{ $user->name }}</p>
                                <hr>
                                <h4>{{ __('home.email') }} :</h4>
                                <p>{{ $user->email }}</p>
                                <hr>
                                <h4>{{ __('home.phone') }} :</h4>
                                <p>{{ $user->mobile }}</p>
                                <hr>
                            </div>

                </div>
            </div>
        </div>
    </div>

@endsection