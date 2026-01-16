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
    <!-- breadcrumbs area start -->
    <div class="breadcrumbs_aree breadcrumbs_bg mb-100" data-bgimg="{{ asset('uploads/configuration/source') }}/{{ $configration->logo }}">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumbs_text">
                        <h1>    {{ trans('home.contact_us') }}</h1>
                        <ul>
                            <li><a href="{{url('/')}}">{{ trans('home.Home')}} </a></li>
                            <li> //     {{ trans('home.contact_us') }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- breadcrumbs area end -->

    <!-- contact section start -->
    <div class="contact_page_section mb-100">
        <div class="container">
            <div class="contact_details">
                <div class="row">
                    <div class="col-lg-7 col-md-6">
                        <div class="contact_info_content">
                            <h2>{{ trans('home.contact_us_desc')}}</h2>
                            {{--<div class="contact_search">
                                <form action="#">
                                    <input placeholder="Enter your country or city" type="text">
                                    <button type="submit"><i class="ion-ios-search"></i></button>
                                </form>
                            </div>--}}
                            <div class="contact_info_details mb-45">
                                <h3>{{ __('home.our_branches') }}</h2>
                                <p>{{ __('home.our_branches_msg') }}</p>
                                <p><a href="{{ route('our_branches') }}" class="main-btn btn">{{ __('home.view_all') }}</a></p>
                            </div>
                            <!--<div class="contact_info_details">-->
                            <!--    <h3>Store In New Work</h3>-->
                            <!--    <p>Your address goes here.</p>-->
                            <!--    <p><a href="tel:0123456789">0123456789</a></p>-->
                            <!--    <p><a href="#">demo@example.com</a></p>-->
                            <!--    <p><a href="#">www.example.com</a></p>-->
                            <!--    <span>See On The Map</span>-->
                            <!--</div>-->
                        </div>
                    </div>
                    <div class="col-lg-5 col-md-6">
                        <div class="contact_form" data-bgimg="img/others/contact-form-bg-shape.png">
                            <h2>Send A Quest</h2>
                            <form action="{{ route('postContactUs') }}" method="POST" >
                                @csrf
                                <div class="form_input">
                                    <input type="text" name="name" id="name" class="form-control" placeholder="{{ __('home.name') }}" required/>
                                </div>
                                <div class="form_input">
                                    <input type="text" name="phone" id="phone" class="form-control" placeholder="{{ __('home.phone') }}" required/>
                                </div>
                                <div class="form_input">
                                    <input type="email" name="email" id="email" class="form-control" placeholder="{{ __('home.email') }}" required/>
                                </div>
                                <div class="form_textarea">
                                    <textarea class="form-control" name="message" id="message" rows="5"></textarea>
                                </div>
                                <div class="form_input_btn">
                                    <button type="submit" class="btn btn-primary">{{ __('home.submit') }}</button>
                                </div>
                                <p class="form-message"></p>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- contact section end -->
    @if($setting->google_link != null &&  $setting->google_link != ' ')
    <!--contact map start-->
    <div class="contact_map mt-70">
        <iframe
            src="{{$setting->google_link}}"
            style="border:0;" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
    </div>
    <!--contact map end-->
    @endif

@endsection