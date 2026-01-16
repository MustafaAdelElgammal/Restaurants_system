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
    {{ trans('home.home') }}
@endsection

@section('content')

 <main>
    @if($sliders != null && count($sliders) > 0)
    <section class="container py-5 overflow-hidden">
        <div class="row align-items-center">
            <!-- Left -->
            <div class="col-md-4 mb-4 mb-md-0 about-text wow fadeInLeft" data-wow-delay="0.2s" style="visibility: visible; animation-delay: 0.2s; animation-name: fadeInLeft">
                <p class="w-65">{{ $sliders[0]->text }}</p>
                @if($sliders[0]->button_title != null && $sliders[0]->button_title != '')
                <a href="{{ ($sliders[0]->button_link != null && $sliders[0]->button_link != '')?$sliders[0]->button_link:'#' }}" class="btn main-btn mt-3">{{ $sliders[0]->button_title }}</a>
                @endif
            </div>

            <!-- Right -->
            <div class="col-md-8 wow fadeInRight" data-wow-delay="0.2s" style="visibility: visible; animation-delay: 0.2s; animation-name: fadeInRight">
                <h2 class="khan_title w-90">{{ $sliders[0]->title }}</h2>
                <div class="image-group">
                    @if($sliders[0]->image != null && $sliders[0]->image != '')
                    <div class="image-card large">
                        <img src="{{ url('uploads/slideshow/source') }}/{{ $sliders[0]->image }}" alt="{{ $sliders[0]->title }}" />
                    </div>
                    @endif
                    
                    @if($sliders[0]->image2 != null && $sliders[0]->image2 != '')
                    <div class="image-card small">
                        <img src="{{ url('uploads/slideshow/source') }}/{{ $sliders[0]->image2 }}" alt="{{ $sliders[0]->title }}" />
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
    @endif
    
    @if($AboutStructures != null && count($AboutStructures) > 0)
    
        @foreach($AboutStructures as $key => $about_struct)
            @if(($key % 2) == 0)
            <section class="my-md-5">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-lg-6 mb-5 mb-lg-0 wow fadeInUp" data-wow-delay="0.2s" style="visibility: visible; animation-delay: 0.2s; animation-name: fadeInUp">
                            <div class="about-images mx-auto">
                                <img src="{{ url('uploads/abouts/source') }}/{{ $about_struct->image }}" class="about-img img-1" />
                            </div>
                        </div>
            
                        <div class="col-lg-6 about-text wow fadeInUp" data-wow-delay="0.2s" style="visibility: visible; animation-delay: 0.2s; animation-name: fadeInUp">
                            <h2 class="khan_title">{{ (App::getLocale() == 'en')?$about_struct->title:$about_struct->title_ar }}</h2>
            
                            {!! (App::getLocale() == 'en')?$about_struct->text:$about_struct->text_ar !!}
                            <a href="{{ route('menu') }}" class="main-btn mt-3">{{ trans('home.view_menu') }}</a>
                        </div>
                    </div>
                </div>
            </section>
            @else
            <section class="my-md-5">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-6 about-text wow fadeInLeft" data-wow-delay="0.2s" style="visibility: visible; animation-delay: 0.2s; animation-name: fadeInLeft">
                            <h2 class="khan_title">{{ (App::getLocale() == 'en')?$about_struct->title:$about_struct->title_ar }}</h2>
                            {!! (App::getLocale() == 'en')?$about_struct->text:$about_struct->text_ar !!}
                            <a href="{{ route('booking') }}" class="main-btn mt-3">{{ trans('home.booking') }}</a>
                        </div>
                        <div class="col-lg-6 mb-5 mb-lg-0 wow fadeInRight" data-wow-delay="0.2s" style="visibility: visible; animation-delay: 0.2s; animation-name: fadeInRight">
                            <div class="mx-auto">
                                <img src="{{ url('uploads/abouts/source') }}/{{ $about_struct->image }}" class="w-100 booking-img" />
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            @endif
        @endforeach
        
    @endif
    
    @if(!empty($Bundles))
    <section class=" py-md-5">
      <div class="container">
        <div class="row">
          <div class="col-12 d-flex justify-content-between align-items-center">
            <h3 class="khan_title  mb-0 text-center wow fadeInUp " data-wow-delay="0.2s"
                    style="visibility: visible; animation-delay: 0.2s; animation-name: fadeInUp;">{{trans('home.packages')}}</h3>
                       <a class="btn main-btn" href="{{url('/packages')}}">
            {{trans('home.show_all_packages')}}
        </a>
          </div>
        </div>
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
        <!--<div class="row g-4 justify-content-center mt-4">-->
          
        <!--</div>-->
       
      </div>


    </section>
    @endif
    
    @if(!empty($best_sales_meals))
    <section class=" py-md-5">
      <div class="container">
        <div class="row">
          <div class="col-12">
            <h3 class="khan_title text-center mb-5 wow fadeInUp " data-wow-delay="0.2s"
          style="visibility: visible; animation-delay: 0.2s; animation-name: fadeInUp;">{{trans('home.Best Seller')}}</h3>
          </div>
        </div>
        <div class="row g-4 justify-content-center">
        @foreach($best_sales_meals as $meal)    
          <!-- Card -->
          <div class="col-lg-3 col-md-6 wow fadeInUp mt-10" data-wow-delay="0.2s" style="visibility: visible; animation-delay: 0.2s; animation-name: fadeInUp;">
            <div class="food-card">
                @if($meal->image)
                    <img src="{{ url('uploads/meals/source') }}/{{ $meal->image }}" alt="meal image" class="food-img">
                @else
                    <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}" alt="">
                @endif 
              <h6 class="food-title">{{ (App::getLocale() =='en')?$meal->title_en:$meal->title_ar }}</h6>
              <p class="food-desc">{{ (App::getLocale() =='en')?$meal->description_en:$meal->description_ar }}</p>
              <div class="food-footer mt-3">
                
                @php
                    $meal_price = $meal->meal_price;
                @endphp
                @if($meal_price['discount_price'] > 0)
                <span class="price"> {{ $meal_price['meal_discount_price'] }} <del>{{$meal_price['meal_price'] }}</del> {{ trans('home.EGP') }}</span>
                @else
                <span class="price">{{ $meal_price['meal_price'] }} {{ trans('home.EGP')}}</span>
                @endif
                <a href="{{ route('show_meal',$meal->id) }}" class="btn main-btn btn-cart">
                    @if($setting->add_to_cart_status == 1)
                    {{trans('home.add_to_cart')}}
                    @else
                    {{ trans('home.more_details') }}
                    @endif
                </a>
                
              </div>
            </div>
          </div>
        @endforeach  
        
        </div>
      </div>


    </section>
    @endif
    <!-- ================= CONTACT US ================= -->
    <section class="contact_section py-5 my-5">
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


  </main>

@endsection




@section('script')

<script>
      
    
</script>
@endsection