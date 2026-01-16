@extends('admin::layouts.admin')
<title>{{ __('admin.configurations') }} / {{ __('admin.edit_configurations') }}</title>

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.configurations') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.edit_configurations') }}</li>
            </ol>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header">
                    <div class="card-title-wrap bar-warning">
                        <h4 class="card-title">{{__('admin.configurations')}} {{ __('admin.'.$con->lang) }}</h4>
                    </div>
                </div>
                <div class="card-body">
                    <div class="card-block">
                        {!! Form::open(['method'=>'Put','url' => route('configurations.update',$con->id),'files'=>'true']) !!}

                        <div class="form-group">
                            <label for="configuration_name">{{__('admin.configuration_name')}} :</label>
                            <input type="text" class="form-control" placeholder="{{__('admin.configuration_name')}}" value="{{$con->name}}" name="name" required>
                        </div>

                        @if($con->logo)
                            <div class="form-group">
                                <span>{{__('admin.logo')}} :</span> <img src="{{url('uploads/configuration/source/')}}/{{$con->logo}}" width="150" height="150">
                            </div>
                        @endif
                        <div class="form-group">
                            <label for="photo">{{__('admin.logo')}} :</label>
                            <input type="file" class="form-control" accept="image/*" name="photo" id="photo">
                        </div>

                        @if($con->icon)
                            <div class="form-group">
                                <span>{{__('admin.icon')}} :</span> <img src="{{url('uploads/configuration/source/')}}/{{$con->icon}}" width="150" height="150">
                            </div>
                        @endif
                        <div class="form-group">
                            <label for="icon">{{__('admin.icon')}} :</label>
                            <input type="file" class="form-control" accept="image/*" name="icon" id="icon">
                        </div>
                        {{--
                        @if($con->home_image)
                            <div class="form-group">
                                <span>{{__('admin.home_image')}} :</span> <img src="{{url('uploads/configuration/source/')}}/{{$con->home_image}}">
                            </div>
                        @endif
                        <div class="form-group">
                            <label for="home_image">{{__('admin.home_image')}} :</label>
                            <input type="file" class="form-control" accept="image/*" name="home_image" id="home_image">
                        </div>
                        <div class="form-group">
                            <label for="home_video">{{__('admin.home_video')}} :</label>
                            <input type="url" placeholder="{{__('admin.home_video')}}" value="{{ $con->home_video }}" class="form-control" name="home_video" id="home_video">
                        </div>--}}

                        <div class="form-group">
                            <label for="main_address">{{__('admin.main_address')}} :</label>
                            <input id="main_address" type="text" class="form-control" placeholder="{{__('admin.main_address')}}" value="{{$con->main_address}}" name="main_address" >
                        </div>


                        <div class="form-group">
                            <label for="header_code">{{__('admin.header_code')}} :</label>
                            <textarea id="header_code" class="form-control" name="header_code" placeholder="{{__('admin.header_code')}}" >{!! $con->header_code !!}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="footer_code">{{__('admin.footer_code')}} :</label>
                            <textarea id="footer_code" class="form-control" name="footer_code" placeholder="{{__('admin.footer_code')}}" >{!! $con->footer_code !!}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="meta_key">{{__('admin.meta_key')}} :</label>
                            <input id="meta_key" type="text" class="form-control" placeholder="{{__('admin.meta_key')}}" value="{{$con->meta_key}}" name="meta_key" >
                        </div>

                        <div class="form-group">
                            <label for="meta_desc">{{__('admin.meta_desc')}} :</label>
                            <textarea id="meta_desc" class="form-control" name="meta_desc" placeholder="{{__('admin.meta_desc')}}" >{!! $con->meta_desc !!}</textarea>
                        </div>


                        <div class="form-group">
                            <label for="opening_hours_branches">{{__('admin.opening_hours_branches')}} :</label>
                            <textarea id="opening_hours_branches" class="form-control area1" name="opening_hours_branches" placeholder="{{__('admin.opening_hours_branches')}}" >{!! $con->opening_hours_branches !!}</textarea>
                        </div>


                        <div class="form-group">
                            <label for="opening_hours_delivery">{{__('admin.opening_hours_delivery')}} :</label>
                            <textarea id="opening_hours_delivery" class="form-control area1" name="opening_hours_delivery" placeholder="{{__('admin.opening_hours_delivery')}}" >{!! $con->opening_hours_delivery !!}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="about_us">{{__('admin.about_us')}} :</label>
                            <textarea id="about_us" class="form-control area1" name="about_us" placeholder="{{__('admin.about_us')}}" >{!! $con->about_us !!}</textarea>
                        </div>

                        <div class="btns-bottom">
                            <button type="submit" class="btn btn-success"><i class="icon-note"></i>{{__('admin.submit')}}</button>
                            {{--<a href="{{ url('configuration') }}" id="back" class="btn btn-danger mr-1">{{__('admin.back')}}</a>--}}
                        </div>
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
