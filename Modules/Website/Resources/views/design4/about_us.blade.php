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

    <!-- about description section start -->
    <div class="about_description_section mb-105">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumbs_text">
                        <h1>    {{ trans('home.about_us') }}</h1>
                        <ul>
                            <li><a href="{{url('/')}}">{{ trans('home.Home')}} </a></li>
                            <li> //     {{ trans('home.about_us') }}</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-12 col-md-12">
                    <div class="about_desc wow fadeInUp" data-wow-delay="0.1s" data-wow-duration="1.1s">
                        <p>{!! $configration->about_us !!}</p>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
    <!-- about description section end -->

    @if(!empty($home_menus) )
    <!-- brand section start -->
    <div class="brand_section_area mb-100 wow fadeInUp" data-wow-delay="0.1s" data-wow-duration="1.1s">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="brand_inner slick__activation" data-slick='{
                        "slidesToShow": 5,
                        "slidesToScroll": 1,
                        "arrows": false,
                        "dots": false,
                        "autoplay": false,
                        "speed": 300,
                        "infinite": true ,  
                        "responsive":[  
                          {"breakpoint":992, "settings": { "slidesToShow": 4 } },  
                          {"breakpoint":768, "settings": { "slidesToShow": 3 } }, 
                          {"breakpoint":576, "settings": { "slidesToShow": 2 } }, 
                          {"breakpoint":300, "settings": { "slidesToShow": 1 } }  
                         ]                                                     
                    }'>
                        @foreach($home_menus as $home_menu)
                        <div class="single_brand ">
                            <a class="primary" href="#">{{ (App::getLocale() == 'en')?$home_menu->title_en:$home_menu->title_ar }}</a>
                            <a class="secondary" href="#"><img src="{{ url('uploads/menus/source') }}/{{$home_menu->image}}" alt=""></a>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- brand section end -->
    @endif
    @if(!empty($Testomnials) )
    <!-- testimonial section start -->
    <div class="testimonial_section mb-110 wow fadeInUp" data-bgimg="img/others/testimonial-bg.png"
        data-wow-delay="0.1s" data-wow-duration="1.1s">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="testimonial_wrapper slick__activation" data-slick='{
                        "slidesToShow": 1,
                        "slidesToScroll": 1,
                        "arrows": false,
                        "dots": false,
                        "autoplay": false,
                        "speed": 300,
                        "infinite": true ,  
                        "responsive":[ 
                          {"breakpoint":500, "settings": { "slidesToShow": 1 } }  
                         ]                                                     
                    }'>
                        @foreach($Testomnials as $Testomnial)
                        <div class="testimonial_inner d-flex align-items-center">
                            <div class="testimonial_thumb">
                                <img src="{{ asset('uploads/testomnials/source') }}/{{ $Testomnial->image }}" alt="">
                            </div>
                            <div class="testimonial_content">
                                
                                <div class="testimonial_author">
                                    <h3>{{ (App::getLocale() == 'en')?$Testomnial->name:$Testomnial->name_ar }}</h3>
                                    <h4>{{ (App::getLocale() == 'en')?$Testomnial->position:$Testomnial->position_ar }}</h4>
                                </div>
                                <div class="testimonial_desc">
                                    <p>
                                        {!! (App::getLocale() == 'en')?$Testomnial->text:$Testomnial->text_ar !!}
                                    </p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- testimonial section end -->
    @endif
    @if(!empty($services))
    <!-- service section start-->
    <div class="service_section mb-110">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="services_section_inner d-flex justify-content-between">
                    @foreach($services as $key => $service)

                        <div class="single_services one text-center wow fadeInUp" data-wow-delay="0.1s"
                            data-wow-duration="1.1s">
                            <div class="services_thumb">
                                <img src="{{ asset('uploads/services/source') }}/{{ $service->image }}" alt="">
                            </div>
                            <div class="services_content">
                                <h3>{{ (App::getLocale() == 'en')?$service->title_en:$service->title_ar }}</h3>
                                <p>{{ (App::getLocale() == 'en')?$service->text_en:$service->text_ar }}</p>
                            </div>
                        </div>
                    @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- service section end-->
    @endif

@endsection