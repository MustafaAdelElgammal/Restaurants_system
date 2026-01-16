@extends('website::layouts.'.$layout_view_name)

@section('meta')
    <meta name="robots" content="noindex">
    <meta name="description" content="{{ $configration->meta_desc }}"/>
    <meta name="keywords" content="{{ $configration->meta_key }}">
    <meta property="og:url" content="{{ route('about_us') }}"/>
    <meta property="og:type" content="article"/>
    <meta property="og:title" content="{{ $configration->name }}"/>
    <meta property="og:description" content="{{$configration->meta_desc}}"/>
    <meta property="og:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}"/>
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $configration->name }}">
    <meta name="twitter:description" content="{{$configration->meta_desc}}">
    <meta name="twitter:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}">
    <link rel="canonical" href="{{route('about_us')}}"/>
@endsection

@section('title')
    {{ trans('home.about_us') }}
@endsection

@section('content')

        <!-- Start Breadcrumb 
    ============================================= -->
    <div class="breadcrumb-area shadow text-center dark bg-fixed text-light" style="background-image: url({{ asset('uploads/configuration/source') }}/{{ $configration->home_image }});">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h1>{{trans('home.About Us')}}</h1>
                    <ul class="breadcrumb">
                        <li><a href="{{url('/')}}"><i class="fas fa-home"></i> {{trans('home.Home')}}</a></li>
                        <li class="active">{{trans('home.About')}}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumb -->

    <!-- Start Basic Info 
    ============================================= -->
    <div class="basic-info-area text-center default-padding">
        <div class="container">
            <div class="row">
                <div class="col-md-4 single-item">
                    <div class="item">
                        <h4>Reservations</h4>
                        <p>
                            Making a reservation at Délicious restaurant is easy and takes just a couple of minutes.
                        </p>
                        <h2>+123 456 7890</h2>
                    </div>
                </div>
                <div class="col-md-4 single-item">
                    <img src="assets/img/food.png" alt="Thumb">
                </div>
                <div class="col-md-4 single-item">
                    <div class="item">
                        <h4>Get an offer</h4>
                        <p>
                            Subsctibe today and get an offer everyday. It's easy and takes just a couple of minutes.
                        </p>
                        <form action="#">
                            <div class="input-group">
                                <input type="email" placeholder="Enter your e-mail here" class="form-control" name="email">
                                <button type="submit"><i class="fa fa-paper-plane"></i></button>  
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Basic Info -->

    <!-- Start About 
    ============================================= -->
    <div class="about-area bg-gray half-bg default-padding">
        <div class="container">
            <div class="row">
                <div class="about-items">
                    <div class="col-md-7 info">
                        <h3>{{ trans('home.our_story') }}</h3>
                        {!! $configration->about_us !!}
                        <ul>
                            <li>
                                <div class="icon">
                                    <i class="fas fa-phone"></i>
                                </div>
                                <div class="info">
                                    <h4>{{ trans('home.phone') }}</h4>
                                    <span>{{ $setting->phone1 }}</span>
                                </div>
                            </li>
                            <li>
                                <div class="icon">
                                    <i class="fas fa-envelope-open"></i>
                                </div>
                                <div class="info">
                                    <h4>{{ trans('home.email') }}</h4>
                                    <span>{{ $setting->email }}</span>
                                </div>
                            </li>
                        </ul>
                    </div>
                    <div class="col-md-4 col-md-offset-1 text-light opening-hours">
                        <div class="item">
                            @if($configration->opening_hours_branches != null && $configration->opening_hours_branches != '')
                            <h3>{{ trans('home.opening_hours_branches') }}</h3>
                            {!! $configration->opening_hours_branches !!}
                            @endif
                            
                            @if($configration->opening_hours_delivery != null && $configration->opening_hours_delivery != '')
                            <h3>{{ trans('home.opening_hours_delivery') }}</h3>
                            {!! $configration->opening_hours_delivery !!}
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End About -->
    @if(!empty($Testomnials))
    <!-- Start Testimonials 
    ============================================= -->
    <div class="testimonials-area bg-gray carousel-shadow default-padding">
        <div class="container">
            <div class="row">
                <div class="col-md-8 col-md-offset-2">
                    <div class="site-heading text-center">
                        <h3>{{trans('home.Reviews')}}</h3>
                        <h2>{{trans('home.Testimonials')}}</h2>
                        <p>
                            {{trans('home.Testimonials_desc')}}
                        </p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="testimonial-items testimonials-carousel owl-carousel owl-theme text-center">
                        @foreach($Testomnials as $Testomnial)
                        <!-- Single Item -->
                        <div class="item">
                            <h4>{{ (App::getLocale() == 'en')?$Testomnial->name:$Testomnial->name_ar }}</h4>
                            <p>
                                {{ (App::getLocale() == 'en')?$Testomnial->text_en:$Testomnial->text_ar }}
                            </p>
                            <div class="thumb">
                                <img src="{{ url('uploads/testomnials/source') }}/{{$Testomnial->image}}" alt="Thumb">
                                <i class="fas fa-quote-left"></i>
                            </div>
                            <div class="clients-info">
                                <h5>{{ (App::getLocale() == 'en')?$Testomnial->position:$Testomnial->position_ar }}</h5>
                                <!--<div class="rating">-->
                                <!--    <i class="fas fa-star"></i>-->
                                <!--    <i class="fas fa-star"></i>-->
                                <!--    <i class="fas fa-star"></i>-->
                                <!--    <i class="fas fa-star"></i>-->
                                <!--    <i class="fas fa-star"></i>-->
                                <!--</div>-->
                            </div>
                        </div>
                        <!-- End Single Item -->
                        @endforeach
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Testimonials -->
    @endif


@endsection