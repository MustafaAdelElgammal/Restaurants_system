@extends('website::layouts.'.$layout_view_name)

@section('meta')
    <meta name="robots" content="noindex">
    <meta name="description" content="{{ $configration->meta_desc }}"/>
    <meta name="keywords" content="{{ $configration->meta_key }}">
    <meta property="og:url" content="{{ route('about_us') }}"/>
    <meta property="og:type" content="article"/>
    <meta property="og:title" content="{{ $configration->name }}"/>
    <meta property="og:description" content="{{$configration->meta_desc}}"/>
    <meta property="og:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}"/>
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $configration->name }}">
    <meta name="twitter:description" content="{{$configration->meta_desc}}">
    <meta name="twitter:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}">
    <link rel="canonical" href="{{route('about_us')}}"/>
@endsection

@section('title')
    {{ trans('home.about_us') }}
@endsection

@section('content')
 <main>
     
     <section class="pt-0">
            <div class="">
              <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->home_image }}" alt="about image" class="w-100">
            </div>
            <div class="about-wrap ">
              <div class="container">
                <div class="row">
                  <div class="col-12">
                    <h2 class="khan_title">{{trans('home.About Us')}}</h2>
                    <p>
                        {!! $configration->about_us !!}
                    </p>
                  </div>
                </div>
              </div>
            </div>
    </section>
    
    @foreach($AboutStructures as $about)
    <section class=" my-5">
      <div class="container">
        <div class="row align-items-center">

          <div class="col-lg-6 mb-5 mb-lg-0 wow fadeInUp " data-wow-delay="0.2s"
          style="visibility: visible; animation-delay: 0.2s; animation-name: fadeInUp;">
            <div class="about-images mx-auto">

              <img src="{{ url('public/uploads/abouts/source') }}/{{ $about->image }}"
                class="about-img img-1">

            
            </div>
          </div>

          <div class="col-lg-6 about-text wow fadeInUp " data-wow-delay="0.2s"
          style="visibility: visible; animation-delay: 0.2s; animation-name: fadeInUp;">
            <h2 class="khan_title">{{ (App::getLocale() =='en')?$about->title:$about->title_ar }}</h2>

            {!! (App::getLocale() =='en')?$about->text:$about->text_ar !!}

          </div>
        </div>
      </div>
    </section>
    @endforeach
 {{--   <section class="pt-0">
            <div class="">
              <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->home_image }}" alt="about image" class="w-100">
            </div>
            <div class="about-wrap ">
              <div class="container">
                <div class="row">
                  <div class="col-12">
                    <h2 class="khan_title">About Us</h2>
                    <p>Welcome to Khan Azoz, where taste meets tradition!<br>
At Khan Azoz, we bring you authentic flavors inspired by classic recipes. Our chefs use only the freshest ingredients to create dishes that will make every meal memorable. Whether you’re craving hearty meals, delicious desserts, or refreshing beverages, Khan Azoz is your destination for an unforgettable dining experience.<br> <br>

We believe in quality, flavor, and hospitality. Come and enjoy a warm <br>atmosphere, friendly service, and food that feels like home.</p>
                  </div>
                </div>
              </div>
            </div>
    </section>
    <section class=" my-5">
      <div class="container">
        <div class="row align-items-center">

          <div class="col-lg-6 mb-5 mb-lg-0">
            <div class="about-images mx-auto">

              <img src="https://images.unsplash.com/photo-1567620905732-2d1ec7ab7445?auto=format&fit=crop&w=500"
                class="about-img img-1">

              <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=500"
                class="about-img img-2">

              <img src="https://images.unsplash.com/photo-1504754524776-8f4f37790ca0?auto=format&fit=crop&w=500"
                class="about-img img-3">

            </div>
          </div>

          <div class="col-lg-6 about-text">
            <h2 class="khan_title">A Few Words About Us!</h2>

            <p>
              KhAn azouz , we believe food is more than just taste — it's an experience that connects people, stories,
              and moments. From the very first ingredient to the final plate, our passion is to serve dishes that feel
              like home, yet
              surprise vour senses every ume. wnetner voure omino us for a culch lunch, a family dinner, or a special
              celebration, our goal is simple — to make every meal feel personal, warm, and unforgettable.
            </p>

            <p>
              Our chefs blend authentic flavors with creative flair, using only the freshest local ingredients to bring
              every bite to life. Because for us, hospitality isn't just service — it's how we share our heart.
            </p>

            <p>
              We don't just serve food — we serve memories that taste good.
            </p>

            <a href="#" class="main-btn mt-3 ">View Menu</a>
          </div>
        </div>
      </div>
    </section>
    <section class=" my-5">
      <div class="container">
        <div class="row ">
          <div class="col-lg-6 about-text">
            <h2 class="khan_title">A Few Words About Our Beach Breakfast!</h2>

            <p>
              At KhAn Azouz, we believe mornings by the sea have a magic of their own — calm waves, fresh breeze, and a
              breakfast that feels crafted just for you.
              Whether you’re planning a peaceful solo morning, a romantic start to the day, or a special family moment,
              our seaside breakfast experience is designed to make every moment unforgettable.
              Enjoy freshly prepared dishes, vibrant flavors, and the perfect beach view — all made with care, using the
              finest ingredients.
              Because for us, hospitality isn’t just service — it’s creating memories you’ll want to come back for.
              Start your day beautifully — book your breakfast by the sea.
            </p>

            <a href="#" class="main-btn mt-3 ">Booking</a>
          </div>
          <div class="col-lg-6 mb-5 mb-lg-0">
            <div class=" mx-auto">

              <img src="./images/booking-img.png" class="w-100 booking-img">



            </div>
          </div>
        </div>
      </div>
    </section>
--}}



  </main>
@endsection