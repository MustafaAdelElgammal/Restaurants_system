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
    <!-- Start Breadcrumb 
    ============================================= -->
    <div class="breadcrumb-area shadow text-center dark bg-fixed text-light" style="background-image: url({{ asset('uploads/configuration/source') }}/{{ $configration->home_image }});">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h1>{{ trans('home.addresses') }}</h1>
                    <ul class="breadcrumb">
                        <li><a href="{{ route('home') }}"><i class="fas fa-home"></i> {{ __('home.home') }}</a></li>
                        <li class="active">{{ trans('home.addresses') }}</li>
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
                <div class="col-lg-9 col-md-12 profile-info address-info">
                    @if($addresses != null && count($addresses) > 0)
                        @foreach($addresses as $address)
                        
                            <div class="info">
                                <div class="models">
                                    <button type="button" data-addressid="{{ $address->id }}" class="remove btn btn-danger delete_address_btn">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                    <form action="{{ route('addresses.destroy', $address->id) }}" method="post" id="delete-address-{{ $address->id }}" class="d-none">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                    <a href="{{ route('addresses.edit', $address->id) }}" class="btn edit-address btn-primary">
                                        <i class="fas fa-edit"></i>
                                    </a>                                
                                </div>
                                <h6>{{ (App::getLocale() == 'en')?$address->getArea->name_en:$address->getArea->name_ar }}</h6>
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
                            </div>
                        @endforeach
                    @endif
                    
                    <a href="{{ route('addresses.create') }}" class="add hvr-forward"><i class="fa-solid fa-plus"></i> {{ __('home.add_new_address') }}</a>
                
                </div>
            </div>
        </div>
    </div>
    <!-- End 404 -->
    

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