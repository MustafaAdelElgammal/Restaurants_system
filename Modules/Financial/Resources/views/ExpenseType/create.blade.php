@extends('admin::layouts.admin')
<title>{{trans('admin.ExpenseType')}} /{{ __('admin.add_new_item') }} </title>

@section('style')
 <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
  <!-- Leaflet Draw CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet-draw@1.0.4/dist/leaflet.draw.css"/>

  <style>
    #map {
      height: 550px;
      width: 100%;
      border-radius: 10px;
    }
  </style>
@endsection
@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.ExpenseType') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('ExpenseType.index') }}">{{ __('admin.ExpenseType') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.add_new_item') }}</li>
            </ol>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
               
                <div class="card-body">
                    <div class="card-block">
                        {!! Form::open(['route' => 'ExpenseType.store', 'data-toggle'=>'validator', 'files'=>'true']) !!}

                       
                        
                        <div class="form-group">
                            <label>{{ trans('home.name') }}</label>
                            <input type="text" class="form-control" name="name" >

                        </div>
                        
                        
                        <div class="form-group">
                            <label>{{ trans('home.status') }}</label>
                            <select class="form-control" name="status" id="status" required>
                                <option></option>
                                <option value="1">{{ trans('home.yes') }}</option>
                                <option value="0" selected>{{ trans('home.no') }}</option>
                            </select>
                        </div>
                        
                     
                        <div class="btns-bottom">
                            <button type="submit" id="saveAreas" class="btn btn-success"><i class="icon-note"></i>{{trans('home.submit')}}
                            </button>
                            <a href="{{ route('ExpenseType.index') }}" id="back" class="btn btn-danger mr-1">{{trans('home.back')}}</a>
                        </div>

                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')

@endsection