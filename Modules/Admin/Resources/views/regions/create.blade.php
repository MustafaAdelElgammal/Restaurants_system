@extends('admin::layouts.admin')
<title>{{ __('admin.regions') }} /{{ __('admin.add_new_item') }}</title>

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.regions') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('regions.index') }}">{{ __('admin.regions') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.add_new_item') }}</li>
            </ol>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                
                <div class="card-body">
                    <div class="card-block">
                        {!! Form::open(['route' => 'regions.store', 'data-toggle'=>'validator', 'files'=>'true']) !!}

                        <div class="form-group">
                            <label>{{ trans('home.name') }} {{ trans('home.en') }}</label>
                            <input type="text" class="form-control" placeholder="{{trans('home.name')}}" name="name_en" required>
                        </div>

                        <div class="form-group">
                            <label>{{ trans('home.name') }} {{ trans('home.ar') }}</label>
                            <input type="text" class="form-control" placeholder="{{trans('home.name')}}" name="name_ar" required>
                        </div>
                        {{--
                        <div class="form-group select-group">
                            <label>{{ trans('home.country') }}</label>
                            <select class="form-control" name="country_id" id="region" required>
                                <option></option>
                                @foreach($countries as $country)
                                    <option value="{{ $country->id }}">{{ $country->name_en }}</option>
                                @endforeach
                            </select>
                        </div>
                        --}}
                        <div class="form-group">
                            <label>{{ trans('home.status') }}</label>
                            <select class="form-control select2" name="status" id="status" required>
                                <option></option>
                                <option value="1">{{ trans('home.yes') }}</option>
                                <option value="0" selected>{{ trans('home.no') }}</option>
                            </select>
                        </div>
                        {{--
                        <div class="form-group">
                            <label for="hotel_status">{{ trans('home.hotel_status') }}</label>
                            <select class="form-control select2" name="hotel_status" id="hotel_status" required>
                                <option></option>
                                <option value="1">{{ trans('home.yes') }}</option>
                                <option value="0" selected>{{ trans('home.no') }}</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>{{ trans('home.Popular') }}</label>
                            <select class="form-control select2" name="popular" id="popular" required>
                                <option></option>
                                <option value="1">{{ trans('home.yes') }}</option>
                                <option value="0" selected>{{ trans('home.no') }}</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>{{ trans('home.image') }}</label>
                            <input type="file" class="form-control" accept="image/*" placeholder="{{trans('home.image')}}" name="img" id="image">
                        </div>
                        --}}
                        <div class="btns-bottom">
                            <button type="submit" class="btn btn-success"><i
                                        class="icon-note"></i>{{trans('home.submit')}}
                            </button>
                            <a href="{{ route('regions.index') }}" id="back"
                               class="btn btn-danger mr-1">{{trans('home.back')}}</a>
                        </div>

                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection