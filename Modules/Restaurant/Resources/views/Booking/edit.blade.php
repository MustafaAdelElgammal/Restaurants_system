@extends('admin::layouts.admin')
<title>{{ __('admin.Bookings') }} /{{ __('admin.edit') }} {{ __('admin.Bookings') }} </title>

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
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.Booking') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('Booking.index') }}">{{ __('admin.Booking') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.edit') }} {{ __('admin.Booking') }}</li>
            </ol>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
               
                <div class="card-body">
                    <div class="card-block">
                        {!! Form::open(['method'=>'PATCH','url' => route('Booking.update',$Booking->id),'files' => true]) !!}
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="name">{{trans('admin.name')}}:</label>
                                <input type="text" class="form-control" value="{{ $Booking->name }}" placeholder="{{trans('admin.name')}}" name="name" required>
                                @error('name')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            
                            <div class="form-group col-md-6">
                                <label for="phone">{{trans('admin.phone')}}:</label>
                                <input type="text" class="form-control" value="{{ $Booking->phone }}" placeholder="{{trans('admin.phone')}}" name="phone" required>
                                @error('phone')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label for="no_agent">{{trans('admin.no_agent')}}:</label>
                                <input type="text" class="form-control" value="{{ $Booking->no_agent }}" placeholder="{{trans('admin.no_agent')}}" name="no_agent" required>
                                @error('no_agent')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label for="date">{{trans('admin.date')}}:</label>
                                <input type="date" class="form-control" value="{{ $Booking->date }}" placeholder="{{trans('admin.date')}}" name="date" required>
                                @error('date')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            <div class="form-group col-md-6">
                                <label for="time">{{trans('admin.time')}}:</label>
                                <input type="time" class="form-control" value="{{ $Booking->time }}" placeholder="{{trans('admin.time')}}" name="time" required>
                                @error('time')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                             <div class="form-group col-md-4">
                                <label for="seat">{{trans('admin.seat')}}:</label>
                                <select class="form-control select2" name="seat" id="seat" required>
                                    <option value="1" {{ ($Booking->seat == 1)?'selected':'' }}>{{trans('admin.Outdoor')}}</option>
                                    <option value="0" {{ ($Booking->seat == 0)?'selected':'' }}>{{trans('admin.Indoor')}}</option>
                                </select>
                                @error('status')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            
                            <div class="form-group col-md-12">
                                <label for="description">{{trans('admin.description')}}:</label>
                                <textarea type="text" class="form-control area1" value="{{ $Booking->description }}" placeholder="{{trans('admin.description')}}" name="description" >
                               {{ $Booking->description }}
                                </textarea>
                                @error('description')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>

                           
                           
                            <div class="btns-bottom col-md-12">
                                <button type="submit" class="btn btn-success"><i class="icon-note"></i>{{__('admin.submit')}} </button>
                                <a href="{{ route('Booking.index') }}" id="back" class="btn btn-danger mr-1">{{__('admin.back')}}</a>
                            </div>
                        </div>
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
