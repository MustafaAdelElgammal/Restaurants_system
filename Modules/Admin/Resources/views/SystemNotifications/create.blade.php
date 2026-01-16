@extends('admin::layouts.admin')
<title>{{ __('admin.SystemNotifications') }} /{{ __('admin.add_new_item') }}</title>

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
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.SystemNotifications') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('SystemNotifications.index') }}">{{ __('admin.SystemNotifications') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.add') }} {{ __('admin.SystemNotifications') }}</li>
            </ol>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                @php
                    $limitExceeded = session()->pull('notification_limit_exceeded');
                @endphp
                    
                @if($limitExceeded)
                    <div class="alert alert-danger">
                            {{ __('home.You have exceeded your notifications limit') }}
                    </div>
                @endif
                
                <div class="card-body">
                    <div class="card-block">
                        {!! Form::open(['route' => 'SystemNotifications.store', 'data-toggle'=>'validator','files' => true]) !!}
                        <div class="row">
                            
                            <div class="form-group col-md-6">
                                <label for="image">{{trans('admin.image')}}:</label>
                                <input type="file" accept="image/*" class="form-control" placeholder="{{trans('admin.image')}}" name="image" required>
                                @error('image')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label for="meal_id">{{trans('admin.meals')}}:</label>
                                <select class="form-control select2" name="meal_id" id="meal_id" >
                                    <option value="" ></option>
                                    @foreach($meals as $meal)
                                    <option value="{{$meal->id}}" >{{ (App::getLocale() == 'en')?$meal->title_en:$meal->title_ar }}</option>
                                    @endforeach
                                </select>
                                @error('meal_id')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label for="title">{{trans('admin.title')}}:</label>
                                <input type="text" class="form-control" placeholder="{{trans('admin.title')}}" id="title" name="title">
                                @error('title')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                        

                            <div class="form-group col-md-6">
                                <label for="text">{{trans('admin.text')}}:</label>
                                <textarea class="form-control" name="text" id="text"></textarea>
                                @error('text')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            
                            <div class="btns-bottom col-md-12">
                                <button type="submit" class="btn btn-success"><i class="icon-note"></i>{{__('admin.submit')}} </button>
                                <a href="{{ route('SystemNotifications.index') }}" id="back" class="btn btn-danger mr-1">{{__('admin.back')}}</a>
                            </div>
                        </div>
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
