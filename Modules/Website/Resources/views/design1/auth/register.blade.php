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

    <!-- Start head page -->
    <section id="head-section">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ trans('home.home') }}</a></li>
                  <li class="breadcrumb-item active" aria-current="page">{{ trans('home.register') }}</li>
                </ol>
            </nav>
            <div class="section-title">
                <h2>{{ trans('home.register') }}</h2>
            </div>
            
        </div>
    </section>
    <!-- End head page -->

    
    <!-- Start categories -->
     <section id="contact">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-7">
                    
                    <form class="row" method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="form-group col-12 mb-3">
                            <label for="name" class="form-label">{{ trans('home.name') }}</label>
                            <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required>

                            @error('name')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                        <div class="form-group col-12 mb-3">
                            <label for="mobile " class="form-label">{{ trans('home.mobile') }}</label>
                            <input id="mobile" type="text" class="form-control @error('mobile') is-invalid @enderror" name="mobile" value="{{ old('mobile') }}" required>

                            @error('mobile')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                        <div class="form-group col-12 mb-3">
                            <label for="email" class="form-label">{{ trans('home.email') }}</label>
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required>

                            @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                        <div class="form-group col-12 mb-3">
                            <label for="password" class="form-label">{{ trans('home.password') }}</label>
                            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

                            @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                        <div class="form-group col-12 mb-3">
                            <label for="password-confirm" class="form-label">{{ trans('home.confirm_password') }}</label>
                            <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                        </div>
                        <div class="form-group col-12 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="1" name="approve_terms_and_conditions" required id="flexCheckDefault">
                                <label class="form-check-label" for="flexCheckDefault">
                                    {{ trans('home.approve_on_the') }} <a href="#">{{ trans('home.terms_and_conditions') }}</a>
                                </label>
                            </div>
                        </div>
                        <div class="form-group col-12 mb-3 text-center">
                            <button type="submit" class="btn main-btn">{{ trans('home.register') }}</button>
                        </div>
                        <div class="form-group col-12 mb-3 text-center login-foot">
                            <h5>{{ trans('home.social_login_option') }}</h5>
                            <ul>
                                <li class="hvr-bob">
                                    <a href="#">
                                        <img src="{{ asset('front_assets/images/icons/google.png') }}" alt="">
                                    </a>
                                </li>
                                <li class="hvr-bob">
                                    <a href="#">
                                        <img src="{{ asset('front_assets/images/icons/face.png') }}" alt="">
                                    </a>
                                </li>
                            </ul>
                        </div>
                        
                    </form>
                </div>
            </div>
        </div>
        
    </section> 
    
    <!-- End categories -->

@endsection
