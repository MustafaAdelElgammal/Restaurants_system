@extends('website::layouts.'.$layout_view_name)

@section('meta')
    <meta name="robots" content="noindex">
    <meta name="description" content="{{ $configration->meta_desc }}"/>
    <meta name="keywords" content="{{ $configration->meta_key }}">
    <meta property="og:url" content="{{ route('about_us') }}"/>
    <meta property="og:type" content="article"/>
    <meta property="og:title" content="{{ $configration->name }}"/>
    <meta property="og:description" content="{{$configration->meta_desc}}"/>
    <meta property="og:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}"/>
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $configration->name }}">
    <meta name="twitter:description" content="{{$configration->meta_desc}}">
    <meta name="twitter:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}">
    <link rel="canonical" href="{{route('about_us')}}"/>
@endsection

@section('title')
    {{ trans('home.about_us') }}
@endsection

@section('content')
<!-- Start head page -->
    <section id="head-section">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ trans('home.home') }}</a></li>
                  <li class="breadcrumb-item active" aria-current="page">{{ trans('home.about_us') }}</li> 
                </ol>
            </nav>
            <div class="text-center">
                <div class="head-logo">
                    <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->logo }}" alt="">
                </div>
            </div>
        </div>
    </section>
<!-- START Category -->
    <section id="about">
        <div class="top-img">
            <img src="{{ asset('Design1/images/slider/01.png') }}" alt="">
        </div>
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h1>{{ trans('home.about_us') }}</h1>
                    <hr>
                    <p>
                        {!! $configration->about_us !!}
                    </p>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Start locations -->
    <section id="location">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-5">
                    <div class="section-title d-block text-center">
                        <h2>{{ __('home.our_branches') }}</h2>
                        <p>{{ __('home.our_branches_msg') }}</p>
                        <a href="{{ route('our_branches') }}" class="main-btn btn">{{ __('home.view_all') }}</a>
                    </div>
            
                </div>
            </div>
        </div>
    </section>
    <!-- End locations -->

@endsection