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
    
    @if($sliders != null && count($sliders) > 0)
    <!-- Start Banner 
    ============================================= -->
    <div class="banner-area responsive-auto-height heading-exchange bg-gray text-dark">
        <div id="bootcarousel" class="carousel slide carousel-fade animate_text" data-ride="carousel">
            <!-- Wrapper for slides -->
            <div class="carousel-inner transparent-nav">
                <!-- Single Item -->
                @foreach($sliders as $key => $slider)
                <div class="item {{ ($key == 0)?'active':'' }}">
                    <div class="box-table">
                        <div class="box-cell">
                            <div class="container">
                                <div class="row">
                                    <div class="double-items content">
                                        <div class="col-md-6 col-sm-7 info">
                                            <h1 data-animation="animated fadeInUp">Super deal burger</h1>
                                            {{--<h3 data-animation="animated fadeInDown">Purchase today. just <strong>$65</strong></h3>--}}
                                            <p data-animation="animated slideInUp">
                                                The ourselves suffering the sincerity. Inhabit her manners adapted age certain.<br> Debating offended at branched striking be subjects.
                                            </p>
                                            @if($slider->meal_id != null && $slider->meal_id != ' ' )
                                            <a data-animation="animated slideInUp" class="btn btn-theme border btn-md" href="{{ route('show_meal',$slider->meal_id) }}">
                                                {{ trans('home.order_now') }}
                                            </a>
                                            @else
                                            <a data-animation="animated slideInUp" class="btn btn-theme border btn-md" href="{{ route('menu') }}">
                                                {{ trans('home.order_now') }}
                                            </a>
                                            @endif    
                                        </div>
                                        <div class="col-md-6 col-sm-5 thumb" data-animation="animated slideInRight">
                                            <img src="{{ url('uploads/slideshow/source') }}/{{ $slider->image }}" alt="Thumb">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
                <!-- End Single Item -->
            </div>
            <!-- End Wrapper for slides -->

            <!-- Left and right controls -->
            <a class="left carousel-control" href="#bootcarousel" data-slide="prev">
                <i class="fa fa-angle-left"></i>
                <span class="sr-only">{{ trans('home.previous') }}</span>
            </a>
            <a class="right carousel-control" href="#bootcarousel" data-slide="next">
                <i class="fa fa-angle-right"></i>
                <span class="sr-only">{{ trans('home.next') }}</span>
            </a>
        </div>
    </div>
    <!-- End Banner -->
    @endif
    
    @if($services != null && count($services) > 0)
    <!-- Start Deafutl Info
    ============================================= -->
    <div class="default-info default-padding bottom-less bg-fixed" style="background-image: url({{ asset('uploads/configuration/source') }}/{{ $configration->home_image }});">
        <div class="container">
            <div class="row">
                <div class="info-items text-center">
                    <!-- Single Item -->
                    @foreach($services as $service)
                    <div class="col-md-4 single-item">
                        <div class="item">
                            <img src="{{ asset('uploads/services/source') }}/{{ $service->image }}" alt="Thumb">
                            <h4>{{ (App::getLocale() == 'en')?$service->title_en:$service->title_ar }}</h4>
                            <p>
                                {{ (App::getLocale() == 'en')?$service->text_en:$service->text_ar }}
                            </p>
                            {{--<a class="btn circle btn-theme effect btn-sm" href="#">Attend Now</a>--}}
                        </div>
                    </div>
                    @endforeach
                </div>
                
            </div>
        </div>
    </div>
    <!-- End Default Info -->
    @endif
    <!-- Start About 
    ============================================= -->
    <div class="about-area half-bg default-padding">
        <div class="container">
            <div class="row">
                <div class="about-items">
                    <div class="col-md-7 info">
                        <h3>{{ trans('home.our_story') }}</h3>
                        {!! $configration->about_us !!}
                        <ul>
                            <li>
                                <div class="icon">
                                    <i class="fas fa-phone"></i>
                                </div>
                                <div class="info">
                                    <h4>{{ trans('home.phone') }}</h4>
                                    <span>{{ $setting->phone1 }}</span>
                                </div>
                            </li>
                            <li>
                                <div class="icon">
                                    <i class="fas fa-envelope-open"></i>
                                </div>
                                <div class="info">
                                    <h4>{{ trans('home.email') }}</h4>
                                    <span>{{ $setting->email }}</span>
                                </div>
                            </li>
                        </ul>
                    </div>
                    <div class="col-md-4 col-md-offset-1 text-light opening-hours">
                        <div class="item">
                            @if($configration->opening_hours_branches != null && $configration->opening_hours_branches != '')
                            <h3>{{ trans('home.opening_hours_branches') }}</h3>
                            {!! $configration->opening_hours_branches !!}
                            @endif
                            
                            @if($configration->opening_hours_delivery != null && $configration->opening_hours_delivery != '')
                            <h3>{{ trans('home.opening_hours_delivery') }}</h3>
                            {!! $configration->opening_hours_delivery !!}
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End About -->
    
    @if($best_sales_meals != null && count($best_sales_meals) > 0)
    <!-- Start Food Menu
    ============================================= -->
    <div class="food-menu-area bg-gray simple default-padding">
        <div class="container">
            <div class="row">
                <div class="col-md-8 col-md-offset-2">
                    <div class="site-heading text-center">
                        <h3>{{ trans('home.discorver') }}</h3>
                        <h2>{{ trans('home.our_menu') }}</h2>
                        <p>{{ trans('home.our_menu_home_text') }}</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="menu-lists text-center">
                    @foreach($best_sales_meals as $meal)
                    <div class="col-md-4 col-sm-6 equal-height">
                        <div class="item">
                            <div class="thumb">
                                <a href="{{ route('show_meal',$meal->id) }}">
                                    <img src="{{ url('uploads/meals/source') }}/{{ (App::getLocale() == 'en')?$meal->best_sales_image_en:$meal->best_sales_image_ar }}" alt="Thumb">
                                </a>
                                <div class="price">
                                    @if($meal->meal_price['discount_price'] > 0)
                                    <h5>{{ $meal->meal_price['meal_price'] }} <del>{{ $meal->meal_price['meal_discount_price'] }}</del> {{ trans('home.EGP') }}</h5>
                                    @else
                                    <h5>{{ $meal->meal_price['meal_price'] }} {{ trans('home.EGP') }}</h5>
                                    @endif
                                </div>
                            </div>
                            <div class="info">
                                <h4>
                                    <a href="{{ route('show_meal',$meal->id) }}">
                                        {{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}
                                    </a>
                                </h4>
                                {{--<span>Mutton / Olive Oil / Salt</span>--}}
                                <p>{!! (App::getLocale() == 'en')?$meal->description_en:$meal->description_ar !!}</p>
                                <div class="button">
                                    <a href="{{ route('show_meal',$meal->id) }}">{{ trans('home.order_now') }}</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                    <div class="col-md-12">
                        <a class="btn btn-theme effect btn-md" href="{{ route('menu') }}">{{ trans('home.view_more') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Food Menu -->
    @endif
    
    @if($configration->home_video != null && $configration->home_video != '')
    <!-- Start Video BG 
    ============================================= -->
    <div class="video-bg-area text-center shadow dark text-light video-bg-live bg-fixed">
        <div class="player" data-property="{videoURL:'{{ $configration->home_video }}',containment:'.video-bg-live', showControls:false, autoPlay:true, zoom:0, loop:true, mute:true, startAt:5, opacity:1, quality:'default'}"></div>
        <div class="container">
            <div class="row">
                <div class="col-md-8 col-md-offset-2">
                    <h1>{{ trans('home.home_video_text') }}</h1>
                    <a class="btn btn-theme effect btn-md" href="#">{{ trans('home.book_table') }}</a>
                </div>
            </div>
        </div>
        <!-- Shape -->
        <div class="wavesshape">
            <img src="{{ asset('Design3/img/shape.png') }}" alt="Shape">
        </div>
        <!-- Shape -->
    </div>
    <!-- End Video BG -->
    @endif
    
    @if($blogs != null && count($blogs) > 0)
    <!-- Start Blog 
    ============================================= -->
    <div class="blog-area default-padding">
        <div class="container">
            <div class="row">
                <div class="col-md-8 col-md-offset-2">
                    <div class="site-heading text-center">
                        <h3>Blog</h3>
                        <h2>Latest News</h2>
                        <p>
                            While mirth large of on front. Ye he greater related adapted proceed entered an. Through it examine express promise no. Past add size game cold girl off how old
                        </p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="blog-items">
                    <!-- Left Blog -->
                    @foreach($blogs as $blog)
                    <div class="col-md-6 default">
                        <div class="single-item">
                            <div class="thumb">
                                <a href="{{ route('showBlog',['id' => $blog->id,'link' => $blog->link]) }}">
                                    <img src="{{ url('public/uploads/blogs/resize800') }}/{{ $blog->image }}" alt="{{ (App::getLocale() == 'en')?$blog->title_en:$blog->title_ar }}">
                                </a>
                                <div class="meta">
                                    @if($blog->category)
                                    <div class="tags">
                                        <a href="{{ route('categoryBlogs',$blog->category->id) }}">
                                            {{ (App::getLocale() == 'en')?$blog->category->title_en:$blog->category->title_ar }}
                                        </a>
                                    </div>
                                    @endif
                                    <ul>
                                        <li>
                                            <a href="#"><i class="fas fa-user"></i> {{ trans('home.admin') }}</a>
                                        </li>
                                        <li>
                                            <a href="#"><i class="fas fa-calendar-alt"></i>{{ date_format(date_create($blog->created_at),'d M Y') }}</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="info">
                                <h3>
                                    <a href="{{ route('showBlog',['id' => $blog->id,'link' => $blog->link]) }}">
                                        {{ (App::getLocale() == 'en')?$blog->title_en:$blog->title_ar }}
                                    </a>
                                </h3>
                                <p>{{ (App::getLocale() == 'en')?$blog->description_en:$blog->description_ar }}</p>
                                <a class="btn circle btn-theme border btn-md" href="{{ route('showBlog',['id' => $blog->id,'link' => $blog->link]) }}">{{ trans('home.read_more') }}</a>
                            </div>
                        </div>
                    </div>
                    <!-- End Left Blog -->
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <!-- End Blog -->
    @endif
    <!-- Start Google Maps 
    ============================================= -->
    <div class="maps-area">
        <div class="container-full">
            <div class="row">
                <div class="google-maps">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m10!1m8!1m3!1d14767.262289338461!2d70.79414485000001!3d22.284975!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2sin!4v1424308883981"></iframe>
                </div>
            </div>
        </div>
    </div>
    <!-- End Google Maps -->
@endsection
