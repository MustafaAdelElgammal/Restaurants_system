@extends('admin::layouts.admin')
<title>{{ __('admin.blogs') }} / {{ __('admin.add_new_item') }}</title>

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.blogs') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('blogs.index') }}">{{ __('admin.blogs') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.add_new_item') }}</li>
            </ol>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                
                <div class="card-body">
                    <div class="card-block">
                        {!! Form::open(['route' => 'blogs.store', 'data-toggle'=>'validator', 'files'=>'true']) !!}
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label>{{ __('admin.title') }} {{ __('admin.en') }}</label>
                                <input type="text" class="form-control" placeholder="{{__('admin.title')}}" name="title_en" required>
                            </div>
    
                            <div class="form-group col-md-6">
                                <label>{{ __('admin.title') }} {{ __('admin.ar') }}</label>
                                <input type="text" class="form-control" placeholder="{{__('admin.title')}}" name="title_ar" required>
                            </div>
                            <div class="form-group col-md-12">
                                <label>{{ __('admin.link') }}</label>
                                <input type="text" class="form-control" placeholder="{{__('admin.link')}}" name="link" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label>{{ __('admin.order_by') }}</label>
                                <input type="number" value="1" min="1" step="1" class="form-control" placeholder="{{__('admin.order_by')}}" name="order_by" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label>{{ __('admin.image') }}</label>
                                <input type="file" accept="image/*" class="form-control" name="image" required>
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
                                <label>{{ __('admin.blog_categories') }}</label>
                                <select class="form-control select2" name="blog_category_id" id="blog_category_id" required>
                                    <option></option>
                                    @foreach($blog_categories as $blog_category)
                                    <option value="{{ $blog_category->id }}">{{ (App::getLocale() == 'en')?$blog_category->title_en:$blog_category->title_ar }}</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="form-group col-md-6">
                                <label>{{ __('admin.description') }} {{ __('admin.en') }} </label>
                                <textarea class="form-control" rows="5" name="description_en" id="description_en"></textarea>
                            </div>
    
                            <div class="form-group col-md-6">
                                <label>{{ __('admin.description') }} {{ __('admin.ar') }}</label>
                                <textarea class="form-control" rows="5" name="description_ar" id="description_ar"></textarea>
                            </div>
                            <div class="form-group col-md-6">
                                <label>{{ __('admin.text') }} {{ __('admin.en') }} </label>
                                <textarea class="form-control area1" name="text_en" id="text_en"></textarea>
                            </div>
    
                            <div class="form-group col-md-6">
                                <label>{{ __('admin.text') }} {{ __('admin.ar') }}</label>
                                <textarea class="form-control area1" name="text_ar" id="text_ar"></textarea>
                            </div>
                            <div class="form-group col-md-6">
                                <label>{{ __('admin.meta_key') }} </label>
                                <textarea class="form-control" rows="5" name="meta_keywords" id="meta_keywords"></textarea>
                            </div>
    
                            <div class="form-group col-md-6">
                                <label>{{ __('admin.meta_desc') }}</label>
                                <textarea class="form-control" rows="5" name="meta_desc" id="meta_desc"></textarea>
                            </div>
    
                            <div class="btns-bottom col-md-12">
                                <button type="submit" class="btn btn-success"><i class="icon-note"></i>{{__('admin.submit')}} </button>
                                <a href="{{ route('blogs.index') }}" id="back" class="btn btn-danger mr-1">{{__('admin.back')}}</a>
                            </div>
                        </div>
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
