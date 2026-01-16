@extends('admin::layouts.admin')
<title>{{ __('admin.admins') }} </title>

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.admins') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admins.index') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.admins') }}</li>
            </ol>
        </div>
        
        <div class="btn btn-list">
            @can('admins_create')
            <a class="btn ripple btn-primary" href="{{ route('admins.create') }}"><i class="fe fe-external-link"></i>{{ __('admin.add_new_item') }} </a>
            @endcan
        </div>
        
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="card custom-card overflow-hidden">
                <div class="card-body">
                   
                    <div class="table-responsive">
                        <table id="exportexample" class="table table-bordered border-t0 key-buttons text-nowrap w-100">
                            <thead>
                                <th><input type="checkbox" id="checkAll"/></th>
                                <th>{{trans('admin.id')}}</th>
                                <th>{{trans('admin.name')}}</th>
                                <th>{{trans('admin.email')}}</th>
                                <th>{{trans('admin.Branch')}}</th>
                                <th>{{trans('admin.active')}}</th>
                                <th>{{trans('admin.operations')}}</th>
                            </thead>
                            <tbody>
                                @foreach($admins as $admin)
                                <tr id="{{ $admin -> id }}">
                                    <td><input type="checkbox" name="checkbox" class="tableChecked"
                                               value="{{ $admin -> id }}"/></td>
                                    <td>{{ $admin -> id }}</td>
                                    <td>
                                        <a href="{{ route('admins.edit', ['admin' => $admin]) }}">{{ $admin -> name }}</a>
                                    </td>
                                    <td>{{ $admin -> email }}</td>
                                    <td>{{ $admin -> Branch->title_ar ?? ' ' }}</td>
                                    <td>@if($admin -> active) {{ trans('admin.active') }} @else {{ trans('admin.block') }} @endif</td>
                                    <td>
                                        @can('admins_edit')
                                        <a href="{{ route('admins.edit', $admin->id) }}" class="btn btn-primary"> <i class="fa fa-edit"></i></a>
                                        @endcan
                                        
                                        @can('admins_delete')
                                        <a href="javascript:void(0);" onclick='Delete("delete-admin-{{ $admin->id }}")' class="btn btn-danger">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                        @endcan
                                        
                                    </td>
                                    
                                    @can('admins_delete')
                                    <form action="{{ route('admins.destroy', $admin->id) }}" method="post" id="delete-admin-{{ $admin->id }}" class="d-none">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                    @endcan
                                    
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection