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



    <!--slide banner section start-->

        <div class="hero_banner_section d-flex align-items-center mb-110">
        <div class="container">
            <div class="hero_banner_inner">
                <div class="row align-items-center">
                    <div class="col-lg-5">
                        <div class="hero_content">
                            <h3 class="wow fadeInUp" data-wow-delay="0.1s" data-wow-duration="1.1s"><span>70%</span></h3>
                            <h1 class="wow fadeInUp" data-wow-delay="0.2s" data-wow-duration="1.2s">Quality Products
                                Bakery Items</h1>
                            <a class="btn btn-link wow fadeInUp" data-wow-delay="0.3s" data-wow-duration="1.3s"
                                href="shop-left-sidebar.html">Shop Now</a>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="hero_shape_banner">
                            <img class="banner_keyframes_animation wow" src="url({{ asset('uploads/configuration/source') }}/{{ $configration->home_image }})"
                                alt="">
                        </div>
                    </div>
                    
                    
                </div>
            </div>
        </div>
    </div>
    <!--slider area end-->
    @if($services != null && count($services) > 0)

    <!-- service section start-->
    <div class="service_section mb-86">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="services_section_inner d-flex justify-content-between">
                    @foreach($services as $key => $service)

                        <div class="single_services one text-center wow fadeInUp" data-wow-delay="0.1s"
                            data-wow-duration="1.1s">
                            <div class="services_thumb">
                                <img src="{{ asset('uploads/services/source') }}/{{ $service->image }}" alt="">
                            </div>
                            <div class="services_content">
                                <h3>{{ (App::getLocale() == 'en')?$service->title_en:$service->title_ar }}</h3>
                                <p>{{ (App::getLocale() == 'en')?$service->text_en:$service->text_ar }}</p>
                            </div>
                        </div>
                    @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- service section end-->
    @endif
    @if($ads != null && count($ads) > 0)

    <!-- banner section  start -->
    <div class="banner_section mb-105">
        <div class="container">
            <div class="row">
                @foreach($ads as $ad)
                <div class="col-lg-6 col-md-6">
                    <div class="single_banner wow fadeInUp" data-wow-delay="0.1s" data-wow-duration="1.1s">
                        <div class="banner_thumb">
                                @if($ad->meal_id != null && $ad->meal_id != ' ' )
                                    <a href="{{ route('show_meal',$ad->meal_id) }}">
                                @else
                                    <a href="{{ route('menu') }}">
                                @endif
                                <img src="{{ url('uploads/ads/source') }}/{{$ad->image}}" alt="">
                            </a>
                            <div class="banner_text">
                                <a class="btn btn-link" href="{{$ad->url}}">{{ trans('home.Order Now')}}</a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- banner section  end -->
    @endif
    @if(!empty($home_menus))
    <!-- product section start -->
    <div class="product_section mb-80 wow fadeInUp" data-wow-delay="0.1s" data-wow-duration="1.1s">
        <div class="container">
    
            <!-- Section Title -->
            <div class="product_header">
                <div class="section_title text-center">
                    <h2>{{ trans('home.New Products') }}</h2>
                </div>
    
                <!-- Tabs Buttons -->
                <ul class="nav justify-content-center" role="tablist">
                    @foreach($home_menus as $key => $home_menu)
                        <li class="nav-item" role="presentation">
                            <button
                                class="nav-link {{ $key == 0 ? 'active' : '' }}"
                                id="tab-btn-{{ $home_menu->id }}"
                                data-bs-toggle="tab"
                                data-bs-target="#tab-{{ $home_menu->id }}"
                                type="button"
                                role="tab"
                                aria-controls="tab-{{ $home_menu->id }}"
                                aria-selected="{{ $key == 0 ? 'true' : 'false' }}">
                                {{ App::getLocale() == 'en' ? $home_menu->title_en : $home_menu->title_ar }}
                            </button>
                        </li>
                    @endforeach
                </ul>
            </div>
    
            <!-- Tabs Content -->
            <div class="tab-content product_container mt-4">
    
                @foreach($home_menus as $key => $home_menu)
                    <div
                        class="tab-pane fade {{ $key == 0 ? 'show active' : '' }}"
                        id="tab-{{ $home_menu->id }}"
                        role="tabpanel"
                        aria-labelledby="tab-btn-{{ $home_menu->id }}">
    
                        <div class="product_gallery">
                            <div class="row">
    
                                @foreach($home_menu->getHomeMeals as $meal)
                                    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                                        <article class="single_product">
                                            <figure>
                                                <div class="product_thumb">
                                                    <a href="{{ route('show_meal', $meal->id) }}">
                                                            @if($meal->image)
                                                                <img
                                                                    src="{{ asset('uploads/meals/source/'.$meal->image) }}"
                                                                    alt="{{ App::getLocale() == 'en' ? $meal->title_en : $meal->title_ar }}"
                                                                    class="img-fluid">
                                                            @else
                                                                <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}" class="img-fluid" alt="">
                                                            @endif 
                                                    </a>
                                                </div>
    
                                                <figcaption class="product_content text-center mt-3">
                                                    <h4 class="mb-1">
                                                        <a href="{{ route('show_meal', $meal->id) }}">
                                                            {{ App::getLocale() == 'en' ? $meal->title_en : $meal->title_ar }}
                                                        </a>
                                                    </h4>
    
                                                    @if(isset($meal->price))
                                                        <div class="price_box">
                                                            <span class="current_price">
                                                                {{ $meal->price }}
                                                            </span>
                                                        </div>
                                                    @endif
                                                </figcaption>
                                            </figure>
                                        </article>
                                    </div>
                                @endforeach
    
                            </div>
                        </div>
    
                    </div>
                @endforeach
    
            </div>
        </div>
    </div>
    <!-- product section end -->
    @endif

   {{-- <!-- banner fullwidth section start -->
    <div class="banner_fullwidth_section mb-105 " data-bgimg="img/bg/banner-fullwidth1.png">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="banner_discount_text text-center">
                        <h3 class="wow fadeInUp" data-wow-delay="0.1s" data-wow-duration="1.1s"><span>45%
                            </span> Sale
                            Off</h3>
                        <h2 class="wow fadeInUp" data-wow-delay="0.2s" data-wow-duration="1.2s">Best Quality
                            Bakery
                            Products</h2>
                        <p class="wow fadeInUp" data-wow-delay="0.3s" data-wow-duration="1.3s">Lorem ipsum
                            dolor sit
                            amet, consectetur adipisicing elit, sed do eiusmod <br> tempor incididunt ut
                            labore et
                            dolore magna</p>
                        <a class="btn btn-link wow fadeInUp" href="shop-left-sidebar.html" data-wow-delay="0.3s"
                            data-wow-duration="1.3s">Shop Now</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- banner fullwidth section end -->
    --}}

    @if($best_sales_meals != null && count($best_sales_meals) > 0)

    <!-- product section start -->
    <div class="product_section mb-80 wow fadeInUp" data-wow-delay="0.1s" data-wow-duration="1.1s">
        <div class="container">
            <div class="section_title text-center mb-55">
                <h2>{{trans('home.Best Seller')}}</h2>
                <p>{{trans('home.Best Seller Desc')}}</p>
            </div>
            <div class="row product_slick slick_navigation slick__activation" data-slick='{
                "slidesToShow": 4,
                "slidesToScroll": 1,
                "arrows": true,
                "dots": false,
                "autoplay": false,
                "speed": 300,
                "infinite": true ,  
                "responsive":[ 
                  {"breakpoint":992, "settings": { "slidesToShow": 3 } }, 
                  {"breakpoint":768, "settings": { "slidesToShow": 2 } }, 
                  {"breakpoint":500, "settings": { "slidesToShow": 1 } }  
                 ]                                                     
            }'>
                @foreach($best_sales_meals as $meal)
                <div class="col-lg-3">
                    <article class="single_product">
                        <figure>
                            <div class="product_thumb">
                                <a href="{{ route('show_meal',$meal->id) }}">
                                    @if($meal->image)
                                        <img src="{{ url('uploads/meals/source') }}/{{ (App::getLocale() == 'en')?$meal->best_sales_image_en:$meal->best_sales_image_ar }}" alt="">
                                                                
                                    @else
                                        <img src="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}"  alt="">
                                    @endif 
                                </a>
                                <!--<div class="action_links">-->
                                <!--    <ul class="d-flex justify-content-center">-->
                                <!--        <li class="add_to_cart"><a href="cart.html" title="Add to cart"> <span-->
                                <!--                    class="pe-7s-shopbag"></span></a></li>-->
                                <!--        <li class="wishlist"><a href="wishlist.html" title="Add to Wishlist"><span-->
                                <!--                    class="pe-7s-like"></span></a></li>-->
                                <!--        <li class="quick_button"><a href="#" title="Quick View" data-bs-toggle="modal"-->
                                <!--                data-bs-target="#modal_box-{{$meal->id}}">-->
                                <!--                <span class="pe-7s-look"></span></a></li>-->
                                <!--    </ul>-->
                                <!--</div>-->
                            </div>
                            <figcaption class="product_content text-center">
                                <h4><a href="{{ route('show_meal',$meal->id) }}">{{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}</a></h4>
                                <div class="price_box">
                                    <span class="current_price">{{$meal->price}}</span>
                                </div>
                            </figcaption>
                        </figure>
                    </article>
                </div>

                @endforeach
                
            </div>
        </div>
    </div>
    
    <!-- product section end -->
    @endif
    
    @if(!empty($home_menus) )
    <!-- brand section start -->
    <div class="brand_section_area mb-100 wow fadeInUp" data-wow-delay="0.1s" data-wow-duration="1.1s">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="brand_inner slick__activation" data-slick='{
                        "slidesToShow": 5,
                        "slidesToScroll": 1,
                        "arrows": false,
                        "dots": false,
                        "autoplay": false,
                        "speed": 300,
                        "infinite": true ,  
                        "responsive":[  
                          {"breakpoint":992, "settings": { "slidesToShow": 4 } },  
                          {"breakpoint":768, "settings": { "slidesToShow": 3 } }, 
                          {"breakpoint":576, "settings": { "slidesToShow": 2 } }, 
                          {"breakpoint":300, "settings": { "slidesToShow": 1 } }  
                         ]                                                     
                    }'>
                        @foreach($home_menus as $home_menu)
                        <div class="single_brand ">
                            <a class="primary" href="#">{{ (App::getLocale() == 'en')?$home_menu->title_en:$home_menu->title_ar }}</a>
                            <a class="secondary" href="#"><img src="{{ url('uploads/menus/source') }}/{{$home_menu->image}}" alt=""></a>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- brand section end -->
    @endif
    @if($blogs != null && count($blogs) > 0)

     <!--blog section start -->
    <div class="blog_section mb-90">
        <div class="container">
            <div class="section_title text-center wow fadeInUp mb-50" data-wow-delay="0.1s" data-wow-duration="1.1s">
                <h2>{{trans('home.Latest Blog')}}</h2>
                <p>{{trans('home.Blog Desc')}}</p>
            </div>
            <div class="row blog_inner slick__activation" data-slick='{
                "slidesToShow": 3,
                "slidesToScroll": 1,
                "arrows": false,
                "dots": false,
                "autoplay": false,
                "speed": 300,
                "infinite": true ,  
                "responsive":[  
                  {"breakpoint":992, "settings": { "slidesToShow": 2 } },  
                  {"breakpoint":576, "settings": { "slidesToShow": 1 } }  
                 ]                                                     
            }'>
                @foreach($blogs as $blog)
                <div class="col-lg-4">
                    <div class="single_blog wow fadeInUp" data-wow-delay="0.1s" data-wow-duration="1.1s">
                        <div class="blog_thumb">
                            <a href="{{route('showBlog',['id'=> $blog->id , 'link' => $blog->link])}}">
                                <img src="{{ asset('uploads/blogs/source') }}/{{ $blog->image }}" alt="">
                            </a>
                        </div>
                        <div class="blog_content">
                            <div class="blog_arrow_btn">
                                <a href="{{route('showBlog',['id'=> $blog->id , 'link' => $blog->link])}}"><i class="ion-arrow-right-c"></i></a>
                            </div>
                            @if($blog->category)
                                <span>
                                        {{ (App::getLocale() == 'en')?$blog->category->title_en:$blog->category->title_ar }}
                                </span>        
                            @endif
                            <h3>
                                <a href="{{route('showBlog',['id'=> $blog->id , 'link' => $blog->link])}}  ">
                                    {{ (App::getLocale() == 'en')?$blog->title_en:$blog->title_ar }}
                                </a>
                            </h3>
                            <div class="blog__meta d-flex align-items-center">
                                <!--<div class="blog__meta__thumb">-->
                                <!--    <img src="img/others/meta-img1.png" alt="">-->
                                <!--</div>-->
                                <div class="blog__meta__text">
                                    <ul class="d-flex">
                                        <li>{{ trans('home.admin') }}</li>
                                        <li><i class="icofont-calendar"></i> {{ date_format(date_create($blog->created_at),'d M Y') }}</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
     <!--blog section end -->
    @endif


@endsection
