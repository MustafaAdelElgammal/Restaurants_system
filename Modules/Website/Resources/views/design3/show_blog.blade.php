@extends('website::layouts.'.$layout_view_name)

@section('meta')
    <meta name="robots" content="noindex">
    <meta name="description" content="{{ $blog->meta_desc }}"/>
    <meta name="keywords" content="{{ $blog->meta_key }}">
    <meta property="og:url" content="{{ url()->current() }}"/>
    <meta property="og:type" content="article"/>
    <meta property="og:title" content="{{ $blog->title_ar }}"/>
    <meta property="og:description" content="{{$blog->meta_desc}}"/>
    <meta property="og:image" content="{{ asset('uploads/blogs/source') }}/{{ $blog->image }}"/>
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $blog->title_en }}">
    <meta name="twitter:description" content="{{$blog->meta_desc}}">
    <meta name="twitter:image" content="{{ asset('uploads/blogs/source') }}/{{ $blog->image }}">
@endsection

@section('title')
    {{ trans('home.blog') }}
@endsection

@section('content')
 <!-- Start Breadcrumb 
    ============================================= -->
    <div class="breadcrumb-area shadow text-center dark bg-fixed text-light" style="background-image: url({{ asset('uploads/configuration/source') }}/{{ $configration->home_image }});">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h1>{{trans('home.Blog Details')}}</h1>
                    <ul class="breadcrumb">
                        <li><a href="{{url('/')}}"><i class="fas fa-home"></i> {{trans('home.Home')}}</a></li>
                        <li><a href="{{route('blogs')}}">{{trans('home.Blog')}}</a></li>
                        <li class="active">{{trans('home.Details')}}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumb -->

    <!-- Start Blog
    ============================================= -->
    <div class="blog-area single full-blog right-sidebar default-padding">
        <div class="container">
            <div class="row">
                <div class="blog-items">
                    <div class="blog-content col-md-8">
                        
                        <!-- Item -->
                        <div class="single-item">

                            <!-- Thumb -->
                            <div class="thumb">
                                <img src="{{asset('uploads/blogs/source')}}/{{$blog->image}}"
                                <div class="meta">
                                    <div class="tags">
                                        @if($blog->category)
                                            <a>
                                                {{ (App::getLocale() == 'en')?$blog->category->title_en:$blog->category->title_ar }}
                                            </a>        
                                        @endif
                                    </div>
                                    <ul>
                                        <li>
                                            <i class="fas fa-user"></i> {{trans('home.Admin')}}
                                        </li>
                                        <li>
                                            <i class="fas fa-calendar-alt"></i> {{ date_format(date_create($blog->created_at),'d M Y') }}
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <!-- End Thumb -->

                            <div class="info">
                                {!! (App::getLocale() == 'en')?$blog->description_en:$blog->description_ar !!}
                            </div>
                            <div class="info">
                                {!! (App::getLocale() == 'en')?$blog->text_en:$blog->text_ar !!}
                            </div>
                        </div>
                        <!-- End Item -->
]
                    </div>

                    <!-- Start Sidebar -->
                    <div class="sidebar col-md-4">
                        <aside>
                            <div class="sidebar-item search">
                                <div class="title">
                                    <h4>Search</h4>
                                </div>
                                <div class="sidebar-info">
                                    <form>
                                        <input type="text" class="form-control">
                                        <input type="submit" value="search">
                                    </form>
                                </div>
                            </div>
                            <div class="sidebar-item category">
                                <div class="title">
                                    <h4>{{trans('home.category list')}}</h4>
                                </div>
                                <div class="sidebar-info">
                                    <ul>
                                        @foreach($BlogCategories as $BlogCategory)
                                        <li><a href="{{route('categoryBlogs',['id'=> $BlogCategory->id ])}}">{{ (App::getLocale() == 'en')?$BlogCategory->title_en:$BlogCategory->title_ar }}<i class="icofont-curved-double-right"></i></a></li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            <div class="sidebar-item recent-post">
                                <div class="title">
                                    <h4>{{trans('home.Recent Blogs')}}</h4>
                                </div>
                                <ul>
                                    
                                     @foreach($recent_blogs as $blog)

                                    <li>
                                        <div class="thumb">
                                            <a href="{{route('showBlog',['id' => $blog->id , 'link' => $blog->link ])}}">
                                                <img src="{{asset('uploads/blogs/source')}}/{{$blog->image}}" alt="">
                                            </a>
                                
                                        </div>
                                        <div class="info">

                                                <a href="{{route('showBlog',['id' => $blog->id , 'link' => $blog->link ])}}">
                                                {{ (App::getLocale() == 'en')?$blog->title_en:$blog->title_ar }}
                                                </a>                                        
                                            <div class="meta-title">
                                                <span class="post-date">{{ date_format(date_create($blog->created_at),'d M Y') }}</span>
                                            </div>
                                        </div>
                                        
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                        </aside>
                    </div>
                    <!-- End Start Sidebar -->
                </div>
            </div>
        </div>
    </div>
    <!-- End Blog -->


@endsection