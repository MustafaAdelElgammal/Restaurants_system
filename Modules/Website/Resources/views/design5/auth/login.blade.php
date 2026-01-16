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
<!--<section id="head-section">-->
<!--    <div class="container">-->
<!--        <nav aria-label="breadcrumb">-->
<!--            <ol class="breadcrumb">-->
<!--              <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ trans('home.home') }}</a></li>-->
<!--              <li class="breadcrumb-item active" aria-current="page">{{ trans('home.login') }}</li>-->
<!--            </ol>-->
<!--        </nav>-->
<!--        <div class="section-title">-->
<!--            <h2>{{ trans('home.login') }}</h2>-->
<!--        </div>-->
        
<!--    </div>-->
<!--</section>-->
<!-- End head page -->

<!-- Start categories -->
<!--<section id="contact">-->
<!--    <div class="container">-->
<!--        <div class="row justify-content-center">-->
<!--            <div class="col-md-7">-->
                
<!--                <form class="row" method="POST" action="{{ route('login') }}">-->
<!--                    @csrf-->
<!--                    <div class="form-group col-12 mb-3">-->
<!--                        <label for="email" class="form-label">{{ trans('home.email_address') }}</label>-->
<!--                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>-->

<!--                        @error('email')-->
<!--                            <span class="invalid-feedback" role="alert">-->
<!--                                <strong>{{ $message }}</strong>-->
<!--                            </span>-->
<!--                        @enderror-->
<!--                    </div>-->
<!--                    <div class="form-group col-12 mb-3">-->
<!--                        <label for="Password" class="form-label">{{ trans('home.password') }}</label>-->
<!--                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">-->
<!--                        @error('password')-->
<!--                            <span class="invalid-feedback" role="alert">-->
<!--                                <strong>{{ $message }}</strong>-->
<!--                            </span>-->
<!--                        @enderror-->
<!--                    </div>-->
<!--                    <div class="form-group col-12 mb-3 d-flex justify-content-between">-->
<!--                        <div class="form-check">-->
<!--                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>-->
<!--                            <label class="form-check-label" for="flexCheckDefault">-->
<!--                                {{ trans('home.remember_me') }}-->
<!--                            </label>-->
<!--                        </div>  -->
                        
<!--                        @if (Route::has('password.request'))-->
<!--                        <a href="{{ route('password.request') }}">-->
<!--                            {{ trans('forgot_your_password?') }}-->
<!--                        </a>-->
<!--                        @endif-->
<!--                    </div>-->
<!--                    <div class="form-group col-12 mb-3 text-center">-->
<!--                        <button type="submit" class="btn main-btn">{{ trans('home.login') }}</button>-->
<!--                    </div>-->
<!--                    <div class="form-group col-12 mb-3 text-center login-foot">-->
<!--                        <h5>{{ trans('home.social_login_option') }}</h5>-->
<!--                        <ul>-->
<!--                            <li class="hvr-bob">-->
<!--                                <a href="#">-->
<!--                                    <img src="{{ asset('front_assets/images/icons/google.png') }}" alt="">-->
<!--                                </a>-->
<!--                            </li>-->
<!--                            <li class="hvr-bob">-->
<!--                                <a href="#">-->
<!--                                    <img src="{{ asset('front_assets/images/icons/face.png') }}" alt="">-->
<!--                                </a>-->
<!--                            </li>-->
<!--                        </ul>-->
<!--                        <h5>{{ trans('home.dont_have_an_account') }}</h5>-->
<!--                        <p><a href="{{ route('register') }}">{{ trans('home.create_new_account') }}</a></p>-->
<!--                    </div>-->
                    
<!--                </form>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
    
<!--</section> -->

<!-- End categories -->




    <div class="breadcrumb-area ">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <ul class="breadcrumb w-100 d-flex">
                        <li><a href="{{url('/')}}">{{trans('home.Home')}}</a></li>
                        <li class="active">{{trans('home.Login')}}</li>
                    </ul>
                    <h1 class="mt-md-5 mt-3">{{trans('home.Login')}}</h1>
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumb -->
    <!-- Start Login   ============================================= -->
    <section class="login_page py-70">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-5 ">
                    <div class=" text-center">
                        <form class="row" method="POST" action="{{ route('login') }}">
                            @csrf
                            <div class="mb-4 text-start">
                                <label for="email" class="form-label restorant_lbl">{{trans('home.Email')}}</label>
                                <input type="email"  class="form-control restorant_input @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus id="email"
                                    placeholder="Email - Mobile" >
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror    
                            </div>
                            <div class="mb-3 text-start">
                                <label for="password" class="form-label restorant_lbl">{{trans('home.Password')}}</label>
                                <input type="password" class="form-control restorant_input @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" id="password"
                                    placeholder="Password">
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror    
                            </div>
                            <div class="mb-3 d-flex justify-content-between align-items-center">
                                <div class="form_check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="rememberMe">{{trans('home.Remember me')}}</label>
                                </div>
                                <a href="{{ route('password.request') }}" class="forgot-password">{{trans('home.Forget Password')}}</a>
                            </div>
                            <div class="d-flex justify-content-center">
                                <button type="submit" class="btn main_btn mb-md-4 mt-md-5 my-3 w-75">{{trans('home.Login')}}</button>
                            </div>
                            <!--<p class="mt-3">Social Login Option</p>-->
                            <!--<div class="social-icons my-md-3">-->
                            <!--    <img src="./assets/img/icons/google.png" alt="">-->
                            <!--    <img src="./assets/img/icons/facebook.png" alt="" class="ic_facebook">-->
                            <!--</div>-->
                            <p class="">{{trans('home.Don’t Have An Account')}}</p>
                            <a href="{{route('register')}}" class="create_account mt-3">{{trans('home.Create New Account')}}</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Login -->


@endsection
