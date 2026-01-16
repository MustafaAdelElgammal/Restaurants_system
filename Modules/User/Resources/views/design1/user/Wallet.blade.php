@extends('website::layouts.'.$layout_view_name)

@section('meta')
    <meta name="robots" content="noindex">
    <meta name="description" content="{{ $configration->meta_desc }}"/>
    <meta name="keywords" content="{{ $configration->meta_key }}">
    <meta property="og:url" content="{{ route('wallet') }}"/>
    <meta property="og:type" content="article"/>
    <meta property="og:title" content="{{ $configration->name }}"/>
    <meta property="og:description" content="{{$configration->meta_desc}}"/>
    <meta property="og:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}"/>
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $configration->name }}">
    <meta name="twitter:description" content="{{$configration->meta_desc}}">
    <meta name="twitter:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}">
    <link rel="canonical" href="{{route('wallet')}}"/>
@endsection

@section('title')
    {{ trans('home.wallet') }}
@endsection

@section('content')
    <!-- Start head page -->
    <section id="head-section">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('home.home') }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ trans('home.WalletTransactions') }}</li>
                </ol>
            </nav>
            <div class="section-title">
                <h2>{{ trans('home.WalletTransactions') }}</h2>
            </div>
        </div>
    </section>
    <!-- End head page -->
    
    <!-- Start categories -->
     <section id="profile">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-4">
                    <div class="card">
                        <h3>{{ __('home.WalletTransactions') }}</h3>
                        <ul>
                            <li><a  class="hvr-forward" href="{{ route('profile') }}"><i class="fa-solid fa-user"></i> {{ trans('home.profile') }}</a></li>
                            <li><a class=" hvr-forward" href="{{ route('edit_profile') }}"><i class="fa-solid fa-user-pen"></i>{{ trans('home.edit_profile') }}</a></li>
                            <li><a class=" hvr-forward" href="{{ route('addresses.index') }}"><i class="fa-solid fa-location-dot"></i>{{ trans('home.addresses') }}</a></li>
                            <li><a class=" active hvr-forward" href="{{ route('wallet') }}"><i class="fa-solid fa-user-pen"></i>{{ trans('home.wallet') }}</a></li>
                        </ul>
                        <hr>
                        <h3>{{ trans('home.orders') }}</h3>
                        <ul>
                            <li><a class="hvr-forward" href="{{ route('current_orders') }}"><i class="fa-solid fa-spinner fa-spin"></i> {{ trans('home.current_orders') }}</a></li>
                            <li><a class="hvr-forward" href="{{ route('previous_orders') }}"><i class="fa-solid fa-check-double"></i> {{ trans('home.previous_orders') }}</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="table-responsive">
                        <td>{{trans('home.balance')}} : {{$user->balance}}</td>
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th scope="col">{{ __('home.id') }}</th>
                                    <th scope="col">{{ __('home.balance')}}</th>
                                    <th scope="col">{{ __('home.point')}}</th>
                                    <th scope="col">{{ __('home.status') }}</th>
                                    <th scope="col">{{ __('home.created_at') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($WalletTransactions as $key => $wallet)
                                <tr>
                                    <td>{{$wallet -> id}}</td>
                                    <td>{{$wallet -> balance}}</td>
                                    <td>{{ ($wallet -> balance  / $setting->point_value)}}</td>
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
    </section> 
    
    <!-- End categories -->
@endsection

