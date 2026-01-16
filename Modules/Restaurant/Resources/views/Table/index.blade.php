@extends('admin::layouts.admin')
<title>{{ __('admin.Table') }} </title>

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.Table') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.Table') }}</li>
            </ol>
        </div>
        
        <div class="btn btn-list">
            {{--@can('Table_edit')
            <button class="btn ripple btn-info publishOrUnpublish" data-model="Table"><i class="fe fe-eye"></i>{{__('admin.publishOrUnpublish')}}</button>
            @endcan
            --}}
            @can('Table_create')
            <a class="btn ripple btn-primary" href="{{route('Table.create')}}"><i class="fe fe-plus-circle"></i> {{__('admin.add')}} {{__('admin.Table')}}</a>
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
                                    <th>{{ trans('admin.name') }}</th>
                                    <th>{{ trans('admin.hall') }}</th>
                                    <th>{{ trans('admin.status') }}</th>
                                    <th>{{ trans('admin.Branch') }}</th>
                                    <th>{{ trans('admin.persons_count') }}</th>
                                    <th>{{ trans('admin.operations') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach ($Tables as $x)
                                <tr id="{{$x->id}}">
                                    <td><input type="checkbox" name="checkbox" class="tableChecked" value="{{$x->id}}"/></td>
                                    <td> {{ $x->id }}</td>
                                    <td> {{ $x->name }}</td>
                                    <td>{{ $x->hall }}</td>
                                    <td>@if($x->status == 1) {{trans('admin.active')}} @else {{trans('admin.inactive')}} @endif</td>
                                    <td> {{ $x->Branch->title_en ?? '' }}</td>
                                    <td> {{ $x->persons_count }}</td>
                                    <td>
                                        @can('Table_edit')
                                        <a href="{{ route('Table.edit', $x->id) }}" class="btn btn-primary"> <i class="fa fa-edit"></i></a>
                                        @endcan
                                        @can('Table_delete')
                                        <a href="javascript:void(0);" onclick='Delete("delete-Table-{{ $x->id }}")' class="btn btn-danger">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                        @endcan
                                    </td>
                                    @can('Table_delete')
                                    <form action="{{ route('Table.destroy', $x->id) }}" method="post" id="delete-Table-{{ $x->id }}" class="d-none">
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
