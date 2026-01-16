@extends('admin::layouts.admin')
<title>{{ __('admin.contact_us') }} / {{ __('admin.edit_item') }}</title>

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.contact_us') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('contactus.index') }}">{{ __('admin.contact_us') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.show_contact_details') }}</li>
            </ol>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                
                <div class="card-body">
                    <div class="card-block">
                        {!! Form::open(['method'=>'PATCH','url' => route('contactus.update',$contact->id)]) !!}
                        <div class="form-group">
                            <label for="name">{{trans('admin.name')}} :</label>
                            <input type="text" class="form-control" placeholder="{{trans('admin.name')}}" name="name" value="{{$contact->name}}" id="name" required >
                        </div>

                        <div class="form-group">
                            <label for="email">{{trans('admin.email')}} :</label>
                            <input type="email" class="form-control" placeholder="{{trans('admin.email')}}" value="{{ $contact->email }}" name="email" required >
                        </div>

                        <div class="form-group">
                            <label for="subject">{{trans('admin.subject')}} :</label>
                            <input type="text" class="form-control" value="{{ $contact->subject }}" placeholder="{{trans('admin.subject')}}" name="subject" id="subject" required >
                        </div>

                        <div class="form-group">
                            <label for="phone">{{trans('admin.phone')}} :</label>
                            <input type="text" class="form-control" placeholder="{{trans('admin.phone')}}" value="{{ $contact->phone }}" name="phone" required >
                        </div>

                        <div class="form-group">
                            <label for="message">{{trans('admin.message')}} :</label>
                            <textarea class="form-control" name="message" rows="10" placeholder="{{trans('admin.message')}}" >{!! $contact->message !!}</textarea>
                        </div>
                        
                        <div class="btns-bottom">
                            <button type="submit" class="btn btn-success"><i class="icon-note"></i>{{trans('admin.submit')}}</button>
                            <a href="{{ route('contactus.index') }}" id="back" class="btn btn-danger mr-1">{{__('admin.back')}}</a>
                        </div>
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection