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
    
    
    
    <div class="breadcrumbs_aree breadcrumbs_bg mb-110" data-bgimg="img/others/breadcrumbs-bg.png">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumbs_text">
                        <h1>{{trans('home.addresses')}}</h1>
                        <ul>
                            <li><a href="{{url('/')}}">{{trans('home.Home')}} </a></li>
                            <li> // {{trans('home.addresses')}}</li>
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
                        @if($addresses != null && count($addresses) > 0)
                        @foreach($addresses as $address)
                        <div class="card">
                            <a href="{{ route('addresses.edit',$address->id) }}">
                                @if($address->area_id !=null)
                                <h3>
                                    {{ (App::getLocale() == 'en')?$address->getArea->name_en:$address->getArea->name_ar }}
                                </h3>
                                @endif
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
                            
                            <button type="button" data-addressid="{{ $address->id }}" class="remove btn btn-danger delete_address_btn" >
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
        </div>
    </div>

    
@endsection

@section('script')
<script>
    // $('#delete_address_btn').on('click',function(){
    //     var address_id = $(this).data('addressid');
    //     if(window.confirm('Are you sure?')){
    //         $('#delete-address-'+address_id).submit();
    //     }
    // });
    
    $(document).on('click', '.delete_address_btn', function () {
    var address_id = $(this).data('addressid');
    if (window.confirm('Are you sure?')) {
        $('#delete-address-' + address_id).submit();
    }
});
</script>
@endsection