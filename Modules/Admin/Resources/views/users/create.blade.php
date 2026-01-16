@extends('admin::layouts.admin')
<title>{{ __('admin.users') }} /{{ __('admin.add_new_item') }}</title>

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.users') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('users.index') }}">{{ __('admin.users') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.add_new_item') }}</li>
            </ol>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                
                <div class="card-body">
                    <div class="card-block">
                        {!! Form::open(['route' => 'users.store', 'data-toggle'=>'validator', 'files'=>'true']) !!}

                        <div class="form-group">
                            <label>{{ trans('admin.name') }}</label>
                            <input type="text" class="form-control" placeholder="{{ trans('admin.name') }}" name="name" required>
                        </div>

                        <div class="form-group">
                            <label>{{ trans('admin.email') }}</label>
                            <input type="email" class="form-control" placeholder="{{ trans('admin.email') }}" name="email" required>
                        </div>

                        <div class="form-group">
                            <label>{{ trans('admin.mobile') }}</label>
                            <input type="mobile" class="form-control" placeholder="{{ trans('admin.mobile') }}" name="mobile" required>
                        </div>

                        <div class="form-group">
                            <label>{{ trans('admin.password') }}</label>
                            <input type="password" class="form-control" placeholder="{{ trans('admin.password') }}" name="password" required>
                        </div>

                        <div class="form-group">
                            <label>{{ trans('admin.active') }}</label>
                            <select class="form-control select2" name="status" id="status" required>
                                <option></option>
                                <option value="1" selected>{{ trans('admin.active') }}</option>
                                <option value="0">{{ trans('admin.block') }}</option>
                            </select>
                        </div>

                        {{--                    <div class="form-group">--}}
                        {{--                        <label>{{ trans('admin.roles') }}</label>--}}
                        {{--                        <select class="form-control" multiple="multiple" name="roles[]" id="roles">--}}
                        {{--                            <option></option>--}}
                        {{--                            @foreach($roles as $role)--}}
                        {{--                                <option value="{{ $role -> id }}">{{ $role -> name }}</option>--}}
                        {{--                            @endforeach--}}
                        {{--                        </select>--}}
                        {{--                    </div>--}}

                        <div class="btns-bottom">
                            <button type="submit" class="btn btn-success"><i
                                        class="icon-note"></i>{{trans('admin.save')}}</button>
                            <a href="{{ route('users.index')}}" id="back"
                               class="btn btn-danger mr-1">{{trans('admin.back')}}</a>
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
        $('#roles').select2({
            'placeholder': 'إختر القاعدة ',
        });
        $('#lang').select2({
            'placeholder': 'أختار اللغة',
        });

        $('#active').select2({
            'placeholder': '{{ trans('admin.active') }}',
        });
    </script>
@endsection
