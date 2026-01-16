@extends('admin::layouts.admin')
<title>{{ __('admin.JobApplication') }} </title>

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.JobApplication') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.JobApplication') }}</li>
            </ol>
        </div>
        
        
    </div>
    <!-- Row -->
    <div class="row">
        <div class="col-lg-6">
            <label>{{trans('home.name')}}</label>
            <div>{{ $JobApplication->name }}</div>
        </div>
        <div class="col-lg-6">
            <label>{{trans('home.email')}}</label>
            <div>{{ $JobApplication->email }}</div>
        </div>
        <div class="col-lg-6">
            <label>{{trans('home.mobile')}}</label>
            <div>{{ $JobApplication->mobile }}</div>
        </div>
        <div class="col-lg-6">
            <label>{{trans('home.education_level')}}</label>
            <div>{{ $JobApplication->education_level }}</div>
        </div>
        <div class="col-lg-6">
            <label>{{trans('home.cv_file')}}</label>
            <div><a href="{{ url('public/uploads/JobApplication/pdf') }}/{{ $JobApplication->cv_file }}">{{trans('home.show_file')}}</a></div>
        </div>
        <div class="col-lg-6">
            <label>{{trans('home.application_form')}}</label>
            <div><a href="{{ url('public/uploads/JobApplication/pdf') }}/{{ $JobApplication->application_form }}"> {{trans('home.show_file')}}</a></div>
        </div>
        <div class="col-lg-6">
            <label>{{trans('home.JobTitle')}}</label>
            <div>{{ $JobApplication->JobTitle->name_ar }}</div>
        </div>
        <div class="col-lg-6">
            <label>{{trans('home.created_at')}}</label>
            <div>{{ $JobApplication->created_at }}</div>
        </div>
        <div class="col-lg-6">
            <label>{{trans('home.updated_at')}}</label>
            <div>{{ $JobApplication->updated_at }}</div>
        </div>
    </div>
    <!-- End Row -->
@endsection
