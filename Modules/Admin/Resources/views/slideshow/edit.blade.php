@extends('admin::layouts.admin')
<title>{{ __('admin.slideshow') }} /{{ __('admin.edit_item') }}</title>

@section('style')
<style>
    .select2.select2-container{
        width:100% !important;
    }
</style>
@endsection
@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.slideshow') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('slideshow.index') }}">{{ __('admin.slideshow') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.add') }} {{ __('admin.slideshow') }}</li>
            </ol>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
               
                <div class="card-body">
                    <div class="card-block">
                        {!! Form::open(['method'=>'PATCH','url' => route('slideshow.update',$slide->id),'files' => true]) !!}
                        <div class="row">
                            
                            <div class="form-group col-md-6">
                                <label for="image">{{trans('admin.image')}}:</label>
                                <input type="file" accept="image/*" class="form-control" placeholder="{{trans('admin.image')}}" name="image">
                                @error('image')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label for="image2">{{trans('admin.image')}} 2:</label>
                                <input type="file" accept="image/*" class="form-control" placeholder="{{trans('admin.image')}} 2" name="image2">
                                @error('image2')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            
                            <div class="form-group col-md-6">
                                @if($slide->image)
                                <img src="{{ url('public/uploads/slideshow/source') }}/{{ $slide->image }}" width="200"/>
                                @endif
                            </div>
                            
                            <div class="form-group col-md-6">
                                @if($slide->image2)
                                <img src="{{ url('public/uploads/slideshow/source') }}/{{ $slide->image2 }}" width="200"/>
                                @endif
                            </div>
                            
                            <div class="form-group col-md-3">
                                <label for="order_by">{{trans('admin.order_by')}}:</label>
                                <input type="number" step="1" min="0" value="{{ $slide->order_by }}" class="form-control" placeholder="{{trans('admin.order_by')}}" name="order_by" required>
                                @error('order_by')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            
                            <div class="form-group col-md-3">
                                <label for="status">{{trans('admin.status')}}:</label>
                                <select class="form-control select2" name="status" id="status" required>
                                    <option value="1" {{ ($slide->status == 1)?'selected':'' }}>{{trans('admin.active')}}</option>
                                    <option value="0" {{ ($slide->status == 0)?'selected':'' }}>{{trans('admin.inactive')}}</option>
                                </select>
                                @error('status')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>

                            <div class="form-group col-md-3">
                                <label for="lang_code">{{trans('admin.lang_code')}}:</label>
                                <select class="form-control select2" name="lang_code" id="lang_code" required>
                                    <option value="ar" {{ ($slide->lang_code == 'ar')?'selected':'' }}>{{trans('admin.ar')}}</option>
                                    <option value="en" {{ ($slide->lang_code == 'en')?'selected':'' }}>{{trans('admin.en')}}</option>
                                </select>
                                @error('lang_code')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>

                            <div class="form-group col-md-3">
                                <label for="platform">{{trans('admin.platform')}}:</label>
                                <select class="form-control select2" name="platform" id="platform" required>
                                    <option value="website" {{ ($slide->platform == 'website')?'selected':'' }}>{{trans('admin.website')}}</option>
                                    <option value="application" {{ ($slide->platform == 'application')?'selected':'' }}>{{trans('admin.application')}}</option>
                                </select>
                                @error('platform')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label for="meal_id">{{trans('admin.meals')}}:</label>
                                <select class="form-control select2" name="meal_id" id="meal_id" >
                                    @foreach($meals as $meal)
                                    <option value="{{$meal->id}}" {{ ($slide->meal_id == $meal->id)?'selected':'' }}>{{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}</option>
                                    @endforeach
                                </select>
                                @error('meal_id')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label for="title">{{trans('admin.title')}}:</label>
                                <input type="text" class="form-control" value="{{ $slide->title }}" placeholder="{{trans('admin.title')}}" id="title" name="title">
                                @error('title')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            
                            <div class="form-group col-md-6">
                                <label for="button_title">{{trans('admin.button_title')}}:</label>
                                <input type="text" class="form-control" value="{{ $slide->button_title }}" placeholder="{{trans('admin.button_title')}}" id="button_title" name="button_title">
                                @error('button_title')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            
                            <div class="form-group col-md-6">
                                <label for="button_link">{{trans('admin.button_link')}}:</label>
                                <input type="text" class="form-control" value="{{ $slide->button_link }}" placeholder="{{trans('admin.button_link')}}" id="button_link" name="button_link">
                                @error('button_link')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            
                            <div class="form-group col-md-6">
                                <label for="text">{{trans('admin.text')}}:</label>
                                <textarea class="form-control" name="text" id="text">{{ $slide->text }}</textarea>
                                @error('text')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            <div class="btns-bottom col-md-12">
                                <button type="submit" class="btn btn-success"><i class="icon-note"></i>{{__('admin.submit')}} </button>
                                <a href="{{ route('slideshow.index') }}" id="back" class="btn btn-danger mr-1">{{__('admin.back')}}</a>
                            </div>
                        </div>
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
