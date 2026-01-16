@extends('admin::layouts.admin')
<title>{{ __('admin.permissions') }}</title>

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.permissions') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.permissions') }}</li>
            </ol>
        </div>
        <div class="btn btn-list">
            <a class="btn ripple btn-primary" href="{{ route('permissions.create') }}"><i class="fe fe-external-link"></i> {{ __('admin.add_new_item') }} </a>
        </div>
    </div>
    <!-- Row -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card custom-card">
                <div class="card-body">
                    
                    <div class="table-responsive">
                        <table class="table table-striped mg-b-0">
                            <thead>
                            <tr>
                                <th>{{trans('admin.id')}}</th>
                                <th>{{trans('admin.name_en')}}</th>
                                <th>{{trans('admin.name_ar')}}</th>
                                <th>{{trans('admin.guard_name')}}</th>
                                <th>{{trans('admin.operations')}}</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($permissions as $permission)
                                <tr>
                                    <th scope="row">{{ $permission->id }}</th>
                                    <td><a href="{{ route('permissions.edit', $permission->id) }}">{{ $permission->name }}</a></td>
                                    <td><a href="{{ route('permissions.edit', $permission->id) }}">{{ $permission->name_ar }}</a></td>
                                    <td><a href="{{ route('permissions.edit', $permission->id) }}">{{ $permission->guard_name }}</a></td>
                                    <td>
                                        <a onclick="Delete({{'deleteForm'.$permission->id}})" id="type-warning">
                                            <div class="col-md-4 col-sm-6 col-12">
                                                <div class="fonticon-wrap">
                                                    <i class="fa fa-trash"></i>
                                                </div>
                                            </div>
                                        </a>
                                        <form id="deleteForm{{$permission->id}}" action="{{route('permissions.destroy',$permission->id)}}" method="post">
                                            @method("DELETE")
                                            @csrf
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Row -->

@endsection