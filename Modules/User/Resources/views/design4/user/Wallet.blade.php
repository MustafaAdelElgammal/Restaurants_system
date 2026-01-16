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
    
        <!-- breadcrumbs area start -->
    <div class="breadcrumbs_aree breadcrumbs_bg mb-110" data-bgimg="img/others/breadcrumbs-bg.png">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumbs_text">
                        <h1>{{trans('home.WalletTransactions')}}</h1>
                        <ul>
                            <li><a href="{{url('/')}}">{{trans('home.Home')}} </a></li>
                            <li> // {{trans('home.WalletTransactions')}}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- breadcrumbs area end -->
    <div class="account-page-area">
        <div class="container">
            <div class="row">
                     @include('user::'.$view_folder_name.'.user.components.user_nav')

                <div class="col-lg-9">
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
    </div>

@endsection
