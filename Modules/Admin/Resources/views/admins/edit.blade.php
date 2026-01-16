@extends('admin::layouts.admin')
<title>{{ __('admin.admins') }} / {{ __('admin.edit_item') }}</title>

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.admins') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admins.index') }}">{{ __('admin.admins') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.edit_item') }}</li>
            </ol>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                
                <div class="card-body">
                    <div class="card-block">
                        {!! Form::open(['method'=>'PATCH','url' => route('admins.update',$admin->id),'files'=>'true']) !!}

                        <div class="form-group">
                            <label>{{ trans('home.name') }}</label>
                            <input type="text" class="form-control" value="{{ $admin -> name }}" name="name" required >
                        </div>

                        <div class="form-group">
                            <label>{{ trans('home.email') }}</label>
                            <input type="email" class="form-control" value="{{ $admin -> email }}" name="email" required >
                        </div>
                        <div class="form-group">
                            <label for="helperText">{{trans('home.roles')}}</label>
                            <select class="form-control role select2" name="role[]" multiple>
                                @foreach($roles as $role)
                                    <option value="{{$role->name}}" @if(in_array($role->name,$userRoles)) selected @endif>{{ $role->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>{{ trans('home.password') }}</label>
                            <input type="password" class="form-control" placeholder="{{ trans('home.password') }}" name="password">
                        </div>

                        <div class="form-group">
                            <label>{{ trans('home.active') }}</label>
                            <select class="form-control select2" name="active" id="active" required>
                                <option value="1" {{ ($admin -> active == 1)?'selected':'' }}>{{ trans('home.active') }}</option>
                                <option value="0" {{ ($admin -> active == 0)?'selected':'' }}>{{ trans('home.block') }}</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="Branches">{{__('admin.Branches')}}</label>
                            <select class="form-control select2" name="branch_id"  id="roles">
                                @foreach($Branches as $Branch)
                                    <option value="{{$Branch->id}}" {{ ($admin ->branch_id = $Branch->id)?'selected':'' }}>{{ $Branch->title_ar }}</option>
                                @endforeach
                            </select>
                        </div>

{{--                        <div class="form-group">--}}
{{--                            <label></label>--}}
{{--                            <select class="form-control" multiple="multiple" name="roles[]" id="roles">--}}
{{--                                <option></option>--}}
{{--                                @foreach($roles as $role)--}}
{{--                                    <option value="{{ $role -> id }}"--}}
{{--                                            @foreach($ids as $id)--}}
{{--                                            @if($id == $role -> id) selected @endif--}}
{{--                                            @endforeach>{{ $role -> name }}</option>--}}
{{--                                @endforeach--}}
{{--                            </select>--}}
{{--                        </div>--}}

                        <div class="btns-bottom">
                            <button type="submit" class="btn btn-success"><i class="icon-note"></i>{{trans('home.save')}}</button>
                            <a href="{{route('admins.index')}}" id="back" class="btn btn-danger mr-1">{{trans('home.back')}}</a>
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
            'placeholder': '{{ trans('home.active') }}',
        });
        
        $('#branch_id').select2({
            'placeholder': '{{ trans('home.select branch') }}',
        });
    </script>
@endsection
