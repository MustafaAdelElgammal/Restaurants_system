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
    {{--
    <!-- Start head page -->
    <section id="head-section">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('home.home') }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ trans('home.profile') }}</li>
                </ol>
            </nav>
            <div class="section-title">
                <h2>{{ trans('home.profile') }}</h2>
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
                        <li>
                            <a href="{{ route('profile') }}">
                                <img src="{{ asset('Design2/images/icons/solar_rewind-back-bold-duotone.png') }}" alt="">
                                {{ trans('home.profile') }}
                            </a>
                        </li>
                        <li><a href="{{ route('edit_profile') }}">{{ trans('home.edit_profile') }}</a>
                        </li>
                        <li><a href="{{ route('addresses.index') }}">{{ trans('home.addresses') }}</a></li>
                        <li><a href="{{ route('wallet') }}">{{ trans('home.wallet') }}</a></li>
                        <li><a href="{{ route('current_orders') }}">{{ trans('home.current_orders') }}</a></li>
                        <li><a href="{{ route('previous_orders') }}">{{ trans('home.previous_orders') }}</a></li>
                    </ul>
                </div>
                <div class="col-md-8 pt-100">
                    <div class="d-flex justify-content-between">
                        <h4>{{ trans('home.profile') }}</h4>
                    </div>
                    <hr>
                    <div class="data">
                        @if($user->image != null && $user->image != '')
                        <img src="{{ url('uploads/users/source') }}/{{ $user->image }}" />
                        @else
                        <img src="{{ asset('front_assets/images/icons/user2.png') }}" alt="">
                        @endif
                        <h4>{{ __('home.name') }} :</h4>
                        <p>{{ $user->name }}</p>
                        
                        <h4>{{ __('home.email') }} :</h4>
                        <p>{{ $user->email }}</p>
                        
                        <h4>{{ __('home.phone') }} :</h4>
                        <p>{{ $user->mobile }}</p>
                        
                    </div>
                </div>
            </div>
        </div>
    </section> 
    
    <!-- End categories -->
@endsection