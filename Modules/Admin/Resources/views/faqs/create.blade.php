@extends('admin::layouts.admin')
<title>{{ __('admin.faqs') }} / {{ __('admin.add_new_item') }}</title>

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.faqs') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('faqs.index') }}">{{ __('admin.faqs') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.add_new_item') }}</li>
            </ol>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                
                <div class="card-body">
                    <div class="card-block">
                      {!! Form::open(['route' => 'faqs.store', 'data-toggle'=>'validator','files' => true]) !!}
                         <div class="form-group col-md-12">
                            <label for="question_en">{{trans('home.question_en')}} :</label>
                            <input type="text" class="form-control" placeholder="{{trans('home.question_en')}} " name="question_en"  id="question_en" >
                          </div>
    
                          <div class="form-group col-md-12">
                            <label for="question_ar">{{trans('home.question_ar')}}:</label>
                            <input type="text" class="form-control" placeholder="{{trans('home.question_ar')}}" name="question_ar"  id="question_ar" >
                          </div>
                          <div class="form-group col-md-12">
                            <label for="answer_en">{{trans('home.answer_en')}} :</label>
                            <input type="text" class="form-control" placeholder="{{trans('home.answer_en')}} " name="answer_en"  id="answer_en" >
                          </div>
    
                          <div class="form-group col-md-12">
                            <label for="answer_ar">{{trans('home.answer_ar')}}:</label>
                            <input type="text" class="form-control" placeholder="{{trans('home.answer_ar')}}" name="answer_ar"  id="answer_ar" >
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
                          
                        
                          
                        </div>
                          <div class="btns-bottom">
                            @can('faqs_create')
                            <button type="submit" class="btn btn-success"><i class="icon-note"></i>{{trans('home.submit')}}</button>
                            @endcan
                            <a href="{{ route('faqs.index') }}" id="back" class="btn btn-danger mr-1">{{trans('home.back')}}</a>
                          </div>
    
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
