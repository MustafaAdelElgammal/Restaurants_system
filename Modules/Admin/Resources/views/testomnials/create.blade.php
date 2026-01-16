@extends('admin::layouts.admin')
<title>{{ __('admin.testomnials') }} /{{ __('admin.add_new_item') }}</title>

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.testomnials') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('testomnials.index') }}">{{ __('admin.testomnials') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.add_new_item') }}</li>
            </ol>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                
                <div class="card-body">
                    <div class="card-block">
                        {!! Form::open(['route' => 'testomnials.store', 'data-toggle'=>'validator', 'files'=>'true']) !!}
                    <div class="row">
                      <div class="form-group col-md-6">
                        <label>{{ trans('home.name') }} {{ trans('home.en') }}</label>
                        <input type="text" class="form-control" placeholder="{{trans('home.name')}} {{ trans('home.en') }}" name="name" required >
                      </div>

                      <div class="form-group col-md-6">
                        <label>{{ trans('home.name') }} {{ trans('home.ar') }}</label>
                        <input type="text" class="form-control" placeholder="{{trans('home.name')}} {{ trans('home.ar') }}" name="name_ar" required >
                      </div>
                      
                      <div class="form-group col-md-6">
                        <label>{{ trans('home.position') }} {{ trans('home.en') }}</label>
                        <input type="text" class="form-control" placeholder="{{trans('home.position')}} {{ trans('home.en') }}" name="position" >
                      </div>

                      <div class="form-group col-md-6">
                        <label>{{ trans('home.position') }} {{ trans('home.ar') }}</label>
                        <input type="text" class="form-control" placeholder="{{trans('home.position')}} {{ trans('home.ar') }}" name="position_ar" >
                      </div>

                      <div class="form-group col-md-6">
                        <label>{{ trans('home.status') }}</label>
                        <select class="form-control" name="status" id="status" required>
                          <option></option>
                          <option value="1" selected>{{ trans('home.yes') }}</option>
                          <option value="0">{{ trans('home.no') }}</option>
                        </select>
                      </div>

                      <div class="form-group col-md-6">
                        <label>{{ trans('home.order') }}</label>
                        <input type="number" min="1" value="1" step="1" class="form-control" placeholder="{{trans('home.order')}}" name="order_by" required >
                      </div>
                      
                      <div class="form-group col-md-6">
                        <label>{{ trans('home.image') }}</label>
                        <input type="file" accept="image/*" class="form-control" placeholder="{{trans('home.image')}}" name="image" >
                      </div>
                      
                      <div class="form-group col-md-12">
                        <label>{{ trans('home.text') }} {{ trans('home.en') }}</label>
                        <textarea class="form-control" name="text" placeholder="{{trans('home.text')}}"></textarea>
                      </div>

                      <div class="form-group col-md-12">
                        <label>{{ trans('home.text') }} {{ trans('home.ar') }}</label>
                        <textarea class="form-control" name="text_ar" placeholder="{{trans('home.text')}}"></textarea>
                      </div>
                      
                    </div>
                      <div class="btns-bottom">
                        @can('testomnials_create')
                        <button type="submit" class="btn btn-success"><i class="icon-note"></i>{{trans('home.submit')}}</button>
                        @endcan
                        <a href="{{ route('testomnials.index') }}" id="back" class="btn btn-danger mr-1">{{trans('home.back')}}</a>
                      </div>
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
