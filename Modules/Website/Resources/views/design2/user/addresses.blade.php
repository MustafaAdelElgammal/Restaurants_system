@extends('website::layouts.'.$layout_view_name)

@section('meta')
    <meta name="robots" content="noindex">
    <meta name="description" content="{{ $configration->meta_desc }}"/>
    <meta name="keywords" content="{{ $configration->meta_key }}">
    <meta property="og:url" content="{{ route('addresses.index') }}"/>
    <meta property="og:type" content="article"/>
    <meta property="og:title" content="{{ $configration->name }}"/>
    <meta property="og:description" content="{{$configration->meta_desc}}"/>
    <meta property="og:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}"/>
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $configration->name }}">
    <meta name="twitter:description" content="{{$configration->meta_desc}}">
    <meta name="twitter:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}">
    <link rel="canonical" href="{{route('addresses.index')}}"/>
@endsection

@section('title')
    {{ trans('home.addresses') }}
@endsection

@section('content')
    {{--
    <!-- Start head page -->
    <section id="head-section">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('home.home') }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ trans('home.addresses') }}</li>
                </ol>
            </nav>
            <div class="section-title">
                <h2>{{ trans('home.addresses') }}</h2>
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
                        <li>
                            <a href="{{ route('addresses.index') }}">
                                <img src="{{ asset('Design2/images/icons/solar_rewind-back-bold-duotone.png') }}" alt="">
                                {{ trans('home.addresses') }}
                            </a>
                        </li>

                        <li><a href="{{ route('current_orders') }}">{{ trans('home.current_orders') }}</a></li>
                        <li><a href="{{ route('previous_orders') }}">{{ trans('home.previous_orders') }}</a></li>
                    </ul>
                </div>
                <div class="col-md-8 pt-100">
                    <div class="d-flex justify-content-between">
                        <h4>{{ trans('home.addresses') }}</h4>
                        <a class="btn main-btn" href="{{ route('addresses.create') }}" title="{{ __('home.add_new_address') }}"><i class="fa-solid fa-plus"></i></a>
                    </div>
                    <hr>
                    @if($addresses != null && count($addresses) > 0)
                    
                        @foreach($addresses as $address)
                        <div class="card address-main">
                            <h6>
                                {{ (App::getLocale() == 'en')?$address->getRegion->name_en:$address->getRegion->name_ar }} - 
                                {{ (App::getLocale() == 'en')?$address->getArea->name_en:$address->getArea->name_ar }}
                            </h6>
                            <p>
                                @if($address->sub_region != null && $address->sub_region != '')
                                {{ $address->sub_region }}  
                                @endif
                                @if($address->street != null && $address->street != '')
                                {{ $address->street }}  
                                @endif
                                @if($address->special_sign != null && $address->special_sign != '')
                                {{ $address->special_sign }}  
                                @endif
                                @if($address->building_number != null && $address->building_number != '')
                                {{ $address->building_number }}  
                                @endif
                                @if($address->floor_number != null && $address->floor_number != '')
                                {{ $address->floor_number }}  
                                @endif
                            </p>
                            
                            <a href="{{ route('addresses.edit',$address->id) }}" title="{{ __('home.edit_address') }}" class="main-btn btn edit-btn">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                            
                            <button type="button" data-addressid="{{ $address->id }}" class="main-btn btn delete_address_btn" title="{{ __('home.delete_address') }}">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                            <form action="{{ route('addresses.destroy', $address->id) }}" method="post" id="delete-address-{{ $address->id }}" class="d-none">
                                @csrf
                                @method('DELETE')
                            </form>
                        </div>
                        
                        @endforeach
                    @else
                    <div class="card no-address">
                        <p>{{ __('home.no_address_msg') }}</p>
                    </div>
                    @endif
                    
                </div>
            </div>
        </div>
    </section> 
    
    <!-- End categories -->
    
@endsection

@section('script')
<script>
    $('.delete_address_btn').on('click',function(){
        var address_id = $(this).data('addressid');
        if(window.confirm('Are you sure?')){
            $('#delete-address-'+address_id).submit();
        }
    });
</script>
@endsection