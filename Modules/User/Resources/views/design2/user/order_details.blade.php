@extends('website::layouts.'.$layout_view_name)

@section('meta')
    <meta name="robots" content="noindex">
    <meta name="description" content="{{ $configration->meta_desc }}"/>
    <meta name="keywords" content="{{ $configration->meta_key }}">
    <meta property="og:url" content="{{ route('order_details',$order->id) }}"/>
    <meta property="og:type" content="article"/>
    <meta property="og:title" content="{{ $configration->name }}"/>
    <meta property="og:description" content="{{$configration->meta_desc}}"/>
    <meta property="og:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}"/>
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $configration->name }}">
    <meta name="twitter:description" content="{{$configration->meta_desc}}">
    <meta name="twitter:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}">
    <link rel="canonical" href="{{route('order_details',$order->id)}}"/>
@endsection

@section('title')
    {{ trans('home.order_details') }}
@endsection

@section('content')
    {{--
    <!-- Start head page -->
    <section id="head-section">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('home.home') }}</a></li>
                    @if(in_array($order->status,[0,1,3]))
                    <li class="breadcrumb-item"><a href="{{ route('current_orders') }}">{{ __('home.current_orders') }}</a></li>
                    @else
                    <li class="breadcrumb-item"><a href="{{ route('previous_orders') }}">{{ __('home.previous_orders') }}</a></li>
                    @endif
                    <li class="breadcrumb-item active" aria-current="page">{{ trans('home.order_details') }}</li>
                </ol>
            </nav>
            <div class="section-title">
                <h2>{{ __('home.profile') }}</h2>
            </div>
        </div>
    </section>
    <!-- End head page -->
    --}}
    
    <!-- Start categories -->
    <section id="cart" class="profile">
        <div class="container">
            <div class="row">
                <div class="col-md-4 pt-100 right-side h-vh bk-blue">
                    <h4 class="mt-3 mb-5">{{ Auth::user()->name }}</h4>
                    <ul class="profile-links">
                        <li><a href="{{ route('profile') }}">{{ trans('home.profile') }}</a></li>
                        <li><a href="{{ route('edit_profile') }}">{{ trans('home.edit_profile') }}</a></li>
                        <li><a href="{{ route('wallet') }}">{{ trans('home.wallet') }}</a></li>
                        <li><a href="{{ route('addresses.index') }}">{{ trans('home.addresses') }}</a></li>
                        <li>
                            <a href="{{ route('current_orders') }}">
                                @if(in_array($order->status,[0,1,3]))
                                <img src="{{ asset('Design2/images/icons/solar_rewind-back-bold-duotone.png') }}" alt="">
                                @endif
                                {{ trans('home.current_orders') }}
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('previous_orders') }}">
                                @if(! in_array($order->status,[0,1,3]))
                                <img src="{{ asset('Design2/images/icons/solar_rewind-back-bold-duotone.png') }}" alt="">
                                @endif
                                {{ trans('home.previous_orders') }}
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="col-md-8 pt-100">
                    <div class="d-flex justify-content-between">
                        <h4>{{ __('home.order_meals') }}</h4>
                        <form action="{{ route('reorder',$order->id) }}" method="POST">
                            @csrf
                            <button class="main-btn btn" type="submit">{{ __('home.reorder') }}</button>
                        </form>
                    </div>
                    <hr>
                    <div class="table-responsive">

                        <table class="table">
                            <thead>
                                <tr>
                                    <th scope="col">{{ __('home.item') }}</th>
                                    <th scope="col">{{ __('home.choices')}}</th>
                                    <th scope="col">{{ __('home.quantity') }}</th>
                                    <th scope="col">{{ __('home.price') }}</th>
                                    <th scope="col">{{ __('home.total_price') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->getOrderMeals as $key => $order_meal)
                                <tr>
                                    <th scope="row">
                                        @if($order_meal->size_id != null && $order_meal->size_id != '')
                                            {{ (App::getLocale() == 'en')?$order_meal->getMeal->title_en:$order_meal->getMeal->title_ar }} 
                                            @if($order_meal->getMealSize && $order_meal->getMealSize->getSize)
                                            ( {{ (App::getLocale() == 'en')?$order_meal->getMealSize->getSize->title_en:$order_meal->getMealSize->getSize->title_ar }} )
                                            @endif
                                        @else
                                        {{ (App::getLocale() == 'en')?$order_meal->getMeal->title_en:$order_meal->getMeal->title_ar }}
                                        @endif
                                    </th>
                                    <td>
                                        @if(count($order_meal->getOrderMealChoices) > 0)
                                            @foreach($order_meal->getOrderMealChoices as $sub_choice)
                                                {{ (App::getLocale() == 'en')?$sub_choice->getSubChoice->title_en:$sub_choice->getSubChoice->title_ar}}<br/>
                                            @endforeach
                                        @endif
                                    </td>
                                    <td>{{$order_meal->quantity}}</td>
                                    <td>{{ $order_meal->primary_price }} {{ __('home.EGP') }}</td>
                                    <td>{{ $order_meal->total_price }} {{ __('home.EGP') }}</td>
                                </tr>
                                @endforeach
                              
                            </tbody>
                          </table>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <h4>{{ __('home.order_details') }}</h4>
                    </div>
                    <div class="table-responsive">
                        <table class="table">
                            <tbody>
                                <tr>
                                    <th scope="row">{{ __('home.order_id') }}</th>
                                    <td>#{{ $order->id }}</td>
                                </tr>
                                <tr>
                                    <th scope="row">{{__('home.payment_method')}}</th>
                                    <td>{{ (App::getLocale() == 'en')?$order->getPaymentMethod->title_en:$order->getPaymentMethod->title_ar}}</td>
                                </tr>
                                @if($order->order_type == 'delivery')
                                <tr>
                                    <th scope="row">{{ __('home.address') }}</th>
                                    <td>
                                        {{ (App::getLocale() == 'en')?$order->getUserAddress->getArea->name_en:$order->getUserAddress->getArea->name_ar }} - 
                                        @if($order->getUserAddress->sub_region != null && $order->getUserAddress->sub_region != '')
                                            {{ $order->getUserAddress->sub_region }} - 
                                        @endif
                                        @if($order->getUserAddress->street != null && $order->getUserAddress->street != '')
                                            {{ $order->getUserAddress->street }} - 
                                        @endif
                                        @if($order->getUserAddress->special_sign != null && $order->getUserAddress->special_sign != '')
                                            {{ $order->getUserAddress->special_sign }} - 
                                        @endif
                                        @if($order->getUserAddress->building_number != null && $order->getUserAddress->building_number != '')
                                            {{ $order->getUserAddress->building_number }} - 
                                        @endif
                                        @if($order->getUserAddress->floor_number != null && $order->getUserAddress->floor_number != '')
                                            {{ $order->getUserAddress->floor_number }} - 
                                        @endif
                                    </td>
                                </tr>
                                @endif
                                
                                @if($order->referenceNumber != null && $order->referenceNumber != '')
                                <tr>
                                    <th scope="row">{{__('home.payment_status')}}</th>
                                    <td>{{$order->payment_status}}</td>
                                </tr>
                                <tr>
                                    <td>{{__('home.referenceNumber')}}</td>
                                    <td>{{$order->referenceNumber}}</td>
                                </tr>
                                @endif
                                <tr>
                                    <th scope="row">{{ __('home.order_status') }}</th>
                                    <td>
                                        {{ __('home.'.\Modules\Restaurant\Entities\Order::$status[$order->status]) }}
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row">{{ __('home.total') }}</th>
                                    <td>{{$order->primary_price}} {{ __('home.EGP') }}</td>
                                </tr>
                                
                                @if($order->service_charge_cost > 0)
                                    <tr>
                                        <th scope="row">{{ __('home.service_charge') }}</th>
                                        <td>{{$order->service_charge_cost}} {{ __('home.EGP') }} </td>
                                    </tr>
                                @endif
                                @if($order->vat_cost > 0)
                                    <tr>
                                        <th scope="row">{{ __('home.vat') }}</th>
                                        <td>{{$order->vat_cost}} {{ __('home.EGP') }}</td>
                                    </tr>
                                @endif
                                {{--<tr>
                                    <th scope="row">{{ __('home.delivery_cost') }}</th>
                                    <td>{{$order->delivery_cost}} {{ __('home.EGP') }}</td>
                                </tr>--}}
                                
                                @if($order->coupon != null && $order->coupon != '')
                                <tr>
                                    <th scope="row">{{ __('home.coupon') }}</th>
                                    <td> {{ $order->coupon }}</td>
                                </tr>
                                <tr>
                                    <th scope="row">{{ __('home.coupon_cost') }}</th>
                                    <td> - {{ $order->coupon_cost }} {{ __('home.EGP') }}</td>
                                </tr>
                                @endif
                                
                                @if($order->order_type == 'delivery')
                                    <tr>
                                        <th scope="row">{{ __('home.delivery_cost') }}</th>
                                        <td>{{$order->delivery_cost}} {{ __('home.EGP') }}</td>
                                    </tr>
                                @else
                                    <tr>
                                        <th scope="row">{{ __('home.pickup') }}</th>
                                        <td>{{ __('home.pickup from branch') }}</td>
                                    </tr>
                                
                                @endif
                                @if($order->offer_discount != null && $order->offer_discount != '' && $order->offer_discount > 0)
                                <tr>
                                    <th scope="row">{{ __('home.offer_discount') }}</th>
                                    <td> - {{ $order->offer_discount }} {{ __('home.EGP') }}</td>
                                </tr>
                                @endif
                                
                                @if($order->wallet_discount != null && $order->wallet_discount != '' && $order->wallet_discount > 0)
                                <tr>
                                    <th scope="row">{{ __('home.wallet_discount') }}</th>
                                    <td> - {{ $order->wallet_discount }} {{ __('home.EGP') }} ({{ $order->point_discount }} {{ trans('home.point') }})</td>
                                </tr>
                                @endif
                                @if($order->earned_points != null && $order->earned_points != '' && $order->earned_points > 0)
                                <tr>
                                    <th scope="col">{{ __('home.earned_points') }}</th>
                                    <th scope="col">
                                        {{$order->earned_points}} {{ __('home.point') }}
                                    </th>
                                </tr>
                                @endif
                                <tr>
                                    <th scope="col">{{ __('home.total_cost') }}</th>
                                    <th scope="col">
                                        {{$order->net_price}} {{ __('home.EGP') }}
                                    </th>
                                </tr>
                              
                            </tbody>
                          </table>
                    </div>
                </div>
            </div>
        </div>
    </section>   
@endsection