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
    
        <!-- Start Breadcrumb 
    ============================================= -->
    <div class="breadcrumb-area shadow text-center dark bg-fixed text-light" style="background-image: url({{ asset('uploads/configuration/source') }}/{{ $configration->home_image }});">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h1>{{ trans('home.profile') }}</h1>
                    <ul class="breadcrumb">
                        <li><a href="{{ route('home') }}"><i class="fas fa-home"></i> {{ __('home.home') }}</a></li>
                        <li class="active">{{ trans('home.profile') }}</li>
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
                <div class="col-lg-9 col-md-12 profile-info">
                    <h2>{{trans('home.My Data')}}</h2>
                    <div class="info">
                        <h6>{{trans('home.Name')}}</h6>
                        <p>{{ $user->name }}</p>
                    </div>
                    <div class="info">
                        <h6>{{trans('home.Email')}}</h6>
                        <p>{{ $user->email}}</p>
                    </div>
                    <div class="info">
                        <h6>{{trans('home.Mobile')}}</h6>
                        <p>{{ $user->mobile}}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End 404 -->

@endsection