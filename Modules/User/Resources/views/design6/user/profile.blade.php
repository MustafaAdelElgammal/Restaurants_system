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
    <!-- Start head page -->
   
    <section class="breadcrumb-area ">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <ul class="breadcrumb w-100 d-flex">
                        <li><a href="{{ route('home') }}">{{ __('home.home') }}</a></li>
                        <li class="active">{{ trans('home.profile') }}
                        </li>
                    </ul>
                    <h1 class="mt-md-5 mt-3">{{ trans('home.profile') }}
                    </h1>
                </div>
            </div>
        </div>
    </section>
    <!-- End head page -->
    
    <!-- Start categories -->
     <section id="profile">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-4">
                    @include('user::'.$view_folder_name.'.user.components.user_nav')

                </div>
                <div class="col-md-8">
                    <div class="data">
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
    </section> 
    
    <!-- End categories -->
@endsection