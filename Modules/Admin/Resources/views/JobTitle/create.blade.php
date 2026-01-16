@extends('admin::layouts.admin')
<title>{{ __('admin.JobTitle') }} /{{ __('admin.add_new_item') }}</title>

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.JobTitle') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('JobTitle.index') }}">{{ __('admin.JobTitle') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.add_new_item') }}</li>
            </ol>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                
                <div class="card-body">
                    <div class="card-block">
                      {!! Form::open(['route' => 'JobTitle.store', 'data-toggle'=>'validator','files' => true]) !!}
                         
                          <div class="form-group col-md-12">
                            <label for="name_en">{{trans('home.name_en')}} :</label>
                            <input type="text" class="form-control" placeholder="{{trans('home.name_en')}} " name="name_en"  id="name_en" >
                          </div>
    
                          <div class="form-group col-md-12">
                            <label for="name_ar">{{trans('home.name_ar')}}:</label>
                            <input type="text" class="form-control" placeholder="{{trans('home.name_ar')}}" name="name_ar"  id="name_ar" >
                          </div>
    
                          <div class="form-group col-md-6">
                            <label>{{ trans('home.status') }}</label>
                            <select class="form-control" name="status" id="status" required>
                              <option></option>
                              <option value="1" selected>{{ trans('home.yes') }}</option>
                              <option value="0">{{ trans('home.no') }}</option>
                            </select>
                          </div>
    
                          
                        
                          
                        </div>
                          <div class="btns-bottom">
                            @can('JobTitle_create')
                            <button type="submit" class="btn btn-success"><i class="icon-note"></i>{{trans('home.submit')}}</button>
                            @endcan
                            <a href="{{ route('JobTitle.index') }}" id="back" class="btn btn-danger mr-1">{{trans('home.back')}}</a>
                          </div>
    
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
