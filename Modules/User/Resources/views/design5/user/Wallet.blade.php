@extends('website::layouts.'.$layout_view_name)

@section('meta')
    <meta name="robots" content="noindex">
    <meta name="description" content="{{ $configration->meta_desc }}"/>
    <meta name="keywords" content="{{ $configration->meta_key }}">
    <meta property="og:type" content="article"/>
    <meta property="og:title" content="{{ $configration->name }}"/>
    <meta property="og:description" content="{{$configration->meta_desc}}"/>
    <meta property="og:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}"/>
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $configration->name }}">
    <meta name="twitter:description" content="{{$configration->meta_desc}}">
    <meta name="twitter:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}">
@endsection

@section('title')
    {{ trans('home.WalletTransactions') }}
@endsection

@section('content')
    <!-- Start head page -->
     <section class="breadcrumb-area ">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <ul class="breadcrumb w-100 d-flex">
                        <li><a href="{{ route('home') }}">{{ __('home.home') }}</a></li>
                        <li class="active">{{ trans('home.WalletTransactions') }}
                        </li>
                    </ul>
                    <h1 class="mt-md-5 mt-3">{{ trans('home.your_balance') }} : {{ $user->total_balance }} {{ __('home.EGP') }} ({{ $user->total_points }} {{ trans('home.point') }})</h1>
                </div>
            </div>
        </div>
    </section>
    <!-- End head page -->
    
    <!-- Start categories -->
     <section id="profile" class="order">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-3">
                    @include('user::'.$view_folder_name.'.user.components.user_nav')
                </div>
                <div class="col-md-9">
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
    </section> 
    
    <!-- End categories -->
    
@endsection
@section('script')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@if (session('msg'))
    <script>
        Swal.fire({
            icon: '{{ session('msg_type', 'info') }}',
            title: '{{ session('msg') }}',
            showConfirmButton: false,
            timer: 2500
        });
    </script>
@endif

@endsection