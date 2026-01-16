@extends('admin::layouts.admin')
<title>{{ __('admin.roles') }} /{{ __('admin.edit_item') }}</title>

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.roles') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('roles.index') }}">{{ __('admin.roles') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.edit_item') }}</li>
            </ol>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
               
                <div class="card-body">
                    <div class="card-block">
                        {!! Form::open(['method'=>'PATCH','url' => route('roles.update',$role->id),'files'=>'true']) !!}

                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input value="{{ $role->name }}" type="text" class="form-control" name="name" placeholder="Name" required>
                            @if ($errors->has('name'))
                                <span class="text-danger text-left">{{ $errors->first('name') }}</span>
                            @endif
                        </div>
                        
                        <div class="form-group mb-3">
                            <label for="display_name" class="form-label">{{ __('admin.display_name') }}</label>
                            <input type="text" value="{{ $role->display_name }}" class="form-control" name="display_name" placeholder="{{ __('admin.display_name') }}" required>

                            @if ($errors->has('display_name'))
                                <span class="text-danger text-left">{{ $errors->first('display_name') }}</span>
                            @endif
                        </div>
                        <div class="form-group mb-3">
                            <label for="display_name_ar" class="form-label">{{ __('admin.display_name_ar') }}</label>
                            <input type="text" value="{{ $role->display_name_ar }}" class="form-control" name="display_name_ar" placeholder="{{ __('admin.display_name_ar') }}">

                            @if ($errors->has('display_name_ar'))
                                <span class="text-danger text-left">{{ $errors->first('display_name_ar') }}</span>
                            @endif
                        </div>
                        
                        <div class="form-group mb-3">
                            <label for="description" class="form-label">{{ __('admin.description') }}</label>
                            <input type="text" value="{{ $role->description }}" class="form-control" name="description" placeholder="{{ __('admin.description') }}">

                            @if ($errors->has('description'))
                                <span class="text-danger text-left">{{ $errors->first('description') }}</span>
                            @endif
                        </div>
                        
                        <div class="form-group mb-3">
                            <label for="description_ar" class="form-label">{{ __('admin.description_ar') }}</label>
                            <input type="text" value="{{ $role->description_ar }}" class="form-control" name="description_ar" placeholder="{{ __('admin.description_ar') }}">

                            @if ($errors->has('description_ar'))
                                <span class="text-danger text-left">{{ $errors->first('description_ar') }}</span>
                            @endif
                        </div>
                        <hr/>
                        @foreach($permissions as $group_by => $group_permissions)
                            <div class="mb-3">
                                <h5>{{ __('admin.'.$group_by) }}</h5>

                                <table class="table table-bordered border-t0 key-buttons text-nowrap w-100">
                                    <thead>
                                        <tr>
                                            
                                            <th scope="col" style="width:15%">{{ __('admin.name') }}</th>
                                            {{--<th scope="col">Guard</th>--}}
                                            <th scope="col">{{ __('admin.permissions') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($group_permissions as $model => $model_permissions)
                                        <tr>
                                            <th scope="col" style="width:15%">
                                                {{--
                                                <label for="model_{{ $model }}">
                                                    <input type="checkbox" id="model_{{ $model }}" name="all_permission" class="model_permissions">
                                                    
                                                </label>
                                                --}}
                                                {{ __('admin.'.$model) }}
                                            </th>
                                            <td>
                                                <div class="row">
                                                    @foreach($model_permissions as $permission)
                                                    <div class="col-md-3">
                                                        <label for="permission_{{ $permission->name }}">
                                                            <input type="checkbox" id="permission_{{ $permission->name }}" {{ (in_array($permission->name,$rolePermissions))?'checked':'' }} name="permission[{{ $permission->name }}]" value="{{ $permission->name }}" class="model_permissions_check"/>
                                                            {{ (App::getLocale() == 'en')?$permission->name_en:$permission->name_ar }}
                                                        </label>
                                                    </div>
                                                    @endforeach
                                                </div>
                                            </td>
                                            {{--<td>{{ $permission->guard_name }}</td>--}}
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <hr/>
                            @endforeach
                        <div class="btns-bottom">
                            <button type="submit" class="btn btn-success"><i class="icon-note"></i>{{trans('home.submit')}}</button>
                            <a href="{{ route('roles.index') }}" id="back" class="btn btn-danger mr-1">{{trans('home.back')}}</a>
                        </div>
                        {!! Form::close() !!}

                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
@section('script')
    <script type="text/javascript">
        $(document).ready(function() {
            $('.model_permissions').on('click', function() {

                if($(this).is(':checked')) {
                    $(this).parent().parent().next().find('.model_permissions_check').each(function() {
                        $(this).prop('checked',true);
                    });
                } else {
                    $(this).parent().parent().next().find('.model_permissions_check').each(function() {
                        $(this).prop('checked',false);
                    });
                }

            });
        });
    </script>
@endsection