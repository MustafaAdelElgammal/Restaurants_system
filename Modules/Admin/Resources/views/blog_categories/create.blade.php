@extends('admin::layouts.admin')
<title>{{ __('admin.blog_categories') }} / {{ __('admin.add_new_item') }}</title>

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.blog_categories') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('blog_categories.index') }}">{{ __('admin.blog_categories') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.add_new_item') }}</li>
            </ol>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
               
                <div class="card-body">
                    <div class="card-block">
                        {!! Form::open(['route' => 'blog_categories.store', 'data-toggle'=>'validator', 'files'=>'true']) !!}
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label>{{ __('admin.title') }} {{ __('admin.en') }}</label>
                                <input type="text" class="form-control" placeholder="{{__('admin.title')}}" name="title_en" required>
                            </div>
    
                            <div class="form-group col-md-6">
                                <label>{{ __('admin.title') }} {{ __('admin.ar') }}</label>
                                <input type="text" class="form-control" placeholder="{{__('admin.title')}}" name="title_ar" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label>{{ __('admin.order_by') }}</label>
                                <input type="number" value="1" min="1" step="1" class="form-control" placeholder="{{__('admin.order_by')}}" name="order_by" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label>{{ __('admin.status') }}</label>
                                <select class="form-control select2" name="status" id="status" required>
                                    <option></option>
                                    <option value="1">{{ __('admin.yes') }}</option>
                                    <option value="0">{{ __('admin.no') }}</option>
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label>{{ __('admin.meta_key') }} </label>
                                <textarea class="form-control" name="meta_key" id="meta_key"></textarea>
                            </div>
    
                            <div class="form-group col-md-6">
                                <label>{{ __('admin.meta_desc') }}</label>
                                <textarea class="form-control" name="meta_desc" id="meta_desc"></textarea>
                            </div>
    
                            <div class="btns-bottom col-md-12">
                                <button type="submit" class="btn btn-success"><i class="icon-note"></i>{{__('admin.submit')}} </button>
                                <a href="{{ route('blog_categories.index') }}" id="back" class="btn btn-danger mr-1">{{__('admin.back')}}</a>
                            </div>
                        </div>
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
