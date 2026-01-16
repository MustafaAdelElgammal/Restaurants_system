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

    <!-- Start Breadcrumb 
    ============================================= -->
    <div class="breadcrumb-area ">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <ul class="breadcrumb w-100 d-flex">
                        <li><a href="{{url('/')}}">{{trans('home.Home')}}</a></li>
                        <li class="active">{{trans('home.Create Account')}}
                        </li>
                    </ul>
                    <h1 class="mt-md-5 mt-3">{{trans('home.Create Account')}}
                    </h1>

                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumb -->
    <!-- Start Register   ============================================= -->
    <section class="login_page py-70">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-5 ">
                    <div class=" text-center">
                        <form class="row" method="POST" action="{{ route('register') }}">
                            @csrf
                            <div class="mb-4 text-start">
                                <label for="fname" class="form-label restorant_lbl">{{trans('home.Name')}}</label>
                                <input id="name" type="text" class="form-control restorant_input @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required>

                                    @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                            </div>
                            <div class="mb-4 text-start">
                                <label for="Mobile" class="form-label restorant_lbl">{{trans('home.mobile')}}</label>
                                <input id="mobile" type="text" class="form-control restorant_input  @error('mobile') is-invalid @enderror" name="mobile" value="{{ old('mobile') }}" required>

                                @error('mobile')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="mb-4 text-start">
                                <label for="email" class="form-label restorant_lbl">{{trans('home.email')}}</label>
                                <input id="email" type="email" class="form-control restorant_input  @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required>

                                @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>

                            <div class="mb-3 text-start">
                                <label for="password" class="form-label restorant_lbl">{{trans('home.password')}}</label>
                                
                                <input id="password" type="password" class="form-control restorant_input  @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">
    
                                @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="mb-3 text-start">
                                <label for="confirmPassword" class="form-label restorant_lbl">{{trans('home.confirm_password')}}</label>
                                <input id="password-confirm" type="password" class="form-control restorant_input " name="password_confirmation" required autocomplete="new-password">

                            </div>

                            <div class="mb-3 d-flex justify-content-between align-items-center">
                                <div class="form_check">
                                    <input class="form-check-input" type="checkbox" value="1" name="approve_terms_and_conditions" required id="conditions">

                                    <label class="form-check-label" for="conditions">
                                        {{ trans('home.approve_on_the') }} <a href="#">{{ trans('home.terms_and_conditions') }}</a>

                                    </label>
                                    
                                </div>


                            </div>
                            <div class="d-flex justify-content-center">
                                <button type="submit" class="btn main_btn  mb-md-4 mt-md-5 my-3 w-75">{{trans('home.Register')}}</button>
                            </div>

                            <!--<p class="mt-3">Social Login Option</p>-->
                            <!--<div class="social-icons my-md-3">-->
                            <!--    <img src="./assets/img/icons/google.png" alt="">-->
                            <!--    <img src="./assets/img/icons/facebook.png" alt="" class="ic_facebook">-->
                            <!--</div>-->


                        </form>
                    </div>

                </div>
            </div>
        </div>
    </section>
    <!-- End Register -->

@endsection
