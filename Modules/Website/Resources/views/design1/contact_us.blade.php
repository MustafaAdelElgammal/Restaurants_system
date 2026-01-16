@extends('website::layouts.'.$layout_view_name)

@section('meta')
    <meta name="robots" content="noindex">
    <meta name="description" content="{{ $configration->meta_desc }}"/>
    <meta name="keywords" content="{{ $configration->meta_key }}">
    <meta property="og:url" content="{{ route('contact_us') }}"/>
    <meta property="og:type" content="article"/>
    <meta property="og:title" content="{{ $configration->name }}"/>
    <meta property="og:description" content="{{$configration->meta_desc}}"/>
    <meta property="og:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}"/>
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $configration->name }}">
    <meta name="twitter:description" content="{{$configration->meta_desc}}">
    <meta name="twitter:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}">
    <link rel="canonical" href="{{route('contact_us')}}"/>
@endsection

@section('title')
    {{ trans('home.contact_us') }}
@endsection

@section('content')
    <!-- Start head page -->
    <section id="head-section">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ trans('home.home') }}</a></li>
                  <li class="breadcrumb-item active" aria-current="page">{{ trans('home.contact_us') }}</li> 
                </ol>
            </nav>
            <div class="text-center">
                <div class="head-logo">
                    <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->logo }}" alt="">
                </div>
            </div>
        </div>
    </section>

    <!-- START Category -->
    <section id="contact">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h5>Thank you for being interested in ElMalky!</h5>
                    <p>We look forward to hear from you and we are here to help you! Feel free to contact us</p>
                    <form action="{{ route('postContactUs') }}" method="POST" >
                        @csrf
                        <div class="row">
                            <div class="form-group col-md-12">
                                <label for="name">{{ __('home.name') }}</label>
                                <input type="text" name="name" id="name" class="form-control" placeholder="{{ __('home.name') }}" required/>
                            </div>
                            <div class="form-group col-md-12">
                                <label for="phone">{{ __('home.phone') }}</label>
                                <input type="text" name="phone" id="phone" class="form-control" placeholder="{{ __('home.phone') }}" required/>
                            </div>
                            <div class="form-group col-md-12">
                                <label for="email">{{ __('home.email') }}</label>
                                <input type="email" name="email" id="email" class="form-control" placeholder="{{ __('home.email') }}" required/>
                            </div>
                            <div class="form-group col-md-12">
                                <label for="message">{{ __('home.message') }}</label>
                                <textarea class="form-control" name="message" id="message" rows="5"></textarea>
                            </div>
                            <div class="form-group col-md-12 text-center">
                                <button type="submit" class="btn btn-primary">{{ __('home.submit') }}</button>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <ul>
                            <li>
                                <img src="{{ asset('Design1/images/icons/phone.png') }}" alt="">
                                {{ $setting->phone2 }}
                            </li>
                            <li>
                                <img src="{{ asset('Design1/images/icons/Vector.png') }}" alt="">
                                <a href="mailto:{{ $setting->email }}">
                                    {{ $setting->email }}
                                </a>
                            </li>
                            <li>
                                <img src="{{ asset('Design1/images/icons/headphone.png') }}" alt="">
                                {{$setting->phone1 }}
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Category -->

    <!-- Start locations -->
    <section id="location">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-5">
                    <div class="section-title d-block text-center">
                        <h2>{{ __('home.our_branches') }}</h2>
                        <p>{{ __('home.our_branches_msg') }}</p>
                        <a href="{{ route('our_branches') }}" class="main-btn btn">{{ __('home.view_all') }}</a>
                    </div>
            
                </div>
            </div>
        </div>
    </section>
    <!-- End locations -->

@endsection