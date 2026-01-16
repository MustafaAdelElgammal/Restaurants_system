@extends('website::layouts.'.$layout_view_name)

@section('meta')
    <meta name="robots" content="noindex">
    <meta name="description" content="{{ $configration->meta_desc }}"/>
    <meta name="keywords" content="{{ $configration->meta_key }}">
    <meta property="og:url" content="{{ route('our_branches') }}"/>
    <meta property="og:type" content="article"/>
    <meta property="og:title" content="{{ $configration->name }}"/>
    <meta property="og:description" content="{{$configration->meta_desc}}"/>
    <meta property="og:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}"/>
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $configration->name }}">
    <meta name="twitter:description" content="{{$configration->meta_desc}}">
    <meta name="twitter:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}">
    <link rel="canonical" href="{{route('our_branches')}}"/>
@endsection

@section('title')
    {{ trans('home.our_branches') }}
@endsection

@section('content')


    <!-- Start locations -->
    <section id="location">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-5">
                    <div class="section-title d-block text-center">
                        <h2>{{ __('home.our_branches') }}</h2>
                        <p>{{ __('home.our_branches_msg') }}</p>
                    </div>
                </div>
            </div>
            <div class="row">
                @foreach($branches as $branch)
                <div class="col-md-6 col-lg-4">
                    <div class="card">
                        <h5>{{ (App::getLocale() == 'en')?$branch->title_en:$branch->title_ar }}</h5>
                        <ul>
                            <li>
                                <img src="{{ asset('Design1//images/icons/location.png') }}" alt="">
                                {{ (App::getLocale() == 'en')?$branch->address_en:$branch->address_ar }}
                            </li>
                            {{--<li><img src="{{ asset('Design1//images/icons/call.png') }}" alt="">19017</li>--}}
                        </ul>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

@endsection