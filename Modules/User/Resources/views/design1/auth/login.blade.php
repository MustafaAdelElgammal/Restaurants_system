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
<!-- Start head page -->
<section id="head-section">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ trans('home.home') }}</a></li>
              <li class="breadcrumb-item active" aria-current="page">{{ trans('home.login') }}</li>
            </ol>
        </nav>
        <div class="section-title">
            <h2>{{ trans('home.login') }}</h2>
        </div>
        
    </div>
</section>
<!-- End head page -->

<!-- Start categories -->
<section id="contact">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7">
                
                <form class="row" method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="form-group col-12 mb-3">
                        <label for="email" class="form-label">{{ trans('home.email_address') }}</label>
                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                    <div class="form-group col-12 mb-3">
                        <label for="Password" class="form-label">{{ trans('home.password') }}</label>
                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">
                        @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                    <div class="form-group col-12 mb-3 d-flex justify-content-between">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label" for="flexCheckDefault">
                                {{ trans('home.remember_me') }}
                            </label>
                        </div>  
                        
                        @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}">
                            {{ trans('forgot_your_password?') }}
                        </a>
                        @endif
                    </div>
                    <div class="form-group col-12 mb-3 text-center">
                        <button type="submit" class="btn main-btn">{{ trans('home.login') }}</button>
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
                        <h5>{{ trans('home.dont_have_an_account') }}</h5>
                        <p><a href="{{ route('register') }}">{{ trans('home.create_new_account') }}</a></p>
                    </div>
                    
                </form>
            </div>
        </div>
    </div>
    
</section> 

<!-- End categories -->

@endsection
