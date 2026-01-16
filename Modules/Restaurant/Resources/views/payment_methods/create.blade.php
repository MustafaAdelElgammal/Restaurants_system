@extends('admin::layouts.admin')
<title>{{ __('admin.payment_methods') }} / {{ __('admin.add_new_item') }}</title>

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
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.payment_methods') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('payment_methods.index') }}">{{ __('admin.payment_methods') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.add') }} {{ __('admin.payment_methods') }}</li>
            </ol>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
               
                <div class="card-body">
                    <div class="card-block">
                        {!! Form::open(['route' => 'payment_methods.store', 'data-toggle'=>'validator','files' => true]) !!}
                        <div class="row">
                            
                            <div class="form-group col-md-6">
                                <label for="title_en">{{trans('admin.title_en')}}:</label>
                                <input type="text" class="form-control" placeholder="{{trans('admin.title_en')}}" name="title_en" required>
                                @error('title_en')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label for="title_ar">{{trans('admin.title_ar')}}:</label>
                                <input type="text" class="form-control" placeholder="{{trans('admin.title_ar')}}" name="title_ar" required>
                                @error('title_ar')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            
                            <div class="form-group col-md-3">
                                <label for="status">{{trans('admin.status')}}:</label>
                                <select class="form-control select2" name="status" id="status" required>
                                    <option value="1">{{trans('admin.active')}}</option>
                                    <option value="0">{{trans('admin.inactive')}}</option>
                                </select>
                                @error('status')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>

                            <div class="form-group col-md-3">
                                <label for="show_website">{{trans('admin.show_website')}}:</label>
                                <select class="form-control select2" name="show_website" id="show_website" required>
                                    <option value="1">{{trans('admin.yes')}}</option>
                                    <option value="0">{{trans('admin.no')}}</option>
                                </select>
                                @error('show_website')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            
                            <div class="form-group col-md-3">
                                <label for="show_android">{{trans('admin.show_android')}}:</label>
                                <select class="form-control select2" name="show_android" id="show_android" required>
                                    <option value="1">{{trans('admin.yes')}}</option>
                                    <option value="0">{{trans('admin.no')}}</option>
                                </select>
                                @error('show_android')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            
                            <div class="form-group col-md-3">
                                <label for="show_apple">{{trans('admin.show_apple')}}:</label>
                                <select class="form-control select2" name="show_apple" id="show_apple" required>
                                    <option value="1">{{trans('admin.yes')}}</option>
                                    <option value="0">{{trans('admin.no')}}</option>
                                </select>
                                @error('show_apple')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            <div class="form-group col-md-4">
                                <label for="order_by">{{trans('admin.order_by')}}:</label>
                                <input type="number" step="1" min="0" value="0" class="form-control" placeholder="{{trans('admin.order_by')}}" name="order_by" required>
                                @error('order_by')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>

                            <div class="form-group col-md-4">
                                <label for="image">{{trans('admin.image')}}:</label>
                                <input type="file" accept="image/*" class="form-control" placeholder="{{trans('admin.image')}}" name="image" required>
                                @error('image')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>

                            <div class="btns-bottom col-md-12">
                                <button type="submit" class="btn btn-success"><i class="icon-note"></i>{{__('admin.submit')}} </button>
                                <a href="{{ route('payment_methods.index') }}" id="back" class="btn btn-danger mr-1">{{__('admin.back')}}</a>
                            </div>
                        </div>
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
