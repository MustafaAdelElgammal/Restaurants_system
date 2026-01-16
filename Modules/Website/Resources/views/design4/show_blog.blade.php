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

    <!-- breadcrumbs area start -->
    <div class="breadcrumbs_aree breadcrumbs_bg mb-100" data-bgimg="img/others/breadcrumbs-bg.png">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumbs_text">
                        <h1>{{trans('home.Blog')}}</h1>
                        <ul>
                            <li><a href="{{url('/')}}">{{trans('home.Home')}} </a></li>
                            <li> // {{trans('home.Blog Detail')}}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- breadcrumbs area end -->

    <!--blog body area start-->
    <div class="blog_details_section">
        <div class="container">
            <div class="row">
                <div class="offset-lg-2 col-lg-8">
                    <div class="blog_details_left">
                        <div class="blog_sticky_thumb">
                            <img src="{{asset('uploads/blogs/source')}}/{{$blog->image}}" alt="">
                        </div>
                        <div class="blog_details_content "> 
                            
                            @if($blog->category)
                                <span class="brakery">
                                    {{ (App::getLocale() == 'en')?$blog->category->title_en:$blog->category->title_ar }}
                                </span>        
                            @endif
                            <div class="blog_details_title">
                                <h2>
                                    {{ (App::getLocale() == 'en')?$blog->title_en:$blog->title_ar }}

                                </h2>
                            </div>
                            <div class="blog__meta d-flex align-items-center">
                                
                                <div class="blog__meta__text">
                                    <ul class="d-flex">
                                        <li>{{trans('home.Admin')}}</li>
                                        <li><i class="icofont-calendar"></i> {{ date_format(date_create($blog->created_at),'d M Y') }}</li>
                                    </ul>
                                </div>
                            </div>
                            
                            <div class="blog_details_desc">
                                <p>
                                    {{ (App::getLocale() == 'en')?$blog->description_en:$blog->description_ar }}

                                </p>
                            </div>
                        
                            <div class="blog_details_desc">
                                <p>
                                    {{ (App::getLocale() == 'en')?$blog->text_en:$blog->text_ar }}

                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--blog section area end-->

@endsection