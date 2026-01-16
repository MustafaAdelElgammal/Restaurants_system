@extends('admin::layouts.admin')
<title>{{ __('admin.countries') }} / {{ __('admin.add_new_item') }}</title>

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.countries') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('countries.index') }}">{{ __('admin.countries') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.add_new_item') }}</li>
            </ol>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                
                <div class="card-body">
                    <div class="card-block">
                        {!! Form::open(['route' => 'countries.store', 'data-toggle'=>'validator', 'files'=>'true']) !!}
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label>{{ __('admin.name') }} {{ __('admin.en') }}</label>
                                <input type="text" class="form-control" placeholder="{{__('admin.name')}}" name="name_en" required>
                            </div>
    
                            <div class="form-group col-md-6">
                                <label>{{ __('admin.name') }} {{ __('admin.ar') }}</label>
                                <input type="text" class="form-control" placeholder="{{__('admin.name')}}" name="name_ar" required>
                            </div>
                            
                            <div class="form-group col-md-4">
                                <label>{{ __('admin.currency_code') }}</label>
                                <input type="text" class="form-control" placeholder="{{__('admin.currency_code')}}" name="currency_code" required>
                            </div>
                            
                            <div class="form-group col-md-4">
                                <label>{{ __('home.country_code') }}</label>
                                <input type="text" class="form-control" placeholder="{{__('home.country_code')}}" name="country_code" required>
                            </div>
                            
                            <div class="form-group col-md-4">
                                <label>{{ __('home.phone_code') }}</label>
                                <input type="text" class="form-control" placeholder="{{__('home.phone_code')}}" name="phone_code" required>
                            </div>
                            <div class="form-group col-md-4">
                                <label>{{ __('admin.lang_code') }}</label>
                                <select class="form-control select2" name="lang_code" id="lang_code" required>
                                    <option></option>
                                    <option value="ar">{{ __('admin.ar') }}</option>
                                    <option value="en" selected>{{ __('admin.en') }}</option>
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label>{{ __('admin.status') }}</label>
                                <select class="form-control select2" name="status" id="status" required>
                                    <option></option>
                                    <option value="1">{{ __('admin.yes') }}</option>
                                    <option value="0" selected>{{ __('admin.no') }}</option>
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="hotel_status">{{ __('admin.hotel_status') }}</label>
                                <select class="form-control select2" name="hotel_status" id="hotel_status" required>
                                    <option></option>
                                    <option value="1">{{ __('admin.yes') }}</option>
                                    <option value="0" selected>{{ __('admin.no') }}</option>
                                </select>
                            </div>
                    
                            <div class="form-group col-md-4">
                                <label>{{ __('admin.image') }}</label>
                                <input type="file" class="form-control" accept="image/*" placeholder="{{__('admin.image')}}" name="image" id="image">
                            </div>
    
                            <div class="btns-bottom col-md-12">
                                <button type="submit" class="btn btn-success"><i class="icon-note"></i>{{__('admin.submit')}} </button>
                                <a href="{{ route('countries.index') }}" id="back" class="btn btn-danger mr-1">{{__('admin.back')}}</a>
                            </div>
                        </div>
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
