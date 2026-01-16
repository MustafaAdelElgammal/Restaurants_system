@extends('admin::layouts.admin')
<title>{{ __('admin.clients_reviews') }} </title>

@section('content')
<!-- Page Header -->
<div class="page-header">
    <div>
        <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.clients_reviews') }}</h2>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ __('admin.clients_reviews') }}</li>
        </ol>
    </div>
    <div class="btn btn-list">
        
    </div>
</div>

<!-- End Page Header -->
<!-- Row -->
<div class="row">
    <div class="col-lg-12">
        <div class="card custom-card overflow-hidden">
            <div class="card-body">
                <div>
                    <h6 class="card-title mb-1">{{__('admin.clients_reviews')}}</h6>
                </div>
                
                <div class="row">
                    <div class="col-md-3 mt-3 mb-3">
                        <h6>{{ __('admin.branch') }} : <br/> {{ (App::getLocale() == 'en')?$client_review->getBranch->title_en:$client_review->getBranch->title_ar }}</h6>
                    </div>
                    <div class="col-md-3 mt-3 mb-3">
                        <h6>{{ __('admin.ordered_meal') }} : <br/> {{ $client_review->ordered_meal }}</h6>
                    </div>
                    <div class="col-md-3 mt-3 mb-3">
                        <h6>{{ __('admin.client_name') }} : <br/> {{ $client_review->client_name }}</h6>
                    </div>
                    <div class="col-md-3 mt-3 mb-3">
                        <h6>{{ __('admin.client_phone') }} : <br/> {{ $client_review->client_phone }}</h6>
                    </div>
                    <div class="col-md-3 mt-3 mb-3">
                        <h6>{{ __('admin.client_email') }} : <br/> {{ $client_review->client_email }}</h6>
                    </div>
                    <div class="col-md-3 mt-3 mb-3">
                        <h6>{{ __('admin.client_birth_date') }} : <br/> {{ $client_review->client_birth_date}}</h6>
                    </div>
                    <div class="col-md-3 mt-3 mb-3">
                        <h6>{{ __('admin.client_address') }} : <br/> {{ $client_review->client_address }}</h6>
                    </div>
                    
                    <div class="col-md-3 mt-3 mb-3">
                        <h6>{{ __('admin.cleanliness') }} : <br/> {{ $client_review->cleanliness }}</h6>
                    </div>
                    <div class="col-md-3 mt-3 mb-3">
                        <h6>{{ __('admin.service_speed') }} : <br/> {{ $client_review->service_speed }}</h6>
                    </div>
                    <div class="col-md-3 mt-3 mb-3">
                        <h6>{{ __('admin.food_quality') }} : <br/> {{ $client_review->food_quality }}</h6>
                    </div>
                    <div class="col-md-3 mt-3 mb-3">
                        <h6>{{ __('admin.worker_appearance') }} : <br/> {{ $client_review->worker_appearance }}</h6>
                    </div>
                    <div class="col-md-3 mt-3 mb-3">
                        <h6>{{ __('admin.general_atmosphere') }} : <br/> {{ $client_review->general_atmosphere }}</h6>
                    </div>
                    <div class="col-md-3 mt-3 mb-3">
                        <h6>{{ __('admin.place_design') }} : <br/> {{ $client_review->place_design }}</h6>
                    </div>
                    <div class="col-md-3 mt-3 mb-3">
                        <h6>{{ __('admin.temperature') }} : <br/> {{ $client_review->temperature }}</h6>
                    </div>
                    <div class="col-md-3 mt-3 mb-3">
                        <h6>{{ __('admin.ordered_received') }} : <br/> {{ $client_review->ordered_received }}</h6>
                    </div>
                    <div class="col-md-3 mt-3 mb-3">
                        <h6>{{ __('admin.visit_count') }} : <br/> {{ $client_review->visit_count }}</h6>
                    </div>
                    <div class="col-md-3 mt-3 mb-3">
                        <h6>{{ __('admin.friends_suggestion') }} : <br/> {{ $client_review->friends_suggestion }}</h6>
                    </div>
                    <div class="col-md-3 mt-3 mb-3">
                        <h6>{{ __('admin.hospitality') }} : <br/> {{ $client_review->hospitality }}</h6>
                    </div>
                    <div class="col-md-3 mt-3 mb-3">
                        <h6>{{ __('admin.comment') }} : <br/> {{ $client_review->comment }}</h6>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Row -->


@endsection
