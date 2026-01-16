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

        <!-- Start Breadcrumb 
    ============================================= -->
    <div class="breadcrumb-area shadow text-center dark bg-fixed text-light" style="background-image: url({{ asset('uploads/configuration/source') }}/{{ $configration->home_image }});">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h1>{{trans('home.Blogs')}}</h1>
                    <ul class="breadcrumb">
                        <li><a href="{{url('/')}}"><i class="fas fa-home"></i> {{trans('home.Home')}}</a></li>
                        <li><a href="{{route('blogs')}}">{{trans('home.Blogs')}}</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumb -->

    <!-- Start Blog
    ============================================= -->
    <div class="blog-area full-blog right-sidebar default-padding">
        <div class="container">
            <div class="row">
                <div class="blog-items">
                    <div class="blog-content col-md-8">
                        @foreach($blogs as $blog)
                        <!-- Single Item -->
                        <div class="single-item">
                            <div class="thumb">
                                <a href="{{route('showBlog',['id' => $blog->id , 'link' => $blog->link ])}}">
                                            <img src="{{asset('uploads/blogs/source')}}/{{$blog->image}}" alt="">
                                        </a>
                                
                                <div class="meta">
                                    <div class="tags">
                                        <!--<a href="#">Burget</a>-->
                                        <!--<a href="#">Pizza</a>-->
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
                            <div class="info">
                                <h3>
                                    <a href="{{route('showBlog',['id' => $blog->id , 'link' => $blog->link ])}}">
                                        {{ (App::getLocale() == 'en')?$blog->title_en:$blog->title_ar }}

                                    </a>
                                </h3>
                                <p>
                                        {{ (App::getLocale() == 'en')?$blog->description_en:$blog->description_ar }}
                                </p>
                                <a class="btn circle btn-theme border btn-md" href="{{route('showBlog',['id' => $blog->id , 'link' => $blog->link ])}}">{{trans('home.Read More')}}</a>
                            </div>
                        </div>
                        <!-- End Single Item -->
                        @endforeach
                       {{-- <!-- Pagination -->
                        <!--<div class="row">-->
                        <!--    <div class="col-md-12 pagi-area">-->
                        <!--        <nav aria-label="navigation">-->
                        <!--            <ul class="pagination">-->
                        <!--                {{$blogs->links()}}-->
                        <!--            </ul>-->
                        <!--        </nav>-->
                        <!--    </div>-->
                        <!--</div>-->--}}
                    </div>

                    <!-- Start Sidebar -->
                    <div class="sidebar col-md-4">
                        <aside>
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