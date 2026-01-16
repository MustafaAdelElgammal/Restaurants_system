@extends('admin::layouts.admin')
<title>{{ __('admin.ads') }} /{{ __('admin.edit') }} {{ __('admin.ads') }} </title>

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
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.ads') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('ads.index') }}">{{ __('admin.ads') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.edit') }} {{ __('admin.ads') }}</li>
            </ol>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
              
                <div class="card-body">
                    <div class="card-block">
                        {!! Form::open(['method'=>'PATCH','url' => route('ads.update',$ads->id),'files' => true]) !!}
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="order_by">{{trans('admin.title')}}:</label>
                                <input type="text" class="form-control" value="{{ $ads->title }}" placeholder="{{trans('admin.title')}}" name="title">
                                @error('title')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label for="meal_id">{{trans('admin.meals')}}:</label>
                                <select class="form-control select2" name="meal_id" id="meal_id" required>
                                    <option value="" ></option>
                                    @foreach($meals as $meal)
                                    <option value="{{$meal->id}}" {{ ($ads->meal_id == $meal->id)?'selected':'' }}>{{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}</option>
                                    @endforeach
                                </select>
                                @error('meal_id')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            <div class="form-group col-md-4">
                                <label for="status">{{trans('admin.status')}}:</label>
                                <select class="form-control select2" name="status" id="status" required>
                                    <option value="1" {{ ($ads->status == 1)?'selected':'' }}>{{trans('admin.active')}}</option>
                                    <option value="0" {{ ($ads->status == 0)?'selected':'' }}>{{trans('admin.inactive')}}</option>
                                </select>
                                @error('status')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>

                            <div class="form-group col-md-4">
                                <label for="lang_code">{{trans('admin.lang_code')}}:</label>
                                <select class="form-control select2" name="lang_code" id="lang_code" required>
                                    <option value="ar" {{ ($ads->lang_code == 'ar')?'selected':'' }}>{{trans('admin.ar')}}</option>
                                    <option value="en" {{ ($ads->lang_code == 'en')?'selected':'' }}>{{trans('admin.en')}}</option>
                                </select>
                                @error('lang_code')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>

                            <div class="form-group col-md-4">
                                <label for="platform">{{trans('admin.platform')}}:</label>
                                <select class="form-control select2" name="platform" id="platform" required>
                                    <option value="website" {{ ($ads->platform == 'website')?'selected':'' }}>{{trans('admin.website')}}</option>
                                    <option value="application" {{ ($ads->platform == 'application')?'selected':'' }}>{{trans('admin.application')}}</option>
                                </select>
                                @error('platform')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            

                            <div class="form-group col-md-6">
                                <label for="image">{{trans('admin.image')}}:</label>
                                <input type="file" accept="image/*" class="form-control" placeholder="{{trans('admin.image')}}" name="image">
                                @error('image')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label for="order_by">{{trans('admin.order_by')}}:</label>
                                <input type="number" step="1" min="0" value="{{ $ads->order_by }}" class="form-control" placeholder="{{trans('admin.order_by')}}" name="order_by" required>
                                @error('order_by')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            @if($ads->image)
                            <div class="form-group col-md-12">
                                <img src="{{ url('public/uploads/ads/source') }}/{{ $ads->image }}" />
                            </div>
                            @endif
                            <div class="btns-bottom col-md-12">
                                <button type="submit" class="btn btn-success"><i class="icon-note"></i>{{__('admin.submit')}} </button>
                                <a href="{{ route('ads.index') }}" id="back" class="btn btn-danger mr-1">{{__('admin.back')}}</a>
                            </div>
                        </div>
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
