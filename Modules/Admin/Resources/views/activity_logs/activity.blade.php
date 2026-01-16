@extends('admin::layouts.admin')
@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.activity_log') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admins.index') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.activity_log') }}</li>
            </ol>
        </div>
    </div>

    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-body">
                    <div class="card-block">
                        <div class="form-group">
                            <label>{{ __('admin.id') }}</label>
                            <input type="text" disabled class="form-control" value="{{$activity->id}}">
                        </div>
                        <div class="form-group">
                            <label>{{ __('admin.log_name') }}</label>
                            <input type="text" disabled class="form-control" value="{{$activity->log_name}}">
                        </div>
                        <div class="form-group">
                            <label>{{ __('admin.description') }}</label>
                            <input type="text" disabled class="form-control" value="{{$activity->description}}">
                        </div>
                        <div class="form-group">
                            <label>{{ __('admin.causer_id') }}</label>
                            <input type="text" disabled class="form-control" value="{{$activity->causer_id}}">
                        </div>
                        <div class="form-group">
                            <label>{{ __('admin.causer_name') }}</label>
                            <input type="text" disabled class="form-control" value="{{$activity->causer->name}}">
                        </div>
                        <div class="form-group">
                            <label>{{ __('admin.causer_email') }}</label>
                            <input type="text" disabled class="form-control" value="{{ $activity->causer->email}}">
                        </div>
                        <div class="form-group">
                            <label>{{ __('admin.created_at') }}</label>
                            <input type="text" disabled class="form-control" value="{{ $activity->created_at}}">
                        </div>
                        <div class="form-group">
                            <label>{{ __('admin.module_type') }}</label>
                            <input type="text" disabled class="form-control" value="{{ $activity->subject_type}}">
                        </div>
                        <div class="row">
{{--                            {{ dd($properties->old->status, $properties->attributes) }}--}}
                            <div class="col-lg-6 col-md-12">
                                <div class="card custom-card">
                                    <div class="card-body">
                                        <div>
                                            <h6 class="card-title mb-1">{{ __('admin.old_activity') }}</h6>
                                        </div>
                                        <div class="">
                                            @foreach($olds as $key=>$old)
                                                <div class="row row-xs align-items-center mg-b-20">
                                                    <div class="col-md-4">
                                                        <label class="mg-b-0">{{ $key }}</label>
                                                    </div>
                                                    <div class="col-md-8 mg-t-5 mg-md-t-0">
                                                        <input class="form-control" placeholder="Enter your firstname"
                                                               type="text" value="{{ $old }}" disabled>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-12">
                                <div class="card custom-card">
                                    <div class="card-body">
                                        <div>
                                            <h6 class="card-title mb-1">{{ __('admin.updated_activity') }}</h6>
                                        </div>
                                        <div class="">
                                            @foreach($attributes as $key=>$attribute)

                                                <div class="row row-xs align-items-center mg-b-20">
                                                    <div class="col-md-4">
                                                        <label class="mg-b-0">{{ $key }}
                                                            @if($olds[$key] != $attribute)
                                                             🔴
                                                             @endif
                                                        </label>
                                                    </div>
                                                    <div class="col-md-8 mg-t-5 mg-md-t-0">
                                                        <input class="form-control" placeholder="Enter your firstname"
                                                               type="text" value="{{ $attribute }}" disabled>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection