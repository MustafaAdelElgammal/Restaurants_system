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
       <section class="pt-0">
      <div class="contact_image">
        <img src="{{ asset('public/Design6/images/contact-image.png') }}" alt="contact image" class="w-100">
        <h2 class="khan_title contact_title text-center">Contact Us</h2>
      </div>

    </section>
    <section class="contact-section position-relative ">
      <div class="container">
        <div class="row">
          <div class="col-lg-8">
            <div class="contact-card mx-auto">
              <div class="row g-0 text-center">

                <div class="col-md-6 p-md-5 p-4 border-end border-bottom">
                  <h6 class="text-bold">Phone Number</h6>
                  <p class="mb-0 ">+01 00004 35600</p>
                </div>

                <div class="col-md-6  p-md-5 p-4  border-bottom">
                  <h6 class="text-bold">Email</h6>
                  <p class="mb-0 ">soles@excertoadesigning.com</p>
                </div>

                <div class="col-md-6  p-md-5 p-4  border-end">
                  <h6 class="text-bold">Location</h6>
                  <p class="mb-0 ">Ain Sokhna, Zaafarana Road</p>
                </div>

                <div class="col-md-6  p-md-5 p-4 ">
                  <h6 class="text-bold">Working Hours</h6>
                  <p class="mb-0 ">Sunday to Thursday</p>
                </div>

              </div>
            </div>
          </div>
          <div class="col-lg-4">

            <div class="avatars">
              <img src="{{ asset('public/Design6/images/avatars.png') }}" class="avatar w-100">

            </div>
          </div>
        </div>



      </div>
    </section>

 
    <!-- ================= CONTACT US ================= -->
    <section class="contact_section py-md-5 py-4 my-md-5 my-3">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-md-9  wow fadeInUp" style="visibility: visible; animation-delay: 0.2s; animation-name: fadeInUp;">
            <h3 class="khan_title text-center mb-5">{{trans('home.Contact_us')}}</h3>

             <form action="{{ route('postContactUs') }}" method="POST" >
                @csrf
              <div class="row mb-3">
                <div class="col-md-6">
                  <input type="text" class="form-control restorant_input" id="name" name="name" placeholder="{{trans('home.name')}}">
                </div>
                
                <div class="col-md-6">
                    <input type="email" class="form-control" id="Email" name="email" placeholder="{{trans('home.Email')}}">

                </div>
                <div class="col-12">
                  <input type="number" class="form-control" id="phone" name="phone" placeholder="{{trans('home.Phone')}}">
                </div>
                <div class="col-12 mb-4">
                  <textarea type="text" class="form-control" rows="3" id="Message" name="message" placeholder="{{trans('home.Message')}}"></textarea>
                </div>
                <div class="col-12 d-flex justify-content-start">
                  <button type="submit" class="btn main-btn">{{trans('home.Submit')}}</button>
                </div>
                </div>

            </form>
          </div>
        </div>
      </div>
    </section>


@endsection