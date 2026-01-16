@extends('website::layouts.'.$layout_view_name)

@section('meta')
    <meta name="robots" content="noindex">
    <meta name="description" content="{{ $configration->meta_desc }}"/>
    <meta name="keywords" content="{{ $configration->meta_key }}">
    <meta property="og:url" content="{{ url('/') }}"/>
    <meta property="og:type" content="article"/>
    <meta property="og:title" content="{{ $configration->name }}"/>
    <meta property="og:description" content="{{$configration->meta_desc}}"/>
    <meta property="og:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}"/>
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $configration->name }}">
    <meta name="twitter:description" content="{{$configration->meta_desc}}">
    <meta name="twitter:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}">
    <link rel="canonical" href="{{url('/')}}"/>
@endsection

@section('title')
    {{ trans('home.Bundles') }}
@endsection

@section('content')

<main>
    @if(!empty($Bundles))
    <section class=" py-5">
      <div class="container">
        <div class="row">
          <div class="col-12">
            <h3 class="khan_title text-center mb-5 wow fadeInUp " data-wow-delay="0.2s"
          style="visibility: visible; animation-delay: 0.2s; animation-name: fadeInUp;">{{trans('home.packages')}}</h3>
          </div>
        </div>
        <!--<div class="row g-4 ">-->
        <!--@foreach($Bundles as $Bundle)    -->
          <!-- Card -->
        <!--  <div class="col-lg-4  wow fadeInUp mt-10" data-wow-delay="0.2s" style="visibility: visible; animation-delay: 0.2s; animation-name: fadeInUp;">-->
        <!--    <div class="food-card">-->
        <!--      <img src="{{ url('uploads/Bundles/source') }}/{{ $Bundle->image }}" class="food-img">-->
        <!--      <h6 class="food-title">{{ (App::getLocale() =='en')?$Bundle->title_en:$Bundle->title_ar }}</h6>-->
        <!--      <p class="food-desc">{!! (App::getLocale() =='en')?$Bundle->short_desc_en:$Bundle->short_desc_ar !!}</p>-->
        <!--      <p class="food-desc">{!! (App::getLocale() =='en')?$Bundle->desc_en:$Bundle->desc_ar !!}</p>-->
        <!--      <div class="food-footer mt-3">-->
                

        <!--        <span class="price">{{ $Bundle->price }} {{ trans('home.EGP')}}</span>-->
        <!--        <a href="{{ route('booking') }}" class="btn main-btn btn-cart">{{trans('home.book_now')}}</a>-->
                
        <!--      </div>-->
        <!--    </div>-->
        <!--  </div>-->
        <!--@endforeach  -->
        
        <!--</div>-->
        
        <div class="row g-4 service">
              @foreach($Bundles as $Bundle)  
                    <div class="col-lg-6 col-xl-4 wow fadeInUp" data-wow-delay="0.1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeInUp;">
                        <div class="service-item">
                            <div class="service-inner">
                                <div class="service-img">
                                    <img src="{{ url('uploads/Bundles/source') }}/{{ $Bundle->image }}" class="img-fluid w-100 rounded" alt="Image">
                                </div>
                                <div class="service-title">
                                    <div class="service-title-name">
                                        <div class="bg-main text-center rounded p-3 mx-5 mb-4">
                                            <h2 class=" text-white mb-0">{{ (App::getLocale() =='en')?$Bundle->title_en:$Bundle->title_ar }}</h2>
                                        </div>
                                        <div class="d-flex justify-content-center">
                                              <a class="btn main-btn py-3 px-5 mb-4" href="{{ route('booking') }}">{{trans('home.book_now')}}</a>

                                        </div>
                                    </div>
                                    <div class="service-content pb-4">
                                        <a href="#"><h4 class="text-white mb-4 py-3">{{ (App::getLocale() =='en')?$Bundle->title_en:$Bundle->title_ar }}</h4></a>
                                        <div class="px-4">
                                              <p class="mb-4 text-white">{!! (App::getLocale() =='en')?$Bundle->short_desc_en:$Bundle->short_desc_ar !!}</p>
                                               <p class="mb-4 text-white">{!! (App::getLocale() =='en')?$Bundle->desc_en:$Bundle->desc_ar !!}</p>
                                            <!--<p class="mb-4 text-white">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Mollitia fugit dolores nesciunt adipisci obcaecati veritatis cum, ratione aspernatur autem velit.</p>-->
                                             <div class="d-flex justify-content-center mt-3">
                                            <a class="btn main-btn border-secondary rounded-pill py-3 px-5" href="{{ route('booking') }}">{{trans('home.book_now')}}</a>
                                       </div> </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
              @endforeach  
              </div>
      </div>


    </section>
    @endif
</main>

@endsection




@section('script')

<script>
      
    
</script>
@endsection