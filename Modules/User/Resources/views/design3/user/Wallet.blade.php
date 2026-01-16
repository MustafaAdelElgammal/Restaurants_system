@extends('website::layouts.'.$layout_view_name)

@section('meta')
    <meta name="robots" content="noindex">
    <meta name="description" content="{{ $configration->meta_desc }}"/>
    <meta name="keywords" content="{{ $configration->meta_key }}">
    <meta property="og:url" content="{{ route('profile') }}"/>
    <meta property="og:type" content="article"/>
    <meta property="og:title" content="{{ $configration->name }}"/>
    <meta property="og:description" content="{{$configration->meta_desc}}"/>
    <meta property="og:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}"/>
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $configration->name }}">
    <meta name="twitter:description" content="{{$configration->meta_desc}}">
    <meta name="twitter:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}">
    <link rel="canonical" href="{{route('profile')}}"/>
@endsection

@section('title')
    {{ trans('home.WalletTransactions') }}
@endsection

@section('content')
    
        <!-- Start Breadcrumb 
    ============================================= -->
    <div class="breadcrumb-area shadow text-center dark bg-fixed text-light" style="background-image: url({{ asset('uploads/configuration/source') }}/{{ $configration->home_image }});">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h1>{{ trans('home.WalletTransactions') }}</h1>
                    <ul class="breadcrumb">
                        <li><a href="{{ route('home') }}"><i class="fas fa-home"></i> {{ __('home.home') }}</a></li>
                        <li class="active">{{ trans('home.WalletTransactions') }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumb -->

    <!-- Start 404 
    ============================================= -->
    <div class="profile default-padding">
        <div class="container">
            
            <div class="row">
                @include('user::'.$view_folder_name.'.user.components.user_nav')
                <div class="col-lg-9 col-md-12 profile-info">
                    <div class="table-responsive">
                        <h3>{{ trans('home.your_balance') }} : {{ $user->total_balance }} {{ __('home.EGP') }} ({{ $user->total_points }} {{ trans('home.point') }})</h3>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th scope="col">{{ __('home.order_id') }}</th>
                                        <th scope="col">{{ __('home.balance')}}</th>
                                        <th scope="col">{{ __('home.point')}}</th>
                                        <th scope="col">{{ __('home.status') }}</th>
                                        <th scope="col">{{ __('home.created_at') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($WalletTransactions as $key => $wallet)
                                    <tr>
                                        <td>{{$wallet -> order_id}}</td>
                                        <td>{{$wallet -> balance}}</td>
                                        <td>{{ $wallet -> points }}</td>
                                        <td>{{$wallet -> status}}</td>
                                        <td>{{$wallet -> created_at}}</td>
                                    </tr>
                                    @endforeach
                                  
                                </tbody>
                              </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <!-- End 404 -->

@endsection
