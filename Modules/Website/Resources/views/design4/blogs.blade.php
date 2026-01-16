@extends('website::layouts.'.$layout_view_name)

@section('meta')
    <meta name="robots" content="noindex">
    <meta name="description" content="{{ $configration->meta_desc }}"/>
    <meta name="keywords" content="{{ $configration->meta_key }}">
@endsection

@section('title')
    @if(isset($this_category))
        {{ (App::getLocale() == 'en')?$this_category->title_en:$this_category->title_ar }}
    @else
    {{ trans('home.blogs') }}
    @endif
@endsection

@section('content')
<!-- breadcrumbs area start -->
    <div class="breadcrumbs_aree breadcrumbs_bg mb-100" data-bgimg="img/others/breadcrumbs-bg.png">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumbs_text">
                        @if(isset($this_category))
                            {{ (App::getLocale() == 'en')?$this_category->title_en:$this_category->title_ar }}
                        @else
                            <h1>{{ trans('home.blogs') }}</h1>
                        @endif
                        <ul>
                            <li><a href="{{url('/')}}">{{ trans('home.Home') }} </a></li>
                            <li> {{ trans('home.Blog Details')}}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- breadcrumbs area end -->

    <!-- blog page section start -->
    <div class="blog_page_section mb-110">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 order-2 order-lg-1">
                    <div class="blog_sidebar blog_widget">
                        {{--<div class="blog_widget_list">
                            <h3>Search Here</h3>
                            <div class="widget_search">
                                <form action="#">
                                    <input placeholder="Search Your Article" type="text">
                                    <button type="submit"><i class="ion-ios-search"></i></button>
                                </form>
                            </div>
                        </div>--}}
                        <div class="blog_widget_list">
                            <h3>{{ trans('home.Blog Categories')}}</h3>
                            <div class="widget_category blog_widget_category">
                                <ul>
                                    @foreach($BlogCategories as $BlogCategory)
                                    <li><a href="{{route('categoryBlogs',['id'=> $BlogCategory->id ])}}">{{ (App::getLocale() == 'en')?$BlogCategory->title_en:$BlogCategory->title_ar }}<i class="icofont-curved-double-right"></i></a></li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        <div class="blog_widget_list">
                            <h3>{{ trans('home.Recent Blog')}}</h3>
                            <div class="recent_post_inner">
                                @foreach($recent_blogs as $blog)
                                <div class="recent_post_list d-flex">
                                    <div class="recent_post_thumb">
                                        <a href="{{route('showBlog',['id' => $blog->id , 'link' => $blog->link ])}}">
                                            <img src="{{asset('uploads/blogs/source')}}/{{$blog->image}}" alt="">
                                        </a>
                                    </div>
                                    <div class="recent_post_content">
                                        <span><i class="icofont-calendar"></i> {{ date_format(date_create($blog->created_at),'d M Y') }}</span>
                                        <h4>
                                            <a href="{{route('showBlog',['id' => $blog->id , 'link' => $blog->link ])}}">
                                            {{ (App::getLocale() == 'en')?$blog->title_en:$blog->title_ar }}
                                            </a>
                                        </h4>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        <!--<div class="blog_widget_list tags">-->
                        <!--    <h3>Tags</h3>-->
                        <!--    <div class="widget_tags">-->
                        <!--        <ul>-->
                        <!--            <li><a href="#">Cookies</a></li>-->
                        <!--            <li><a href="#">Doughnuts</a></li>-->
                        <!--            <li><a href="#">Desserts</a></li>-->
                        <!--            <li><a href="#">Muffins</a></li>-->
                        <!--            <li><a href="#">Doughnuts</a></li>-->
                        <!--        </ul>-->
                        <!--    </div>-->
                        <!--</div>-->
                    </div>
                </div>
                <div class="col-lg-8 order-1 order-lg-2">
                    <div class="blog_page_sidebar">
                        <div class="blog_page_inner">
                            <div class="row">
                                @foreach($blogs as $blog)
                                <div class="col-lg-6 col-md-6 col-sm-6">
                                    <div class="single_blog wow fadeInUp" data-wow-delay="0.1s"
                                        data-wow-duration="1.1s">
                                        <div class="blog_thumb">
                                            <a href="{{route('showBlog',['id' => $blog->id , 'link' => $blog->link ])}}"><img src="{{asset('uploads/blogs/source')}}/{{$blog->image}}"
                                                    alt=""></a>
                                        </div>
                                        <div class="blog_content">
                                            <div class="blog_arrow_btn">
                                                <a href="{{route('showBlog',['id' => $blog->id , 'link' => $blog->link ])}}"><i
                                                        class="ion-arrow-right-c"></i></a>
                                            </div>
                                            @if($blog->category)
                                                <span>
                                                        {{ (App::getLocale() == 'en')?$blog->category->title_en:$blog->category->title_ar }}
                                                </span>        
                                            @endif
                                            <h3>
                                                <a href="{{route('showBlog',['id' => $blog->id , 'link' => $blog->link ])}}">
                                                    {{ (App::getLocale() == 'en')?$blog->title_en:$blog->title_ar }}

                                                </a>
                                            </h3>
                                            <div class="blog__meta d-flex align-items-center">
            
                                                <div class="blog__meta__text">
                                                    <ul class="d-flex">
                                                        <li>{{trans('home.Admin')}}</li>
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
                </div>
            </div>
        </div>
    </div>
    <!-- blog page section end -->


@endsection