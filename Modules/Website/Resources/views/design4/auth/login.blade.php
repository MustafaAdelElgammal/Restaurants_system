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

<!-- Start categories -->
<section id="contact">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7">
                
                <form class="row" method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="form-group col-12 mb-3">
                    
                    </div>
                    <div class="form-group col-12 mb-3">
                        
                    </div>
                    <div class="form-group col-12 mb-3 d-flex justify-content-between">
                        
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



    <!-- breadcrumbs area start -->
    <div class="breadcrumbs_aree breadcrumbs_bg mb-110" data-bgimg="img/others/breadcrumbs-bg.png">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumbs_text">
                        <h1>{{ trans('home.login') }}</h1>
                        <ul>
                            <li><a href="{{ route('home') }}">{{ trans('home.home') }} </a></li>
                            <li> {{ trans('home.login') }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- breadcrumbs area end -->
    <div class="login-register-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <form class="row" method="POST" action="{{ route('login') }}">
                    @csrf
                        <div class="login-form">
                            <h4 class="login-title">{{ trans('home.login') }}</h4>
                            <div class="row">
                                <div class="col-lg-12">
                                    <label for="email">{{ trans('home.email_address') }}</label>
                                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
            
                                    @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col-lg-12">
                                    <label for="Password" >{{ trans('home.password') }}</label>
                                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">
                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col-sm-8 align-self-center">
                                    <div class="check-box">
                                    <input  type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                    <label  for="flexCheckDefault">
                                        {{ trans('home.remember_me') }}
                                    </label>
                                </div>  
                                
                                
                                @if (Route::has('password.request'))
                                <div class="col-sm-4 pt-1 mt-md-0">
                                    
                                    <div class="forgotton-password_info">
                                        <a href="{{ route('password.request') }}">
                                            {{ trans('forgot_your_password?') }}
                                        </a>
                                    </div>
                                </div>
                                @endif
                                <div class="col-lg-12 pt-5">
                                    <button class="btn custom-btn md-size">Login</button>
                                </div>
                            </div>
                            
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>


@endsection
