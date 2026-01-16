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
    {{ trans('home.WalletTransactions') }}
@endsection

@section('content')
    
    <!-- Start categories -->
    <section id="cart" class="profile">
        <div class="container">
            <div class="row">
                <div class="col-md-4 pt-100 right-side h-vh bk-blue">
                    <h4 class="mt-3 mb-5">{{ Auth::user()->name }}</h4>
                    <ul class="profile-links">
                        <li>
                            <a href="{{ route('profile') }}">
                                <img src="{{ asset('Design2/images/icons/solar_rewind-back-bold-duotone.png') }}" alt="">
                                {{ trans('home.profile') }}
                            </a>
                        </li>
                        <li><a href="{{ route('edit_profile') }}">{{ trans('home.edit_profile') }}</a>
                        </li>
                        <li><a href="{{ route('addresses.index') }}">{{ trans('home.addresses') }}</a></li>
                        <li><a href="{{ route('wallet') }}">{{ trans('home.wallet') }}</a></li>
                        <li><a href="{{ route('current_orders') }}">{{ trans('home.current_orders') }}</a></li>
                        <li><a href="{{ route('previous_orders') }}">{{ trans('home.previous_orders') }}</a></li>
                    </ul>
                </div>
                <div class="col-md-8 pt-100">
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
