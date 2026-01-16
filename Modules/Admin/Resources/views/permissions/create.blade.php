@extends('admin::layouts.admin')
<title>{{ __('admin.permissions') }} /{{ __('admin.add_new_item') }}</title>

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.permissions') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('permissions.index') }}">{{ __('admin.permissions') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.add_new_item') }}</li>
            </ol>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                
                <div class="card-body">
                    <div class="card-block">
                        <form method="POST" action="{{ route('permissions.store') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="name_en" class="form-label">{{ __('admin.name_en') }}</label>
                                <input value="{{ old('name_en') }}"
                                       type="text"
                                       class="form-control"
                                       name="name"
                                       placeholder="{{ __('admin.name_en') }}" required>

                                @if ($errors->has('name_en'))
                                    <span class="text-danger text-left">{{ $errors->first('name_en') }}</span>
                                @endif
                            </div>

{{--                            <div class="mb-3">--}}
{{--                                <label for="name" class="form-label">{{ __('admin.name_ar') }}</label>--}}
{{--                                <input value="{{ old('name_ar') }}"--}}
{{--                                       type="text"--}}
{{--                                       class="form-control"--}}
{{--                                       name="name_ar"--}}
{{--                                       placeholder="{{ __('admin.name_ar') }}" required>--}}

{{--                                @if ($errors->has('name'))--}}
{{--                                    <span class="text-danger text-left">{{ $errors->first('name') }}</span>--}}
{{--                                @endif--}}
{{--                            </div>--}}

                            <div class="btns-bottom">
                                <button type="submit" class="btn btn-success"><i class="icon-note"></i>{{trans('home.submit')}}</button>
                                <a href="{{ route('permissions.index') }}" id="back" class="btn btn-danger mr-1">{{trans('home.back')}}</a>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection