@extends('website::layouts.'.$layout_view_name)

@section('meta')
    <meta name="robots" content="noindex">
    <meta name="description" content="{{ $configration->meta_desc }}"/>
    <meta name="keywords" content="{{ $configration->meta_key }}">
    <meta property="og:url" content="{{ route('addresses.create') }}"/>
    <meta property="og:type" content="article"/>
    <meta property="og:title" content="{{ $configration->name }}"/>
    <meta property="og:description" content="{{$configration->meta_desc}}"/>
    <meta property="og:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}"/>
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $configration->name }}">
    <meta name="twitter:description" content="{{$configration->meta_desc}}">
    <meta name="twitter:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}">
    <link rel="canonical" href="{{route('addresses.create')}}"/>
@endsection

@section('title')
    {{ trans('home.create_address') }}
@endsection

@section('content')
       <div class="breadcrumbs_aree breadcrumbs_bg mb-110" data-bgimg="img/others/breadcrumbs-bg.png">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumbs_text">
                        <h1>{{trans('home.create_address')}}</h1>
                        <ul>
                            <li><a href="{{url('/')}}">{{trans('home.Home')}} </a></li>
                            <li> // {{trans('home.create_address')}}</li>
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
                    
                    <div class="myaccount-dashboard">
                        <form class="row" action="{{ route('addresses.store') }}" method="POST">
                        @csrf
                    
                        
                        <button type="button" class="btn  main_btn w-auto px-3" id="open-map-btn">
                                {{trans('home.Select on Map')}}
                        </button>
                        <div class="form-group col-md-6 mb-3">
                            @if(\Cookie::get('area_id'))
                                <input type="hidden" name="area_id" id="area_id" value="{{ $area->id }}">
                                <p>{{ (App::getLocale() == 'en') ? $area->name_en : $area->name_ar}}</p>
                            @endif
                        </div>
                        
                        <div class="form-group col-md-6">
                            <label for="sub_region">{{ __('home.sub_region') }} <span style="color:red;font-size: 20px;">*</span></label>
                            <input type="text" name="sub_region" id="sub_region" required class="form-control address_input" placeholder="{{ __('home.sub_region') }}" />
                        </div>
                        
                        <div class="form-group col-md-6">
                            <label for="street">{{ __('home.street') }} <span style="color:red;font-size: 20px;">*</span></label>
                            <input type="text" name="street" id="street" required class="form-control address_input" placeholder="{{ __('home.street') }}" />
                        </div>
                        
                        <div class="form-group col-md-6">
                            <label for="main_phone">{{ __('home.phone') }} 1 <span style="color:red;font-size: 20px;">*</span></label>
                            <input type="text" name="main_phone" required value="{{ Auth::user()->mobile }}" id="main_phone" class="form-control address_input" placeholder="{{ __('home.phone') }} 1" />
                        </div>
                        
                        <div class="form-group col-md-6">
                            <label for="phone">{{ __('home.phone') }} 2 <span style="color:red;font-size: 20px;">*</span></label>
                            <input type="text" name="phone" id="phone" required class="form-control address_input" placeholder="{{ __('home.phone') }} 2" />
                        </div>
                        
                        <div class="form-group col-md-4">
                            <label for="building_number">{{ __('home.building_number') }}</label>
                            <input type="text" name="building_number" id="building_number" class="form-control address_input" placeholder="{{ __('home.building_number') }}" />
                        </div>
                        
                        <div class="form-group col-md-4">
                            <label for="floor_number">{{ __('home.floor_number') }}</label>
                            <input type="text" name="floor_number" id="floor_number" class="form-control address_input" placeholder="{{ __('home.floor_number') }}" />
                        </div>
                        
                        <div class="form-group col-md-4">
                            <label for="apartment_number">{{ __('home.apartment_number') }}</label>
                            <input type="text" name="apartment_number" id="apartment_number" class="form-control address_input" placeholder="{{ __('home.apartment_number') }}" />
                        </div>
                        
                        <div class="form-group col-md-6">
                            <label for="special_sign">{{ __('home.special_sign') }}</label>
                            <textarea class="form-control address_input" name="special_sign" id="special_sign"></textarea>
                        </div>
                        
                        <div class="form-group col-md-6">
                            <label for="extra_info">{{ __('home.extra_info') }}</label>
                            <textarea class="form-control address_input" name="extra_info" id="extra_info"></textarea>
                        </div>
                        `   <input type="hidden" id="lat" name="latitude" value="{{ session('user_lat') }}" readonly placeholder="{{ trans('admin.latitude') }}" required class="form-control lat">
                        
                            <input type="hidden" id="lng" name="longitude" value="{{ session('user_lng') }}" readonly placeholder="{{ trans('admin.longitude') }}" required class="form-control lng">

                                    
                        <div class="form-group col-12 mb-3 text-center">
                            <button type="submit" class="btn main-btn">{{ __('home.save') }}</button>
                        </div>
                    </form>

                    </div>

                </div>
            </div>
        </div>
    </div>
            <div class="modal fade" id="mapModal" tabindex="-1" aria-labelledby="mapModalLabel" aria-hidden="true" data-bs-backdrop="static">
                                    <div class="modal-dialog modal-lg modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">{{ trans('home.Pick a Location') }}</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                <div id="result" class="alert mt-2 d-none"></div>
        
                                            </div>
                                            <div class="modal-body">
                                                <div id="map" style="height: 400px; width: 100%;"></div>
                                                <input type="hidden" id="lat">
                                                <input type="hidden" id="lng">
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" id="confirmLocation" class="btn btn-success">OK</button>
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>


@endsection


@section('script')
<script>
    $('#open-map-btn').on('click',function(){
        $('#mapModal').modal('show');
        $('.modal-backdrop.show').css('z-index',999);
    });
</script>
@endsection