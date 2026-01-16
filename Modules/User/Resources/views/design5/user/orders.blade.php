@extends('website::layouts.'.$layout_view_name)

@section('meta')
    <meta name="robots" content="noindex">
    <meta name="description" content="{{ $configration->meta_desc }}"/>
    <meta name="keywords" content="{{ $configration->meta_key }}">
    <meta property="og:url" content="{{ route($page_title) }}"/>
    <meta property="og:type" content="article"/>
    <meta property="og:title" content="{{ $configration->name }}"/>
    <meta property="og:description" content="{{$configration->meta_desc}}"/>
    <meta property="og:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}"/>
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $configration->name }}">
    <meta name="twitter:description" content="{{$configration->meta_desc}}">
    <meta name="twitter:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}">
    <link rel="canonical" href="{{route($page_title)}}"/>
@endsection

@section('title')
    {{ trans('home.'.$page_title) }}
@endsection

@section('content')
    <!-- Start head page -->
     <section class="breadcrumb-area ">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <ul class="breadcrumb w-100 d-flex">
                        <li><a href="{{ route('home') }}">{{ __('home.home') }}</a></li>
                        <li class="active">{{ trans('home.'.$page_title) }}
                        </li>
                    </ul>
                    <h1 class="mt-md-5 mt-3">{{ trans('home.'.$page_title) }}
                    </h1>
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
                    @if($page_title == 'previous_orders')
                        @php
                            $startYear = 2025;
                            $currentYear = date('Y');  
                            
                            $years = range($currentYear, $startYear); 
                        @endphp
                    <form action="{{ route('previous_orders') }}" method="GET" class="mb-4">
                        <select name="filter" onchange="this.form.submit()" class="form-control">
                            <option value="">{{trans('home.select')}}</option>
                            <option value="last_3_months" {{ request('filter') == 'last_3_months' ? 'selected' : '' }}>{{trans('home.Last 3 Months')}} </option> 
                            @foreach($years as $year)
                                <option value="{{ $year }}" {{ request('filter') == $year ? 'selected' : '' }}>
                                    {{ $year }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                    <h1>{{trans('home.OrderHistory')}}</h1>
                        @foreach($ordersHistory as $order)
                        <div class="card">     
                            <a href="{{ route('order_details',$order->id) }}">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                      <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->logo }}" alt="...">
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h5>{{ (App::getLocale() == 'en')?$order->getBranch->title_en:$order->getBranch->title_ar }}</h5>
                                        <p>{{ __('home.order_status') }} : {{ __('home.'.\Modules\Restaurant\Entities\Order::$status[$order->status]) }}</p>
                                        <p><i class="fa-solid fa-calendar"></i> <span>{{ $order->created_at }}</span></p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        @endforeach
                    @endif
                    @foreach($orders as $order)
                    <div class="card">
                        <a href="{{ route('order_details',$order->id) }}">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                  <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->logo }}" alt="...">
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h5>{{ (App::getLocale() == 'en')?$order->getBranch->title_en:$order->getBranch->title_ar }}</h5>
                                    <p>{{ __('home.order_status') }} : {{ __('home.'.\Modules\Restaurant\Entities\Order::$status[$order->status]) }}</p>
                                    <p><i class="fa-solid fa-calendar"></i> <span>{{ $order->created_at }}</span></p>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                    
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