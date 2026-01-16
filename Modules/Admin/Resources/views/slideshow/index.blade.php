@extends('admin::layouts.admin')
<title>{{ __('admin.slideshow') }}</title>

@section('content')
    <div class="page-header">
        <div>
            <h2 class="main-content-title tx-24 mg-b-5">{{ __('admin.slideshow') }}</h2>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin') }}">{{ __('admin.dashboard') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('admin.slideshow') }}</li>
            </ol>
        </div>
        
        <div class="btn btn-list">
            @can('slideshow_edit')
            <button class="btn ripple btn-info publishOrUnpublish" data-model="slideshow"><i class="fe fe-eye"></i>{{__('admin.publishOrUnpublish')}}</button>
            @endcan
            @can('slideshow_create')
            <a class="btn ripple btn-primary" href="{{route('slideshow.create')}}"><i class="fe fe-plus-circle"></i> {{__('admin.add')}} {{__('admin.slideshow')}}</a>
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
                                    <th>{{ trans('admin.image') }}</th>
                                    <th>{{ trans('admin.status') }}</th>
                                    <th>{{ trans('admin.order_by') }}</th>
                                    <th>{{ trans('admin.lang_code') }}</th>
                                    <th>{{ trans('admin.platform') }}</th>
                                    <th>{{ trans('admin.operations') }}</th>
    
                                </tr>
                            </thead>
                            <tbody>
                            @foreach ($slides as $x)
                                <tr id="{{$x->id}}">
                                    <td><input type="checkbox" name="checkbox" class="tableChecked" value="{{$x->id}}"/></td>
                                    <td> {{ $x->id }}</td>
                                    <td><img src="{{ url('public/uploads/slideshow/source') }}/{{ $x->image }}" width="200"/></td>
                                    <td>@if($x->status == 1) {{trans('admin.active')}} @else {{trans('admin.inactive')}} @endif</td>
                                    <td> {{ $x->order_by}}</td>
                                    <td> {{ $x->lang_code }}</td>
                                    <td> {{ $x->platform }}</td>
                                    <td>
                                        @can('slideshow_edit')
                                        <a href="{{ route('slideshow.edit', $x->id) }}" class="btn btn-primary"> <i class="fa fa-edit"></i></a>
                                        @endcan
                                        @can('slideshow_delete')
                                        <a href="javascript:void(0);" onclick='Delete("delete-branch-{{ $x->id }}")' class="btn btn-danger">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                        @endcan
                                    </td>
                                    @can('slideshow_delete')
                                    <form action="{{ route('slideshow.destroy', $x->id) }}" method="post" id="delete-branch-{{ $x->id }}" class="d-none">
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
