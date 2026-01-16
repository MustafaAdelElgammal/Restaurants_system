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

    <!-- End head page -->
    <div class="breadcrumbs_aree breadcrumbs_bg mb-110" data-bgimg="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumbs_text">
                        <h1>{{ trans('home.register') }}</h1>
                        <ul>
                            <li><a href="{{ route('home') }}">{{ trans('home.home') }} </a></li>
                            <li>{{ trans('home.register') }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="login-register-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 pt-5 pt-lg-0">
                    <form class="row" method="POST" action="{{ route('register') }}">
                        @csrf
                        <div class="login-form">
                            <h4 class="login-title">{{ trans('home.register') }}</h4>
                            <div class="row">
                                <div class="col-md-6 col-12">
                                    <label for="name" class="form-label">{{ trans('home.name') }}</label>
                                    <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required>
        
                                    @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                                <div class="col-md-6 col-12">
                                    <label for="mobile " class="form-label">{{ trans('home.mobile') }}</label>
                                    <input id="mobile" type="text" class="form-control @error('mobile') is-invalid @enderror" name="mobile" value="{{ old('mobile') }}" required>
        
                                    @error('mobile')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                                <div class="col-md-12">
                                    <label for="email" class="form-label">{{ trans('home.email') }}</label>
                                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required>
        
                                    @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="password" class="form-label">{{ trans('home.password') }}</label>
                                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">
        
                                    @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="password-confirm" class="form-label">{{ trans('home.confirm_password') }}</label>
                                    <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                        
                                </div>
                                <div class="col-md-12">
                                    <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="1" name="approve_terms_and_conditions" required id="flexCheckDefault">
                                            <label class="form-check-label" for="flexCheckDefault">
                                                {{ trans('home.approve_on_the') }} <a href="#">{{ trans('home.terms_and_conditions') }}</a>
                                            </label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn custom-btn md-size">{{ trans('home.register') }}</button>

                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    
    <!-- End categories -->

@endsection
