@extends('website::layouts.'.$layout_view_name)

@section('meta')
    <meta name="robots" content="noindex">
    <meta name="description" content="{{ $configration->meta_desc }}"/>
    <meta name="keywords" content="{{ $configration->meta_key }}">
    <meta property="og:url" content="{{ route('register') }}"/>
    <meta property="og:type" content="article"/>  
    <meta property="og:title" content="{{ $configration->name }} / {{ trans('home.register') }}"/>
    <meta property="og:description" content="{{$configration->meta_desc}}"/>
    <meta property="og:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}"/>
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $configration->name }} / {{ trans('home.register') }}">
    <meta name="twitter:description" content="{{$configration->meta_desc}}">
    <meta name="twitter:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}">
    <link rel="canonical" href="{{route('register')}}"/>
@endsection

@section('title')
    {{ trans('home.register') }}
@endsection

@section('content')


<div class="container-fluid main-container">
        <div class="row h-100">

            <div class="col-lg-6  welcome-panel p-5">

                <div class="logo-sectiond-flex justify-content-start pb-5">
                    <div class="logo-icon">
                        <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}" alt="Logo" class="img-fluid">
                    </div>

                </div>
                <div class="d-flex flex-column align-items-center text-center mt-5">
                    <h1 class="welcome-heading mb-4">{{trans('home.WELCOME BACK!')}}</h1>
                    <p class="welcome-text my-5 pb-5">
                        To keep connected with us<br> please login with your<br> personal info
                    </p>

                    <button class="btn main-btn ">{{trans('home.Sign in')}}</button>
                </div>
            </div>

            <div class="col-lg-6 d-flex flex-column align-items-center justify-content-center create-account-panel p-5">
                <h2 class="account-heading ">{{trans('home.Create Account')}}</h2>
                <form class="row" method="POST" action="{{ route('register') }}">
                            @csrf
                    <div class="form-group mb-5">
                        <label for="name" class="form-label sr-only">{{trans('home.Name')}}</label>
                        <input type="text" class="form-control custom-input" name="name" id="name" placeholder="{{trans('home.Name')}}">
                    </div>
                    <div class="form-group mb-5">
                        <label for="name" class="form-label sr-only">{{trans('home.mobile')}}</label>
                        <input type="text" class="form-control custom-input" name="mobile" id="mobile" placeholder="{{trans('home.mobile')}}">
                    </div>
                    <div class="form-group mb-5">
                        <label for="email" class="form-label sr-only">{{trans('home.email')}}</label>
                        <input type="email" class="form-control custom-input" name="email" id="email" placeholder="{{trans('home.email')}}">
                    </div>
                    <div class="form-group mb-5">
                        <label for="password" class="form-label sr-only">{{trans('home.password')}}</label>
                        <input type="password" class="form-control custom-input" name="password" id="password" placeholder="{{trans('home.password')}}">
                    </div>
                    <div class="mb-3 text-start">
                        <label for="confirmPassword" class="form-label sr-only">{{trans('home.confirm_password')}}</label>
                        <input id="password-confirm" type="password" class="form-control custom-input" name="password_confirmation" required autocomplete="new-password">

                    </div>

                    <button type="submit" class="btn main-btn ">{{trans('home.Sign Up')}}</button>
                </form>
            </div>

        </div>
    </div>

 
@endsection
