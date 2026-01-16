@extends('website::layouts.'.$layout_view_name)

@section('meta')
<meta name="robots" content="noindex">
<meta name="description" content="{{ $configration->meta_desc }}" />
<meta name="keywords" content="{{ $configration->meta_key }}">
<meta property="og:type" content="article" />
<meta property="og:title" content="{{ $configration->name }}" />
<meta property="og:description" content="{{$configration->meta_desc}}" />
<meta property="og:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}" />
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $configration->name }}">
<meta name="twitter:description" content="{{$configration->meta_desc}}">
<meta name="twitter:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}">
@endsection

@section('title')
{{ trans('home.Restaurant reservation') }}
@endsection

@section('content')
<main>
    <section class="container py-5">

        <h5 class="booking-title mb-5">{{ trans('home.Restaurant reservation') }}</h5>

        <div class="reservation-image">
            <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->home_image }}" alt="Restaurant">
        </div>

        <form action="{{ route('post_booking') }}" method="POST" >
                @csrf
            <div class="form-card">
                <div class="row g-4">
                    <div class="col-md-6">
                        <input type="text" class="form-control" name="name" placeholder="{{ trans('home.Full Name')}}">
                    </div>
                    <div class="col-md-6">
                        <input type="text" class="form-control" name="phone" placeholder="{{ trans('home.Phone Number')}}">
                    </div>

                    <div class="col-md-6">
                        <input type="date" class="form-control" name="date" placeholder="{{ trans('home.Reservation Date')}}">
                    </div>
                    <div class="col-md-6">
                        <input type="time" class="form-control" name="time" placeholder="{{ trans('home.Reservation Time')}}">
                    </div>

                    <div class="col-md-6">
                        <input type="number" class="form-control" name="no_agent" placeholder="{{ trans('home.Number of Guests')}}">
                    </div>
                    <div class="col-md-6">
                        <select class="form-select" name="seat">
                            <option selected disabled>Seating Preference (Indoor/Outdoor)</option>
                            <option value="0">{{ trans('home.Indoor')}}</option>
                            <option value="1">{{ trans('home.Outdoor')}}</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <input type="text" class="form-control" name="description" placeholder="{{ trans('home.Special Requests')}}">
                    </div>
                </div>


            </div>
            <button class="btn main-btn btn-submit " type="submit">{{ trans('home.Submit')}}</button>
        </form>


    </section>



</main>
@endsection