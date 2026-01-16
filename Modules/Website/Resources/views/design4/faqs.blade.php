@extends('website::layouts.'.$layout_view_name)

@section('meta')
    <meta name="robots" content="noindex">
    <meta name="description" content="{{ $configration->meta_desc }}"/>
    <meta name="keywords" content="{{ $configration->meta_key }}">
@endsection

@section('title')
    {{ trans('home.faqs') }}
@endsection

@section('content')

    <!-- breadcrumbs area start -->
    <div class="breadcrumbs_aree breadcrumbs_bg mb-110" data-bgimg="img/others/breadcrumbs-bg.png">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumbs_text">
                        <h1>{{trans('home.faqs')}}</h1>
                        <ul>
                            <li><a href="{{url('/')}}">{{ trans('home.Home') }} </a></li>
                            <li> // {{ trans('home.faqs') }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- breadcrumbs area end -->
    <div class="faq-main-content">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 mb-5">
                    <div class="frequently-area">
                        <h2 class="heading mb-0">{{trans('home.General Question')}}</h2>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="frequently-item">
                                            <ul>
                                                @foreach($faqs as $faq)
                                                <li class="has-sub active">
                                                    <a href="javascript:void(0)">  
                                                        {{app()->getLocale() == 'en' ? $faq->question_en : $faq->question_ar}}
                                                        <i class="pe-7s-angle-down"></i>
                                                    </a>
                                                    <ul class="frequently-body">
                                                        <li>
                                                            <p>{{app()->getLocale() == 'en' ? $faq->answer_en : $faq->answer_ar}}</p>
                                                        </li>
                                                    </ul>
                                                </li>
                                                @endforeach
                                                
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection