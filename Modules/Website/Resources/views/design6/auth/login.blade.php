@extends('website::layouts.'.$layout_view_name)

@section('meta')
    <meta name="robots" content="noindex">
    <meta name="description" content="{{ $configration->meta_desc }}"/>
    <meta name="keywords" content="{{ $configration->meta_key }}">
    <meta property="og:url" content="{{ route('login') }}"/>
    <meta property="og:type" content="article"/>
    <meta property="og:title" content="{{ $configration->name }} / {{ trans('home.login') }}"/>
    <meta property="og:description" content="{{$configration->meta_desc}}"/>
    <meta property="og:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}"/>
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $configration->name }} / {{ trans('home.login') }}">
    <meta name="twitter:description" content="{{$configration->meta_desc}}">
    <meta name="twitter:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}">
    <link rel="canonical" href="{{route('login')}}"/>
@endsection

@section('title')
    {{ trans('home.login') }}
@endsection

@section('content')
 <div class="container-fluid main-container">
        <div class="row h-100">



            <div class="col-lg-6 l p-5">
                <div class="logo-sectiond-flex justify-content-start pb-5">
                    <div class="logo-icon">
                        <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}" alt="Logo" class="img-fluid">
                    </div>

                </div>
                <div
                    class="d-flex flex-column align-items-center justify-content-center create-account-pane text-center">
                    <h2 class="account-heading ">{{trans('home.Sign in')}}  {{ $configration->name }}</h2>
                    <form class="row" method="POST" action="{{ route('login') }}">
                            @csrf
                        <div class="form-group mb-5">
                            <label for="email" class="form-label sr-only">Email</label>
                            <input type="email" class="form-control custom-input" name="email" id="email" placeholder="Email">
                             @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror 
                        </div>
                        <div class="form-group mb-5">
                            <label for="password" class="form-label sr-only">Password</label>
                            <input type="password" class="form-control custom-input" name="password" id="password"
                                placeholder="Password">
                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror  
                        </div>
                        <div class="mb-5">
                            <a href="{{ route('password.request') }}" class="forgot_link">
                                {{trans('home.Forget Password')}}</a>
                            </a>
                        </div>
                        <div class="d-flex justify-content-center">
                            <button type="submit" class="btn main-btn ">{{trans('home.Sign In')}}</button>

                        </div>
                    </form>
                </div>
            </div>
            <div class="col-lg-6  welcome-panel p-5">


                <div class="d-flex flex-column align-items-center text-center mt-5">
                    <h1 class="welcome-heading mb-4">Hello, Friend!</h1>
                    <p class="welcome-text my-5 pb-5">
                        Enter your personal details and<br> start journey with us
                    </p>

                    <a class="btn main-btn " href="{{route('register')}}">{{trans('home.Sign Up')}}</a>
                </div>
            </div>
        </div>
    </div>



@endsection
