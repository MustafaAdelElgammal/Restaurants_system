@extends('admin::layouts.admin')
<title>{{ __('admin.SmsNotifications') }} /{{ __('admin.add_new_item') }}</title>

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
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.SmsNotifications') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('SmsNotifications.index') }}">{{ __('admin.SmsNotifications') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.add') }} {{ __('admin.SmsNotifications') }}</li>
            </ol>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                
                <div class="card-body">
                    <div class="card-block">
                        {!! Form::open(['route' => 'SmsNotifications.store', 'data-toggle'=>'validator','files' => true]) !!}
                        <div class="row">
                            <div class="form-group col-md-12">
                                <label for="text">{{trans('admin.text')}}:</label>
                                <textarea class="form-control" name="text" id="text"></textarea>
                                @error('text')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label for="type">{{trans('admin.type')}}:</label>
                                <select class="form-control select2" name="type" id="type" required>
                                    <option value="1">{{trans('admin.general')}}</option>
                                    <option value="2">{{trans('admin.other')}}</option>
                                </select>
                                @error('status')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            
                            
                            
                            <div class="btns-bottom col-md-12">
                                <button type="submit" class="btn btn-success"><i class="icon-note"></i>{{__('admin.submit')}} </button>
                                <a href="{{ route('SmsNotifications.index') }}" id="back" class="btn btn-danger mr-1">{{__('admin.back')}}</a>
                            </div>
                        </div>
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
