@extends('admin::layouts.admin')
<title>{{ __('admin.admins') }} / {{ __('admin.add_new_item') }}</title>

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.admins') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admins.index') }}">{{ __('admin.admins') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.add_new_item') }}</li>
            </ol>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                
                <div class="card-body">
                    <div class="card-block">
                        {!! Form::open(['route' => 'admins.store', 'data-toggle'=>'validator', 'files'=>'true']) !!}

                        <div class="form-group">
                            <label for="name">{{__('admin.name')}}</label>
                            <input type="text" class="form-control" placeholder="{{ __('admin.name') }}" id="name"
                                   name="name" required>
                        </div>

                        <div class="form-group">
                            <label for="email">{{__('admin.email')}}</label>
                            <input type="email" class="form-control" placeholder="{{ __('admin.email') }}" id="email"
                                   name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="roles">{{__('admin.roles')}}</label>
                            <select class="form-control role select2" name="role[]" multiple id="roles">
                                @foreach($roles as $role)
                                    <option value="{{$role->name}}" >{{ $role->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="Branches">{{__('admin.Branches')}}</label>
                            <select class="form-control" name="branch_id"  id="roles">
                                @foreach($Branches as $Branch)
                                    <option value="{{$Branch->id}}" >{{ $Branch->title_ar }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="password">{{ __('admin.password') }}</label>
                            <input type="password" class="form-control" placeholder="{{ __('admin.password') }}" id="password"
                                   name="password" required>
                        </div>

                        <div class="form-group">
                            <label for="active">{{ __('admin.active') }}</label>
                            <select class="form-control" name="active" id="" required>
                                <option value="1" selected>{{ __('admin.active') }}</option>
                                <option value="0">{{ __('admin.block') }}</option>
                            </select>
                        </div>

                        {{--                    <div class="form-group">--}}
                        {{--                        <label>{{ __('admin.roles') }}</label>--}}
                        {{--                        <select class="form-control" multiple="multiple" name="roles[]" id="roles">--}}
                        {{--                            <option></option>--}}
                        {{--                            @foreach($roles as $role)--}}
                        {{--                                <option value="{{ $role -> id }}">{{ $role -> name }}</option>--}}
                        {{--                            @endforeach--}}
                        {{--                        </select>--}}
                        {{--                    </div>--}}

                        <div class="btns-bottom">
                            <button type="submit" class="btn btn-success"><i
                                        class="icon-note"></i>{{__('admin.save')}}</button>
                            <a href="{{ route('admins.index')}}" id="back"
                               class="btn btn-danger mr-1">{{__('admin.back')}}</a>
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
            'placeholder': '{{ __('admin.active') }}',
        });
    </script>
@endsection
