@extends('admin::layouts.admin')
<title>{{trans('admin.users_segmentations')}} </title>

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.users_segmentations') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.users_segmentations') }}</li>
            </ol>
        </div>
        
        <div class="btn btn-list">
            @can('users_segmentations_create')
            <a class="btn ripple btn-primary" href="{{route('users_segmentations.create')}}"><i class="fe fe-plus-circle"></i> {{__('admin.add')}} {{__('admin.users_segmentations')}}</a>
            @endcan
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
                                    <th><input type="checkbox" id="checkAll"/></th>
                                    <th>{{ trans('admin.id') }}</th>
                                    <th>{{ trans('admin.title') }}</th>
                                    <th>{{ trans('admin.type') }}</th>
                                    <th>{{ trans('admin.type_value') }}</th>
                                    <th>{{ trans('admin.days_count') }}</th>
                                    <th>{{ trans('admin.operations') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach ($users_segmentations as $x)
                                <tr id="{{$x->id}}">
                                    <td><input type="checkbox" name="checkbox" class="tableChecked" value="{{$x->id}}"/></td>
                                    <td> {{ $x->id }}</td>
                                    <td> {{ $x->title }}</td>
                                    <td> {{ trans('admin.'.$x->type) }}</td>
                                    <td> {{ $x->type_value }}</td>
                                    <td> {{ $x->days_count }}</td>
                                    <td>
                                        @can('users_segmentations_edit')
                                        <a href="{{ route('users_segmentations.edit', $x->id) }}" class="btn btn-primary"> <i class="fa fa-edit"></i></a>
                                        @endcan
                                        @can('users_segmentations_delete')
                                        <a href="javascript:void(0);" onclick='Delete("delete-branch-{{ $x->id }}")' class="btn btn-danger">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                        @endcan
                                    </td>
                                    @can('users_segmentations_delete')
                                    <form action="{{ route('users_segmentations.destroy', $x->id) }}" method="post" id="delete-branch-{{ $x->id }}" class="d-none">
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
    <!-- End Row -->
@endsection
