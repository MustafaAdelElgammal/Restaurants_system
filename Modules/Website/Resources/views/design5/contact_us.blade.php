@extends('website::layouts.'.$layout_view_name)

@section('meta')
    <meta name="robots" content="noindex">
    <meta name="description" content="{{ $configration->meta_desc }}"/>
    <meta name="keywords" content="{{ $configration->meta_key }}">
    <meta property="og:url" content="{{ route('contact_us') }}"/>
    <meta property="og:type" content="article"/>
    <meta property="og:title" content="{{ $configration->name }}"/>
    <meta property="og:description" content="{{$configration->meta_desc}}"/>
    <meta property="og:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}"/>
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $configration->name }}">
    <meta name="twitter:description" content="{{$configration->meta_desc}}">
    <meta name="twitter:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}">
    <link rel="canonical" href="{{route('contact_us')}}"/>
@endsection

@section('title')
    {{ trans('home.contact_us') }}
@endsection

@section('content')
    <!-- Start Breadcrumb    
    ============================================= -->
    <div class="breadcrumb-area ">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <ul class="breadcrumb w-100 d-flex">
                        <li><a href="{{url('/')}}">{{trans('home.Home')}}</a></li>
                        <li class="active">{{trans('home.Contact Us')}}
                        </li>
                    </ul>
                    <h1 class="mt-md-5 mt-3">{{trans('home.Contact Us')}}
                    </h1>

                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumb -->
    <!-- Start contact us   ============================================= -->
    <section class="contact_page py-70">
        <div class="container">
            <form action="{{ route('postContactUs') }}" method="POST" >
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-4 text-start">
                        <label for="lname" class="form-label restorant_lbl">Last name</label>
                        <input type="text" class="form-control restorant_input" id="lname" name="name" placeholder="Last name">
                    </div>
                    <div class="col-md-6 mb-4 text-start">
                        <label for="phone" class="form-label restorant_lbl">Phone</label>
                        <input type="number" class="form-control restorant_input" id="phone" name="phone" placeholder="Phone">
                    </div>
                    <div class="col-md-6 mb-4 text-start">
                        <label for="Email" class="form-label restorant_lbl">Email</label>
                        <input type="email" class="form-control restorant_input" id="Email" name="email" placeholder="Email">
                    </div>
                    <div class="col-12 mb-4 text-start">
                        <label for="Message" class="form-label restorant_lbl">Message</label>
                        <textarea type="text" class="form-control restorant_txt" id="Message" name="message" rows="2"
                            placeholder="Message......"></textarea>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-md-3">
                        <button type="submit" class="btn main_btn mb-4 mt-md-5 mt-3">Send</button>
                    </div>
                </div>
            </form>
        </div>
    </section>
    <!-- End contact us -->


@endsection