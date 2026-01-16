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
    
    <!-- Start categories -->
     <section id="profile" class="address">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-4">
                    <div class="card">
                        <h3>{{ __('home.my_profile') }}</h3>
                        <ul>
                            <li><a  class=" hvr-forward" href="{{ route('profile') }}"><i class="fa-solid fa-user"></i> {{ trans('home.profile') }}</a></li>
                            <li><a class=" hvr-forward" href="{{ route('edit_profile') }}"><i class="fa-solid fa-user-pen"></i>{{ trans('home.edit_profile') }}</a></li>
                            <li><a class="active hvr-forward" href="{{ route('addresses.index') }}"><i class="fa-solid fa-location-dot"></i>{{ trans('home.addresses') }}</a></li>
                            <li><a class=" hvr-forward" href="{{ route('wallet') }}"><i class="fa-solid fa-user-pen"></i>{{ trans('home.wallet') }}</a></li>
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
                    @if($addresses != null && count($addresses) > 0)
                        @foreach($addresses as $address)
                        <div class="card">
                            <a href="{{ route('addresses.edit',$address->id) }}">
                                <h3>
                                    {{ (App::getLocale() == 'en')?$address->getArea->name_en:$address->getArea->name_ar }}
                                </h3>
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
                            </a>
                            
                            <button type="button" data-addressid="{{ $address->id }}" class="remove btn btn-danger delete_address_btn">
                                <i class="fa fa-trash"></i>
                            </button>
                            <form action="{{ route('addresses.destroy', $address->id) }}" method="post" id="delete-address-{{ $address->id }}" class="d-none">
                                @csrf
                                @method('DELETE')
                            </form>
                            
                        </div>
                        @endforeach
                    @endif
                    
                    <a href="{{ route('addresses.create') }}" class="add hvr-forward"><i class="fa-solid fa-plus"></i> {{ __('home.add_new_address') }}</a>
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