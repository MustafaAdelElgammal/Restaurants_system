@extends('admin::layouts.admin')
<title>{{ __('admin.roles') }}</title>
@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.roles') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.roles') }}</li>
            </ol>
        </div>

        <div class="btn btn-list">
            <a class="btn ripple btn-primary" href="{{ route('roles.create') }}"> <i class="fe fe-external-link"></i> {{ __('admin.add_new_item') }} </a>
        </div>
    </div>
    <!-- Row -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card custom-card overflow-hidden">
                <div class="card-body">
                    
                    <div class="table-responsive">
                        <table id="exportexample" class="table table-bordered border-t0 key-buttons text-nowrap w-100">
                            <thead>
                                <tr>
                                    <th>{{__('admin.id')}}</th>
                                    <th>{{__('admin.name')}}</th>
                                    <th>{{__('admin.display_name')}}</th>
                                    <th>{{__('admin.description')}}</th>
                                    <th>{{__('admin.operations')}}</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach ($roles as $key => $role)
                                <tr>
                                    <th scope="row">{{ $role->id }}</th>
                                    <td><a href="{{ route('roles.edit', $role->id) }}">{{ $role->name }}</a></td>
                                    <td><a href="{{ route('roles.edit', $role->id) }}">{{ (App::getLocale() == 'en')?$role->display_name:$role->display_name_ar }}</a>
                                    </td>
                                    <td><a href="{{ route('roles.edit', $role->id) }}">{{ (App::getLocale() == 'en')?$role->description:$role->description_ar }}</a></td>
                                    <td>
                                        <a href="{{ route('roles.edit', $role->id) }}" class="btn btn-primary"> <i class="fa fa-edit"></i></a>
                                    
                                        <a href="javascript:void(0);" onclick='Delete("delete-branch-{{ $role->id }}")' class="btn btn-danger">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                    
                                    </td>
                                    <form action="{{ route('roles.destroy', $role->id) }}" method="post" id="delete-branch-{{ $role->id }}" class="d-none">
                                        @csrf
                                        @method('DELETE')
                                    </form>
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
