@extends('website::layouts.'.$layout_view_name)

@section('meta')
    <meta name="robots" content="noindex">
    <meta name="description" content="{{ $configration->meta_desc }}"/>
    <meta name="keywords" content="{{ $configration->meta_key }}">
    <meta property="og:url" content="{{ route('edit_profile') }}"/>
    <meta property="og:type" content="article"/>
    <meta property="og:title" content="{{ $configration->name }}"/>
    <meta property="og:description" content="{{$configration->meta_desc}}"/>
    <meta property="og:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}"/>
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $configration->name }}">
    <meta name="twitter:description" content="{{$configration->meta_desc}}">
    <meta name="twitter:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}">
    <link rel="canonical" href="{{route('edit_profile')}}"/>
@endsection

@section('title')
    {{ trans('home.edit_profile') }}
@endsection

@section('content')
    {{--
    <!-- Start head page -->
    <section id="head-section">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('home.home') }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ trans('home.edit_profile') }}</li>
                </ol>
            </nav>
            <div class="section-title">
                <h2>{{ trans('home.edit_profile') }}</h2>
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
                        <li>
                            <a href="{{ route('edit_profile') }}">
                                <img src="{{ asset('Design2/images/icons/solar_rewind-back-bold-duotone.png') }}" alt="">
                                {{ trans('home.edit_profile') }}
                            </a>
                        </li>
                        <li><a href="{{ route('wallet') }}">{{ trans('home.wallet') }}</a></li>
                        <li><a href="{{ route('addresses.index') }}">{{ trans('home.addresses') }}</a></li>
                        <li><a href="{{ route('current_orders') }}">{{ trans('home.current_orders') }}</a></li>
                        <li><a href="{{ route('previous_orders') }}">{{ trans('home.previous_orders') }}</a></li>
                    </ul>
                </div>
                <div class="col-md-8 pt-100">
                    <div class="d-flex justify-content-between">
                        <h4>{{ trans('home.edit_profile') }}</h4>
                    </div>
                    <hr/>
                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <form action="{{ route('update_profile') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="avatar-upload">
                                    <div class="avatar-edit">
                                        <input type="file" accept="image/*" id="imageUpload" name="image" />
                                        <label for="imageUpload"></label>
                                    </div>
                                    <div class="avatar-preview">
                                        @if($user->image != null && $user->image != '')
                                        <div id="imagePreview" style="background-image: url('{{ url('uploads/users/source') }}/{{ $user->image }}');"></div>
                                        @else
                                        <div id="imagePreview" style="background-image: url('{{ asset('front_assets/images/icons/user2.png') }}');"></div>
                                        @endif
                                    </div>
                                </div>
                            
                                <div class="form-group col-12 mb-3">
                                    <label for="name" class="form-label">{{ __('home.name') }}</label>
                                    <input type="text" value="{{ $user->name }}" name="name" required class="form-control" id="name" placeholder="{{ __('home.name') }}">
                                    
                                    @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                                <div class="form-group col-12 mb-3">
                                    <label for="email" class="form-label">{{ __('home.email') }}</label>
                                    <input type="email" value="{{ $user->email }}" name="email" required class="form-control" id="email" placeholder="{{ __('home.email') }}">
                                    
                                    @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                                <div class="form-group col-12 mb-3">
                                    <label for="mobile" class="form-label">{{ __('home.phone') }} </label>
                                    <input type="text" value="{{ $user->mobile }}" name="mobile" required pattern="[0-9]*" class="form-control" id="mobile" placeholder="{{ __('home.phone') }}">
                                
                                    @error('mobile')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                                
                                <div class="form-group col-12 mb-3 text-center">
                                    <button type="submit" class="btn main-btn">{{ __('home.confirm_edit') }}</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <hr/>
                    <div class="d-flex justify-content-between">
                        <h4>{{ trans('home.change_password') }}</h4>
                    </div>
                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <form action="{{ route('change_password') }}" method="POST">
                                @csrf
                                
                                <div class="form-group col-12 mb-3">
                                    <label for="current_password" class="form-label">{{ __('home.current_password') }}</label>
                                    <input type="password" class="form-control" required name="current_password" id="current_password" placeholder="{{ __('home.current_password') }}">
                                </div>
                                <div class="form-group col-12 mb-3">
                                    <label for="password" class="form-label">{{ __('home.new_password') }}</label>
                                    <input type="password" class="form-control" required name="password" id="password" placeholder="{{ __('home.new_password') }}">
                                </div>
                                <div class="form-group col-12 mb-3">
                                    <label for="confirmed" class="form-label">{{ __('home.confirm_new_password') }}</label>
                                    <input type="password" class="form-control" required name="confirmed" id="confirmed" placeholder="{{ __('home.confirm_new_password') }}">
                                </div>
                                
                                
                                <div class="form-group col-12 mb-3 text-center">
                                    <button type="submit" class="btn main-btn">{{ __('home.confirm_edit') }}</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> 
    
    <!-- End categories -->
@endsection
    