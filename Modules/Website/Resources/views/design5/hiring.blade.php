@extends('website::layouts.'.$layout_view_name)

@section('meta')
    <meta name="robots" content="noindex">
    <meta name="description" content="{{ $configration->meta_desc }}"/>
    <meta name="keywords" content="{{ $configration->meta_key }}">
    <meta property="og:url" content="{{ route('contact_us') }}"/>
    <meta property="og:type" content="article"/>
    <meta property="og:title" content="{{ $configration->name }}"/>
    <meta property="og:description" content="{{$configration->meta_desc}}"/>
    <meta property="og:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}"/>
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $configration->name }}">
    <meta name="twitter:description" content="{{$configration->meta_desc}}">
    <meta name="twitter:image" content="{{ asset('uploads/configuration/source') }}/{{ $configration->icon }}">
    <link rel="canonical" href="{{route('contact_us')}}"/>
@endsection

@section('title')
    {{ trans('home.hiring') }}
@endsection

@section('content')
<!-- Start Breadcrumb 
    ============================================= -->
    <div class="breadcrumb-area ">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <ul class="breadcrumb w-100 d-flex">
                        <li><a href="{{url('/')}}">{{trans('home.Home')}}</a></li>
                        <li class="active">{{trans('home.Hiring')}}
                        </li>
                    </ul>
                    <h1 class="mt-md-5 mt-3">{{trans('home.Hiring')}}
                    </h1>

                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumb -->
    <!-- End Breadcrumb -->
    <!--<div class="">-->
    <!--    <nav class="resto_tabs">-->
    <!--        <div class="container">-->
    <!--            <div class="row">-->
    <!--                <div class="col-12">-->
    <!--                    <div class="nav nav-tabs " id="nav-tab" role="tablist">-->
    <!--                        <button class="nav-link active" id="nav-account-tab" data-bs-toggle="tab"-->
    <!--                            data-bs-target="#nav-account" type="button" role="tab" aria-controls="nav-account"-->
    <!--                            aria-selected="true">Account Manager-->
    <!--                        </button>-->
    <!--                        <button class="nav-link" id="nav-shef-tab" data-bs-toggle="tab" data-bs-target="#nav-shef"-->
    <!--                            type="button" role="tab" aria-controls="nav-shef" aria-selected="false">Shef</button>-->
    <!--                        <button class="nav-link " id="nav-garson-tab" data-bs-toggle="tab"-->
    <!--                            data-bs-target="#nav-garson" type="button" role="tab" aria-controls="nav-garson"-->
    <!--                            aria-selected="true">Garson-->
    <!--                        </button>-->
    <!--                        <button class="nav-link" id="nav-worker-tab" data-bs-toggle="tab"-->
    <!--                            data-bs-target="#nav-worker" type="button" role="tab" aria-controls="nav-worker"-->
    <!--                            aria-selected="false">Sanitation worker</button>-->
    <!--                    </div>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </nav>-->
    <!--</div>-->
    <!-- Start static page   ============================================= -->
    <section class="static_page py-70">
        <div class="container">
                    <div class="row">
                        <div class="col-12 mb-5">
                            <h2 class="resto_title">{{trans('home.hiring title')}}</h2>
                            
                            <p>{{trans('home.about hiring')}}</p>
                        </div>
                        <div class="col-12 mb-5">
                            <h2 class="hiring_title">{{trans('home.hiring Description')}} :</h2>
                            
                        </div>
                    </div>
                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <div class=" text-center">
                                <form  action="{{route('post_hiring')}}" method="POST"  enctype="multipart/form-data">
                                    @csrf
                                    <div class="mb-md-5 mb-4 text-center download_link">
                                        {{trans('home.Job application msg')}}
                                        <a href="#">{{trans('home.Click to download')}}</a>
                                    </div>
                                    <div class="mb-4 text-start">
                                        <label for="job" class="form-label restorant_lbl"> {{trans('home.Job title')}}</label>
                                        <div class="custom-select">
                                            <select name="job_title_id" id="job" class="form-control restorant_input">
                                                @foreach($JobTitles as $JobTitle)
                                                <option value="{{$JobTitle->id}}">{{(App::getLocale() == 'en')?$JobTitle->name_en:$JobTitle->name_ar}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="mb-4 text-start">
                                        <label for="name" class="form-label restorant_lbl"> {{trans('home.Full name')}}</label>
                                        <input type="text" class="form-control restorant_input" id="name" name="name"
                                            placeholder="Full name">
                                    </div>
                                    <div class="mb-4 text-start">
                                        <label for="email" class="form-label restorant_lbl">{{trans('home.Email')}}</label>
                                        <input type="email" class="form-control restorant_input" id="email" name="email"
                                            placeholder="Email">
                                    </div>

                                    <div class="mb-4 text-start">
                                        <label for="Mobile" class="form-label restorant_lbl">{{trans('home.Mobile')}}</label>
                                        <input type="number" class="form-control restorant_input" id="Mobile" name="mobile"
                                            placeholder="Mobile">
                                    </div>
                                    <div class="mb-4 text-start">
                                        <label for="educationlevel" class="form-label restorant_lbl">{{trans('home.education_level')}}</label>
                                        <input type="text" class="form-control restorant_input" id="educationlevel" name="education_level"
                                            placeholder="Education level">
                                    </div>
                                    <div class="mb-4 text-start">
                                        <label for="application" class="form-label restorant_lbl">
                                            {{trans('home.Application form')}}
                                        </label>
                                        <div class="file-wrapper">
                                            <input type="file" id="application" name="application_form">
                                        </div>
                                    </div>
                                    <div class="mb-4 text-start">
                                        <label for="cv" class="form-label restorant_lbl">
                                            {{trans('home.Cv file')}}
                                        </label>
                                        <div class="file-wrapper">
                                            <input type="file" id="cv" name="cv_file">
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-center ">
                                        <button type="submit" class="btn main_btn mb-4 mt-md-5 w-50">{{trans('home.Send')}}</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
            <!--<div class="tab-content  " id="nav-tabContent">-->
            <!--    <div class="tab-pane fade" id="nav-shef" role="tabpanel" aria-labelledby="nav-shef-tab">-->
            <!--        shef-->
            <!--    </div>-->
            <!--    <div class="tab-pane fade" id="nav-garson" role="tabpanel" aria-labelledby="nav-garson-tab">-->
            <!--        garson-->
            <!--    </div>-->
            <!--    <div class="tab-pane fade" id="nav-worker" role="tabpanel" aria-labelledby="nav-worker-tab">-->
            <!--        worker-->
            <!--    </div>-->
            <!--</div>-->
        </div>
    </section>
    <!-- End static page -->

@endsection