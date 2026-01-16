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

        <!-- Start Breadcrumb 
    ============================================= -->
    <div class="breadcrumb-area shadow text-center dark bg-fixed text-light" style="background-image: url({{ asset('uploads/configuration/source') }}/{{ $configration->home_image }});">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h1>Contact Us</h1>
                    <ul class="breadcrumb">
                        <li><a href="{{url('/')}}"><i class="fas fa-home"></i>{{trans('home.Home')}}</a></li>
                        <li class="active">{{trans('home.Contact')}}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumb -->

    <!-- Start Contact 
    ============================================= -->
    <div class="contact-us-area default-padding">
        <div class="container">
            <div class="row">
                <div class="contact-box">
                    
                    <!-- Start Form -->
                    <div class="col-md-5 form-box">
                        <div class="form-content">
                            <div class="heading">
                                <h3>{{trans('home.Drop us a line')}}</h3>
                            </div>
                            <form action="{{ route('postContactUs') }}" method="POST" >
                                @csrf
                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="form-group">
                                            <label for="name">{{ __('home.name') }}</label>
                                            <input type="text" name="name" id="name" class="form-control" placeholder="{{ __('home.name') }}" required/>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="form-group">
                                            <label for="phone">{{ __('home.phone') }}</label>
                                            <input type="text" name="phone" id="phone" class="form-control" placeholder="{{ __('home.phone') }}" required/>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="form-group">
                                            <label for="email">{{ __('home.email') }}</label>
                                            <input type="email" name="email" id="email" class="form-control" placeholder="{{ __('home.email') }}" required/>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="form-group">
                                            <label for="message">{{ __('home.message') }}</label>
                                            <textarea class="form-control" name="message" id="message" rows="5"></textarea>
                                        </div>
                                    </div>
                                </div>
                                    <div class="form-group col-md-12 text-center">
                                        <button type="submit" id="submit" class="btn btn-primary">{{ __('home.submit') }}</button>
                                    </div>
                                
                            </form>

                       
                        </div>
                    </div>
                    <!-- End Form -->

                    <div class="col-md-6 col-md-offset-1 info">
                        <h2>{{ trans('home.contact_us') }}</h2>
                        <p>
                            {{ trans('home.contact_us_desc') }}
                        </p>
                        <div class="address-items">
                           <div class="row flex-wrap d-flex">
                                <!-- Item -->
                                <div class="col-md-6 col-sm-6 equal-height">
                                    <div class="item">
                                        <div class="icon"><i class="fas fa-map-marked-alt"></i></div> 
                                        <span>{{ $configration->main_address }}</span>
                                    </div>
                                </div>
                                <!-- End Item -->
                                <!-- Item -->
                                <div class="col-md-6 col-sm-6 equal-height">
                                    <div class="item">
                                        <div class="icon"><i class="fas fa-phone"></i> </div>
                                        <span>{{ $setting->phone1 }}</span>
                                    </div>
                                </div>
                                <!-- End Item -->
                                <!-- Item -->
                                <div class="col-md-6 col-sm-6 equal-height">
                                    <div class="item">
                                        <div class="icon"><i class="fas fa-phone"></i></div> 
                                        <span>{{ $setting->phone2 }} </span>
                                    </div>
                                </div>
                                <!-- End Item -->
                                <!-- Item -->
                                <div class="col-md-6 col-sm-6 equal-height">
                                    <div class="item">
                                        <div class="icon"><i class="fas fa-envelope-open"></i> </div>
                                        <span>{{ $setting->email }}<br> {{ $setting->contact_email }}</span>
                                    </div>
                                </div>
                                <!-- End Item -->
                           </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Contact -->


@endsection