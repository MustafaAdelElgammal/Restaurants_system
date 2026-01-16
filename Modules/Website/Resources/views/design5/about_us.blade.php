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
<!-- Start Breadcrumb  ============================================= -->
    <div class="breadcrumb-area ">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <ul class="breadcrumb w-100 d-flex">
                        <li><a href="{{url('/')}}">{{trans('home.Home')}}</a></li>
                        <li class="active">{{trans('home.About Us')}}
                        </li>
                    </ul>
                    <h1 class="mt-md-5 mt-3">{{trans('home.About Us')}}
                    </h1>
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumb -->
    <!-- Start static page   ============================================= -->
    <section class="static_page py-70">
        <div class="container">
            <div class="row">
                <div class="col-md-6 mb-5">
                    <h2 class="resto_title">{{trans('home.About Us')}}</h2>
                    <p class="my-3">
                        {!! $configration->about_us !!}
                    </p>
                    <h2 class="resto_title italic_txt mt-4">{{$setting->phone1}}</h2>
                </div>
                <div class="col-md-6 mb-5 d-md-flex justify-content-end">
                    <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->logo }}" alt="logo">
                </div>
            </div>
        </div>
    </section>
    <!-- End static page -->

@endsection