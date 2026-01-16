@extends('admin::layouts.admin')
<title>{{ __('admin.users') }} /{{ __('admin.edit_item') }}</title>

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.users') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('users.index') }}">{{ __('admin.users') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.edit_item') }}</li>
            </ol>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                
                <div class="card-body">
                    <div class="card-block">
                        {!! Form::open(['method'=>'PATCH','url' => route('users.update',$user->id),'files'=>'true']) !!}

                        <div class="form-group">
                            <label for="name">{{ trans('admin.name') }}</label>
                            <input id="name" type="text" class="form-control" placeholder="{{ trans('admin.name') }}" value="{{ $user -> name }}" name="name" required >
                        </div>

                        <div class="form-group">
                            <label for="email">{{ trans('admin.email') }}</label>
                            <input id="email" type="email" class="form-control" placeholder="{{ trans('admin.email') }}" value="{{ $user -> email }}" name="email" required >
                        </div>

                        <div class="form-group">
                            <label>{{ trans('admin.mobile') }}</label>
                            <input type="mobile" class="form-control" value="{{ $user->mobile }}" placeholder="{{ trans('admin.mobile') }}" name="mobile" required>
                        </div>

                        <div class="form-group">
                            <label for="password">{{ trans('admin.password') }}</label>
                            <input id="password" type="password" class="form-control" placeholder="{{ trans('admin.password') }}" name="password">
                        </div>

                        <div class="form-group">
                            <label for="status">{{ trans('admin.active') }}</label>
                            <select class="form-control select2" name="status" id="status" required>
                                <option></option>
                                <option value="1" {{ ($user -> status == 1)?'selected':'' }}>{{ trans('admin.active') }}</option>
                                <option value="0" {{ ($user -> status == 0)?'selected':'' }}>{{ trans('admin.block') }}</option>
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
                            <button type="submit" class="btn btn-success"><i class="icon-note"></i>{{trans('admin.save')}}</button>
                            <a href="{{route('users.index')}}" id="back" class="btn btn-danger mr-1">{{trans('admin.back')}}</a>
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
