@extends('admin::layouts.admin')
<title>{{ __('admin.countries') }} / {{ __('admin.edit_item') }}</title>

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.countries') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('countries.index') }}">{{ __('admin.countries') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.edit_item') }}</li>
            </ol>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                
                <div class="card-body">
                    <div class="card-block">
                        {!! Form::open(['method'=>'PATCH','url' => route('countries.update',$country->id),'files'=>'true']) !!}
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="name">{{trans('admin.name')}} {{ trans('admin.en') }} :</label>
                                <input type="text" class="form-control" placeholder="{{trans('admin.name')}}" name="name_en" value="{{$country->name_en}}" id="name" >
                            </div>

                            <div class="form-group col-md-6">
                                <label for="name">{{trans('admin.name')}} {{ trans('admin.ar') }} :</label>
                                <input type="text" class="form-control" placeholder="{{trans('admin.name')}}" name="name_ar" value="{{$country->name_ar}}" id="name" >
                            </div>

                            <div class="form-group col-md-4">
                                <label>{{ trans('admin.currency_code') }}</label>
                                <input type="text" class="form-control" placeholder="{{trans('admin.currency_code')}}" name="currency_code" value="{{ $country->currency_code }}" required>
                            </div>

                            <div class="form-group col-md-4">
                                <label>{{ trans('admin.country_code') }}</label>
                                <input type="text" class="form-control" placeholder="{{trans('admin.country_code')}}" name="country_code" value="{{ $country->country_code }}" required>
                            </div>

                            <div class="form-group col-md-4">
                                <label>{{ trans('admin.phone_code') }}</label>
                                <input type="text" class="form-control" placeholder="{{trans('admin.phone_code')}}" name="phone_code" value="{{ $country->phone_code }}" required>
                            </div>

                            <div class="form-group col-md-4">
                                <label>{{ trans('admin.lang_code') }}</label>
                                <select class="form-control select2" name="lang_code" id="lang_code" required>
                                    <option></option>
                                    <option value="ar" {{ ($country -> lang_code == 1)?'selected':'' }}>{{ trans('admin.ar') }}</option>
                                    <option value="en" {{ ($country -> lang_code == 0)?'selected':'' }}>{{ trans('admin.en') }}</option>
                                </select>
                            </div>

                            <div class="form-group col-md-4">
                                <label>{{ trans('admin.status') }}</label>
                                <select class="form-control select2" name="status" id="status" required>
                                    <option></option>
                                    <option value="1" {{ ($country -> status == 1)?'selected':'' }}>{{ trans('admin.yes') }}</option>
                                    <option value="0" {{ ($country -> status == 0)?'selected':'' }}>{{ trans('admin.no') }}</option>
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="hotel_status">{{ trans('admin.hotel_status') }}</label>
                                <select class="form-control select2" name="hotel_status" id="hotel_status" required>
                                    <option value="1" {{ ($country -> hotel_status == 1)?'selected':'' }}>{{ trans('admin.yes') }}</option>
                                    <option value="0" {{ ($country -> hotel_status == 0)?'selected':'' }}>{{ trans('admin.no') }}</option>
                                </select>
                            </div>
                            <div class="form-group col-md-12" style="display:inline;" id="image">
                                <label>{{ trans('admin.image') }}</label>
                                <div class="col-md-3">
                                </div>
                                <div class="col-md-6">

                                    <img class="img-responsive center-block" id="showimage" align="center"
                                         src="{{ url('uploads/countries/source') }}/{{ $country->img }}" alt="No Image">
                                </div>
                                <div class="col-md-3">
                                </div>
                                <div class="form-group">
    
                                    <input type="file" onchange="readURL(this);" name="image" id="image" class="form-control" />
                                </div>
                            </div>

                            <div class="btns-bottom col-md-12">
                                <button type="submit" class="btn btn-success"><i class="icon-note"></i>{{trans('admin.submit')}}</button>
                                <a href="{{ route('countries.index') }}" id="back" class="btn btn-danger mr-1">{{trans('admin.back')}}</a>
                            </div>
                        </div>
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $('#status').select2({
            'placeholder' : 'إختر الحالة ',
        });
        $('#lang').select2({
            'placeholder' : 'أختار اللغة',
        });

        function readURL(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    $('#showimage')
                        .attr('src', e.target.result)
                        .width(150)
                        .height(200);
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

    </script>
@endsection
