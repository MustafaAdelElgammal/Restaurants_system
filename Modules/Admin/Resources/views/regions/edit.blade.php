@extends('admin::layouts.admin')
<title>{{ __('admin.regions') }} /{{ __('admin.edit_item') }}</title>

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.regions') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('regions.index') }}">{{ __('admin.regions') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{__('admin.edit_item')}}</li>
            </ol>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">

                <div class="card-body">
                    <div class="card-block">
                        {!! Form::open(['method'=>'PATCH','url' => route('regions.update',$region->id),'files'=>'true']) !!}
                        <div class="form-group">
                            <label for="name">{{trans('home.name')}} {{ trans('home.en') }} :</label>
                            <input type="text" class="form-control" placeholder="{{trans('home.name')}}" name="name_en"
                                   value="{{$region->name_en}}" id="name">
                        </div>

                        <div class="form-group">
                            <label for="name">{{trans('home.name')}} {{ trans('home.ar') }} :</label>
                            <input type="text" class="form-control" placeholder="{{trans('home.name')}}" name="name_ar"
                                   value="{{$region->name_ar}}" id="name">
                        </div>
                        {{--
                        <div class="form-group select-group">
                            <label>{{ trans('home.region') }}</label>
                            <select class="form-control" name="region_id" id="region" required>
                                <option></option>
                                @foreach($countries as $country)
                                    <option value="{{ $country->id }}" {{ ($region->country_id == $country->id)?'selected':'' }}>{{ $country->name_en }}</option>
                                @endforeach
                            </select>
                        </div>
                        --}}
                        <div class="form-group">
                            <label>{{ trans('home.status') }}</label>
                            <select class="form-control select2" name="status" id="status" required>
                                <option></option>
                                <option value="1" {{ ($region -> status == 1)?'selected':'' }}>{{ trans('home.yes') }}</option>
                                <option value="0" {{ ($region -> status == 0)?'selected':'' }}>{{ trans('home.no') }}</option>
                            </select>
                        </div>
                        {{--
                        <div class="form-group">
                            <label>{{ trans('home.hotel_status') }}</label>
                            <select class="form-control select2" name="hotel_status" id="hotel_status" required>
                                <option value="1" {{ ($region -> hotel_status == 1)?'selected':'' }}>{{ trans('home.yes') }}</option>
                                <option value="0" {{ ($region -> hotel_status == 0)?'selected':'' }}>{{ trans('home.no') }}</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>{{ trans('home.popular') }}</label>
                            <select class="form-control select2" name="popular" id="popular" required>
                                <option></option>
                                <option value="1" {{ ($region -> popular == 1)?'selected':'' }}>{{ trans('home.yes') }}</option>
                                <option value="0" {{ ($region -> popular == 0)?'selected':'' }}>{{ trans('home.no') }}</option>
                            </select>
                        </div>
                        @if($region->img)
                        <div class="form-group">
                            <label>{{ trans('home.image') }}</label>
                            <img src="{{ url('uploads/regions/source') }}/{{ $region->img }}"/>
                        </div>
                        @endif
                        <div class="form-group">
                            <label>{{ trans('home.image') }}</label>
                            <input type="file" class="form-control" accept="image/*" placeholder="{{trans('home.image')}}" name="img" id="image">
                        </div>
                        --}}
                    </div>

                    <div class="btns-bottom">
                        <button type="submit" class="btn btn-success"><i class="icon-note"></i>{{trans('home.submit')}}
                        </button>
                        <a href="{{ route('regions.index') }}" id="back"
                           class="btn btn-danger mr-1">{{trans('home.back')}}</a>
                    </div>

                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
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
